<?php

declare(strict_types=1);
require __DIR__ . '/fixture.php';
seedFixture($db);
foreach (['1', '001 ', ' 001'] as $different) blocked(fn() => $api->handle(['po' => $different] + draftInput()));
$first = $api->handle(draftInput('7.5000000001'));
$allocation = $api->handle(['action' => 'allocate'] + keyFor($first));
requireSafe($allocation['review']['shortages'][0]['missing'] === '0.0000000001', 'Wrong shortfall.');
blocked(fn() => $api->handle(['action' => 'approve'] + keyFor($allocation)));
blocked(fn() => $api->handle(draftInput() + keyFor($first)));
$edit = $api->handle(draftInput() + keyFor($allocation));
requireSafe($edit['state'] === 'Draft' && $edit['review'] === null, 'Review survived edit.');
$alloc = $api->handle(['action' => 'allocate'] + keyFor($edit));
requireSafe($alloc['review']['allocated'][0]['site'] === 'W1' && $alloc['review']['estimate'] === '5', 'Incorrect site or price.');
$ready = $api->handle(['action' => 'approve'] + keyFor($alloc));
$reopen = $api->handle(['action' => 'open'] + keyFor($ready));
requireSafe($reopen['state'] === 'Ready', 'Approval did not persist.');
$reset = $api->handle(['txn_date' => '2026-01-03'] + draftInput() + keyFor($ready));
requireSafe(!$reset['review'] && !$db->one('SELECT pos FROM invoice_allocations WHERE company=? AND draft=?', [$c, $ready['draft']]), 'Stale allocation.');
$api->handle(['action' => 'cancel'] + keyFor($reset));
blocked(fn() => $api->handle(draftInput() + ['draft' => $reset['draft'], 'version' => $reset['version'] + 1]));
echo "Exact PO, shortage gate, source mapping, stale edit, approval, cancellation and invalidation passed\n";
