<?php

declare(strict_types=1);

namespace QuickBooks;

use Helpers\Decimal;
use SimpleXMLElement;

final class Records
{
    private static function time(string $v): string
    {
        requireSafe(
            (bool)preg_match('/^\d{4}-\d\d-\d\dT\d\d:\d\d:\d\d(?:\.\d{1,6})?(Z|[+-]\d\d:\d\d)$/D', $v),
            'Missing QuickBooks timestamp or zone.'
        );
        $parsed = date_parse($v);
        requireSafe(
            !$parsed['warning_count'] && !$parsed['error_count'] &&
                preg_match('/(?:Z|[+-](?:(?:0\d|1[0-3]):[0-5]\d|14:00))$/D', $v),
            'Invalid QuickBooks timestamp.'
        );
        return (new \DateTimeImmutable($v))->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d H:i:s.u');
    }

    private static function flag(string $v): int
    {
        requireSafe(in_array($v, ['true', 'false', '0', '1'], true), 'Unknown closure flag.');
        return (int)in_array($v, ['true', '1'], true);
    }

    private static function decimal(string $v, int $scale = 10, int $whole = 28): ?string
    {
        return $v === '' ? null : Decimal::check($v, $scale, $whole);
    }

    private static function ref(SimpleXMLElement $ref): ?string
    {
        requireSafe(!count($ref) || (string)$ref->ListID !== '', 'Incomplete reference.');
        return count($ref) ? (string)$ref->ListID : null;
    }

    public static function itemUnitSet(SimpleXMLElement $item): ?string
    {
        $set = $item->UnitOfMeasureSetRef;
        if (
            count($item->ListID) !== 1 || count($item->IsActive) !== 1
            || !in_array((string)$item->IsActive, ['true', '1'], true)
            || count($set) !== 1 || count($set->ListID) !== 1
        ) return null;
        $id = (string)$set->ListID;
        return trim($id) !== '' && $id === trim($id) ? $id : null;
    }

    /** $itemSets must come from item reads within this company's current operation. */
    public static function transaction(SimpleXMLElement $x, string $type = 'SalesOrder', array $itemSets = []): array
    {
        $txn = (string)$x->TxnID;
        $customer = (string)$x->CustomerRef->ListID;
        requireSafe(
            $txn !== '' && $customer !== '' && (string)$x->EditSequence !== '' && (string)$x->TxnDate !== '',
            'Incomplete transaction identity.'
        );
        $day = \DateTimeImmutable::createFromFormat('!Y-m-d', (string)$x->TxnDate);
        requireSafe($day && $day->format('Y-m-d') === (string)$x->TxnDate, 'Invalid transaction date.');
        $head = [
            'txn' => $txn,
            'customer' => $customer,
            'ref' => (string)$x->RefNumber,
            'po' => (string)$x->PONumber,
            'txn_date' => (string)$x->TxnDate,
            'created' => self::time((string)$x->TimeCreated),
            'modified' => self::time((string)$x->TimeModified),
            'edit_seq' => (string)$x->EditSequence,
            'currency' => (string)$x->CurrencyRef->ListID,
            'tax' => self::decimal((string)$x->SalesTaxTotal),
            'subtotal' => self::decimal((string)$x->Subtotal),
            'deleted' => 0,
            'compatible' => 1
        ];
        if ($type === 'SalesOrder') {
            $head['amount'] = self::decimal((string)$x->TotalAmount);
            $head['closed'] = max(self::flag((string)$x->IsManuallyClosed), self::flag((string)$x->IsFullyInvoiced));
        }
        $lines = [];
        $links = [];
        // Diagnostic counts only. Never persist source values or add them to cache rows.
        $reasons = [];
        foreach ($x->children() as $node) {
            $tag = $node->getName();
            if (in_array($tag, [$type . 'LineGroupRet', 'DiscountLineRet', 'ShippingLineRet', 'SalesTaxLineRet'], true)) {
                $reasons[$tag] = ($reasons[$tag] ?? 0) + 1;
                continue;
            }
            if ($tag !== $type . 'LineRet') continue;
            $id = (string)$node->TxnLineID;
            requireSafe($id !== '' && !isset($lines[$id]), 'Missing or repeated line ID.');
            $line = [
                'txn' => $txn,
                'line_id' => $id,
                'pos' => count($lines) + 1,
                'item' => self::ref($node->ItemRef),
                'description' => (string)$node->Desc,
                'unit' => (string)$node->UnitOfMeasure,
                'site' => self::ref($node->InventorySiteRef),
                'tax_code' => self::ref($node->SalesTaxCodeRef),
                'qty' => self::decimal((string)$node->Quantity, 10, 20),
                'rate' => self::decimal((string)$node->Rate, 12, 20),
                'amount' => self::decimal((string)$node->Amount)
            ];
            if ($type === 'SalesOrder') {
                $line['invoiced'] = self::decimal((string)$node->Invoiced, 10, 20);
                $line['closed'] = self::flag((string)$node->IsManuallyClosed);
            }
            foreach ($node->xpath('SerialNumber|LotNumber|InventorySiteLocationRef|OverrideUOMSetRef|RatePercent') as $feature) {
                $reason = $feature->getName();
                // QuickBooks can repeat the item's own set. Never infer a conversion from the unit label.
                if (
                    $type === 'SalesOrder' && $reason === 'OverrideUOMSetRef'
                    && count($node->OverrideUOMSetRef) === 1 && count($feature->ListID) === 1
                    && count($node->ItemRef) === 1 && count($node->ItemRef->ListID) === 1
                    && count($node->UnitOfMeasure) === 1 && trim($line['unit']) !== ''
                    && trim((string)$feature->ListID) !== ''
                    && ($itemSets[$line['item']] ?? null) === (string)$feature->ListID
                ) {
                    continue;
                }
                $reasons[$reason] = ($reasons[$reason] ?? 0) + 1;
            }
            $lines[$id] = $line;
        }
        requireSafe($lines !== [] || $reasons, 'Missing transaction details. Previous cache retained.');
        $head['compatible'] = (int)!$reasons;
        if ($type === 'Invoice') {
            // InvoiceRet offers component amounts. Do not infer the official total from them.
            $head['amount'] = null;
            foreach ($x->LinkedTxn as $link) {
                if ((string)$link->TxnType !== 'SalesOrder') continue;
                $so = (string)$link->TxnID;
                requireSafe($so !== '' && !isset($links[$so]), 'Missing or duplicate link.');
                $links[$so] = [
                    'invoice' => $txn,
                    'so' => $so,
                    'link_type' => (string)$link->LinkType,
                    'amount' => self::decimal((string)$link->Amount)
                ];
            }
        }
        return [$head, array_values($lines), array_values($links), $reasons];
    }
}
