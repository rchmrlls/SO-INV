<?php

declare(strict_types=1);

namespace Models;

use Config\Database;
use SimpleXMLElement;

final class Cache
{
    private array $itemSets = [];
    public const MASTERS = ['Customer' => 'customers', 'Item' => 'items', 'SalesTaxCode' => 'tax_codes', 'InventorySite' => 'inventory_sites'];

    public function __construct(private Database $db) {}

    public function rememberItem(SimpleXMLElement $item): void
    {
        $this->itemSets[(string)$item->ListID] = \QuickBooks\Records::itemUnitSet($item);
    }

    public static function master(string $type, SimpleXMLElement $x): array
    {
        $id = (string)$x->ListID;
        $name = (string)($x->FullName ?? $x->Name);
        requireSafe(isset(self::MASTERS[$type]) && $id !== '' && $name !== ''
            && in_array((string)$x->IsActive, ['true', 'false', '1', '0'], true), 'Incomplete master record.');
        return [
            'list_id' => $id,
            'name' => $name,
            'description' => (string)($x->SalesDesc ?? $x->SalesOrPurchase->Desc ?? $x->Desc),
            'active' => (int)in_array((string)$x->IsActive, ['true', '1'], true)
        ];
    }

    public function save(string $type, SimpleXMLElement $x, string $generation, ?callable $validated = null): void
    {
        if ($type === 'TxnDeleted') {
            $table = match ((string)$x->TxnDelType) {
                'SalesOrder' => 'sales_orders',
                'Invoice' => 'invoices',
                default => throw new \DomainException('Unsupported deletion type.')
            };
            requireSafe((string)$x->TxnID !== '', 'Missing deletion ID.');
            if ($validated) $validated();
            $this->db->run("UPDATE $table SET deleted=1 WHERE company=? AND txn=?", [$this->db->company, (string)$x->TxnID]);
            return;
        }
        if (in_array($type, ['SalesOrder', 'Invoice'], true)) {
            $invoice = $type === 'Invoice';
            $details = $invoice ? 'invoice_lines' : 'sales_order_lines';
            [$head, $lines, $links] = \QuickBooks\Records::transaction($x, $type, $this->itemSets);
            if ($invoice && $this->db->mock) {
                requireSafe(str_starts_with($head['txn'], 'SIM-') && $head['ref'] === $head['txn']
                    && $head['tax'] !== null && bccomp($head['tax'], '0', 10) === 0, 'Unexpected mock invoice.');
                $head['amount'] = $head['subtotal'];
            }
            if ($validated) $validated($head, $lines, $links);
            $this->upsert($invoice ? 'invoices' : 'sales_orders', $head + ['seen' => $generation]);
            $key = [$this->db->company, $head['txn']];
            $this->db->run("DELETE FROM $details WHERE company=? AND txn=?", $key);
            foreach ($lines as $line) $this->upsert($details, $line);
            if ($invoice) {
                $this->db->run('DELETE FROM invoice_sales_order_links WHERE company=? AND invoice=?', $key);
                foreach ($links as $link) $this->upsert('invoice_sales_order_links', $link);
            }
            return;
        }
        $table = self::MASTERS[$type];
        $row = self::master($type, $x);
        if ($type === 'Item') {
            $this->rememberItem($x);
        }
        if ($validated) $validated();
        $this->upsert($table, $row + ['seen' => $generation]);
    }

    private function upsert(string $table, array $row): void
    {
        $fields = implode(',', array_keys($row));
        $marks = str_repeat(',?', count($row));
        $updates = implode(',', array_map(fn($key) => "$key=incoming.$key", array_keys($row)));
        $this->db->run("INSERT INTO $table(company,$fields) VALUES(?$marks) AS incoming
            ON DUPLICATE KEY UPDATE $updates", [$this->db->company, ...array_values($row)]);
    }
}
