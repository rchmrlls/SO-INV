<?php

declare(strict_types=1);

use QuickBooks\{Mock, Records, Xml};

require __DIR__ . '/xml.php';
$fixture = file_get_contents(__DIR__ . '/../fixtures/order.xml');
foreach (['SalesOrder', 'Invoice'] as $type) {
    $body = str_replace('SalesOrder', $type, $fixture);
    if ($type === 'Invoice') {
        $body = preg_replace('~<(Invoiced|IsManuallyClosed|IsFullyInvoiced)>[^<]*</\1>~', '', $body);
    }
    $body = str_replace('</Quantity>', '</Quantity><UnitOfMeasure>EA</UnitOfMeasure>', $body);
    $rq = Xml::transactionRequest($type, 'SO1');
    validateRequest($rq);
    requireSafe(!str_contains($rq, 'iterator') && str_contains($rq, '<TxnID>SO1</TxnID>'), 'Unbounded query.');
    $reply = '<QBXML><QBXMLMsgsRs><'.$type.'QueryRs requestID="1" statusCode="0">'.$body.
        '</'.$type.'QueryRs></QBXMLMsgsRs></QBXML>';
    $mock = new Mock([$reply]);
    $ret = Xml::transactionQuery($mock, $type, 'SO1');
    [$head, $lines, , $why] = Records::transaction($ret, $type);
    requireSafe($head['compatible'] && !$why && $lines[0]['unit'] === 'EA', 'Plain unit blocked.');
    foreach (['OverrideUOMSetRef','RatePercent','InventorySiteLocationRef','LotNumber','SerialNumber'] as $tag) {
        $x = simplexml_load_string($body);
        $line = $x->{$type.'LineRet'};
        if ($tag === 'RatePercent') unset($line->Rate);
        $line->addChild($tag, '1');
        [$head, , , $why] = Records::transaction($x, $type);
        requireSafe(!$head['compatible'] && $why === [$tag => 1], 'Missing feature reason.');
    }
    $ret->{$type.'LineRet'}->addChild('OverrideUOMSetRef');
    $ret->addChild($type.'LineGroupRet');
    [$head, , , $why] = Records::transaction($ret, $type);
    requireSafe(!$head['compatible'] && $why === ['OverrideUOMSetRef'=>1, $type.'LineGroupRet'=>1], 'Lost overlapping reasons.');
    try {
        Xml::transactionQuery(new Mock([$reply]), $type, 'other');
        throw new RuntimeException('Wrong transaction accepted.');
    } catch (DomainException) {}
}
echo "Scoped requests, returned identities and compatibility reasons passed\n";
$master = simplexml_load_string('<ItemInventoryRet><ListID>I1</ListID><IsActive>true</IsActive>
    <UnitOfMeasureSetRef><ListID>SET1</ListID></UnitOfMeasureSetRef></ItemInventoryRet>');
$sets = ['I1' => Records::itemUnitSet($master)];
$unit = '<UnitOfMeasure>EA</UnitOfMeasure>';
$override = '<OverrideUOMSetRef><ListID>SET1</ListID></OverrideUOMSetRef>';
$withSet = str_replace('</Quantity>', '</Quantity>'.$unit.$override, $fixture);
[$h,$l,,$why] = Records::transaction(simplexml_load_string($withSet), 'SalesOrder', $sets);
requireSafe($h['compatible'] && !$why && $l[0]['unit'] === 'EA' && $l[0]['qty'] === '10'
    && $l[0]['rate'] === '2' && $l[0]['site'] === 'W1', 'Matching set changed source values.');
foreach ([
    [$withSet, []],
    [$withSet, ['I1'=>'SET2']],
    [$withSet, ['I2'=>'SET1']],
    [str_replace($unit,'',$withSet), $sets],
    [str_replace($override,$override.$override,$withSet), $sets],
    [str_replace('SET1','',$withSet), $sets],
    [str_replace('</SalesOrderLineRet>','<LotNumber>L</LotNumber></SalesOrderLineRet>',$withSet), $sets]
] as [$sample,$map]) {
    requireSafe(!Records::transaction(simplexml_load_string($sample), 'SalesOrder', $map)[0]['compatible'], 'Unsafe override accepted.');
}
$master->IsActive = 'false';
requireSafe(Records::itemUnitSet($master) === null, 'Inactive master admitted.');
echo "Verified item set match, missing proof, conflicts and tracking guards checked\n";

// Exercise the import handoff without a server, credentials or a writable adapter.
final class UnitSetStore
{
    public string $company = 'fixture';
    public function run(string $sql, array $args): void {}
}
requireSafe(!class_exists(Config\Database::class, false) &&
    class_alias(UnitSetStore::class, Config\Database::class), 'Isolated database stand-in required.');
$master->IsActive = 'true';
$master->Name = 'Sample';
$store = new UnitSetStore();
$cache = new Models\Cache($store);
$cache->save('Item', $master, 'fixture');
$flags = [];
foreach ([$cache, new Models\Cache($store)] as $context) {
    $context->save('SalesOrder', simplexml_load_string($withSet), 'fixture',
        static function (array $head) use (&$flags) { $flags[] = $head['compatible']; });
}
requireSafe($flags === [1,0], 'Item evidence missing or leaked between import operations.');
echo "Cache accepts same-operation evidence only\n";
