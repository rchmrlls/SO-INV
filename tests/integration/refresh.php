<?php

declare(strict_types=1);
require __DIR__ . '/../unit/fifo.php';

use QuickBooks\Mock;
use Services\{Fifo, Refresh};

$draft['lines'] = [$request];
$draft['review'] = Fifo::calculate($draft, [$source]);
$draft['state'] = 'Processing';
$responses = [];
foreach (['Customer' => 'C1', 'Item' => 'I1', 'InventorySite' => 'W1'] as $type => $id) {
    $tag = $type . 'QueryRs';
    $responses[] = '<QBXML><QBXMLMsgsRs><' . $tag . ' requestID="1" statusCode="0"><' . $type . 'Ret><ListID>' . $id . '</ListID><Name>Example</Name><IsActive>true</IsActive></' . $type . 'Ret></' . $tag . '></QBXMLMsgsRs></QBXML>';
}
$order = file_get_contents(__DIR__ . '/../fixtures/order.xml');
$responses[] = '<QBXML><QBXMLMsgsRs><SalesOrderQueryRs requestID="1" statusCode="0" iteratorRemainingCount="0">' . $order .
    str_replace(['SO1', '2026-01-02'], ['SO0', '2026-01-01'], $order) . '</SalesOrderQueryRs></QBXMLMsgsRs></QBXML>';
$qb = new Mock($responses);
$r = Refresh::evaluate($qb, $draft);
requireSafe(isset($r['previous']) && $r['allocated'][0]['txn'] === 'SO0' && str_contains(end($qb->sent), 'EntityFilter'), 'Stale review accepted.');
echo "New older SO detected in customer scope\n";
