<?php

declare(strict_types=1);

namespace Services;

use Config\Database;
use Helpers\Decimal;

final class Drafts
{
    public function __construct(private Database $db) {}

    public static function transition(string $from, string $to): void
    {
        $allowed = match ($from) {
            'Draft', 'Allocated', 'Ready', 'Failed' => ['Draft', 'Allocated', 'Cancelled'],
            'Processing' => ['Posted', 'Failed', 'Verification Required', 'Allocated'],
            'Verification Required' => ['Posted', 'Failed'],
            default => []
        };
        if ($from === 'Allocated') $allowed[] = 'Ready';
        if ($from === 'Ready') $allowed[] = 'Processing';
        requireSafe(in_array($to, $allowed, true), 'Draft state prevents this operation.');
    }

    public function open(array $p, bool $lock = false): array
    {
        $key = [$this->db->company, $p['draft']];
        $d = $this->db->one('SELECT * FROM invoice_drafts WHERE company=? AND draft=?' . ($lock ? ' FOR UPDATE' : ''), $key);
        requireSafe($d !== null, 'Draft unavailable.');
        if ($lock) requireSafe(is_int($p['version'] ?? null) && $p['version'] === (int)$d['version'], 'Draft changed. Reopen it.');
        $d['lines'] = $this->db->all('SELECT l.*,i.name,i.description FROM invoice_draft_lines l
            JOIN items i ON l.company=i.company AND l.item=i.list_id WHERE l.company=? AND draft=? ORDER BY pos', $key);
        $d['review'] = json_decode($d['review'] ?? 'null', true, 32, JSON_THROW_ON_ERROR);
        return $d;
    }

    public function choices(array $p): array
    {
        $db = $this->db;
        $c = $db->company;
        $filter = '%' . ($p['search'] ?? '') . '%';
        if (!isset($p['customer'])) {
            return $db->all('SELECT list_id,name FROM customers WHERE company=? AND active=1 AND name COLLATE utf8mb4_0900_ai_ci LIKE ? ORDER BY name LIMIT 100', [$c, $filter]);
        }
        if (!isset($p['po'])) {
            return $db->all("SELECT DISTINCT po FROM sales_orders WHERE company=? AND customer=? AND deleted=0 AND closed=0 AND po<>'' ORDER BY po", [$c, $p['customer']]);
        }
        return $db->all(
            'SELECT DISTINCT i.list_id,i.name,i.description,l.unit FROM sales_order_lines l
            JOIN sales_orders s ON l.company=s.company AND l.txn=s.txn
            JOIN items i ON l.company=i.company AND l.item=i.list_id
            WHERE s.company=? AND s.customer=? AND s.po=? AND s.deleted=0 AND s.closed=0 AND l.closed=0
            AND i.active=1 AND i.name COLLATE utf8mb4_0900_ai_ci LIKE ? ORDER BY i.name,l.unit LIMIT 100',
            [$c, $p['customer'], $p['po'], $filter]
        );
    }

    public function save(array $p): array
    {
        return $this->db->atomic(function () use ($p) {
            $db = $this->db;
            $existing = isset($p['draft']);
            $id = $existing ? $p['draft'] : uid();
            $key = [$db->company, $id];
            $state = $p['action'] === 'cancel' ? 'Cancelled' : 'Draft';
            if ($existing) self::transition($this->open($p, true)['state'], $state);
            if ($state === 'Cancelled') {
                requireSafe($existing, 'Select a saved draft.');
                $db->run("UPDATE invoice_drafts SET state='Cancelled',version=version+1 WHERE company=? AND draft=?", $key);
                $this->record($id, 'Cancelled');
                return ['draft' => $id];
            }
            $date = $p['txn_date'] ?? '';
            $po = $p['po'] ?? null;
            $customer = $p['customer'] ?? null;
            requireSafe(is_string($po) && trim($po) !== '' && is_string($customer) && $customer !== ''
                && ($dt = \DateTimeImmutable::createFromFormat('!Y-m-d', $date)) && $dt->format('Y-m-d') === $date
                && is_array($p['lines']) && array_is_list($p['lines']) && count($p['lines']) > 0, 'Check date, customer, PO and lines.');
            requireSafe((bool)$db->one(
                'SELECT s.txn FROM sales_orders s JOIN customers c ON c.company=s.company AND c.list_id=s.customer
                WHERE s.company=? AND s.customer=? AND s.po=? AND c.active=1 LIMIT 1',
                [$db->company, $customer, $po]
            ), 'Customer and PO do not match.');
            if ($existing) {
                $db->run("UPDATE invoice_drafts SET customer=?,po=?,txn_date=?,version=version+1,state='Draft',review=NULL
                    WHERE company=? AND draft=?", [$customer, $po, $date, ...$key]);
                foreach (['invoice_allocations', 'invoice_draft_lines'] as $table) {
                    $db->run("DELETE FROM $table WHERE company=? AND draft=?", $key);
                }
            } else {
                $db->run("INSERT INTO invoice_drafts(company,draft,customer,po,txn_date,state,version)
                    VALUES(?,?,?,?,?,'Draft',1)", [...$key, $customer, $po, $date]);
            }
            foreach ($p['lines'] as $index => $line) {
                $qty = Decimal::check($line['qty']);
                requireSafe(
                    bccomp($qty, '0', 10) > 0 && is_string($line['item']) && is_string($line['unit']),
                    'Each product needs a positive quantity.'
                );
                requireSafe((bool)$db->one(
                    'SELECT l.item FROM sales_order_lines l
                    JOIN sales_orders s ON l.company=s.company AND l.txn=s.txn
                    JOIN items i ON l.company=i.company AND l.item=i.list_id
                    WHERE s.company=? AND s.customer=? AND s.po=? AND l.item=? AND l.unit=? AND i.active=1 LIMIT 1',
                    [$db->company, $customer, $po, $line['item'], $line['unit']]
                ), 'Check product and unit for this customer PO.');
                $db->run(
                    'INSERT INTO invoice_draft_lines(company,draft,pos,item,qty,unit) VALUES(?,?,?,?,?,?)',
                    [...$key, $index + 1, $line['item'], $qty, $line['unit']]
                );
            }
            $this->record($id, $existing ? 'Edited' : 'Saved');
            return $this->open(['draft' => $id]);
        });
    }

    public function record(string $draft, string $result): void
    {
        $this->db->run("INSERT INTO activity_logs(company,workstation,operation,related,result)
            VALUES(?,?,'Draft',?,?)", [$this->db->company,gethostname(),$draft,$result]);
    }
}
