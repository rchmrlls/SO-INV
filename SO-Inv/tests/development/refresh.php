<?php

declare(strict_types=1);

use Services\Refresh;
use QuickBooks\Mock;

require __DIR__ . '/fixture.php';
requireSafe((int)$db->one("SELECT GET_LOCK('met_so_invoice_dev_worker',0) acquired")['acquired'] === 1, 'Busy.');
function readyDraft(): array
{
    global $api;
    $d = $api->handle(draftInput());
    $a = $api->handle(['action' => 'allocate'] + keyFor($d));
    return $api->handle(['action' => 'approve'] + keyFor($a));
}
function freshReplies(bool $older = false): array
{
    $out = [];
    foreach (['Customer' => 'C1', 'Item' => 'I1', 'InventorySite' => 'W1'] as $type => $id) {
        $tag = $type === 'Item' ? 'ItemInventoryRet' : $type . 'Ret';
        $out[] = '<QBXML><QBXMLMsgsRs><' . $type . 'QueryRs requestID="1" statusCode="0"><' . $tag . '><ListID>' . $id . '</ListID><Name>Fixture</Name><IsActive>true</IsActive></' . $tag . '></' . $type . 'QueryRs></QBXMLMsgsRs></QBXML>';
    }
    $so = str_replace('>17<', '>18<', file_get_contents(__DIR__ . '/../fixtures/order.xml'));
    $out[] = '<QBXML><QBXMLMsgsRs><SalesOrderQueryRs requestID="1" statusCode="0" iteratorRemainingCount="0">' . $so .
        ($older ? str_replace(['SO1', '2026-01-02'], ['SO0', '2026-01-01'], $so) : '') . '</SalesOrderQueryRs></QBXMLMsgsRs></QBXML>';
    return $out;
}
if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    $d = readyDraft();
    $key = keyFor($d);
    blocked(fn() => Refresh::recheck($db, new Mock([]), $key));
    requireSafe(Refresh::recheck($db, new Mock(freshReplies()), $key) === 'Unchanged at query time', 'Unchanged review lost.');
    requireSafe(Refresh::recheck($db, new Mock(freshReplies(true)), $key) === 'New review required', 'Changed review not blocked.');
    $new = $api->handle(['action' => 'open'] + $key);
    requireSafe($new['state'] === 'Allocated' && $new['review']['previous'][0]['txn'] === 'SO1'
        && $new['review']['allocated'][0]['txn'] === 'SO0', 'Missing differences.');
    echo "Disconnected preservation, unchanged and newly eligible older order checks passed\n";
}
