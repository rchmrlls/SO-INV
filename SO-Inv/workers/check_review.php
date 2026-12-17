<?php

declare(strict_types=1);

use Config\Database;
use QuickBooks\Desktop;
use Services\Refresh;

require dirname(__DIR__) . '/app/bootstrap.php';
requireSafe(PHP_SAPI === 'cli' && preg_match('/^[a-f0-9]{32}$/D', $argv[1] ?? '') && ctype_digit($argv[2] ?? ''), 'Supply draft and version.');
$db = new Database();
requireSafe((int)$db->one("SELECT GET_LOCK('met_so_invoice_dev_worker',0) acquired")['acquired'] === 1, 'Worker busy.');
requireSafe(!$db->one("SELECT operation FROM qb_jobs WHERE company=? AND state IN
    ('queued','running','sending','confirmed','uncertain') LIMIT 1", [$db->company]), 'Resolve active operations first.');
$qb = new Desktop((string)getenv('QB_DEV_PATH'), $db->company);
try {
    $result = Refresh::recheck($db, $qb, ['draft' => $argv[1], 'version' => (int)$argv[2]]);
    $db->run("INSERT INTO activity_logs(company,workstation,operation,related,result)
        VALUES(?,?,'Scope recheck',?,?)", [$db->company, gethostname(), $argv[1], $result]);
    echo $result . PHP_EOL;
} finally {
    $qb->close();
}
