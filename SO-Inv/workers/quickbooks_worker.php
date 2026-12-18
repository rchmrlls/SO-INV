<?php

declare(strict_types=1);
require dirname(__DIR__) . '/app/bootstrap.php';

use Config\Database;
use Services\Jobs;

requireSafe(PHP_SAPI === 'cli', 'CLI only.');
$db = new Database();
requireSafe(
    (int)$db->one("SELECT GET_LOCK('met_so_invoice_dev_worker',0) acquired")['acquired'] === 1,
    'Worker already active.'
);
// Only consume commands from this launch. Never replay a previous session or run automatic recovery.
if (Config\Integration::cached()) {
    $workflow = Config\Integration::workflow() ? new Services\DesktopWorkflow($db) : null;
    while (isset($argv[1]) && is_file($argv[1])) {
        $workflow?->poll($argv[1]);
        usleep(300000);
        clearstatcache(true, $argv[1]);
        requireSafe((int)$db->one("SELECT IS_USED_LOCK('met_so_invoice_dev_worker')=CONNECTION_ID() held")['held'] === 1,
            'Desktop lease lost.');
    }
    exit(0);
}
$path = (string)getenv('QB_DEV_PATH');
$key = hash('sha256', strtolower($path));
if ($db->mock) {
    (new Models\MockLedger($db))->initialize();
} elseif (!$db->one('SELECT company FROM qb_companies WHERE company=?', [$db->company])) {
    requireSafe($path !== '', 'Configure approved company first.');
    $db->run("INSERT INTO qb_companies(company,name,path_hash) VALUES(?,'Pending verification',?)", [$db->company, $key]);
}
$queue = new Jobs($db);
$queue->recover();
do {
    $queue->readNext();
    if (!isset($argv[1])) break;
    usleep(500000);
    clearstatcache(true, $argv[1]);
} while (is_file($argv[1]));
