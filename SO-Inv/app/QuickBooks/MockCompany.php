<?php

declare(strict_types=1);

namespace QuickBooks;

use Helpers\Decimal;
use SimpleXMLElement;

// Fictional, single-line Sales Orders. The first has already been partially fulfilled.
final class MockCompany implements Transport
{
    private const LISTS = [
        'Customer' => ['C1' => 'Demo Market', 'C2' => 'Sample Cafe'],
        'Item' => ['I1' => 'Rice', 'I2' => 'Cooking oil'],
        'InventorySite' => ['NORTH' => 'North depot', 'SOUTH' => 'South depot'],
        'SalesTaxCode' => ['EXEMPT' => 'Mock exempt']
    ];
    // Customer, PO string, item, quantity, previously invoiced, rate, site, day.
    private const ORDERS = [
        'SO-A' => ['C1', '001', 'I1', '10', '2.5', '45', 'NORTH', '02'],
        'SO-B' => ['C1', '001', 'I1', '24', '0', '48', 'SOUTH', '03'],
        'SO-C' => ['C1', '001', 'I2', '15', '0', '90', 'NORTH', '04'],
        'SO-D' => ['C1', '1', 'I1', '12', '0', '50', 'SOUTH', '01'],
        'SO-E' => ['C2', '001', 'I1', '20', '0', '55', 'NORTH', '01']
    ];

    public function __construct(private array $used, private array $invoices, private ?array $job = null) {}

    public function exchange(string $xml): string
    {
        requireSafe(PHP_SAPI === 'cli' && \Config\Integration::mock(), 'Mock transport disabled.');
        $set = Xml::parse($xml)->QBXMLMsgsRq;
        requireSafe(count($set) === 1 && count($set->children()) === 1, 'Expected one mock request.');
        $rq = $set->children()[0];
        $tag = $rq->getName();
        if ($tag === 'InvoiceAddRq') {
            requireSafe($this->job && (string)$set['newMessageSetID'] === $this->job['message_id']
                && (string)$rq['requestID'] === '1', 'Simulation request mismatch.');
            return $this->invoice($rq->InvoiceAdd);
        }
        requireSafe(str_ends_with($tag, 'QueryRq'), 'Unsupported mock operation.');
        $type = substr($tag, 0, -7);
        $body = '';
        if (isset(self::LISTS[$type])) {
            $record = $type === 'Item' ? 'ItemInventory' : $type;
            foreach (self::LISTS[$type] as $id => $name) {
                if (isset($rq->ListID) && (string)$rq->ListID !== $id) continue;
                $body .= "<{$record}Ret><ListID>$id</ListID><Name>$name</Name><IsActive>true</IsActive>"
                    . "<Desc>Sample $name</Desc></{$record}Ret>";
            }
        } elseif ($type === 'SalesOrder') {
            $body = $this->orders((string)$rq->EntityFilter->ListID);
        } elseif ($type === 'Invoice') {
            $body = implode('', $this->invoices);
        } else {
            requireSafe($type === 'TxnDeleted', 'Unsupported mock query.');
        }
        return '<QBXML><QBXMLMsgsRs><' . $type . 'QueryRs requestID="1" statusCode="0" iteratorRemainingCount="0">'
            . $body . '</' . $type . 'QueryRs></QBXMLMsgsRs></QBXML>';
    }

    private function orders(string $customer): string
    {
        $out = '';
        foreach (self::ORDERS as $id => [$c, $po, $item, $qty, $base, $rate, $site, $day]) {
            if ($customer !== '' && $c !== $customer) continue;
            $date = '2026-01-' . $day;
            $filled = bcadd($base, $this->used[$id] ?? '0', 10);
            requireSafe(bccomp($filled, $qty, 10) <= 0, 'Invalid simulation balance.');
            $closed = bccomp($filled, $qty, 10) === 0 ? 'true' : 'false';
            $amount = bcmul($qty, $rate, 10);
            $out .= "<SalesOrderRet><TxnID>$id</TxnID><RefNumber>DEMO-$id</RefNumber><EditSequence>$filled</EditSequence>"
                . "<TxnDate>$date</TxnDate><TimeCreated>{$date}T08:00:00Z</TimeCreated><TimeModified>{$date}T09:00:00Z</TimeModified>"
                . "<CustomerRef><ListID>$c</ListID></CustomerRef><PONumber>$po</PONumber><CurrencyRef><ListID>PHP</ListID></CurrencyRef>"
                . "<TotalAmount>$amount</TotalAmount><IsManuallyClosed>false</IsManuallyClosed><IsFullyInvoiced>$closed</IsFullyInvoiced>"
                . "<SalesOrderLineRet><TxnLineID>L1</TxnLineID><ItemRef><ListID>$item</ListID></ItemRef><Quantity>$qty</Quantity>"
                . "<UnitOfMeasure>case</UnitOfMeasure><Rate>$rate</Rate><Amount>$amount</Amount><Invoiced>$filled</Invoiced>"
                . "<InventorySiteRef><ListID>$site</ListID></InventorySiteRef><SalesTaxCodeRef><ListID>EXEMPT</ListID></SalesTaxCodeRef>"
                . "<IsManuallyClosed>false</IsManuallyClosed></SalesOrderLineRet></SalesOrderRet>";
        }
        return $out;
    }

    private function invoice(SimpleXMLElement $request): string
    {
        $msg = $this->job['message_id'];
        $start = '<QBXML><QBXMLMsgsRs messageSetStatusCode="0"><InvoiceAddRs requestID="1" ';
        $end = '</InvoiceAddRs></QBXMLMsgsRs></QBXML>';
        if ($this->job['result'] === 'reject') return $start . 'statusCode="3000" statusSeverity="Error">' . $end;
        $time = str_replace(' ', 'T', $this->job['created']) . 'Z';
        $invoice = new SimpleXMLElement('<InvoiceRet/>');
        foreach (
            [
                'TxnID' => 'SIM-' . $msg,
                'RefNumber' => 'SIM-' . $msg,
                'TimeCreated' => $time,
                'TimeModified' => $time,
                'EditSequence' => '1',
                'TxnDate' => (string)$request->TxnDate,
                'PONumber' => (string)$request->PONumber
            ] as $key => $value
        ) {
            $invoice->addChild($key, $value);
        }
        $invoice->addChild('CustomerRef')->addChild('ListID', (string)$request->CustomerRef->ListID);
        $invoice->addChild('CurrencyRef')->addChild('ListID', 'PHP');
        $total = '0';
        $links = $consumed = [];
        $n = 0;
        foreach ($request->InvoiceLineAdd as $source) {
            $id = (string)$source->LinkToTxn->TxnID;
            requireSafe(isset(self::ORDERS[$id]) && (string)$source->LinkToTxn->TxnLineID === 'L1', 'Unknown simulation source.');
            [$customer, $po, $item, $qty, $base, $rate, $site] = self::ORDERS[$id];
            $take = Decimal::check((string)$source->Quantity);
            $consumed[$id] = bcadd($consumed[$id] ?? ($this->used[$id] ?? '0'), $take, 10);
            requireSafe($customer === (string)$request->CustomerRef->ListID && $po === (string)$request->PONumber
                && bccomp($take, '0', 10) > 0 && bccomp(bcadd($base, $consumed[$id], 10), $qty, 10) <= 0, 'Invalid mock source balance.');
            $amount = bcmul($take, $rate, 10);
            $total = bcadd($total, $amount, 10);
            $line = $invoice->addChild('InvoiceLineRet');
            $line->addChild('TxnLineID', 'SIM-L' . ++$n);
            $line->addChild('ItemRef')->addChild('ListID', $item);
            $line->addChild('InventorySiteRef')->addChild('ListID', $site);
            $line->addChild('SalesTaxCodeRef')->addChild('ListID', 'EXEMPT');
            foreach (['Quantity' => $take, 'UnitOfMeasure' => 'case', 'Rate' => $rate, 'Amount' => $amount] as $k => $v) $line->addChild($k, $v);
            $links[$id] = true;
        }
        requireSafe($n > 0, 'No simulated invoice lines.');
        foreach (array_keys($links) as $id) {
            $link = $invoice->addChild('LinkedTxn');
            $link->addChild('TxnID', $id);
            $link->addChild('TxnType', 'SalesOrder');
        }
        $invoice->addChild('Subtotal', $total);
        $invoice->addChild('SalesTaxTotal', '0');
        return $start . 'statusCode="0" statusSeverity="Info">' . dom_import_simplexml($invoice)->ownerDocument->saveXML(dom_import_simplexml($invoice)) . $end;
    }
}
