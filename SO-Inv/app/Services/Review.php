<?php

declare(strict_types=1);

namespace Services;

use Config\Database;

final class Review
{
    public function __construct(private Database $db) {}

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
