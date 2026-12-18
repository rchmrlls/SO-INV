<?php

declare(strict_types=1);

use Services\Reconcile;

require __DIR__ . '/refresh.php';

putenv('QB_IDENTITY_SHA256=' . hash('sha256', 'offline comparison ' . uid()));
$other = new Config\Database();
seedFixture($other);
$api = new Controllers\Api($other);
$d = readyDraft();
$scope = $other->company;
$xml = str_replace(
    ['SalesOrder', 'SO1', '<Quantity>10', '<Rate>2</Rate>', '<InventorySiteRef><ListID>W1</ListID></InventorySiteRef>', '</InvoiceRet>'],
    ['Invoice', 'SIM1', '<Quantity>3', '<Rate>3</Rate><Amount>9</Amount>', '', '<Subtotal>9</Subtotal><SalesTaxTotal>1</SalesTaxTotal></InvoiceRet>'],
    file_get_contents(__DIR__ . '/../fixtures/order.xml')
);
(new Models\Cache($other))->save('Invoice', simplexml_load_string($xml), uid());
$other->run("UPDATE invoices SET draft=? WHERE company=? AND txn='SIM1'", [$d['draft'], $scope]);
$scan = new Reconcile($other);
$n = $scan->scan()['findings'];
requireSafe($n === $scan->scan()['findings'], 'Unstable scan.');
$details = implode("\n", array_column($other->all('SELECT detail FROM reconciliation_issues WHERE company=?', [$scope]), 'detail'));
foreach (
    [
        'Incomplete synchronization',
        'Order link missing',
        'Warehouse unavailable',
        'Check qty',
        'Check rate',
        'Fulfillment not established',
        'Official invoice total unavailable',
        'Pre-tax estimate differs'
    ] as $issue
) requireSafe(str_contains($details, $issue), 'Expected ' . $issue);
requireSafe(!$other->one('SELECT so FROM invoice_sales_order_links WHERE company=?', [$scope]), 'Invented relationship.');
echo "Reconciliation detected $n distinct findings across two scans without creating links\n";
