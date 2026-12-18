<?php

declare(strict_types=1);

namespace Services;

use Config\Database;
use QuickBooks\{Desktop, Mock, SdkError, Xml};

final class Jobs
{
    public function __construct(private Database $db) {}

    private function requireWorker(): void
    {
        requireSafe(PHP_SAPI === 'cli' && (int)$this->db->one(
            "SELECT IS_USED_LOCK('met_so_invoice_dev_worker')=CONNECTION_ID() held"
        )['held'] === 1, 'Exclusive worker required.');
    }

    public function enqueue(array $p, ?Mock $simulation = null): array
    {
        $kind = $p['kind'] ?? '';
        $post = $kind === 'post';
        requireSafe(in_array($kind, ['sync', 'full', 'verify'], true)
            || ($post && PHP_SAPI === 'cli' && $simulation !== null && !$this->db->mock
                && !getenv('MET_MODE') && !getenv('QB_DEV_PATH') && getenv('QB_ENABLE_READS') === '0'), 'Invoice posting is disabled.');
        if ($post) {
            // Keep the older CLI-only fixtures confined to their original synthetic markers.
            $this->requireWorker();
            $company = $this->db->company;
            $base = 'c39209ebc2961f2189cb585fca09c7385f69725f224b07818f68db40b5617622';
            $marker = hash('sha256', 'BC synthetic offline fixture' . ($company === $base ? '' : $company));
            requireSafe((bool)$this->db->one(
                'SELECT company FROM qb_companies WHERE company=? AND path_hash=?',
                [$company, $marker]
            ), 'Legacy fixture scope required.');
        }
        return $this->admit($p, $kind, null);
    }

    public function simulate(array $p): array
    {
        requireSafe(
            $this->db->mock && in_array($p['scenario'] ?? '', ['success', 'reject', 'uncertain'], true),
            'Simulation requires Mock Mode and an outcome.'
        );
        return $this->admit($p, 'post', $p['scenario']);
    }

    private function admit(array $p, string $kind, ?string $scenario): array
    {
        $post = $kind === 'post';
        return $this->db->atomic(function () use ($p, $kind, $post, $scenario) {
            $db = $this->db;
            $c = $db->company;
            $company = $db->one('SELECT restored FROM qb_companies WHERE company=? FOR UPDATE', [$c]);
            requireSafe($company && (!$post || !$company['restored']), 'Check company configuration and recovery.');
            if (in_array($kind, ['full', 'sync'], true)) {
                requireSafe(!$db->one(
                    "SELECT operation FROM qb_jobs WHERE company=? AND kind IN ('full','sync')
                    AND state='failed' AND (result LIKE 'Interrupted - outcome unverified%' OR result LIKE 'Committed - verification%') LIMIT 1",
                    [$c]
                ), 'Review unresolved publication before another synchronization.');
            }
            $busy = $db->one("SELECT operation FROM qb_jobs WHERE company=? AND state IN
                ('queued','running','sending','uncertain','confirmed') LIMIT 1", [$c]);
            requireSafe(!$busy || (!$post && !$db->one("SELECT operation FROM qb_jobs WHERE company=?
                AND kind<>'post' AND state IN ('queued','running') LIMIT 1", [$c])), 'Another operation requires attention.');
            $op = uid();
            if ($post) {
                $draft = (new Drafts($db))->open($p, true);
                Drafts::transition($draft['state'], 'Processing');
                requireSafe($draft['review']['allocated'] && !$draft['review']['shortages'], 'Review required.');
                $db->run("UPDATE invoice_drafts SET state='Processing',version=version+1 WHERE company=? AND draft=?", [$c, $p['draft']]);
            }
            $db->run("INSERT INTO qb_jobs(company,operation,kind,draft,version,state,message_id)
                VALUES(?,?,?,?,?,'queued',?)", [$c, $op, $kind, $post ? $p['draft'] : null, $post ? $p['version'] : null, $post ? substr(uid(), 0, 24) : null]);
            if ($scenario !== null) {
                $db->run('UPDATE qb_jobs SET result=? WHERE company=? AND operation=?', [$scenario, $c, $op]);
            }
            return ['operation' => $op];
        });
    }

    public function operation(string $id): array
    {
        $row = $this->db->one(
            'SELECT operation,draft,state,result FROM qb_jobs WHERE company=? AND operation=?',
            [$this->db->company, $id]
        );
        requireSafe((bool)$row, 'Operation unavailable.');
        return $row;
    }

    public function requestRecovery(string $id): array
    {
        $db = $this->db;
        requireSafe($db->mock, 'Mock recovery only.');
        requireSafe($db->run(
            "UPDATE qb_jobs SET result='Mock recovery requested' WHERE company=? AND operation=?
            AND kind='post' AND state IN ('uncertain','confirmed') AND NOT (result <=> 'Mock recovery requested')",
            [$db->company, $id]
        )->rowCount() === 1, 'No eligible simulation.');
        return ['operation' => $id];
    }

    public function status(): array
    {
        $c = [$this->db->company];
        $jobs = $this->db->all("SELECT operation,kind,state,result,updated FROM qb_jobs WHERE company=?
                ORDER BY state IN ('uncertain','confirmed','sending','running','queued') DESC, updated DESC, operation DESC LIMIT 20", $c);
        $owner = $this->db->one("SELECT IS_USED_LOCK('met_so_invoice_dev_worker') owner")['owner'];
        foreach ($jobs as &$job) {
            if (!in_array($job['kind'], ['sync', 'full'], true)) continue;
            if ($job['state'] === 'queued') $job['result'] = 'Waiting for execution';
            if ($job['state'] === 'running') {
                $job['result'] = self::workerStatus($job['result'], $owner);
            }
        }
        unset($job);
        return [
            'jobs' => $jobs,
            'runs' => $this->db->all('SELECT operation,dataset,processed,status,updated FROM qb_sync_runs WHERE company=? ORDER BY updated DESC LIMIT 24', $c),
            'checkpoints' => $this->db->all('SELECT dataset,checkpoint FROM qb_sync_state WHERE company=?', $c)
        ];
    }

    public static function workerStatus(?string $label, int|string|null $owner): string
    {
        $parts = explode(' | ', (string)$label, 2);
        return $owner !== null && count($parts) === 2 && $parts[0] === (string)$owner
            ? $parts[1] : SyncRun::UNKNOWN . ' (no matching worker)';
    }

    public static function recovery(string $state): string
    {
        return match ($state) {
            'queued', 'running' => 'failed',
            'sending' => 'uncertain',
            'confirmed' => 'confirmed',
            default => throw new \DomainException('No automatic recovery.')
        };
    }

    public static function probe(string $id): string
    {
        requireSafe((bool)preg_match('/^[a-f0-9]{24}$/D', $id), 'Invalid recovery identifier.');
        $set = Xml::envelope();
        $set->setAttribute('oldMessageSetID', $id);
        $set->setAttribute('newMessageSetID', $id);
        return $set->ownerDocument->saveXML();
    }

    public static function inspectStored(Mock $qb, string $id): array
    {
        // Read the SDK recovery state without a transaction request. Never clear it here.
        try {
            return \QuickBooks\LinkedInvoice::outcome($qb->exchange(self::probe($id)));
        } catch (\Throwable) {
            return ['state' => 'uncertain'];
        }
    }

    public function finish(array $job, string $state, string $message, ?string $draftState = null, ?SyncRun $run = null): void
    {
        $this->requireWorker();
        $this->db->atomic(function () use ($job, $state, $message, $draftState, $run) {
            $db = $this->db;
            $c = $db->company;
            $current = $db->one('SELECT * FROM qb_jobs WHERE company=? AND operation=? FOR UPDATE', [$c, $job['operation']]);
            requireSafe($current && $current['kind'] === $job['kind'] && $current['draft'] === $job['draft']
                && in_array($state, match ($current['state']) {
                    'queued', 'running' => $current['kind'] === 'post' ? ['failed'] : ['failed', 'done'],
                    'sending' => ['uncertain', 'confirmed', 'rejected'],
                    'confirmed' => ['confirmed'],
                    default => []
                }, true), 'Invalid job transition.');
            requireSafe($draftState === ($current['kind'] === 'post'
                ? (in_array($state, ['failed', 'rejected'], true) ? 'Failed' : 'Verification Required')
                : null), 'Inconsistent job result.');
            if ($draftState !== null) {
                Drafts::transition('Processing', $draftState);
                requireSafe($db->run(
                    "UPDATE invoice_drafts SET state=?,version=version+1 WHERE company=? AND draft=? AND state='Processing'",
                    [$draftState, $c, $job['draft']]
                )->rowCount() === 1, 'Unexpected draft state.');
            }
            if (in_array($job['kind'], ['sync', 'full'], true) && $state === 'done') {
                requireSafe($run && $run->outcome(true) === SyncRun::DONE, 'Unverified completion.');
            }
            if ($run) {
                requireSafe($run->company === $c && $run->operation === $job['operation'], 'Unexpected report scope.');
                foreach ($run->counts as $type => $stats) {
                    if (in_array($type, ['SalesOrderLine', 'InvoiceLine', 'Link'], true)) continue;
                    $status = $state === 'done' ? 'Completed and verified' : $run->outcome(false);
                    $updated = $db->run(
                        'UPDATE qb_sync_runs SET processed=?,status=? WHERE company=? AND operation=? AND dataset=?',
                        [$stats['retrieved'], $status . ' | verified=' . ($stats['verified'] ?? 'unknown'), $c, $job['operation'], $type]
                    );
                    requireSafe($state !== 'done' || $updated->rowCount() === 1, 'Missing dataset progress.');
                }
            }
            $db->run('UPDATE qb_jobs SET state=?,result=? WHERE company=? AND operation=?', [$state, $message, $c, $job['operation']]);
            $db->run('INSERT INTO activity_logs(company,workstation,operation,related,result,category,detail)
                VALUES(?,?,?,?,?,?,?)', [$c, gethostname(), $job['kind'], $job['operation'], $state, $state === 'done' ? null : 'Integration', $message]);
        });
    }

    private function recoverSending(array $job, ?Mock $status): string
    {
        $key = [$this->db->company, $job['operation']];
        $row = $this->db->one('SELECT * FROM qb_request_logs WHERE company=? AND operation=?', $key);
        if (!$row || !hash_equals($row['request_hash'], hash('sha256', $row['request']))) return 'uncertain';
        try {
            $set = Xml::parse($row['request'])->QBXMLMsgsRq;
            if (
                count($set) !== 1 || count($set->children()) !== 1 || count($set->InvoiceAddRq) !== 1
                || (string)$set->InvoiceAddRq['requestID'] !== '1'
                || (string)$set['newMessageSetID'] !== $job['message_id'] || isset($set['oldMessageSetID'])
            ) return 'uncertain';
            $raw = $row['response'] ?? $row['recovery_response'];
            if ($raw === null && $status !== null) {
                $raw = $status->exchange(self::probe($job['message_id']));
                requireSafe($this->db->run('UPDATE qb_request_logs SET recovery_response=? WHERE company=? AND operation=?
                    AND response IS NULL AND recovery_response IS NULL', [$raw, ...$key])->rowCount() === 1, 'Evidence changed.');
            }
            if ($raw === null) return 'uncertain';
            $rs = Xml::parse($raw)->QBXMLMsgsRs;
            foreach (['newMessageSetID', 'oldMessageSetID'] as $attr) {
                if (isset($rs[$attr]) && (string)$rs[$attr] !== $job['message_id']) return 'uncertain';
            }
            $result = \QuickBooks\LinkedInvoice::outcome($raw, $job['message_id']);
            // A status reply alone must never release the original submission for retry.
            if ($result['state'] === 'rejected' && $row['response'] === null) return 'uncertain';
            return $result['state'];
        } catch (\DomainException) {
            return 'uncertain';
        }
    }

    public function recover(?Mock $status = null): void
    {
        $this->requireWorker();
        $rows = $this->db->all("SELECT * FROM qb_jobs WHERE company=? AND kind NOT IN ('sync','full') AND
            (state IN ('running','sending') OR (kind='post' AND state='queued')
             OR (state='confirmed' AND result IS NULL))", [$this->db->company]);
        foreach ($rows as $job) {
            $state = $job['state'] === 'sending' ? $this->recoverSending($job, $status) : self::recovery($job['state']);
            if ($state === 'failed' && $job['kind'] === 'post') {
                requireSafe(!$this->db->one(
                    'SELECT operation FROM qb_request_logs WHERE company=? AND operation=?',
                    [$job['company'], $job['operation']]
                ), 'Unexpected request evidence. Stop and reconcile.');
            }
            $this->finish($job, $state, match ($state) {
                'rejected' => 'Stored response shows definitive rejection.',
                'confirmed' => 'Creation confirmed. Local recording incomplete. Reconcile.',
                'uncertain' => 'Submission uncertain. Do not retry.',
                default => 'Interrupted before submission.'
            }, $job['draft'] ? (in_array($state, ['failed', 'rejected'], true) ? 'Failed' : 'Verification Required') : null);
        }
    }

    private function readSync(array $job): void
    {
        $db = $this->db;
        $op = $job['operation'];
        $run = null;
        $qb = null;
        $clean = false;
        $stage = 'Opening diagnostics';
        try {
            $run = new SyncRun($db->company, $op, $job['kind']);
            if ($db->mock) {
                $transport = (new \Models\MockLedger($db))->transport();
                $run->event('Mock scope checked');
            } else {
                $run->event('Connecting');
                requireSafe(
                    \Config\Integration::sdkReads() && getenv('QB_SDK_ACCESS') === 'read-only',
                    'Attended read-only synchronization required.'
                );
                $qb = new Desktop(
                    (string)getenv('QB_DEV_PATH'),
                    $db->company,
                    function (string $stage) use ($run, $db, $op) {
                        if ($stage !== 'Verifying company') {
                            $run->failure = Desktop::$stage;
                            $run->note($stage);
                            return;
                        }
                        $run->event($stage);
                        $db->run(
                            "UPDATE qb_jobs SET result=CONCAT(CONNECTION_ID(),' | ',?) WHERE company=? AND operation=? AND state='running'",
                            [$stage, $db->company, $op]
                        );
                    }
                );
                $transport = $qb;
                $run->event('Company verified');
                $db->run('UPDATE qb_companies SET name=?,verified_at=UTC_TIMESTAMP() WHERE company=?', [$qb->name, $db->company]);
                $db->run("INSERT INTO activity_logs(company,workstation,operation,related,result)
                    VALUES(?,?,'Company verification',?,'Verified')", [$db->company, gethostname(), $op]);
            }
            (new Sync($db, $transport))->run($op, $job['kind'] === 'full', $run);
            $clean = true;
        } catch (\Throwable $e) {
            if ($run) {
                $stage = $run->failure ?: $run->stage;
                if (!$db->mock && !$qb && $e instanceof \com_exception && !$run->failure) $stage = Desktop::$stage;
                $run->note('Execution failed', ['stage' => $stage, 'code' => (int)$e->getCode()]);
            }
        } finally {
            if ($qb) {
                try {
                    $qb->close();
                    $run->note('SDK session and connection closed');
                } catch (\Throwable) {
                    $stage = 'SDK cleanup';
                    $clean = false;
                    $run->note('SDK cleanup failed');
                }
            } else {
                $run?->note($db->mock ? 'No SDK in mock mode' : 'No usable SDK session');
            }
            unset($qb, $transport);
        }
        $this->finalizeSync($job, $run, $clean, $stage);
    }

    private function finalizeSync(array $job, ?SyncRun $run, bool $clean, string $stage): void
    {
        $run?->note('Finalizing job', ['candidate' => $run->outcome($clean), 'counts' => $run->counts]);
        $outcome = $run?->outcome($clean) ?? SyncRun::FAILED;
        $done = $outcome === SyncRun::DONE;
        $message = $outcome . ($done ? '' : ' at ' . ($run?->broken ? 'diagnostic persistence' : $stage));
        try {
            $this->finish($job, $done ? 'done' : 'failed', $message, null, $run);
        } catch (\Throwable $e) {
            $run?->note('Terminal update unconfirmed', ['outcome' => $run->outcome(false)]);
            throw $e;
        }
    }

    public function readNext(): bool
    {
        $this->requireWorker();
        $db = $this->db;
        if ($db->mock && (new Simulation($db))->next()) return true;
        $job = $db->one("SELECT * FROM qb_jobs WHERE company=? AND state='queued' AND kind<>'post'
            ORDER BY created,operation LIMIT 1", [$db->company]);
        if (!$job) return false;
        if (in_array($job['kind'], ['sync', 'full'], true)) {
            requireSafe(!$db->one(
                "SELECT operation FROM qb_jobs WHERE company=? AND kind IN ('full','sync') AND state='running'",
                [$db->company]
            ), 'Unresolved synchronization. Review evidence first.');
            requireSafe($db->run("UPDATE qb_jobs SET state='running',result=CONCAT(CONNECTION_ID(),' | Connecting')
                WHERE company=? AND operation=? AND state='queued'", [$db->company, $job['operation']])->rowCount() === 1, 'Claim failed.');
            $this->readSync($job);
            return true;
        }
        $db->run("UPDATE qb_jobs SET state='running' WHERE company=? AND operation=?", [$db->company, $job['operation']]);
        try {
            requireSafe(!$db->mock, 'No SDK connection in Mock Mode.');
            requireSafe(\Config\Integration::sdkReads(), 'QuickBooks reads are disabled. Check the development connection settings.');
            $qb = new Desktop((string)getenv('QB_DEV_PATH'), $db->company);
            try {
                $db->run('UPDATE qb_companies SET name=?,verified_at=UTC_TIMESTAMP() WHERE company=?', [$qb->name, $db->company]);
                $db->run("INSERT INTO activity_logs(company,workstation,operation,related,result)
                    VALUES(?,?,'Company verification',?,'Verified')", [$db->company, gethostname(), $job['operation']]);
            } finally {
                $qb->close();
            }
        } catch (\Throwable $e) {
            $message = match (true) {
                $e instanceof \DomainException => $e->getMessage(),
                !$db->mock && $e instanceof \com_exception => SdkError::describe($e, Desktop::$stage),
                default => 'Check SDK authorization, file and database.',
            };
            $this->finish($job, 'failed', $message);
            return true;
        }
        $this->finish($job, 'done', 'QuickBooks connected and company verified. Read complete. Session closed.');
        return true;
    }
}
