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
$responses[3] = '<QBXML><QBXMLMsgsRs><SalesOrderQueryRs requestID="1" statusCode="0" iteratorRemainingCount="0">' .
    $order . '</SalesOrderQueryRs></QBXMLMsgsRs></QBXML>';
requireSafe(!isset(Refresh::evaluate(new Mock($responses), $draft)['previous']), 'Unchanged review discarded.');
foreach (['Invoiced'=>'5', 'EditSequence'=>'18', 'Rate'=>'3', 'PONumber'=>'1', 'IsFullyInvoiced'=>'true'] as $tag=>$value) {
    $changed = $responses;
    $changed[3] = preg_replace("~<$tag>[^<]+</$tag>~", "<$tag>$value</$tag>", $responses[3]);
    $fresh = Refresh::evaluate(new Mock($changed), $draft);
    requireSafe(isset($fresh['previous']), 'Stale review accepted.');
}
echo "Unchanged source and five review changes checked\n";
$unitDraft = $draft;
$unitDraft['lines'][0]['unit'] = 'EA';
$unitDraft['review'] = Fifo::calculate($unitDraft, [['unit'=>'EA'] + $source]);
$responses[1] = str_replace('</ItemRet>', '<UnitOfMeasureSetRef><ListID>S1</ListID></UnitOfMeasureSetRef></ItemRet>', $responses[1]);
$responses[3] = str_replace('</Quantity>', '</Quantity><UnitOfMeasure>EA</UnitOfMeasure><OverrideUOMSetRef><ListID>S1</ListID></OverrideUOMSetRef>', $responses[3]);
$fresh = Refresh::evaluate(new Mock($responses), $unitDraft);
requireSafe(!isset($fresh['previous']) && $fresh['allocated'][0]['unit'] === 'EA', 'Matching unit set blocked.');
$responses[1] = str_replace('>S1<','>S2<',$responses[1]);
try {
    Refresh::evaluate(new Mock($responses), $unitDraft);
    throw new RuntimeException('Changed unit set admitted.');
} catch (DomainException $e) {
    requireSafe($e->getMessage() === 'Unsupported order configuration.', 'Unexpected refresh failure.');
}
echo "Fresh item reference resolves repeated set and blocks changed set\n";
