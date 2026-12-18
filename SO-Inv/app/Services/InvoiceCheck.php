<?php

declare(strict_types=1);

namespace Services;

use Models\Cache;
use QuickBooks\{LinkedInvoice, Records, Transport, Xml};
use SimpleXMLElement;

final class InvoiceCheck
{
    public static function response(string $raw, string $id, bool $probe = false): array
    {
        $set = Xml::parse($raw)->QBXMLMsgsRs;
        foreach (['newMessageSetID', 'oldMessageSetID'] as $attr) {
            requireSafe(!isset($set[$attr]) || (string)$set[$attr] === $id, 'Unrelated message set.');
        }
        $rs = $set->InvoiceAddRs;
        $code = (string)$rs['statusCode'];
        if (
            !$probe && count($set) === 1 && count($set->children()) === 1 && count($rs) === 1
            && (string)$set['messageSetStatusCode'] === '0' && (string)$rs['requestID'] === '1'
            && (string)$rs['statusSeverity'] === 'Error' && !count($rs->children())
            && preg_match('/^[1-9][0-9]{0,5}$/D', $code)
        ) {
            return ['state' => 'rejected', 'code' => $code];
        }
        $outcome = LinkedInvoice::outcome($raw, $id);
        requireSafe($outcome['state'] === 'confirmed', 'Unconfirmed recovery result.');
        return $outcome;
    }

    public static function master(Transport $qb, string $type, string $id, string $name): SimpleXMLElement
    {
        $rs = Xml::query($qb, $type, null, null, $id);
        requireSafe(count($rs->children()) === 1, 'Missing master.');
        $node = $rs->children()[0];
        $tag = $node->getName();
        requireSafe($type === 'Item' ? (bool)preg_match('/^Item\w*Ret$/D', $tag) : $tag === $type . 'Ret', 'Wrong master.');
        $m = Cache::master($type, $node);
        requireSafe($m['active'] && $m['list_id'] === $id && $m['name'] === $name, 'Master changed.');
        return $node;
    }

    public static function before(Transport $qb, array $plan, array $source, array $names): string
    {
        [$h, $l, $set, $info] = $source;
        $draft = $plan['draftInput'];
        [$approved, $request, $hash] = $plan['proposal'];
        requireSafe(
            count($draft['lines']) === 1 && count($approved['allocated']) === 1 &&
                $draft['txn_date'] === (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Manila')))->format('Y-m-d'),
            'Approval date or scope changed.'
        );
        $fresh = Refresh::evaluate($qb, $draft + ['review' => $approved]);
        requireSafe(!isset($fresh['previous']) && !$fresh['shortages'], 'Review changed.');
        self::master($qb, 'Customer', $h['customer'], $names['customers']);
        $item = self::master($qb, 'Item', $l['item'], $names['items']);
        requireSafe($set !== null && Records::itemUnitSet($item) === $set, 'Unit set changed.');
        $so = Xml::transactionQuery($qb, 'SalesOrder', $h['txn']);
        [$head, $lines] = Records::transaction($so, 'SalesOrder', [$l['item'] => $set]);
        requireSafe($head === $h && $lines === [$l] && $head['compatible'] && !$head['closed'] && !$l['closed']
            && !$so->xpath('LinkedTxn[TxnType="Invoice"]'), 'Order revision, fulfillment or link changed.');
        $line = $so->SalesOrderLineRet;
        requireSafe((string)$line->OverrideUOMSetRef->ListID === $set &&
            (string)$line->OverrideUOMSetRef->FullName === $info['set'] &&
            (string)$line->InventorySiteRef->FullName === $info['site'] &&
            (string)$line->SalesTaxCodeRef->FullName === $info['tax'] &&
            (string)$line->TaxAmount === $info['taxAmount'] &&
            (string)$so->ItemSalesTaxRef->FullName === $info['headerTax'] &&
            (string)$so->SalesTaxPercentage === $info['taxPercent'] &&
            (string)$so->CurrencyRef->FullName === $info['currency'], 'Site, tax or unit changed.');
        $xml = LinkedInvoice::build($draft, $fresh, $plan['id']);
        requireSafe($xml === $request && hash_equals($hash, hash('sha256', $xml)), 'Request differs from approval.');
        $doc = new \DOMDocument();
        requireSafe($doc->loadXML($xml, LIBXML_NONET) &&
            $doc->schemaValidate('C:/Program Files/Intuit/IDN/Common/tools/validator/qbxmlops130.xsd'), 'Invoice schema failed.');
        return $xml;
    }

    public static function after(SimpleXMLElement $invoice, SimpleXMLElement $order, array $result, array $plan, array $source): array
    {
        [$h, $l, $set] = $source;
        $draft = $plan['draftInput'];
        $review = $plan['proposal'][0];
        [$inv, $lines, $links, $why] = Records::transaction($invoice, 'Invoice');
        [$so, $details] = Records::transaction($order, 'SalesOrder', [$l['item'] => $set]);
        $il = $invoice->InvoiceLineRet;
        $ol = $order->SalesOrderLineRet;
        $total = bcadd($inv['subtotal'] ?? '0', $inv['tax'] ?? '0', 10);
        $issues = [];
        if (
            $inv['txn'] !== $result['txn'] || $inv['ref'] !== $result['ref'] ||
            $inv['customer'] !== $h['customer'] || $inv['po'] !== $h['po'] ||
            $inv['txn_date'] !== $draft['txn_date'] || $inv['currency'] !== $h['currency']
        ) $issues[] = 'Invoice identity';
        if (
            count($lines) !== 1 || $lines[0]['description'] !== $l['description'] ||
            array_diff_key($why, ['OverrideUOMSetRef' => 1]) || count($il->OverrideUOMSetRef) > 1 ||
            (isset($il->OverrideUOMSetRef) && (string)$il->OverrideUOMSetRef->ListID !== $set)
        ) $issues[] = 'Invoice detail';
        if (
            $inv['subtotal'] === null || $inv['tax'] === null || bccomp($inv['subtotal'], $review['estimate'], 10) !== 0 ||
            bccomp($inv['tax'], '0', 10) !== 0 || (string)$invoice->BalanceRemaining === '' ||
            bccomp((string)$invoice->BalanceRemaining, $total, 10) !== 0
        ) $issues[] = 'Invoice total or balance';
        if (count($links) !== 1 || $links[0]['so'] !== $h['txn']) $issues[] = 'Order link';
        $fulfilled = [];
        foreach ($details as $detail) $fulfilled[json_encode([$so['txn'], $detail['line_id']])] = $detail['invoiced'];
        if (
            !$so['compatible'] || $so['closed'] || count($details) !== 1 || $details[0]['closed'] ||
            $so['txn'] !== $h['txn'] || $so['customer'] !== $h['customer'] || $so['po'] !== $h['po'] ||
            (string)$ol->OverrideUOMSetRef->ListID !== $set || $details[0]['line_id'] !== $l['line_id'] ||
            $details[0]['item'] !== $l['item'] || $details[0]['site'] !== $l['site'] ||
            $details[0]['unit'] !== $l['unit'] || $details[0]['tax_code'] !== $l['tax_code'] ||
            $details[0]['rate'] === null || bccomp($details[0]['rate'], $l['rate'], 12) !== 0 ||
            $details[0]['qty'] === null || bccomp($details[0]['qty'], $l['qty'], 10) !== 0
        ) $issues[] = 'Order changed';
        $issues = array_merge($issues, Reconcile::compare($draft['lines'], $review['allocated'], $lines, array_column($links, 'so'), $fulfilled));
        return compact('inv', 'lines', 'links', 'total', 'so', 'details', 'issues');
    }
}
