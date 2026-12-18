<?php

declare(strict_types=1);

use Services\{Drafts, Jobs};
use QuickBooks\Mock;

require __DIR__ . '/refresh.php';

$d = readyDraft();
$p = ['kind' => 'post'] + keyFor($d);
$jobs = new Jobs($db);
$mock = new Mock([]);
$other = new Config\Database();
requireSafe((int)$other->one("SELECT GET_LOCK('met_so_invoice_dev_worker',0) acquired")['acquired'] === 0, 'Second worker admitted.');
blocked(fn() => (new Jobs($other))->enqueue($p, $mock));
blocked(fn() => $jobs->enqueue($p));
blocked(fn() => $jobs->enqueue(array_replace($p, ['version' => $p['version'] - 1]), $mock));
foreach (['Posted', 'Verification Required', 'Processing'] as $s) blocked(fn() => Drafts::transition($s, 'Processing'));
$id = $jobs->enqueue($p, $mock)['operation'];
blocked(fn() => $jobs->enqueue($p, $mock));
try {
    $other->atomic(function () use ($other, $p, $c) {
        $other->run("INSERT INTO qb_jobs(company,operation,kind,draft,version,state,message_id)
            VALUES(?,?,'post',?,?,'queued',?)", [$c, uid(), $p['draft'], $p['version'] + 1, substr(uid(), 0, 24)]);
        throw new RuntimeException('Second active operation admitted.');
    });
} catch (PDOException $e) {
    requireSafe($e->errorInfo[1] === 1062 && str_contains($e->getMessage(), 'one_active_post'), 'Unexpected constraint.');
}
$jobs->recover();
$jobs->recover();
requireSafe($other->one('SELECT state FROM qb_jobs WHERE company=? AND operation=?', [$c, $id])['state'] === 'failed'
    && (new Drafts($other))->open($p)['state'] === 'Failed' && !$mock->sent, 'Queued recovery violated.');
blocked(fn() => $jobs->enqueue($p, $mock));
echo "Exclusive worker, stale version, state gates, repeat, DB duplicate and pre-send restart passed\n";
