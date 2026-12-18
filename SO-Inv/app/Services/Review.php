<?php

declare(strict_types=1);

namespace Services;

use Config\Database;

final class Review
{
    public function __construct(private Database $db) {}

    public function preview(array $p, bool $insideTransaction = false): array
    {
        $customerOnly = \Config\Integration::workflow();
        $filter = $customerOnly ? null : ($p['po'] ?? null);
        requireSafe(is_array($p['lines'] ?? null) && array_is_list($p['lines']) && $p['lines']
            && is_string($p['customer'] ?? null) && ($customerOnly || is_string($filter))
            && is_string($p['txn_date'] ?? null), 'Select customer, date and products.');
        $calculate = function () use ($p, $filter, $customerOnly) {
            $sources = $this->db->all(
                'SELECT l.*,s.ref,s.customer,s.po,s.txn_date,s.created,s.edit_seq,s.currency,
                    s.deleted,s.closed order_closed,s.compatible,w.name warehouse,tc.name tax_name
                 FROM sales_orders s JOIN sales_order_lines l ON s.company=l.company AND s.txn=l.txn
                 JOIN customers c ON c.company=s.company AND c.list_id=s.customer AND c.active=1
                 JOIN items i ON i.company=l.company AND i.list_id=l.item AND i.active=1
                 LEFT JOIN inventory_sites w ON w.company=l.company AND w.list_id=l.site
                 LEFT JOIN tax_codes tc ON tc.company=l.company AND tc.list_id=l.tax_code
                 WHERE s.company=? AND s.customer=? AND (? IS NULL OR s.po=?) AND s.deleted=0 AND s.closed=0 AND l.closed=0',
                [$this->db->company, $p['customer'], $filter, $filter]
            );
            $names = $units = [];
            foreach ($sources as $s) {
                $units[$s['item']][$s['unit']] = true;
                $names[$s['txn']][$s['line_id']] = [$s['warehouse'], $s['tax_name']];
            }
            foreach ($p['lines'] as $line) {
                requireSafe(is_string($line['item'] ?? null) && is_string($line['unit'] ?? null)
                    && is_string($line['qty'] ?? null) && isset($units[$line['item']][$line['unit']]),
                    'Select an active product and its exact order unit for this customer.');
            }
            $result = Fifo::calculate($p, $sources, $customerOnly);
            foreach ($result['allocated'] as &$a) {
                [$a['warehouse'], $a['tax_name']] = $names[$a['txn']][$a['line_id']];
            }
            return $result;
        };
        return $insideTransaction ? $calculate() : $this->db->atomic($calculate);
    }

    public function apply(array $p): array
    {
        return $this->db->atomic(function () use ($p) {
            $drafts = new Drafts($this->db);
            $draft = $drafts->open($p, true);
            if ($p['action'] === 'approve') {
                Drafts::transition($draft['state'], 'Ready');
                requireSafe($draft['review']['allocated'] && !$draft['review']['shortages'], 'Resolve shortages first.');
                $this->db->run(
                    "UPDATE invoice_drafts SET state='Ready',version=version+1 WHERE company=? AND draft=?",
                    [$this->db->company, $draft['draft']]
                );
            } else {
                Drafts::transition($draft['state'], 'Allocated');
                $sources = $this->db->all(
                    'SELECT l.*,s.ref,s.customer,s.po,s.txn_date,s.created,s.edit_seq,s.currency,
                    s.deleted,s.closed order_closed,s.compatible FROM sales_orders s JOIN sales_order_lines l
                    ON s.company=l.company AND s.txn=l.txn WHERE s.company=? AND s.customer=? AND s.po=?',
                    [$this->db->company, $draft['customer'], $draft['po']]
                );
                $this->store($draft, Fifo::calculate($draft, $sources));
            }
            $drafts->record($p['draft'], $p['action'] === 'approve' ? 'Approved' : 'Allocated');
            return $drafts->open($p);
        });
    }

    public function store(array $draft, array $review): void
    {
        Drafts::transition($draft['state'], 'Allocated');
        $key = [$this->db->company, $draft['draft']];
        $this->db->run('DELETE FROM invoice_allocations WHERE company=? AND draft=?', $key);
        foreach ($review['allocated'] as $a) {
            $this->db->run('INSERT INTO invoice_allocations(company,draft,pos,so,line_id,qty,rate,snapshot)
                VALUES(?,?,?,?,?,?,?,?)', [...$key, $a['pos'], $a['txn'], $a['line_id'], $a['qty'], $a['rate'], json_encode($a, JSON_THROW_ON_ERROR)]);
        }
        $this->db->run(
            "UPDATE invoice_drafts SET state='Allocated',version=version+1,review=? WHERE company=? AND draft=?",
            [json_encode($review, JSON_THROW_ON_ERROR), ...$key]
        );
    }
}
