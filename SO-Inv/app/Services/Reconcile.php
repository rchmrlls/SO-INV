<?php

declare(strict_types=1);

namespace Services;

use Config\Database;

final class Reconcile
{
    public function __construct(private Database $db) {}

    public static function compare(array $requested, array $allocated, array $actual, array $orders, array $fulfilled, array $cumulative = []): array
    {
        $issues = [];
        $sum = $expected = [];
        if (count($allocated) !== count($actual)) $issues[] = 'Detail count differs';
        if (array_diff($orders, array_column($allocated, 'txn'))) $issues[] = 'Unexpected order link';
        foreach ($allocated as $i => $a) {
            $n = $a['pos'] - 1;
            $sum[$n] = bcadd($sum[$n] ?? '0', $a['qty'], 10);
            $key = json_encode([$a['txn'], $a['line_id']], JSON_THROW_ON_ERROR);
            $expected[$key] = bcadd($expected[$key] ?? $a['invoiced'], $a['qty'], 10);
            if (!in_array($a['txn'], $orders, true)) $issues[] = 'Order link missing';
            $line = $actual[$i] ?? null;
            if (!$line) continue;
            if ($line['site'] === null) $issues[] = 'Warehouse unavailable for verification on line ' . ($i + 1);
            foreach (['item', 'site', 'unit', 'tax_code'] as $k) {
                if ($a[$k] !== $line[$k]) $issues[] = "Check $k on line " . ($i + 1);
            }
            foreach (['qty' => 'qty', 'rate' => 'rate', 'estimate' => 'amount'] as $field => $k) {
                if ($line[$k] === null || bccomp($a[$field], $line[$k], 22) !== 0) $issues[] = "Check $k on line " . ($i + 1);
            }
        }
        foreach ($requested as $i => $row) {
            if (bccomp($row['qty'], $sum[$i] ?? '0', 10) !== 0) $issues[] = 'Requested quantity differs from allocation';
        }
        foreach ($expected as $key => $value) {
            if (!isset($fulfilled[$key]) || bccomp($fulfilled[$key], $cumulative[$key] ?? $value, 10) !== 0) $issues[] = 'Fulfillment not established';
        }
        return array_unique($issues);
    }

    public static function amounts(string $estimate, array $inv): array
    {
        $issues = [];
        if ($inv['subtotal'] === null) $issues[] = 'QuickBooks subtotal unavailable';
        elseif (bccomp($estimate, $inv['subtotal'], 22) !== 0) $issues[] = 'Pre-tax estimate differs from subtotal. Review rounding and adjustments';
        if ($inv['tax'] === null) $issues[] = 'Tax unavailable';
        if ($inv['amount'] === null) $issues[] = 'Official invoice total unavailable';
        elseif (
            $inv['subtotal'] !== null && $inv['tax'] !== null
            && bccomp(bcadd($inv['subtotal'], $inv['tax'], 10), $inv['amount'], 10) !== 0
        ) {
            $issues[] = 'Unexpected total after reported tax';
        }
        return $issues;
    }

    public function scan(): array
    {
        $db = $this->db;
        $c = $db->company;
        return $db->atomic(function () use ($db, $c) {
            $found = [];
            $record = function (string $ref, string $detail, string $severity = 'critical') use ($db, $c, &$found) {
                $key = hash('sha256', json_encode([$ref, $detail], JSON_THROW_ON_ERROR));
                $found[$key] = true;
                $db->run('INSERT INTO reconciliation_issues(company,issue,related,severity,detail) VALUES(?,?,?,?,?)
                    ON DUPLICATE KEY UPDATE resolved=0,detected=UTC_TIMESTAMP()', [$c, $key, $ref, $severity, $detail]);
            };
            $required = [...array_keys(\Models\Cache::MASTERS), 'SalesOrder', 'Invoice', 'TxnDeleted'];
            $seen = array_column($db->all('SELECT dataset FROM qb_sync_state WHERE company=?', [$c]), 'dataset');
            $last = $db->one("SELECT operation,state FROM qb_jobs WHERE company=? AND kind IN ('sync','full')
                ORDER BY updated DESC, state='done' ASC, operation DESC LIMIT 1", [$c]);
            if (
                array_diff($required, $seen) || !$last || $last['state'] !== 'done'
                || $db->one("SELECT operation FROM qb_jobs WHERE company=? AND kind IN ('sync','full')
                    AND state IN ('queued','running') LIMIT 1", [$c])
            ) {
                $record('Sync', 'Incomplete synchronization. Cached evidence may be stale');
            }
            if ($db->one('SELECT company FROM qb_companies WHERE company=? AND restored=1', [$c])) {
                $record('Restore', 'Restored company requires full sync and reconciliation');
            }
            $queries = [
                'Duplicate reference for customer' => 'SELECT MIN(txn) ref FROM invoices WHERE company=? AND deleted=0 AND LENGTH(ref)>0 GROUP BY customer,ref HAVING COUNT(*)>1',
                'Invoice details missing or unsupported' => 'SELECT i.txn ref FROM invoices i WHERE i.company=? AND i.deleted=0 AND
                    (i.compatible=0 OR NOT EXISTS(SELECT 1 FROM invoice_lines l WHERE l.company=i.company AND l.txn=i.txn))',
                'Linked order missing or mismatched' => 'SELECT l.invoice ref FROM invoice_sales_order_links l JOIN invoices i
                    ON i.company=l.company AND i.txn=l.invoice LEFT JOIN sales_orders s ON s.company=l.company AND s.txn=l.so
                    WHERE l.company=? AND i.deleted=0 AND (s.txn IS NULL OR s.deleted=1 OR s.customer<>i.customer OR NOT (s.po<=>i.po))',
                'Posted draft without invoice' => "SELECT d.draft ref FROM invoice_drafts d LEFT JOIN invoices i ON d.company=i.company AND d.draft=i.draft
                    WHERE d.company=? AND d.state='Posted' AND (i.txn IS NULL OR i.deleted=1)",
                'Unresolved operation. Do not retry' => "SELECT operation ref FROM qb_jobs WHERE company=? AND state IN ('uncertain','sending','confirmed')",
                'Check detail amounts, discounts and rounding' => 'SELECT i.txn ref FROM invoices i JOIN invoice_lines l ON i.company=l.company AND i.txn=l.txn
                    WHERE i.company=? AND i.deleted=0 GROUP BY i.txn,i.subtotal HAVING SUM(l.amount)<>i.subtotal OR COUNT(l.amount)<>COUNT(*)'
            ];
            foreach ($queries as $issue => $sql) {
                foreach ($db->all($sql, [$c]) as $row) $record($row['ref'], $issue, str_starts_with($issue, 'Check') ? 'warning' : 'critical');
            }
            // Only the synthetic ledger knows every subsequent fulfillment of a line.
            $cumulative = [];
            if ($db->mock) {
                foreach (
                    $db->all("SELECT a.so,a.line_id,SUM(a.qty) total,
                    MIN(CAST(a.snapshot->>'$.invoiced' AS DECIMAL(30,10))) initial_qty
                    FROM invoice_allocations a JOIN invoice_drafts d USING(company,draft)
                    WHERE a.company=? AND d.state='Posted' GROUP BY a.so,a.line_id", [$c]) as $row
                ) {
                    $cumulative[json_encode([$row['so'], $row['line_id']])] = bcadd($row['initial_qty'], $row['total'], 10);
                }
            }
            foreach ($db->all('SELECT txn,draft,currency,subtotal,tax,amount,customer,po,txn_date FROM invoices WHERE company=? AND draft IS NOT NULL AND deleted=0', [$c]) as $inv) {
                $key = [$c, $inv['txn']];
                $draft = (new Drafts($db))->open($inv);
                if (empty($draft['review']['allocated']) || !isset($draft['review']['estimate'])) {
                    $record($inv['txn'], 'Missing reviewed source mapping');
                    continue;
                }
                foreach (['customer', 'po', 'txn_date'] as $field) {
                    if ($inv[$field] !== $draft[$field]) $record($inv['txn'], "Draft mismatch on $field");
                }
                foreach (self::amounts($draft['review']['estimate'], $inv) as $issue) {
                    $record($inv['txn'], $issue, str_contains($issue, 'unavailable') ? 'warning' : 'critical');
                }
                $mapping = $db->all('SELECT pos,so,line_id,qty,rate FROM invoice_allocations WHERE company=? AND draft=?', [$c, $inv['draft']]);
                $indexed = [];
                foreach ($mapping as $m) $indexed[json_encode([$m['pos'], $m['so'], $m['line_id']], JSON_THROW_ON_ERROR)] = $m;
                if (count($mapping) !== count($draft['review']['allocated'])) $record($inv['txn'], 'Allocation count mismatch');
                $lines = $db->all('SELECT * FROM invoice_lines WHERE company=? AND txn=? ORDER BY pos', $key);
                $links = array_column($db->all('SELECT so FROM invoice_sales_order_links WHERE company=? AND invoice=?', $key), 'so');
                $fulfilled = [];
                foreach ($draft['review']['allocated'] as $a) {
                    $m = $indexed[json_encode([$a['pos'], $a['txn'], $a['line_id']], JSON_THROW_ON_ERROR)] ?? null;
                    if (!$m || bccomp($m['qty'], $a['qty'], 10) || bccomp($m['rate'], $a['rate'], 12)) {
                        $record($inv['txn'], 'Stored source allocation mismatch');
                    }
                    $fulfilled[json_encode([$a['txn'], $a['line_id']])] = $db->one('SELECT invoiced FROM sales_order_lines
                        WHERE company=? AND txn=? AND line_id=?', [$c, $a['txn'], $a['line_id']])['invoiced'] ?? null;
                }
                foreach (self::compare($draft['lines'], $draft['review']['allocated'], $lines, $links, $fulfilled, $cumulative) as $issue) {
                    $record($inv['txn'], $issue);
                }
                if ($inv['currency'] !== $draft['review']['currency']) $record($inv['txn'], 'Currency mismatch');
            }
            return ['findings' => count($found)];
        });
    }
}
