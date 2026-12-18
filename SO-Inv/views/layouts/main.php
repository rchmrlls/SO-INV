<?php
$mockMode = \Config\Integration::mock();
$workflow = \Config\Integration::workflow();
$cached = \Config\Integration::cached();
$readsEnabled = \Config\Integration::sdkReads();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf" content="<?= $csrf ?>">
    <title>MET SO-INVOICE</title>
    <?php foreach (['bootstrap/bootstrap.min', 'bootstrap-icons/bootstrap-icons.min', 'bootstrap-table/bootstrap-table.min', 'sweetalert2/sweetalert2.min', 'css/app'] as $style): ?>
        <link rel="stylesheet" href="/assets/<?= $style ?>.css">
    <?php endforeach ?>
</head>

<body data-workflow="<?= (int)$workflow ?>" data-cache="<?= (int)$cached ?>" data-mode="<?= $mockMode ? 'mock' : 'sdk' ?>">
    <header class="navbar navbar-dark bg-dark px-3"><strong class="navbar-brand mb-0">MET SO-INVOICE</strong><span class="badge <?= $mockMode ? 'text-bg-warning' : 'text-bg-light' ?>">
            <?= $mockMode ? 'Mock Mode Active · Synthetic records · QuickBooks not connected' : ($readsEnabled ? 'QuickBooks SDK · Verify connection in Settings' : ($cached ? ($workflow ? 'Actual development data · Cached until refreshed' : 'Actual QuickBooks data · Cached · Read only') : 'QuickBooks disconnected · SDK reads disabled')) ?>
        </span><span class="text-light small"><?= $workflow ? 'Attended confirmation required' : 'Real posting disabled' ?></span></header>
    <div class="d-flex">
        <nav class="nav flex-column nav-pills border-end bg-white p-2" aria-label="Workspace">
            <?php
            $pages = [
                'dashboard' => ['speedometer2', 'Dashboard'],
                'invoices' => ['file-earmark-plus', $cached ? 'Prepare Invoice' : 'Create Invoice'],
                'drafts' => ['folder', 'Invoice Drafts'],
                'sales-orders' => ['clipboard', 'Sales Orders'],
                'register' => ['receipt', 'Invoice Register'],
                'master-data' => ['database', 'Master Data'],
                'synchronization' => ['arrow-repeat', 'Synchronization'],
                'reconciliation' => ['list-check', 'Reconciliation'],
                'activity-logs' => ['clock-history', 'Activity Logs'],
                'settings' => ['gear', 'Settings']
            ];
            foreach ($pages as $key => [$icon, $label]): ?>
                <button class="nav-link text-start" data-page="<?= $key ?>"><i class="bi bi-<?= $icon ?> me-2"></i><?= $label ?></button>
            <?php endforeach ?>
        </nav>
        <main class="p-3 flex-grow-1">
            <?php foreach ($pages as $key => [$icon, $label]):
                $file = dirname(__DIR__) . '/' . $key . '/index.php'; ?>
                <section id="<?= $key ?>" <?= $key === 'dashboard' ? '' : 'hidden' ?>>
                    <h1 class="h4 mb-3"><?= $label ?></h1>
                    <?php if (is_file($file)) require $file;
                    else echo '<p>Unavailable in this build.</p>'; ?>
                </section>
            <?php endforeach ?>
        </main>
    </div>
    <?php foreach (['jquery/jquery.min', 'bootstrap/bootstrap.bundle.min', 'bootstrap-table/bootstrap-table.min', 'sweetalert2/sweetalert2.min', 'js/app'] as $script): ?>
        <script src="/assets/<?= $script ?>.js"></script>
    <?php endforeach ?>
</body>

</html>
