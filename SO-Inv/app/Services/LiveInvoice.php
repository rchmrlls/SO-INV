<?php

declare(strict_types=1);

namespace Services;

use Config\Database;
use Models\Cache;
use QuickBooks\{Desktop, Xml, LinkedInvoice, Records};

final class LiveInvoice
{
    private ?string $pending = null;
    private readonly string $op;
    private readonly array $key;
    private readonly string $draft;

    public function __construct(
        private Database $db,
        private Desktop $qb,
        private array $plan,
        private array $source,
        private array $names,
        private \Closure $evidence
    ) {
        $this->op = substr(hash('sha256', $db->company . '/' . $plan['id']), 0, 32);
        $this->key = [$db->company, $this->op];
        $this->draft = $plan['key']['draft'] ?? $this->op;
        requireSafe(!$db->mock && $plan['after']['company'] === $db->company &&
            $plan['proposal'][1] === LinkedInvoice::build($plan['draftInput'], $plan['proposal'][0], $plan['id']) &&
            hash_equals($plan['proposal'][2], hash('sha256', $plan['proposal'][1])), 'Invalid approval evidence.');
    }

    private function worker(): void
    {
        requireSafe(
            PHP_SAPI === 'cli' && getenv('DB_PORT') === '3307' &&
                (int)$this->db->one("SELECT IS_USED_LOCK('met_so_invoice_dev_worker')=CONNECTION_ID() held")['held'] === 1,
            'Exclusive accounting worker required.'
        );
    }

    private function change(string $sql, array $args): void
    {
        requireSafe($this->db->run($sql, $args)->rowCount() === 1, 'Posting state changed.');
    }

    private function reserve(string $xml): void
    {
        $db = $this->db;
        $db->atomic(function () use ($db, $xml) {
            $this->worker();
            [$c, $op] = $this->key;
            $d = $this->plan['draftInput'];
            if (isset($this->plan['key'])) {
                $key = $this->plan['key'];
                requireSafe($db->one('SELECT 1 FROM qb_companies WHERE company=? AND restored=0 AND verified_at IS NOT NULL FOR UPDATE',[$c])
                    && !$db->one("SELECT 1 FROM qb_jobs WHERE company=? AND (message_id=? OR state IN ('queued','running','sending','uncertain','confirmed')
                        OR (draft=? AND state='done')) LIMIT 1 FOR UPDATE",[$c,$this->plan['id'],$this->draft])
                    && !$db->one('SELECT 1 FROM invoices WHERE company=? AND draft=? FOR UPDATE',[$c,$this->draft])
                    && !$db->one('SELECT 1 FROM qb_request_logs WHERE company=? AND request_hash=? FOR UPDATE',[$c,$this->plan['proposal'][2]]),
                    'Existing submission or unresolved job. Do not resubmit.');
                $saved=(new Drafts($db))->open($key,true);
                requireSafe($saved['state']==='Allocated','Draft already submitted or changed.');
                $saved['state']='Processing';
                requireSafe($saved===$d && (new OrderScope($db,$d['customer'],($d['review']['customer_scope'] ?? false) ? null : $d['po']))->local(true)===$this->plan['local'],
                    'Source or draft changed. Review again.');
                $this->change("UPDATE invoice_drafts SET state='Processing',version=version+1 WHERE company=? AND draft=? AND version=? AND state='Allocated'",
                    [$c,$this->draft,$key['version']]);
                $this->change("INSERT INTO qb_jobs(company,operation,kind,draft,version,state,message_id) VALUES(?,?,'post',?,?,'sending',?)",
                    [$c,$op,$this->draft,$key['version'],$this->plan['id']]);
                $this->change('INSERT INTO qb_request_logs(company,operation,request,request_hash) VALUES(?,?,?,?)',
                    [$c,$op,$xml,$this->plan['proposal'][2]]);
                return;
            }
            $r = $this->plan['proposal'][0];
            $a = $r['allocated'][0];
            $scope = [$c, $d['customer'], $d['po']];
            requireSafe(
                $db->one('SELECT company FROM qb_companies WHERE company=? AND restored=0 AND verified_at IS NOT NULL FOR UPDATE', [$c])
                    && !$db->one("SELECT 1 FROM qb_jobs WHERE company=? AND (message_id=? OR state IN ('queued','running','sending','uncertain','confirmed')) LIMIT 1 FOR UPDATE", [$c, $this->plan['id']])
                    && !$db->one('SELECT 1 FROM invoice_drafts WHERE company=? AND customer=? AND po=? LIMIT 1 FOR UPDATE', $scope)
                    && !$db->one('SELECT 1 FROM invoices WHERE company=? AND customer=? AND po=? LIMIT 1 FOR UPDATE', $scope)
                    && !$db->one('SELECT 1 FROM invoice_sales_order_links WHERE company=? AND so=? LIMIT 1 FOR UPDATE', [$c, $a['txn']])
                    && !$db->one('SELECT 1 FROM qb_request_logs WHERE company=? AND request_hash=? LIMIT 1 FOR UPDATE', [$c, $this->plan['proposal'][2]]),
                'Existing operation, invoice or draft. Do not resubmit.'
            );
            $orders = $db->all('SELECT * FROM sales_orders WHERE company=? AND customer=? AND po=? AND deleted=0 AND closed=0 FOR UPDATE', $scope);
            $lines = $db->all('SELECT * FROM sales_order_lines WHERE company=? AND txn=? FOR UPDATE', [$c, $a['txn']]);
            requireSafe($orders === [$this->plan['after']] && $lines === [$this->plan['line']], 'Local source changed.');
            $this->change("INSERT INTO invoice_drafts(company,draft,customer,po,txn_date,state,version,review)
                VALUES(?,?,?,?,?,'Processing',2,?)", [$c, $op, $d['customer'], $d['po'], $d['txn_date'], json_encode($r, JSON_THROW_ON_ERROR)]);
            $this->change(
                'INSERT INTO invoice_draft_lines(company,draft,pos,item,qty,unit) VALUES(?,?,1,?,?,?)',
                [$c, $op, $a['item'], $a['qty'], $a['unit']]
            );
            $this->change(
                'INSERT INTO invoice_allocations(company,draft,pos,so,line_id,qty,rate,snapshot) VALUES(?,?,1,?,?,?,?,?)',
                [$c, $op, $a['txn'], $a['line_id'], $a['qty'], $a['rate'], json_encode($a, JSON_THROW_ON_ERROR)]
            );
            $this->change(
                "INSERT INTO qb_jobs(company,operation,kind,draft,version,state,message_id) VALUES(?,?,'post',?,1,'sending',?)",
                [$c, $op, $op, $this->plan['id']]
            );
            $this->change(
                'INSERT INTO qb_request_logs(company,operation,request,request_hash) VALUES(?,?,?,?)',
                [$c, $op, $xml, $this->plan['proposal'][2]]
            );
        });
    }

    private function saved(): array
    {
        $row = $this->db->one("SELECT j.*,l.request,l.request_hash,l.response,l.recovery_response FROM qb_jobs j
            JOIN qb_request_logs l USING(company,operation) WHERE company=? AND operation=? AND kind='post'", $this->key);
        requireSafe(
            $row && $row['draft'] === $this->draft && $row['message_id'] === $this->plan['id'] &&
                $row['request'] === $this->plan['proposal'][1] && $row['request_hash'] === $this->plan['proposal'][2],
            'Request association failed.'
        );
        return $row;
    }

    public function consume(Desktop $qb, string $company): string
    {
        $xml = $this->pending;
        $this->worker();
        requireSafe(
            $xml !== null && $qb === $this->qb && $company === $this->db->company &&
                $this->saved()['state'] === 'sending' && hash_equals((string)getenv('MET_APPROVED_INVOICE_SHA256'), hash('sha256', $xml)),
            'No one-time dispatch available.'
        );
        $this->pending = null;
        return $xml;
    }

    public function run(): array
    {
        $this->worker();
        requireSafe(
            $this->qb->permissions['readOnly'] === false && getenv('QB_SDK_ACCESS') === 'read-write' &&
                hash_equals($this->plan['proposal'][2], (string)getenv('MET_APPROVED_INVOICE_SHA256')),
            'Specific approval required.'
        );
        if (isset($this->plan['key'])) {
            $fresh = InvoicePlan::make($this->db,$this->qb,$this->plan['key'],$this->plan['id']);
            requireSafe(Refresh::canonical($fresh)===Refresh::canonical($this->plan),
                'Source changed since confirmation. Refresh and review again.');
            $xml = $fresh['proposal'][1];
        } else {
            $xml = InvoiceCheck::before($this->qb, $this->plan, $this->source, $this->names);
        }
        ($this->evidence)('intent', [$this->op, $this->plan['id'], hash('sha256', $xml), gmdate('c')]);
        $this->reserve($xml);
        $this->pending = $xml;
        try {
            $raw = $this->qb->submitApproved($this);
        } catch (\Throwable $error) {
            if ($this->pending !== null) {
                $this->pending = null;
                throw $error;
            }
            $raw = '';
        }
        return $this->resolve($raw);
    }

    // Reconciliation only. There is no dispatch path from recovery.
    public function recover(?string $journalResponse = null): array
    {
        $this->worker();
        $row = $this->saved();
        requireSafe(in_array($row['state'], ['sending', 'uncertain', 'confirmed'], true), 'No recoverable submission.');
        return $this->resolve($row['response'] ?? $journalResponse ?? '');
    }

    private function resolve(string $raw): array
    {
        $result = ['state' => 'uncertain'];
        foreach (['response', 'recovery_response'] as $field) {
            $probe = $field === 'recovery_response';
            try {
                if ($probe) {
                    $saved = $this->saved();
                    $raw = $saved['recovery_response'] ?? $this->qb->storedResponse($this->plan['id']);
                }
                if ($raw === '') continue;
                try {
                    ($this->evidence)($field, [$this->op, $raw]);
                } catch (\Throwable) {
                    // The independent DB journal below still receives the response.
                }
                try {
                    $this->db->run(
                        "UPDATE qb_request_logs SET $field=? WHERE company=? AND operation=? AND $field IS NULL",
                        [$raw, ...$this->key]
                    );
                } catch (\Throwable) {
                    // A confirmed response remains authoritative even if its local write failed.
                }
                $result = InvoiceCheck::response($raw, $this->plan['id'], $probe);
                break;
            } catch (\Throwable) {
                // Only the status check can follow a missing or ambiguous direct response.
            }
        }
        try {
            ($this->evidence)('outcome', [$this->op, $result]);
            $state = $result['state'];
            $this->db->atomic(function () use ($state, $result) {
                $this->worker();
                $saved = $this->saved();
                requireSafe($saved['state'] !== 'confirmed' || $state === 'confirmed', 'Existing confirmation retained.');
                if ($saved['state'] !== $state) {
                    $this->change(
                        "UPDATE qb_jobs SET state=?,result=? WHERE company=? AND operation=? AND state IN ('sending','uncertain')",
                        [$state, match ($state) {
                            'confirmed' => 'Created. Verify invoice and fulfillment.',
                            'rejected' => 'SDK rejection ' . $result['code'],
                            default => 'Unknown outcome. Never resubmit.'
                        }, ...$this->key]
                    );
                    $this->change(
                        "UPDATE invoice_drafts SET state=?,version=version+1 WHERE company=? AND draft=? AND state IN ('Processing','Verification Required')",
                        [$state === 'rejected' ? 'Failed' : 'Verification Required', $this->db->company, $this->draft]
                    );
                }
            });
        } catch (\Throwable) {
            $result['local'] = 'incomplete';
        }
        if ($result['state'] !== 'confirmed') return $result;
        try {
            $result += $this->verify($result);
        } catch (\Throwable $e) {
            $result['verification'] = 'incomplete';
            $result['stage'] = $e instanceof \DomainException ? $e->getMessage() : 'Independent verification or persistence failed.';
        }
        return $result;
    }

    private function verify(array $result): array
    {
        if (isset($this->plan['key'])) {
            [$check,$invoice,$orders,$items] = InvoicePlan::verify($this->qb,$this->plan,$result);
        } else {
            [$h, $l, $set] = $this->source;
            $invoice = Xml::transactionQuery($this->qb, 'Invoice', $result['txn']);
            $order = Xml::transactionQuery($this->qb, 'SalesOrder', $h['txn']);
            $check = InvoiceCheck::after($invoice, $order, $result, $this->plan, $this->source);
            $orders = [$order];
        }
        ($this->evidence)('verification', $check);
        if ($check['issues']) return ['verification' => 'discrepancy', 'actual' => $check];
        if (!isset($this->plan['key'])) {
            $item = InvoiceCheck::master($this->qb, 'Item', $l['item'], $this->names['items']);
            requireSafe(Records::itemUnitSet($item) === $set, 'Unit master changed after creation.');
            $items = [$item];
        }
        $db = $this->db;
        $db->atomic(function () use ($invoice, $orders, $result, $items, $db, $check) {
            $this->worker();
            $job = $this->saved();
            requireSafe(
                $job['state'] === 'confirmed' && ($job['response'] !== null || $job['recovery_response'] !== null),
                'Response persistence incomplete.'
            );
            requireSafe(!$db->one(
                'SELECT 1 FROM invoices WHERE company=? AND (txn=? OR draft=?) FOR UPDATE',
                [$db->company, $result['txn'], $this->draft]
            ), 'Invoice already recorded.');
            if (isset($this->plan['key'])) {
                $d=$this->plan['draftInput'];
                requireSafe((new OrderScope($db,$d['customer'],($d['review']['customer_scope'] ?? false) ? null : $d['po']))->local(true)===$this->plan['local'],
                    'Local source changed. Keep verification hold.');
            } else {
                $h=$this->source[0];
                requireSafe($db->one(
                    'SELECT * FROM sales_orders WHERE company=? AND txn=? FOR UPDATE',
                    [$db->company, $h['txn']]
                ) === $this->plan['after'], 'Local order changed.');
            }
            $cache = new Cache($db);
            foreach ($items as $item) $cache->rememberItem($item);
            foreach ($orders as $order) $cache->save('SalesOrder', $order, $this->op);
            $cache->save('Invoice', $invoice, $this->op);
            $this->change(
                "UPDATE invoices SET draft=?,verification='Verified',amount=? WHERE company=? AND txn=?",
                [$this->draft, $check['total'], $db->company, $result['txn']]
            );
            $this->change(
                "UPDATE invoice_drafts SET state='Posted',version=version+1 WHERE company=? AND draft=? AND state='Verification Required'",
                [$db->company,$this->draft]
            );
            $this->change(
                "UPDATE qb_jobs SET state='done',result=? WHERE company=? AND operation=? AND state='confirmed'",
                ['Verified invoice ' . $result['ref'], ...$this->key]
            );
            $this->change("INSERT INTO activity_logs(company,workstation,operation,related,result,detail)
                VALUES(?,?,'Linked invoice',?,'Verified',?)", [$db->company, gethostname(), $this->op, $result['txn']]);
        });
        return ['verification' => 'verified', 'actual' => $check];
    }
}
