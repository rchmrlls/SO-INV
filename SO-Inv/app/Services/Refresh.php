<?php

declare(strict_types=1);

namespace Services;

use QuickBooks\{Transport, Xml, Records};
use Models\Cache;

final class Refresh
{
    public static function recheck(\Config\Database $db, Transport $qb, array $key): string
    {
        requireSafe(
            PHP_SAPI === 'cli' && (int)$db->one("SELECT IS_USED_LOCK('met_so_invoice_dev_worker')=CONNECTION_ID() held")['held'] === 1,
            'Worker lock required.'
        );
        $drafts = new Drafts($db);
        $draft = $drafts->open($key);
        requireSafe($draft['state'] === 'Ready' && $key['version'] === (int)$draft['version'], 'Review required.');
        $fresh = self::evaluate($qb, $draft);
        return $db->atomic(function () use ($drafts, $db, $key, $fresh) {
            $current = $drafts->open($key, true);
            requireSafe($current['state'] === 'Ready', 'Draft changed during refresh.');
            if (isset($fresh['previous']) || $fresh['shortages']) {
                (new Review($db))->store($current, $fresh);
                return 'New review required';
            }
            return 'Unchanged at query time';
        });
    }

    public static function evaluate(Transport $qb, array $draft): array
    {
        $prior = $draft['review'];
        requireSafe(in_array($draft['state'], ['Ready', 'Processing'], true) && $prior['allocated'] && !$prior['shortages'], 'Review required.');
        $refs = [['Customer', $draft['customer']]];
        foreach ($draft['lines'] as $line) $refs[] = ['Item', $line['item']];
        foreach ($prior['allocated'] as $line) {
            if ($line['site'] !== null) $refs[] = ['InventorySite', $line['site']];
            if ($line['tax_code'] !== null) $refs[] = ['SalesTaxCode', $line['tax_code']];
        }
        $checked = $itemSets = [];
        foreach ($refs as [$type, $id]) {
            $key = json_encode([$type, $id], JSON_THROW_ON_ERROR);
            if (isset($checked[$key])) continue;
            $checked[$key] = true;
            $node = self::activeMaster($qb, $type, $id);
            if ($type === 'Item') $itemSets[$id] = Records::itemUnitSet($node);
        }
        $sources = [];
        $seen = [];
        foreach (Sync::pages($qb, 'SalesOrder', null, $draft['customer']) as $page) {
            foreach ($page->children() as $order) {
                requireSafe($order->getName() === 'SalesOrderRet', 'Unexpected refresh response.');
                if ((string)$order->PONumber !== $draft['po'] || (string)$order->CustomerRef->ListID !== $draft['customer']) continue;
                [$head, $lines,, $reasons] = Records::transaction($order, 'SalesOrder', $itemSets);
                if (!$head['closed'] && isset($reasons['OverrideUOMSetRef'])) {
                    // A different item on this same order can also carry its default set.
                    foreach ($order->SalesOrderLineRet as $line) {
                        $item = (string)$line->ItemRef->ListID;
                        if (!isset($line->OverrideUOMSetRef) || $item === '' || array_key_exists($item, $itemSets)) continue;
                        $itemSets[$item] = Records::itemUnitSet(self::activeMaster($qb, 'Item', $item));
                    }
                    [$head, $lines] = Records::transaction($order, 'SalesOrder', $itemSets);
                }
                requireSafe(!isset($seen[$head['txn']]), 'Overlapping order pages.');
                $seen[$head['txn']] = true;
                requireSafe($head['closed'] || $head['compatible'], 'Unsupported order configuration.');
                foreach ($lines as $line) $sources[] = $line + ['order_closed' => $head['closed']] + $head;
            }
        }
        $fresh = Fifo::calculate($draft, $sources);
        unset($prior['previous']);
        if (self::canonical($fresh) !== self::canonical($prior)) $fresh['previous'] = $prior['allocated'];
        return $fresh;
    }

    public static function activeMaster(Transport $qb, string $type, string $id): \SimpleXMLElement
    {
        $rs = Xml::query($qb, $type, null, null, $id);
        requireSafe(count($rs->children()) === 1, 'Master reference missing.');
        $node = $rs->children()[0];
        $tag = $node->getName();
        requireSafe($type === 'Item' ? (bool)preg_match('/^Item\w*Ret$/D', $tag) : $tag === $type . 'Ret', 'Unexpected master response.');
        $master = Cache::master($type, $node);
        requireSafe($master['active'] && $master['list_id'] === $id, 'Master reference changed or inactive.');
        return $node;
    }

    public static function canonical(array $value): array
    {
        ksort($value);
        foreach ($value as $k => $v) if (is_array($v)) $value[$k] = self::canonical($v);
        return $value;
    }
}
