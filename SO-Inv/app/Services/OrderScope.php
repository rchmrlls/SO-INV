<?php

declare(strict_types=1);

namespace Services;

use Config\Database;
use Models\Cache;
use QuickBooks\{Records, Transport};

final class OrderScope
{
    public array $orders = [], $items = [], $sets = [], $sources = [], $reasons = [], $mapped = [];

    public function __construct(private Database $db, private string $customer, private ?string $po = null)
    {
        requireSafe(!$db->mock && $customer !== '' && ($po === null || (trim($po) !== '' && mb_strlen($po) <= 100)),
            'Select an actual customer.');
    }

    public function local(bool $lock = false): array
    {
        $args = [$this->db->company,$this->customer];
        $suffix = $lock ? ' FOR UPDATE' : '';
        $where = ' WHERE s.company=? AND s.customer=? AND s.deleted=0';
        if ($this->po === null) {
            $where .= ' AND s.closed=0';
        } else {
            $where .= ' AND s.po=?';
            $args[] = $this->po;
        }
        return [
            $this->db->all("SELECT s.* FROM sales_orders s $where ORDER BY s.txn$suffix", $args),
            $this->db->all("SELECT l.* FROM sales_orders s JOIN sales_order_lines l ON l.company=s.company AND l.txn=s.txn
                $where ORDER BY s.txn,l.pos$suffix", $args)
        ];
    }

    public function fetch(Transport $qb): void
    {
        $c = $this->db->one('SELECT name FROM customers WHERE company=? AND list_id=? AND active=1',
            [$this->db->company,$this->customer]);
        requireSafe((bool)$c, 'Select an active customer.');
        InvoiceCheck::master($qb,'Customer',$this->customer,$c['name']);
        $open = $this->po === null ? array_column($this->local()[0],null,'txn') : [];
        foreach (Sync::pages($qb,'SalesOrder',null,$this->customer) as $page) {
            foreach ($page->children() as $so) {
                requireSafe($so->getName()==='SalesOrderRet' && (string)$so->CustomerRef->ListID===$this->customer,
                    'Unexpected QuickBooks customer response.');
                if ($this->po !== null && (string)$so->PONumber !== $this->po) continue;
                $txn = (string)$so->TxnID;
                if ($this->po === null && !isset($open[$txn]) &&
                    (in_array((string)$so->IsManuallyClosed,['true','1'],true) ||
                     in_array((string)$so->IsFullyInvoiced,['true','1'],true))) continue;
                requireSafe($txn!=='' && !isset($this->orders[$txn]),'Missing or duplicate Sales Order.');
                $this->orders[$txn] = $so;
            }
        }
        requireSafe($this->orders !== [], 'No matching QuickBooks orders for this customer.');
        foreach ($this->orders as $txn => $so) {
            foreach ($so->SalesOrderLineRet as $line) {
                $id = (string)$line->ItemRef->ListID;
                if ($id === '' || isset($this->items[$id])) continue;
                $this->items[$id] = Refresh::activeMaster($qb,'Item',$id);
                $this->sets[$id] = Records::itemUnitSet($this->items[$id]);
            }
            [$h,$lines,,$why] = Records::transaction($so,'SalesOrder',$this->sets);
            $this->mapped[$txn] = [$h,$lines];
            $this->reasons[$txn] = array_keys($why);
            foreach ($lines as $l) {
                $this->sources[] = $l + ['order_closed'=>$h['closed']] + $h;
            }
        }
    }

    public function publish(array $before, string $operation): array
    {
        $db = $this->db;
        foreach ($before[0] as $old) {
            requireSafe(isset($this->orders[$old['txn']]), 'An order is missing or moved. Previous cache retained. Review in QuickBooks.');
        }
        $summary = [];
        foreach ($this->mapped as $txn => [$h,$lines]) {
            $why = array_map(static fn(string $reason) => match ($reason) {
                'OverrideUOMSetRef' => 'The order unit set differs from the item or could not be verified',
                'SerialNumber','LotNumber','InventorySiteLocationRef' => 'Serial, lot or bin tracking requires QuickBooks',
                'RatePercent' => 'Percentage rate requires QuickBooks',
                default => 'Unsupported order feature: '.$reason
            }, $this->reasons[$txn]);
            foreach ($lines as $line) {
                if ($line['qty']===null || $line['invoiced']===null || $line['rate']===null) {
                    $why[] = 'Line '.$line['pos'].' lacks quantity, fulfillment or rate information';
                }
                if ($line['invoiced'] !== null && $line['qty'] !== null && bccomp($line['invoiced'],$line['qty'],10)>0) {
                    $why[] = 'Line '.$line['pos'].' exceeds ordered quantity and cannot be used';
                }
            }
            $summary[] = ['order'=>$h['ref'],'source_po'=>$h['po'],'status'=>$h['closed']?'Closed':($h['compatible']?'Compatible':'Restricted'),
                'reason'=>implode(', ',array_unique($why))];
        }
        $published = $db->atomic(function () use ($before,$db,$operation) {
            requireSafe($this->local(true)===$before, 'Local orders changed. Review the latest cache.');
            $cache = new Cache($db);
            foreach ($this->items as $item) {
                $m = Cache::master('Item',$item);
                $old = $db->one('SELECT list_id,name,description,active FROM items WHERE company=? AND list_id=? FOR UPDATE',
                    [$db->company,$m['list_id']]);
                if ($m !== $old) $cache->save('Item',$item,$operation);
                else $cache->rememberItem($item);
            }
            foreach ($this->orders as $txn => $so) {
                $prior = $db->one('SELECT customer,po,deleted FROM sales_orders WHERE company=? AND txn=? FOR UPDATE',
                    [$db->company,$txn]);
                requireSafe(!$prior || (!$prior['deleted'] && $prior['customer']===$this->customer && ($this->po===null || $prior['po']===$this->po)),
                    'Order moved between scopes. Review in QuickBooks.');
                $cache->save('SalesOrder',$so,$operation);
            }
            $db->run("INSERT INTO activity_logs(company,workstation,operation,related,result)
                VALUES(?,?,'Get Sales Orders',?,'Published')",[$db->company,gethostname(),$operation]);
            return $this->local();
        });
        $reader = new Database();
        [$headers,$lines] = (new self($reader,$this->customer,$this->po))->local();
        $expected = array_filter($this->mapped, fn($entry) => $this->po!==null || !$entry[0]['closed']);
        foreach (array_diff_key($this->mapped,$expected) as $txn=>[$head]) {
            requireSafe((bool)$reader->one('SELECT 1 FROM sales_orders WHERE company=? AND customer=? AND txn=? AND closed=1 AND seen=? AND edit_seq=?',
                [$db->company,$this->customer,$txn,$operation,$head['edit_seq']]), 'Closure readback requires review.');
        }
        requireSafe([$headers,$lines]===$published && count($headers)===count($expected)
            && count($lines)===array_sum(array_map(static fn($entry)=>count($entry[1]),$expected)),
            'Refresh counts need review. Do not repeat.');
        foreach ($headers as $h) {
            requireSafe($h['seen']===$operation && $h['edit_seq']===$this->mapped[$h['txn']][0]['edit_seq']
                && $h['compatible']===$this->mapped[$h['txn']][0]['compatible'], 'Refresh readback requires review.');
        }
        return $summary;
    }
}
