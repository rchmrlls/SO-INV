<?php

declare(strict_types=1);

namespace QuickBooks;

use Helpers\Decimal;

final class LinkedInvoice
{
    public static function build(array $draft, array $review, string $id): string
    {
        requireSafe(PHP_SAPI === 'cli' && preg_match('/^[a-f0-9]{24}$/D', $id) && $draft['state'] === 'Processing'
            && $review['allocated'] && !$review['shortages'] && !isset($review['previous'])
            && $review['invoice_date'] === $draft['txn_date'] && mb_strlen($draft['po']) <= 25, 'Review required.');
        $set = Xml::envelope();
        $set->setAttribute('newMessageSetID', $id);
        $rq = Xml::add($set, 'InvoiceAddRq');
        $rq->setAttribute('requestID', '1');
        $invoice = Xml::add($rq, 'InvoiceAdd');
        Xml::add(Xml::add($invoice, 'CustomerRef'), 'ListID', $draft['customer']);
        Xml::add($invoice, 'TxnDate', $draft['txn_date']);
        Xml::add($invoice, 'PONumber', $draft['po']);
        $totals = $sources = [];
        foreach ($review['allocated'] as $a) {
            $index = $a['pos'] - 1;
            $request = $draft['lines'][$index] ?? null;
            requireSafe(
                $request && $a['customer'] === $draft['customer'] && $a['po'] === $draft['po']
                    && $a['item'] === $request['item'] && $a['unit'] === $request['unit']
                    && $a['txn'] !== '' && $a['line_id'] !== '' && bccomp(Decimal::check($a['qty']), '0', 10) > 0,
                'Source mismatch.'
            );
            $key = json_encode([$a['txn'], $a['line_id']], JSON_THROW_ON_ERROR);
            $sources[$key] = bcadd($sources[$key] ?? '0', $a['qty'], 10);
            requireSafe(bccomp($sources[$key], $a['available'], 10) <= 0, 'Overallocated source.');
            $totals[$index] = bcadd($totals[$index] ?? '0', $a['qty'], 10);
            $line = Xml::add($invoice, 'InvoiceLineAdd');
            Xml::add($line, 'Quantity', $a['qty']);
            $link = Xml::add($line, 'LinkToTxn');
            Xml::add($link, 'TxnID', $a['txn']);
            Xml::add($link, 'TxnLineID', $a['line_id']);
        }
        foreach ($draft['lines'] as $index => $request) {
            requireSafe(bccomp($totals[$index] ?? '0', $request['qty'], 10) === 0, 'Incomplete allocation.');
        }
        return $set->ownerDocument->saveXML();
    }

    public static function outcome(string $xml): array
    {
        $set = Xml::parse($xml)->QBXMLMsgsRs;
        $rs = $set->InvoiceAddRs;
        requireSafe(
            count($set) === 1 && (string)$set['messageSetStatusCode'] === '0'
                && count($set->children()) === 1 && count($rs) === 1 && (string)$rs['requestID'] === '1',
            'Uncertain outcome. Reconcile before proceeding.'
        );
        if ((string)$rs['statusSeverity'] === 'Error' && (string)$rs['statusCode'] === '3000' && !count($rs->children())) {
            return ['state' => 'rejected'];
        }
        $ret = $rs->InvoiceRet;
        requireSafe(
            (string)$rs['statusCode'] === '0' && in_array((string)$rs['statusSeverity'], ['', 'Info'], true)
                && count($ret) === 1 && count($ret->TxnID) === 1 && count($ret->RefNumber) === 1
                && trim((string)$ret->TxnID) !== '' && trim((string)$ret->RefNumber) !== '',
            'Invoice confirmation incomplete. Do not resubmit.'
        );
        return ['state' => 'confirmed', 'txn' => (string)$ret->TxnID, 'ref' => (string)$ret->RefNumber];
    }
}
