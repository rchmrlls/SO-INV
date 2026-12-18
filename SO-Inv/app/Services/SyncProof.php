<?php

declare(strict_types=1);

namespace Services;

use Config\Database;
use Models\Cache;

/** Compare logical keys and stored values, including children without a seen column. */
final class SyncProof
{
    public const TABLES = Cache::MASTERS + [
        'SalesOrder' => 'sales_orders',
        'Invoice' => 'invoices',
        'SalesOrderLine' => 'sales_order_lines',
        'InvoiceLine' => 'invoice_lines',
        'Link' => 'invoice_sales_order_links'
    ];
    private array $before = [];
    private array $deletions = [];
    private array $expected = [];
    public array $checkpoints = [];

    public function __construct(private SyncRun $run) {}

    public function deletion(string $type, string $id): void
    {
        $this->deletions[$type][$id] = true;
    }

    private function snapshot(Database $db, bool $baseline = false, bool $classify = false): array
    {
        $company = $this->run->company;
        requireSafe($company === $db->company, 'Publication scope mismatch.');
        $hash = hash_init('sha256');
        hash_update($hash, $company . $this->run->operation);
        $counts = ['TxnDeleted' => 0];
        $parents = [];
        foreach (self::TABLES as $name => $table) {
            $key = match ($name) {
                'SalesOrder', 'Invoice' => 'txn',
                'SalesOrderLine', 'InvoiceLine' => 'txn,line_id',
                'Link' => 'invoice,so',
                default => 'list_id'
            };
            $cursor = $db->run("SELECT * FROM $table WHERE company=? ORDER BY $key", [$company]);
            $counts[$name] = 0;
            $current = 0;
            $stats = &$this->run->counts[$name];
            $prior = $this->before[$name] ?? [];
            while ($row = $cursor->fetch()) {
                requireSafe($row['company'] === $company, 'Unexpected row scope.');
                hash_update($hash, serialize([$name, $row]));
                $counts[$name]++;
                if (!$baseline && !$classify) continue;
                $id = match ($name) {
                    'SalesOrderLine', 'InvoiceLine' => serialize([$row['txn'], $row['line_id']]),
                    'Link' => serialize([$row['invoice'], $row['so']]),
                    default => $row['txn'] ?? $row['list_id']
                };
                $seen = ($row['seen'] ?? null) === $this->run->operation;
                unset($row['seen']);
                $value = hash('sha256', serialize($row), true);
                if ($baseline) {
                    requireSafe(!$seen, 'Reused operation.');
                    $this->before[$name][$id] = $value;
                    continue;
                }
                if ($seen && isset($row['txn'])) $parents[$name][$id] = true;
                if (match ($name) {
                    'SalesOrderLine' => isset($parents['SalesOrder'][$row['txn']]),
                    'InvoiceLine' => isset($parents['Invoice'][$row['txn']]),
                    'Link' => isset($parents['Invoice'][$row['invoice']]),
                    default => $seen
                }) $current++;
                $change = !isset($prior[$id]) ? 'inserted' : ($prior[$id] === $value ? 'unchanged' : 'updated');
                $stats[$change]++;
                unset($prior[$id]);
                if (isset($this->deletions[$name][$id])) {
                    requireSafe((int)$row['deleted'] === 1, 'Deletion not applied.');
                    $this->run->counts['TxnDeleted'][$change]++;
                }
            }
            if ($classify) {
                $stats['removed'] = count($prior);
                $stats['generation'] = $current;
                requireSafe($current === $stats['validated'], 'Publication generation mismatch.');
                unset($this->before[$name]);
            }
            unset($stats);
        }
        // Count matched deletion effects separately on each read, including already deleted rows.
        foreach ($this->deletions as $type => $ids) {
            $table = self::TABLES[$type];
            $cursor = $db->run("SELECT txn FROM $table WHERE company=? AND deleted=1", [$company]);
            while ($row = $cursor->fetch()) if (isset($ids[$row['txn']])) $counts['TxnDeleted']++;
        }
        $points = $db->all('SELECT dataset,checkpoint FROM qb_sync_state WHERE company=? ORDER BY dataset', [$company]);
        $actual = array_column($points, 'checkpoint', 'dataset');
        if (!$baseline) {
            ksort($this->checkpoints);
            requireSafe(count($actual) === 7 && $actual === $this->checkpoints, 'Checkpoint mismatch.');
        }
        hash_update($hash, serialize($actual));
        return [hash_final($hash), $counts];
    }

    public function baseline(Database $db): void
    {
        requireSafe(!$db->all(
            "SELECT result FROM activity_logs WHERE company=? AND operation='Sync publication' AND related=?",
            [$db->company, $this->run->operation]
        ), 'Run already published.');
        $this->snapshot($db, true);
    }

    public function publish(Database $db): void
    {
        $this->expected = $this->snapshot($db, false, true);
        foreach ($this->expected[1] as $name => $count) $this->run->counts[$name]['expected'] = $count;
        $d = &$this->run->counts['TxnDeleted'];
        $d['excluded'] = $d['validated'] - $d['expected'];
        requireSafe($d['excluded'] >= 0, 'Deletion count mismatch.');
        $this->run->event('Publication staged', ['counts' => $this->run->counts]);
        // Lock only after independent progress writes (their foreign key references this job).
        $this->job($db);
        $db->run(
            "INSERT INTO activity_logs(company,workstation,operation,related,result,category,detail)
            VALUES(?,?,'Sync publication',?,?,'Sync','Atomic cache and checkpoint proof')",
            [$db->company, gethostname(), $this->run->operation, $this->expected[0]]
        );
    }

    private function job(Database $db): void
    {
        requireSafe($db->company === $this->run->company && $db->one(
            "SELECT operation FROM qb_jobs WHERE company=? AND operation=? AND state='running' FOR UPDATE",
            [$db->company, $this->run->operation]
        ), 'Job ownership lost.');
    }

    public function verify(Database $reader): void
    {
        $run = $this->run;
        $reader->atomic(function () use ($run, $reader) {
            // Wait for the publishing transaction before establishing this connection's read view.
            $this->job($reader);
            $markers = $reader->all(
                "SELECT result FROM activity_logs WHERE company=? AND operation='Sync publication' AND related=?",
                [$reader->company, $run->operation]
            );
            if (!$markers && !$run->committed) {
                $run->absent = true;
                throw new \DomainException('Resolved without publication marker.');
            }
            requireSafe(
                count($markers) === 1 && hash_equals($this->expected[0], $markers[0]['result']),
                'Missing or ambiguous publication proof.'
            );
            $run->committed = true;
            requireSafe($this->snapshot($reader) === $this->expected, 'Independent publication mismatch.');
        });
        $run->verified = true;
        foreach ($this->expected[1] as $name => $count) $run->counts[$name]['verified'] = $count;
    }
}
