<?php

declare(strict_types=1);

namespace Services;

use Config\Database;
use Helpers\Decimal;
use QuickBooks\{LinkedInvoice,Records,Transport,Xml};

final class InvoicePlan
{
    public static function make(Database $db, Transport $qb, array $key, string $id): array
    {
        $d = (new Drafts($db))->open($key);
        requireSafe($d['state']==='Allocated' && $d['version']===$key['version'] && !$d['review']['shortages'],
            'Save the current allocation before review.');
        $customerOnly = ($d['review']['customer_scope'] ?? false) === true;
        requireSafe(!\Config\Integration::workflow() || $customerOnly,
            'This draft used a selected PO. Preview and save again to review customer-wide FIFO.');
        $scope = new OrderScope($db,$d['customer'],$customerOnly ? null : $d['po']);
        $local = $scope->local();
        $scope->fetch($qb);
        $fresh = Fifo::calculate($d,$scope->sources,$customerOnly);
        if ($customerOnly) $fresh['customer_scope'] = true;
        $saved = $d['review'];
        foreach ($saved['allocated'] as &$a) unset($a['warehouse'],$a['tax_name']);
        unset($a);
        requireSafe(!$fresh['shortages'] && Refresh::canonical($fresh)===Refresh::canonical($saved),
            'Source changed. Get Sales Orders again, allocate and save before review.');
        $taxes = $sites = $rows = $used = $sets = [];
        $header = null;
        $taxable = '0';
        foreach ($fresh['allocated'] as $a) {
            $so = $scope->orders[$a['txn']];
            $line = $so->SalesOrderLineRet[$a['source_pos']-1];
            $item = $scope->items[$a['item']];
            $set = $scope->sets[$a['item']];
            requireSafe($set && $a['unit']!=='' && $a['site'] && $a['tax_code']
                && (string)$line->TxnLineID===$a['line_id']
                && (!isset($line->OverrideUOMSetRef) || (string)$line->OverrideUOMSetRef->ListID===$set)
                && bccomp($a['estimate'],bcadd($a['estimate'],'0',2),22)===0,
                'Check the item unit set, warehouse, tax code or fractional cent amount.');
            $sets[$a['item']] = $set;
            $used[$a['txn']] = $a['ref'];
            $sites[$a['site']] ??= Refresh::activeMaster($qb,'InventorySite',$a['site']);
            $taxes[$a['tax_code']] ??= Refresh::activeMaster($qb,'SalesTaxCode',$a['tax_code']);
            $tax = $taxes[$a['tax_code']];
            $flag = (string)$tax->IsTaxable;
            requireSafe(in_array($flag,['true','1','false','0'],true),'Tax treatment unavailable.');
            $rate = Decimal::check((string)$so->SalesTaxPercentage);
            $terms = [(string)$so->ItemSalesTaxRef->ListID,$rate,(string)$so->CurrencyRef->FullName];
            $header ??= $terms;
            requireSafe($terms===$header && $terms[0]!=='' && $terms[2]!=='' && bccomp($rate,'0',10)>=0,
                'Mixed or unverified order tax or currency. Review separately.');
            if (in_array($flag,['true','1'],true)) $taxable=bcadd($taxable,$a['estimate'],22);
            requireSafe(trim((string)$sites[$a['site']]->Name)!=='' && trim((string)$tax->Name)!=='',
                'Warehouse or tax code could not be identified.');
            $rows[] = ['product'=>(string)($item->FullName ?? $item->Name),'order'=>$a['ref'],'source_po'=>$a['po'],
                'requested'=>Decimal::display($d['lines'][$a['pos']-1]['qty']),'allocated'=>$a['qty'],'unit'=>$a['unit'],'rate'=>$a['rate'],
                'warehouse'=>(string)$sites[$a['site']]->Name,'tax_code'=>(string)$tax->Name,
                'taxable'=>$flag,'amount'=>$a['estimate'],'description'=>(string)$line->Desc];
        }
        $totals = self::totals($fresh['estimate'],$taxable,$header[1]);
        $customer = $db->one('SELECT name FROM customers WHERE company=? AND list_id=?',[$db->company,$d['customer']])['name'];
        $summary = ['customer'=>$customer,'po'=>$d['po'],'invoice_date'=>$d['txn_date'],'currency'=>$header[2],
            'tax_percent'=>$header[1]] + $totals;
        $d['state']='Processing';
        $xml = LinkedInvoice::build($d,$fresh,$id);
        $doc = new \DOMDocument();
        requireSafe($doc->loadXML($xml,LIBXML_NONET) &&
            $doc->schemaValidate('C:/Program Files/Intuit/IDN/Common/tools/validator/qbxmlops130.xsd'),'Invoice schema check failed.');
        return ['id'=>$id,'key'=>$key,'draftInput'=>$d,'proposal'=>[$fresh,$xml,hash('sha256',$xml)],
            'after'=>['company'=>$db->company],'local'=>$local,'used'=>$used,'sets'=>$sets,
            'summary'=>$summary,'rows'=>$rows,'terms'=>$header];
    }

    public static function totals(string $subtotal,string $taxable,string $percent): array
    {
        $tax = bcadd(bcdiv(bcmul($taxable,$percent,32),'100',32),'0.005',2);
        return ['subtotal'=>bcadd($subtotal,'0',2),'tax'=>$tax,'total'=>bcadd($subtotal,$tax,2)];
    }

    public static function verify(Transport $qb, array $plan, array $result): array
    {
        $d = $plan['draftInput'];
        $review = $plan['proposal'][0];
        $invoice = Xml::transactionQuery($qb,'Invoice',$result['txn']);
        [$inv,$lines,$links,$why] = Records::transaction($invoice,'Invoice');
        $issues = $orders = $fulfilled = $balances = $items = [];
        if ($inv['ref']!==$result['ref'] || $inv['customer']!==$d['customer'] || $inv['po']!==$d['po']
            || $inv['txn_date']!==$d['txn_date'] || $inv['currency']!==$review['currency']
            || array_diff_key($why,['OverrideUOMSetRef'=>true])) $issues[]='Invoice identity or detail';
        foreach ($plan['sets'] as $id=>$set) {
            $items[$id]=Refresh::activeMaster($qb,'Item',$id);
            requireSafe(Records::itemUnitSet($items[$id])===$set,'Item set changed after creation.');
        }
        foreach ($lines as $i=>$line) {
            $u=$invoice->InvoiceLineRet[$i]->OverrideUOMSetRef;
            if (count($u)>1 || (count($u) && (string)$u->ListID!==($plan['sets'][$line['item']]??null))
                || $line['description']!==($plan['rows'][$i]['description']??null)) $issues[]='Invoice unit or description';
        }
        $total=$plan['summary']['total'];
        if ($inv['subtotal']===null || $inv['tax']===null || (string)$invoice->BalanceRemaining===''
            || bccomp($inv['subtotal'],$review['estimate'],22)!==0
            || bccomp($inv['tax'],$plan['summary']['tax'],10)!==0
            || bccomp((string)$invoice->BalanceRemaining,$total,10)!==0
            || (string)$invoice->ItemSalesTaxRef->ListID!==$plan['terms'][0]
            || (string)$invoice->SalesTaxPercentage==='' || bccomp((string)$invoice->SalesTaxPercentage,$plan['terms'][1],10)!==0)
            $issues[]='Invoice totals or tax terms';
        $sourcePos = array_column($review['allocated'],'po','txn');
        foreach ($plan['used'] as $txn=>$ref) {
            $orders[$txn]=Xml::transactionQuery($qb,'SalesOrder',$txn);
            [$h,$details]=Records::transaction($orders[$txn],'SalesOrder',$plan['sets']);
            if (!$h['compatible'] || $h['customer']!==$d['customer'] || $h['po']!==$sourcePos[$txn] || $h['ref']!==$ref)
                $issues[]='Order changed';
            foreach ($details as $l) {
                foreach ($review['allocated'] as $a) {
                    if ($a['txn']!==$txn || $a['line_id']!==$l['line_id']) continue;
                    foreach (['item','unit','site','tax_code'] as $field) if ($a[$field]!==$l[$field]) $issues[]='Source detail';
                    if ($l['rate']===null || bccomp($l['rate'],$a['rate'],12)!==0 ||
                        bccomp(Decimal::check($l['qty']),bcadd($a['available'],$a['invoiced'],10),10)!==0) $issues[]='Source rate or quantity';
                    $fulfilled[json_encode([$txn,$l['line_id']])] = Decimal::check($l['invoiced']);
                    $balances[]=['order'=>$ref,'line'=>$l['pos'],'unit'=>$l['unit'],
                        'remaining'=>Decimal::display(bcsub($l['qty'],$l['invoiced'],10))];
                    break;
                }
            }
        }
        $issues=array_merge($issues,Reconcile::compare($d['lines'],$review['allocated'],$lines,array_column($links,'so'),$fulfilled));
        $check=compact('inv','lines','links','total','balances','issues');
        return [$check,$invoice,$orders,$items];
    }
}
