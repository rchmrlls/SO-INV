<?php

declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';

use Services\Fifo;

[$header, $lines] = QuickBooks\Records::transaction(simplexml_load_file(__DIR__ . '/../fixtures/order.xml'));
$source = $lines[0] + ['order_closed' => $header['closed']] + $header;
$request = ['item' => 'I1', 'unit' => '', 'qty' => '6'];
$draft = ['customer' => 'C1', 'po' => '001', 'txn_date' => '2026-01-02', 'lines' => [$request, $request]];
$newer = ['txn' => 'SO2', 'rate' => '0.25', 'site' => 'W2'] + $source;
$result = Fifo::calculate($draft, [$newer, ['po' => '1'] + $source, ['customer' => 'C2'] + $source, $source]);
requireSafe(array_column($result['allocated'], 'qty') === ['6', '1.5', '4.5'] && $result['estimate'] === '16.125'
    && $result['allocated'][2]['site'] === 'W2' && !$result['shortages'], 'Repeated product or rate failed.');
$short = Fifo::calculate($draft, [$source, ['closed' => 1] + $newer, ['deleted' => 1] + $newer, ['unit' => 'box'] + $newer]);
requireSafe($short['shortages'][0]['missing'] === '4.5', 'Shortage mismatch.');
$draft['lines'] = [['qty' => '7.5000000001'] + $request];
requireSafe(Fifo::calculate($draft, [$source])['shortages'][0]['missing'] === '0.0000000001', 'Lost decimal.');
$sorted = Fifo::calculate($draft, [$source, ['txn' => 'Z', 'created' => '2026-01-01 00:00:00'] + $newer]);
requireSafe($sorted['allocated'][0]['txn'] === 'Z', 'Creation order mismatch.');
$two = ['line_id' => 'L2', 'pos' => 2] + $source;
requireSafe(Fifo::calculate($draft, [$two, $source])['allocated'][0]['line_id'] === 'L1', 'Line order mismatch.');
foreach (['001 ', ' 001', '01'] as $po) requireSafe(!Fifo::calculate($draft, [['po' => $po] + $source])['allocated'], 'Loose PO.');
echo "FIFO, scoped eligibility, tie breaks, shared availability, exact shortage and extensions passed\n";

try {
    Fifo::calculate($draft,[$source,$source]);
    throw new RuntimeException('Duplicate source accepted.');
} catch (DomainException) {}
foreach (['2026-02-30T09:00:00+08:00','2026-01-01T09:00:00+18:00'] as $time) {
    $xml=simplexml_load_file(__DIR__.'/../fixtures/order.xml');
    $xml->TimeCreated=$time;
    try {QuickBooks\Records::transaction($xml);throw new RuntimeException('Bad time accepted.');}
    catch (DomainException) {}
}
foreach ([['order_closed'=>1],['invoiced'=>'10'],['deleted'=>1],['unit'=>'different']] as $override) {
    requireSafe(!Fifo::calculate($draft,[$override+$source])['allocated'],'Ineligible source.');
}
echo "Duplicate source, timestamps, closed, full and incompatible lines checked\n";
$excess = ['invoiced'=>'11'] + $source;
$sibling = Fifo::calculate(['lines'=>[$request]] + $draft, [$excess,$two]);
requireSafe(!$sibling['shortages'] && $sibling['allocated'][0]['line_id']==='L2', 'Excess consumed or sibling lost.');
$picker = Services\Drafts::productChoices(array_map(
    static fn($s) => ['list_id'=>'I1','name'=>'Sample'] + $s,
    [$excess, $two, ['compatible'=>0]+$newer, ['qty'=>null]+$source, ['invoiced'=>'10']+$source]
));
requireSafe(array_column($picker[0]['sources'], 'available') === [null,'7.5',null,null,null], 'Unsafe availability preview.');
echo "Excess, open sibling, unknown and blocked balances checked\n";
