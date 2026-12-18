<?php

declare(strict_types=1);

namespace Services;

use Config\Database;
use Models\Cache;
use QuickBooks\{Transport, Xml};

final class Sync
{
    private Database $db;
    private SyncRun $run;
    private SyncProof $proof;

    public function __construct(private Database $progress, private Transport $qb) {}

    public function run(string $operation, bool $full, ?SyncRun $run = null): void
    {
        $owner = $this->progress;
        $kind = $full ? 'full' : 'sync';
        $this->run = $run ?? new SyncRun($owner->company, $operation, $kind);
        $run = $this->run;
        requireSafe($run->company === $owner->company && $run->operation === $operation && $owner->one(
            "SELECT operation FROM qb_jobs WHERE company=? AND operation=? AND kind=? AND state='running'
             AND IS_USED_LOCK('met_so_invoice_dev_worker')=CONNECTION_ID()",
            [$owner->company, $operation, $kind]
        ), 'Sync operation not claimed.');
        $this->proof = new SyncProof($run);
        $run->event('Opening publication connection');
        $this->db = new Database();
        $error = null;
        try {
            $this->db->atomic(function () use ($operation, $full, $run) {
                $this->proof->baseline($this->db);
                $run->event('Publication in progress');
                $this->import($operation, $full);
                $run->event('Checking staged cache and checkpoints');
                requireSafe(
                    (int)$this->progress->one("SELECT IS_USED_LOCK('met_so_invoice_dev_worker')=CONNECTION_ID() held")['held'] === 1,
                    'Worker ownership lost before publication.'
                );
                $this->proof->publish($this->db);
            }, $run->transaction(...));
        } catch (\Throwable $e) {
            $error = $e;
            $run->failure = $run->failure ?: $run->stage;
            $run->note('Transaction exception', ['stage' => $run->failure, 'counts' => $run->counts]);
        } finally {
            unset($this->db);
        }
        if ($run->attempted) {
            // Resolve even a rollback response after a commit request through the job-row barrier.
            $run->absent = false;
            $run->note('Verifying commit');
            try {
                $owner->run(
                    "UPDATE qb_jobs SET result=CONCAT(CONNECTION_ID(),' | Verifying commit') WHERE company=? AND operation=?",
                    [$owner->company, $operation]
                );
            } catch (\Throwable) {
                $run->broken = true;
            }
            try {
                $this->proof->verify(new Database());
                $run->note('Commit independently verified', ['counts' => $run->counts]);
                // Loss of the commit response is resolved by the independent proof.
                if (!$run->broken) $error = null;
            } catch (\Throwable $e) {
                $run->failure = 'Verifying commit';
                $run->note('Independent verification failed', ['marker_absent' => $run->absent]);
                $error = $e;
            }
        }
        try {
            $held = $owner->one("SELECT IS_USED_LOCK('met_so_invoice_dev_worker')=CONNECTION_ID() held");
            requireSafe((int)$held['held'] === 1, 'Worker lock lost.');
        } catch (\Throwable $e) {
            $run->failure = 'Database cleanup';
            $run->note('Database cleanup failed');
            throw $e;
        }
        $run->note('Database cleanup', [
            'transaction_resolved' => $run->verified || $run->absent,
            'writer_released' => true,
            'worker_lock_retained' => true
        ]);
        if ($error) throw $error;
        requireSafe($run->verified && !$run->broken, 'Publication evidence incomplete.');
    }

    private function import(string $operation, bool $full): void
    {
        $cache = new Cache($this->db);
        foreach (Cache::MASTERS as $type => $table) {
            $this->dataset($cache, $operation, $type, $table, true);
        }
        $this->dataset($cache, $operation, 'SalesOrder', 'sales_orders', $full);
        $this->dataset($cache, $operation, 'Invoice', 'invoices', $full);
        $this->dataset($cache, $operation, 'TxnDeleted', '', $full);
    }

    public static function pages(Transport $qb, string $type, ?string $from = null, ?string $customer = null, ?SyncRun $run = null): \Generator
    {
        $iterator = null;
        $remaining = PHP_INT_MAX;
        do {
            try {
                $rs = Xml::query($qb, $type, $from, $iterator, $customer);
            } catch (\DomainException $e) {
                if ($run && in_array($e->getMessage(), [
                    'Invalid QuickBooks response.',
                    'Unsupported XML.',
                    'Missing or mismatched query response.'
                ], true)) {
                    $run->counts[$type]['parse_failures']++;
                    $run->failure = 'Parsing page ' . ($run->page + 1);
                }
                throw $e;
            }
            $count = (string)$rs['iteratorRemainingCount'];
            if (in_array($type, ['Item', 'Customer', 'SalesOrder', 'Invoice'], true) && (string)$rs['statusCode'] === '0') {
                requireSafe(ctype_digit($count), 'Iterator count unavailable.');
            }
            if ($iterator !== null) {
                requireSafe(ctype_digit($count) && (int)$count + count($rs->children()) === $remaining
                    && count($rs->children()) > 0, 'Iterator page incomplete.');
            }
            requireSafe((int)$count < $remaining, 'Iterator stalled.');
            $remaining = (int)$count;
            $iterator = (string)$rs['iteratorID'];
            requireSafe(!$remaining || ($iterator !== '' && count($rs->children()) > 0), 'Incomplete query page.');
            yield $rs;
            unset($rs);
        } while ($remaining);
    }

    private function dataset(Cache $cache, string $op, string $type, string $table, bool $full): void
    {
        $db = $this->db;
        $c = $db->company;
        $this->run->dataset = $type;
        $this->run->page = 0;
        $this->run->stage = 'Preparing dataset';
        $start = gmdate('Y-m-d H:i:s');
        $last = $db->one('SELECT checkpoint FROM qb_sync_state WHERE company=? AND dataset=?', [$c, $type]);
        $from = !$full && $last ? gmdate('Y-m-d\TH:i:s', strtotime($last['checkpoint']) - 300) . '+00:00' : null;
        $this->progress->run("INSERT INTO qb_sync_runs(company,operation,dataset,status) VALUES(?,?,?,'Retrieving dataset')", [$c, $op, $type]);
        $processed = 0;
        $progress = function (string $status) use ($c, $op, $type, &$processed) {
            $this->progress->run(
                'UPDATE qb_sync_runs SET processed=?,status=? WHERE company=? AND operation=? AND dataset=?',
                [$processed, $status, $c, $op, $type]
            );
        };
        $seen = [];
        $run = $this->run;
        $stats = &$run->counts[$type];
        $run->event('Retrieving dataset', ['dataset' => $type]);
        $this->progress->run(
            "UPDATE qb_jobs SET result=CONCAT(CONNECTION_ID(),' | Retrieving ',?) WHERE company=? AND operation=?",
            [$type, $c, $op]
        );
        $tick = hrtime(true);
        foreach (self::pages($this->qb, $type, $from, null, $run) as $rs) {
            $page = ++$run->page;
            $count = count($rs->children());
            $stats['retrieved'] += $count;
            $stats['parsed'] += $count;
            $processed = $stats['retrieved'];
            $metrics = [
                'dataset' => $type,
                'page' => $page,
                'records' => $count,
                'remaining' => isset($rs['iteratorRemainingCount']) ? (int)$rs['iteratorRemainingCount'] : null,
                'continuation' => $page > 1,
                'retrieved' => $stats['retrieved'],
                'query_ms' => SyncRun::ms($tick)
            ];
            $run->event('Validating records', $metrics);
            $progress('Validating page ' . $page);
            $processing = hrtime(true);
            foreach ($rs->children() as $node) {
                $this->record($cache, $type, $node, $seen);
            }
            $progress('Publishing page ' . $page . ' (uncommitted)');
            $run->event('Page staged', $metrics + [
                'processing_ms' => SyncRun::ms($processing),
                'page_ms' => SyncRun::ms($tick),
                'counts' => $run->counts
            ]);
            unset($node, $rs);
            $run->stage = 'Retrieving next page';
            $tick = hrtime(true);
        }
        unset($seen);
        $run->event('Dataset validated', ['dataset' => $type, 'counts' => $run->counts]);
        $run->stage = 'Publishing dataset';
        if ($from === null && $table !== '') {
            $flag = isset(Cache::MASTERS[$type]) ? 'active=0' : 'deleted=1';
            $db->run("UPDATE $table SET $flag WHERE company=? AND seen<>?", [$c, $op]);
        }
        $run->event('Staging checkpoint', ['dataset' => $type]);
        $db->run('INSERT INTO qb_sync_state(company,dataset,checkpoint) VALUES(?,?,?)
            ON DUPLICATE KEY UPDATE checkpoint=?', [$c, $type, $start, $start]);
        $this->proof->checkpoints[$type] = $start;
        $run->event('Checkpoint staged', ['checkpoint_utc' => $start]);
        $progress('Pending commit');
    }

    private function record(Cache $cache, string $type, \SimpleXMLElement $node, array &$seen): void
    {
        $run = $this->run;
        $stats = &$run->counts[$type];
        $id = isset(Cache::MASTERS[$type]) ? (string)$node->ListID : (string)$node->TxnID;
        $detail = in_array($type, ['Invoice', 'SalesOrder'], true);
        $children = [];
        $invalid = false;
        if ($detail) {
            $keys = [];
            foreach ($node->children() as $child) {
                $tag = $child->getName();
                if ($tag === $type . 'LineRet') {
                    $name = $type . 'Line';
                    $key = (string)$child->TxnLineID;
                } elseif ($type === 'Invoice' && $tag === 'LinkedTxn') {
                    $name = 'Link';
                    $key = (string)$child->TxnID;
                    if ((string)$child->TxnType !== 'SalesOrder') {
                        foreach (['retrieved', 'parsed', 'unsupported', 'excluded'] as $field) $run->counts[$name][$field]++;
                        continue;
                    }
                } elseif (in_array($tag, [$type . 'LineGroupRet', 'DiscountLineRet', 'ShippingLineRet', 'SalesTaxLineRet'], true)) {
                    foreach (['retrieved', 'parsed', 'unsupported', 'excluded'] as $field) $run->counts[$type . 'Line'][$field]++;
                    continue;
                } else continue;
                $children[$name] = ($children[$name] ?? 0) + 1;
                $run->counts[$name]['retrieved']++;
                $run->counts[$name]['parsed']++;
                $missing = $key === '' || ($type === 'SalesOrder' && (string)$child->IsManuallyClosed === '');
                if ($name !== 'Link') {
                    foreach (['ItemRef', 'InventorySiteRef', 'SalesTaxCodeRef'] as $ref) {
                        if (isset($child->$ref) && (string)$child->$ref->ListID === '') $missing = true;
                    }
                }
                if ($missing || isset($keys[$name][$key])) {
                    $run->counts[$name][$missing ? 'missing' : 'duplicate']++;
                    $invalid = true;
                }
                $keys[$name][$key] = true;
            }
        }
        $validated = false;
        $run->stage = 'Validating records';
        try {
            $tag = $node->getName();
            requireSafe($type === 'Item' ? (bool)preg_match('/^Item\w+Ret$/D', $tag) : $tag === $type . 'Ret', 'Unexpected dataset.');
            $identity = $type === 'TxnDeleted' ? (string)$node->TxnDelType . '/' . $id : $id;
            if ($id === '') $stats['missing']++;
            if (isset($seen[$identity])) $stats['duplicate']++;
            requireSafe($id !== '' && !isset($seen[$identity]) && !$invalid, 'Invalid sync key.');
            $seen[$identity] = true;
            $cache->save($type, $node, $run->operation, function ($head = null, $lines = [], $links = []) use (
                &$validated,
                &$stats,
                $run,
                $type,
                $children,
                $node,
                $id
            ) {
                requireSafe(
                    count($lines) === ($children[$type . 'Line'] ?? 0) && count($links) === ($children['Link'] ?? 0),
                    'Unexpected child count.'
                );
                $validated = true;
                $stats['validated']++;
                if ($head && !$head['compatible']) $stats['unsupported']++;
                foreach ($children as $name => $count) $run->counts[$name]['validated'] += $count;
                if ($type === 'TxnDeleted') $this->proof->deletion((string)$node->TxnDelType, $id);
                $run->stage = 'Publishing records';
            });
        } catch (\Throwable $e) {
            $run->failure = $run->stage;
            if (!$validated) {
                $stats['rejected']++;
                foreach ($children as $name => $count) $run->counts[$name]['rejected'] += $count;
                if ($id !== '' && !$invalid && self::missing($type, $node)) $stats['missing']++;
                if (
                    $type === 'TxnDeleted' && (string)$node->TxnDelType !== '' &&
                    !in_array((string)$node->TxnDelType, ['SalesOrder', 'Invoice'], true)
                ) $stats['unsupported']++;
            }
            throw $e;
        }
    }

    private static function missing(string $type, \SimpleXMLElement $node): bool
    {
        if (isset(Cache::MASTERS[$type])) {
            return (string)($node->FullName ?? $node->Name) === '' || (string)$node->IsActive === '';
        }
        if ($type === 'TxnDeleted') return (string)$node->TxnDelType === '';
        foreach (['CustomerRef/ListID', 'TimeCreated', 'TimeModified', 'EditSequence', 'TxnDate'] as $path) {
            if ((string)($node->xpath($path)[0] ?? '') === '') return true;
        }
        if ($type === 'SalesOrder' && ((string)$node->IsManuallyClosed === '' || (string)$node->IsFullyInvoiced === '')) return true;
        return !count($node->{$type . 'LineRet'}) && !count($node->{$type . 'LineGroupRet'});
    }
}
