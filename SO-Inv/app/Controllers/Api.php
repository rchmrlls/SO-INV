<?php

declare(strict_types=1);

namespace Controllers;

use Config\{Database, Integration};

final class Api
{
    public function __construct(private Database $db) {}

    public function handle(array $p): array
    {
        $action = $p['action'] ?? '';
        if (Integration::workflow() && in_array($action,['workflow','workflow-status'],true)) {
            return (new \Services\DesktopWorkflow($this->db))->request($p);
        }
        if (Integration::cached() || Integration::workflow()) {
            requireSafe(in_array($action, ['dashboard','list','details','choices','open','preview','operation','progress','settings'], true),
                'Read-only QuickBooks cache. Draft changes, synchronization and invoice posting are disabled.');
        }
        return match ($action) {
            'preview' => (new \Services\Review($this->db))->preview($p),
            'dashboard' => $this->dashboard(),
            'list' => (new \Models\Register($this->db))->list($p),
            'details' => (new \Models\Register($this->db))->details($p),
            'choices' => (new \Services\Drafts($this->db))->choices($p),
            'open' => (new \Services\Drafts($this->db))->open($p),
            'save', 'cancel' => (new \Services\Drafts($this->db))->save($p),
            'approve', 'allocate' => (new \Services\Review($this->db))->apply($p),
            'queue' => $this->queue($p),
            'simulate' => (new \Services\Jobs($this->db))->simulate($p),
            'recover-mock' => (new \Services\Jobs($this->db))->requestRecovery($p['operation'] ?? ''),
            'operation' => (new \Services\Jobs($this->db))->operation($p['operation'] ?? ''),
            'progress' => (new \Services\Jobs($this->db))->status(),
            'scan' => (new \Services\Reconcile($this->db))->scan(),
            'settings' => [
                'version' => '0.2-dev',
                'database' => 'MySQL 8.4 development • schema 1',
                'company' => $this->dashboard()['Company'],
                'file' => basename((string)getenv('QB_DEV_PATH')),
                'last_verified' => $this->dashboard()['QuickBooks · last verified UTC'],
                'mode' => Integration::workflow() ? 'Actual development company · attended commands' : ($this->db->mock ? 'Mock Mode Active · synthetic data' : (Integration::cached() ? 'Actual QuickBooks cache · read only' : 'QuickBooks SDK · posting disabled')),
                'worker_reads' => Integration::sdkReads() ? 'Configured · verify before use' : 'QuickBooks not connected',
                'invoice_creation' => $this->db->mock ? 'Simulations only' : (Integration::workflow() ? 'Reviewed development drafts only' : 'Disabled'),
                'sync' => Integration::cached() ? 'History only · SDK disabled' : 'Manual • 5 minute overlap',
                'backup' => getenv('BACKUP_DIR') ?: 'Unconfigured'
            ],
            'backup' => (new \Services\Backup($this->db))->create(),
            default => throw new \DomainException('Unknown operation.')
        };
    }

    private function queue(array $p): array
    {
        requireSafe(
            $this->db->mock ? in_array($p['kind'] ?? '', ['full', 'sync'], true) : Integration::sdkReads(),
            'QuickBooks reads are disabled. Check the development connection settings.'
        );
        return (new \Services\Jobs($this->db))->enqueue($p);
    }

    private function dashboard(): array
    {
        $c = $this->db->company;
        $row = $this->db->one('SELECT name,verified_at FROM qb_companies WHERE company=?', [$c]);
        $today = new \DateTimeImmutable('today', new \DateTimeZone('Asia/Manila'));
        $start = gmdate('Y-m-d H:i:s', $today->getTimestamp());
        $end = gmdate('Y-m-d H:i:s', $today->modify('+1 day')->getTimestamp());
        $values = [
            'Company' => $row['name'] ?? ($this->db->mock ? 'Mock Mode · waiting for local worker' : 'Awaiting verification'),
            'QuickBooks · last verified UTC' => $row['verified_at'] ?? 'Unknown / offline',
            'Last successful sync UTC' => $this->db->one("SELECT MAX(updated) stamp FROM qb_jobs
                WHERE company=? AND kind IN ('sync','full') AND state='done'", [$c])['stamp'] ?? 'Never'
        ];
        foreach (
            [
                'Customers' => 'customers WHERE 1',
                'Items' => 'items WHERE 1',
                'Sales orders' => 'sales_orders WHERE deleted=0',
                'Available sales orders' => "sales_orders t WHERE " . \Models\Register::AVAILABLE,
                'Invoices' => 'invoices WHERE deleted=0',
                'Completed posting jobs' => "qb_jobs WHERE kind='post' AND state='done'",
                'Open sales orders' => 'sales_orders WHERE deleted=0 AND closed=0',
                'Saved drafts' => "invoice_drafts WHERE state NOT IN ('Posted','Cancelled')",
                ($this->db->mock ? 'Simulated invoices today' : 'Invoices created today') => "invoices WHERE deleted=0 AND created>=? AND created<?",
                'Unresolved operations' => "qb_jobs WHERE state IN ('running','sending','uncertain','confirmed','queued')"
            ] as $label => $query
        ) {
            $values[$label] = $this->db->one(
                "SELECT COUNT(*) n FROM $query AND company=?",
                str_contains($query, '?') ? [$start, $end, $c] : [$c]
            )['n'];
        }
        return $values;
    }
}
