<?php

declare(strict_types=1);

namespace Services;

use Config\Database;
use Models\Cache;
use QuickBooks\{Transport, Xml};

final class Sync
{
    private Database $progress;

    public function __construct(private Database $db, private Transport $qb)
    {
        $this->progress = new Database();
        requireSafe($db->company === $this->progress->company,'Company scope changed.');
    }

    public function run(string $operation, bool $full): void
    {
        $db = $this->db;
        requireSafe((bool)$db->one("SELECT operation FROM qb_jobs WHERE company=? AND operation=? AND kind=? AND state='running'",
            [$db->company,$operation,$full?'full':'sync']),'Sync operation not claimed.');
        try {
            $db->atomic(function () use ($operation,$full) {
                $this->import($operation,$full);
            });
        } catch (\Throwable $e) {
            $this->progress->run("UPDATE qb_sync_runs SET status='Interrupted - not published' WHERE company=? AND operation=?",
                [$db->company,$operation]);
            throw $e;
        }
        $this->progress->run("UPDATE qb_sync_runs SET status='Complete' WHERE company=? AND operation=?",[$db->company,$operation]);
    }

    private function import(string $operation, bool $full): void
    {
        foreach (Cache::MASTERS as $type => $table) {
            $this->dataset($operation, $type, $table, true);
        }
        $this->dataset($operation, 'SalesOrder', 'sales_orders', $full);
        $this->dataset($operation, 'Invoice', 'invoices', $full);
        $this->dataset($operation, 'TxnDeleted', '', $full);
    }

    public static function pages(Transport $qb, string $type, ?string $from = null, ?string $customer = null): \Generator
    {
        $iterator = null;
        $remaining = PHP_INT_MAX;
        do {
            $rs = Xml::query($qb, $type, $from, $iterator, $customer);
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
        } while ($remaining);
    }

    private function dataset(string $op, string $type, string $table, bool $full): void
    {
        $db = $this->db;
        $c = $db->company;
        $cache = new Cache($db);
        $start = gmdate('Y-m-d H:i:s');
        $last = $db->one('SELECT checkpoint FROM qb_sync_state WHERE company=? AND dataset=?', [$c, $type]);
        $from = !$full && $last ? gmdate('Y-m-d\TH:i:s', strtotime($last['checkpoint']) - 300) . '+00:00' : null;
        $this->progress->run("INSERT INTO qb_sync_runs(company,operation,dataset,status) VALUES(?,?,?,'Reading')", [$c, $op, $type]);
        $processed = 0;
        $progress = function (string $status) use ($c, $op, $type, &$processed) {
            $this->progress->run(
                'UPDATE qb_sync_runs SET processed=?,status=? WHERE company=? AND operation=? AND dataset=?',
                [$processed, $status, $c, $op, $type]
            );
        };
        $seen = [];
        foreach (self::pages($this->qb, $type, $from) as $rs) {
            foreach ($rs->children() as $node) {
                $tag = $node->getName();
                requireSafe($type === 'Item' ? (bool)preg_match('/^Item\w+Ret$/D', $tag) : $tag === $type.'Ret',
                    'Unexpected dataset.');
                $identity = isset(Cache::MASTERS[$type]) ? (string)$node->ListID : (string)$node->TxnID;
                requireSafe($identity!=='' && !isset($seen[$identity]),'Missing or repeated sync identity.');
                $seen[$identity] = true;
                $cache->save($type,$node,$op);
                $processed++;
            }
            $progress('Reading');
        }
        if ($from===null && $table!=='') {
            $flag = isset(Cache::MASTERS[$type]) ? 'active=0' : 'deleted=1';
            $db->run("UPDATE $table SET $flag WHERE company=? AND seen<>?",[$c,$op]);
        }
        $db->run('INSERT INTO qb_sync_state(company,dataset,checkpoint) VALUES(?,?,?)
            ON DUPLICATE KEY UPDATE checkpoint=?',[$c,$type,$start,$start]);
        $progress('Pending commit');
    }
}
