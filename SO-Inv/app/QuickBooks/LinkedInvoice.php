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
        $customerOnly = ($review['customer_scope'] ?? false) === true;
        if ($customerOnly) {
            requireSafe(($draft['review']['customer_scope'] ?? false) === true &&
                $draft['po'] === \Services\Fifo::invoicePo($review['allocated']), 'Invoice PO does not match allocation.');
        }
        if ($draft['po'] !== '') Xml::add($invoice, 'PONumber', $draft['po']);
        $totals = $sources = $limits = [];
        foreach ($review['allocated'] as $a) {
            $index = $a['pos'] - 1;
            $request = $draft['lines'][$index] ?? null;
            requireSafe(
                $request && $a['customer'] === $draft['customer'] && ($customerOnly || $a['po'] === $draft['po'])
                    && $a['item'] === $request['item'] && $a['unit'] === $request['unit']
                    && trim($a['txn']) !== '' && trim($a['line_id']) !== '' && trim($a['edit_seq']) !== ''
                    && bccomp(Decimal::check($a['rate'], 12), '0', 12) >= 0
                    && bccomp(Decimal::check($a['qty']), '0', 10) > 0,
                'Source mismatch.'
            );
            $key = json_encode([$a['txn'], $a['line_id']], JSON_THROW_ON_ERROR);
            $limits[$key] ??= Decimal::check($a['available']);
            requireSafe(bccomp($limits[$key], Decimal::check($a['available']), 10) === 0, 'Source availability changed.');
            $sources[$key] = bcadd($sources[$key] ?? '0', $a['qty'], 10);
            requireSafe(bccomp($sources[$key], $limits[$key], 10) <= 0, 'Overallocated source.');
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

    public static function outcome(string $xml, ?string $expectedId = null): array
    {
        $set = Xml::parse($xml)->QBXMLMsgsRs;
        $rs = $set->InvoiceAddRs;
        // A direct success can echo the new ID without a message-set status.
        $echoed = $expectedId !== null && preg_match('/^[a-f0-9]{24}$/D', $expectedId)
            && (string)$set['newMessageSetID'] === $expectedId;
        if ($expectedId !== null) {
            foreach (['newMessageSetID', 'oldMessageSetID'] as $field) {
                requireSafe(!isset($set[$field]) || (string)$set[$field] === $expectedId, 'Unrelated message set.');
            }
        }
        requireSafe(
            count($set) === 1 && ((string)$set['messageSetStatusCode'] === '0'
                || ($echoed && !isset($set['messageSetStatusCode']) && (string)$rs['statusCode'] === '0'))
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
