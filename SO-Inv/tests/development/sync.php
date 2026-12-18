<?php

declare(strict_types=1);
require __DIR__ . '/fixture.php';

use QuickBooks\Mock;
use Services\{Jobs, Sync};

seedFixture($db);
requireSafe((int)$db->one("SELECT GET_LOCK('met_so_invoice_dev_worker',0) acquired")['acquired'] === 1, 'Busy.');
$jobs = new Jobs($db);
$jobs->recover();
function page(string $type, string $children, int $remaining = 0): string
{
    $tag = $type . 'QueryRs';
    return '<QBXML><QBXMLMsgsRs><' . $tag . ' requestID="1" statusCode="0" iteratorID="it" iteratorRemainingCount="' . $remaining . '">' . $children . '</' . $tag . '></QBXMLMsgsRs></QBXML>';
}
function synchronize(array $pages, bool $full): Mock
{
    global $db, $c, $jobs;
    $mock = new Mock($pages);
    $id = $jobs->enqueue(['kind' => $full ? 'full' : 'sync'])['operation'];
    $db->run("UPDATE qb_jobs SET state='running' WHERE company=? AND operation=?", [$c, $id]);
    $job = $db->one('SELECT * FROM qb_jobs WHERE operation=?', [$id]);
    try {
        $run = new Services\SyncRun($c, $id, $job['kind']);
        (new Sync($db, $mock))->run($id, $full, $run);
        $jobs->finish($job, 'done', 'Fixture sync', null, $run);
    } catch (Throwable $e) {
        $jobs->finish($job, 'failed', 'Fixture interrupted');
        throw $e;
    }
    return $mock;
}
$pages = [];
foreach (['Customer' => 'C1', 'Item' => 'I1', 'SalesTaxCode' => 'T1', 'InventorySite' => 'W1'] as $type => $id) {
    $tag = $type === 'Item' ? 'ItemInventoryRet' : $type . 'Ret';
    $pages[] = page($type, "<$tag><ListID>$id</ListID><Name>Fixture $type</Name><IsActive>true</IsActive></$tag>");
}
$so = file_get_contents(__DIR__ . '/../fixtures/order.xml');
$inv = str_replace(['SalesOrder', 'SO1', '</InvoiceRet>'], ['Invoice', 'INV1', '<LinkedTxn><TxnID>SO1</TxnID><TxnType>SalesOrder</TxnType></LinkedTxn></InvoiceRet>'], $so);
$pages[] = page('SalesOrder', $so);
$pages[] = page('Invoice', $inv);
$pages[] = page('TxnDeleted', '');
synchronize($pages, true);
$pages[4] = str_replace('>17<', '>18<', $pages[4]);
$mock = synchronize($pages, false);
requireSafe(str_contains($mock->sent[4], 'FromModifiedDate') && str_contains($mock->sent[6], 'FromDeletedDate'), 'Missing overlap filters.');
requireSafe($db->one('SELECT edit_seq FROM sales_orders WHERE company=? AND txn=?', [$c, 'SO1'])['edit_seq'] === '18', 'Missing edit.');
foreach (['invoice_lines', 'invoice_sales_order_links', 'sales_order_lines'] as $table) {
    requireSafe((int)$db->one("SELECT COUNT(*) n FROM $table WHERE company=?", [$c])['n'] === 1, 'Sync duplicate.');
}
$state = $db->all('SELECT * FROM qb_sync_state WHERE company=? ORDER BY dataset', [$c]);
$bad = $pages;
$bad[0] = str_replace('Fixture Customer', 'Unexpected', $bad[0]);
$bad[5] = page('Invoice', $inv, 1);
blocked(fn() => synchronize($bad, false));
requireSafe($db->one('SELECT name FROM customers WHERE company=? AND list_id=?', [$c, 'C1'])['name'] === 'Fixture Customer'
    && $state === $db->all('SELECT * FROM qb_sync_state WHERE company=? ORDER BY dataset', [$c]), 'Partial sync published.');
$pages[6] = page('TxnDeleted', '<TxnDeletedRet><TxnDelType>Invoice</TxnDelType><TxnID>INV1</TxnID></TxnDeletedRet>');
synchronize($pages, false);
requireSafe((int)$db->one('SELECT deleted FROM invoices WHERE company=? AND txn=?', [$c, 'INV1'])['deleted'] === 1, 'Tombstone missing.');
echo "Real MySQL and mock XML: full, incremental, modified, interruption rollback, checkpoints, links and deletion passed\n";
