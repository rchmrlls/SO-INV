<?php

declare(strict_types=1);

namespace Services;

use Config\Database;
use QuickBooks\{Mock, MockCompany, LinkedInvoice, Xml, Records};
use Models\{Cache, MockLedger};

final class Simulation
{
    public function __construct(private Database $db) {}

    // CLI development only. No production transport can be supplied.
    public function submit(Mock $qb, array $input): array
    {
        $db = $this->db;
        requireSafe(
            PHP_SAPI === 'cli' && (int)$db->one("SELECT GET_LOCK('met_so_invoice_dev_worker',0) acquired")['acquired'] === 1,
            'Worker busy.'
        );
        try {
            return $this->runLocked($qb, $input);
        } finally {
            $db->one("SELECT RELEASE_LOCK('met_so_invoice_dev_worker')");
        }
    }

    private function runLocked(Mock $qb, array $input): array
    {
        $db = $this->db;
        $jobs = new Jobs($db);
        $id = $jobs->enqueue(['kind' => 'post'] + $input, $qb)['operation'];
        $key = [$db->company, $id];
        $job = $db->one('SELECT * FROM qb_jobs WHERE company=? AND operation=?', $key);
        return $this->dispatch($qb, $job);
    }

    public function next(): bool
    {
        $db = $this->db;
        $ledger = new MockLedger($db);
        $job = $db->one(
            "SELECT * FROM qb_jobs WHERE company=? AND kind='post'
            AND (state='queued' OR (state IN ('uncertain','confirmed') AND result='Mock recovery requested')) LIMIT 1",
            [$db->company]
        );
        if (!$job) return false;
        $jobs = new Jobs($db);
        try {
            requireSafe(
                !$db->one('SELECT company FROM qb_companies WHERE company=? AND restored=1', [$db->company]),
                'Restored company locked.'
            );
            if ($job['state'] === 'queued') {
                requireSafe(in_array($job['result'], ['success', 'reject', 'uncertain'], true), 'Invalid simulation scenario.');
                $this->dispatch($ledger->transport($job), $job);
            } else {
                $this->complete($job);
            }
        } catch (\Throwable $error) {
            $state = $jobs->operation($job['operation'])['state'];
            if (in_array($state, ['queued', 'running'], true)) {
                $jobs->finish($job, 'failed', 'Simulation stopped before submission.', 'Failed');
            } elseif ($state === 'sending') {
                $jobs->finish($job, 'uncertain', 'Simulation interrupted. Check saved evidence.', 'Verification Required');
            } elseif (in_array($state, ['uncertain', 'confirmed'], true)) {
                $db->run(
                    "UPDATE qb_jobs SET result='Mock evidence incomplete. Do not retry.' WHERE company=? AND operation=?",
                    [$db->company, $job['operation']]
                );
            }
        }
        return true;
    }

    private function dispatch(Mock|MockCompany $qb, array $job): array
    {
        $db = $this->db;
        $jobs = new Jobs($db);
        $key = [$db->company, $job['operation']];
        requireSafe($db->run("UPDATE qb_jobs SET state='running' WHERE company=? AND operation=? AND state='queued'", $key)
            ->rowCount() === 1, 'Already claimed.');
        $draft = (new Drafts($db))->open($job);
        requireSafe($draft['state'] === 'Processing' && (int)$draft['version'] === (int)$job['version'] + 1, 'Processing version mismatch.');
        try {
            $review = Refresh::evaluate($qb, $draft);
        } catch (\Throwable $e) {
            $jobs->finish($job, 'failed', 'Refresh unavailable before submission.', 'Failed');
            throw $e;
        }
        if (isset($review['previous']) || $review['shortages']) {
            $db->atomic(function () use ($db, $draft, $review, $key) {
                (new Review($db))->store($draft, $review);
                $db->run("INSERT INTO activity_logs(company,workstation,operation,related,result)
                    VALUES(?,?,'Refresh',?,'New review required')", [$db->company, gethostname(), $key[1]]);
                $db->run("UPDATE qb_jobs SET state='review',result='Source changed. Review again.' WHERE company=? AND operation=?", $key);
            });
            return ['state' => 'review'];
        }
        $xml = LinkedInvoice::build($draft, $review, $job['message_id']);
        $db->atomic(function () use ($db, $xml, $key) {
            $db->run('INSERT INTO qb_request_logs(company,operation,request,request_hash) VALUES(?,?,?,?)', [...$key, $xml, hash('sha256', $xml)]);
            $db->run("UPDATE qb_jobs SET state='sending' WHERE company=? AND operation=?", $key);
        });
        try {
            $raw = $qb->exchange($xml);
            if ($qb instanceof MockCompany && $job['result'] === 'uncertain') {
                // The simulated processor retains its reply while the client loses delivery.
                requireSafe($db->run('UPDATE qb_request_logs SET recovery_response=? WHERE company=? AND operation=?
                    AND recovery_response IS NULL', [$raw, ...$key])->rowCount() === 1, 'Recovery storage unavailable.');
                $jobs->finish($job, 'uncertain', 'Mock reply lost. Recover the saved result without resubmitting.', 'Verification Required');
                return ['state' => 'uncertain'];
            }
            requireSafe($db->run(
                'UPDATE qb_request_logs SET response=? WHERE company=? AND operation=? AND response IS NULL',
                [$raw, ...$key]
            )->rowCount() === 1, 'Could not persist response.');
            $result = LinkedInvoice::outcome($raw);
        } catch (\Throwable) {
            $jobs->finish($job, 'uncertain', 'Do not resubmit. Review required.', 'Verification Required');
            return ['state' => 'uncertain'];
        }
        if ($result['state'] === 'rejected') {
            $jobs->finish($job, 'rejected', 'Definitive rejection. Correct source data.', 'Failed');
        } elseif ($qb instanceof MockCompany) {
            $this->complete($job);
        } else {
            $db->run("UPDATE qb_jobs SET state='confirmed' WHERE company=? AND operation=?", $key);
            $jobs->finish($job, 'confirmed', 'Creation confirmed. Verify details and linked fulfillment.', 'Verification Required');
        }
        return $result;
    }

    // Publication is local only. Recovery reads the original evidence, never sends another add.
    private function complete(array $job): void
    {
        $db = $this->db;
        $ledger = new MockLedger($db);
        $db->atomic(function () use ($db, $job, $ledger) {
            $key = [$db->company, $job['operation']];
            $saved = $db->one("SELECT j.*,l.request,l.request_hash,l.response,l.recovery_response FROM qb_jobs j
                JOIN qb_request_logs l USING(company,operation) WHERE company=? AND operation=? FOR UPDATE", $key);
            requireSafe($saved && in_array($saved['state'], ['sending', 'uncertain', 'confirmed'], true)
                && $saved['draft'] === $job['draft'] && $saved['message_id'] === $job['message_id']
                && hash_equals($saved['request_hash'], hash('sha256', $saved['request'])), 'Incomplete simulation evidence.');
            $recover = $saved['state'] !== 'sending';
            $version = (int)$saved['version'] + ($recover ? 2 : 1);
            $draft = (new Drafts($db))->open(['draft' => $saved['draft'], 'version' => $version], true);
            requireSafe($draft['state'] === ($recover ? 'Verification Required' : 'Processing'), 'Unexpected draft state.');
            Drafts::transition($draft['state'], 'Posted');
            $review = $draft['review'];
            unset($review['previous']);
            $expected = LinkedInvoice::build(['state' => 'Processing'] + $draft, $review, $saved['message_id']);
            requireSafe(hash_equals($expected, $saved['request']), 'Request changed.');
            $reply = $saved['response'];
            if ($reply === null && $recover && $saved['recovery_response'] !== null) {
                $probe = new Mock([$saved['recovery_response']]);
                $reply = $probe->exchange(Jobs::probe($saved['message_id']));
            }
            requireSafe(is_string($reply), 'No recorded response.');
            $outcome = LinkedInvoice::outcome($reply);
            $id = 'SIM-' . $saved['message_id'];
            requireSafe(
                $outcome['state'] === 'confirmed' && $outcome['txn'] === $id && $outcome['ref'] === $id,
                'Missing simulated confirmation.'
            );
            $node = Xml::parse($reply)->QBXMLMsgsRs->InvoiceAddRs->InvoiceRet;
            [$head, $lines, $links] = Records::transaction($node, 'Invoice');
            requireSafe(
                $head['compatible'] && $head['customer'] === $draft['customer'] && $head['po'] === $draft['po']
                    && $head['txn_date'] === $draft['txn_date'] && $head['currency'] === $review['currency']
                    && !Reconcile::amounts($review['estimate'], ['amount' => $head['subtotal']] + $head),
                'Simulated header mismatch.'
            );
            $db->run(
                "UPDATE qb_jobs SET state='done',result=? WHERE company=? AND operation=?",
                [($recover ? 'Recovered ' : 'Simulated ') . $id, ...$key]
            );
            $cache = new Cache($db);
            $cache->save('Invoice', $node, $saved['operation']);
            $db->run(
                "UPDATE invoices SET draft=?, verification='Simulated',amount=subtotal WHERE company=? AND txn=?",
                [$draft['draft'], $db->company, $id]
            );
            $fulfilled = [];
            foreach (Sync::pages($ledger->transport(), 'SalesOrder', null, $draft['customer']) as $page) {
                foreach ($page->SalesOrderRet as $so) {
                    $cache->save('SalesOrder', $so, $saved['operation']);
                    foreach ($so->SalesOrderLineRet as $line) {
                        $fulfilled[json_encode([(string)$so->TxnID, (string)$line->TxnLineID])] = (string)$line->Invoiced;
                    }
                }
            }
            requireSafe(
                !Reconcile::compare($draft['lines'], $review['allocated'], $lines, array_column($links, 'so'), $fulfilled),
                'Simulated details or fulfillment mismatch.'
            );
            $db->run(
                "UPDATE invoice_drafts SET state='Posted',version=version+1 WHERE company=? AND draft=?",
                [$db->company, $draft['draft']]
            );
            if ($recover) {
                $db->run("UPDATE reconciliation_issues SET resolved=1 WHERE company=? AND related=?
                    AND detail='Unresolved operation. Do not retry'", $key);
            }
            $db->run("INSERT INTO activity_logs(company,workstation,operation,related,result,detail)
                VALUES(?,?,?,?,?,?)", [$db->company, gethostname(), $recover ? 'Mock recovery' : 'Mock invoice', $saved['operation'], 'Simulated', $id]);
        });
    }
}
