<?php

declare(strict_types=1);

namespace Models;

use Config\Database;

final class Register
{
    public function __construct(private Database $db) {}

    public function list(array $p): array
    {
        $key = $p['dataset'] ?? '';
        $join = ' JOIN customers c ON c.company=t.company AND c.list_id=t.customer';
        [$table, $fields] = match ($key) {
            'issues' => ['reconciliation_issues t', 't.issue,t.detected,t.severity,t.related,t.detail,t.resolved'],
            'activity' => ['activity_logs t', 't.id,t.created,t.workstation,t.operation,t.related,t.result,t.category,t.detail'],
            'drafts' => ['invoice_drafts t' . $join, 't.draft,t.created,t.txn_date,c.name customer,t.po,t.state,t.version,t.updated'],
            'sales-orders' => ['sales_orders t' . $join, "t.txn,t.ref,t.txn_date,c.name customer,t.po,t.amount,t.currency,t.deleted,t.closed,t.compatible,
                CASE WHEN t.deleted=1 THEN 'Deleted' WHEN t.closed=1 THEN 'Closed'
                    WHEN t.compatible=0 OR NOT EXISTS(SELECT 1 FROM sales_order_lines l WHERE l.company=t.company AND l.txn=t.txn)
                        OR EXISTS(SELECT 1 FROM sales_order_lines l WHERE l.company=t.company AND l.txn=t.txn
                            AND (l.invoiced IS NULL OR l.qty IS NULL)) THEN 'Check details'
                    WHEN EXISTS(SELECT 1 FROM sales_order_lines l WHERE l.company=t.company AND l.txn=t.txn
                        AND l.invoiced>0) THEN 'Partially fulfilled'
                    ELSE 'Open' END fulfillment"],
            'register' => ['invoices t' . $join, "t.txn,t.ref,t.txn_date,c.name customer,t.po,t.subtotal,t.tax,t.amount,t.currency,t.deleted,t.verification,
                IF(t.verification='Simulated','Mock Mode',IF(t.draft IS NULL,'QuickBooks','MET')) source,
                (SELECT GROUP_CONCAT(COALESCE(s.ref,l.so) ORDER BY l.so SEPARATOR ', ') FROM invoice_sales_order_links l
                LEFT JOIN sales_orders s ON s.company=l.company AND s.txn=l.so WHERE l.company=t.company AND l.invoice=t.txn) orders"],
            default => [
                in_array($key, Cache::MASTERS, true) ? "$key t" : throw new \DomainException('Unknown register.'),
                't.list_id,t.name,t.description,t.active'
            ]
        };
        $meta = $this->db->run("SELECT $fields FROM $table WHERE 0");
        $columns = [];
        for ($i = 0; $i < $meta->columnCount(); $i++) {
            $field = $meta->getColumnMeta($i)['name'];
            requireSafe((bool)preg_match('/^[a-z_]+$/D', $field), 'Invalid register column.');
            $columns[] = "`$field`";
        }
        $p['sort'] = "`" . ($p['sort'] ?? '') . "`";
        $query = " FROM (SELECT $fields FROM $table WHERE t.company=?) data_rows";
        $args = [$this->db->company];
        $search = trim((string)($p['search'] ?? ''));
        if ($search !== '') {
            $query .= " WHERE CONCAT_WS(' ', " . implode(',', $columns) . ") COLLATE utf8mb4_0900_ai_ci LIKE ? ESCAPE '!'";
            $args[] = '%' . strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        }
        $total = $this->db->one('SELECT COUNT(*) n' . $query, $args)['n'];
        $sort = in_array($p['sort'] ?? null, $columns, true) ? $p['sort'] : $columns[0];
        $order = ($p['order'] ?? '') === 'desc' ? 'DESC' : 'ASC';
        $limit = max(1, min(100, (int)($p['limit'] ?? 25)));
        $offset = max(0, (int)($p['offset'] ?? 0));
        $rows = $this->db->all("SELECT * $query ORDER BY $sort $order, $columns[0] LIMIT $limit OFFSET $offset", $args);
        return compact('total', 'rows');
    }

    public function details(array $p): array
    {
        $isOrder = $p['dataset'] === 'sales-orders';
        $table = $isOrder ? 'sales_order_lines' : 'invoice_lines';
        $extra = $isOrder ? ',l.invoiced,l.qty-l.invoiced remaining,l.closed' : '';
        $args = [$this->db->company, $p['id']];
        $lines = $this->db->all("SELECT l.txn,l.line_id,i.name product,l.description,l.qty,l.unit,l.rate,l.amount,
            w.name warehouse,l.tax_code $extra FROM $table l
            LEFT JOIN items i ON i.list_id=l.item AND i.company=l.company
            LEFT JOIN inventory_sites w ON w.list_id=l.site AND w.company=l.company
            WHERE l.company=? AND l.txn=? ORDER BY l.pos", $args);
        $links = $isOrder ? [] : $this->db->all('SELECT so,link_type,amount FROM invoice_sales_order_links
            WHERE company=? AND invoice=?', $args);
        return compact('lines', 'links');
    }
}
