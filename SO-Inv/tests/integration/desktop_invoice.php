<?php

declare(strict_types=1);

use QuickBooks\Records;
use Services\{InvoicePlan,Fifo,LiveInvoice};

require __DIR__.'/live_invoice.php';
$terms='<CurrencyRef><ListID>PHP</ListID><FullName>Peso</FullName></CurrencyRef>'
    .'<ItemSalesTaxRef><ListID>VAT</ListID></ItemSalesTaxRef><SalesTaxPercentage>12</SalesTaxPercentage>';
$decorate=static fn(string $xml)=>str_replace(['<PONumber>','<Rate>'],[$terms.'<PONumber>',
    '<SalesTaxCodeRef><ListID>T1</ListID></SalesTaxCodeRef><Rate>'],$xml);
$so=$decorate($order);
[$header,$details]=Records::transaction(simplexml_load_string($so),'SalesOrder',['I1'=>'S']);
$key=['draft'=>uid(),'version'=>4];
foreach (['success','taxable','local','recover','lost','reject','stale','revision'] as $case) {
    $db=new InvoiceStore($header,$details[0]);
    $db->draft=$key+$draft;
    $db->draft['state']='Allocated';
    $db->draft['review']=json_encode(Fifo::calculate($draft,[$details[0]+['order_closed'=>0]+$header]));
    $reply=$decorate($invoice);
    if ($case==='taxable') $reply=str_replace(['<SalesTaxTotal>0','<BalanceRemaining>2<'],['<SalesTaxTotal>0.24','<BalanceRemaining>2.24<'],$reply);
    $qb=new InvoiceProcessor($so,$reply,$case);
    $plan=InvoicePlan::make($db,$qb,$key,substr(uid(),0,24));
    requireSafe($plan['summary']['total']===($case==='taxable'?'2.24':'2.00'),'Unexpected tax.');
    putenv('MET_APPROVED_INVOICE_SHA256='.$plan['proposal'][2]);
    $service=new LiveInvoice($db,$qb,$plan,[],[],static function(){});
    if ($case==='stale'||$case==='revision') {
        if ($case==='stale') $qb->order=str_replace('<Rate>2','<Rate>4',$so);
        else $db->draft['version']++;
        try { $service->run(); throw new RuntimeException('Change not stopped.'); } catch (DomainException) {}
        requireSafe(!$qb->adds&&!$db->job,'Stale dispatch.');
        continue;
    }
    $db->fail=$case==='local';
    $out=$service->run();
    if ($case==='local') {
        requireSafe($db->job['state']==='confirmed' && $out['verification']==='incomplete','Local failure lost.');
        $db->fail=false;
        $out=$service->recover();
    }
    $expected=match($case){'lost'=>'uncertain','reject'=>'rejected',default=>'done'};
    requireSafe($qb->adds===1 && $db->job['state']===$expected && $db->job['draft']===$key['draft'],
        'Desktop state mismatch '.$case.' '.json_encode($out));
    if ($expected==='done') requireSafe($out['actual']['balances'][0]['remaining']==='6.5','Balance mismatch.');
    $qb->adds=0;
    try { $service->run();throw new RuntimeException('Replay.'); } catch(DomainException) {}
    requireSafe($qb->adds===0,'Repeated desktop submission.');
}
echo "Saved-draft confirmation, tax, source changes, persistence recovery and replay prevention passed\n";

// Customer-only selection spans different POs and preserves each source rate.
$second=str_replace(['SO1','L1','<Rate>2','>23<'],['SO2','L2','<Rate>3','>24<'],$so);
$third=str_replace(['SO1','L1','I1','<Rate>2','>23<'],['SO3','L3','I2','<Rate>4','>25<'],$so);
$second=str_replace('<PONumber>001</PONumber>','<PONumber>1</PONumber>',$second);
$third=str_replace('<PONumber>001</PONumber>','',$third);
$all=[];
foreach ([$so,$second,$third] as $source) {
    [$h,$ls]=Records::transaction(simplexml_load_string($source),'SalesOrder',['I1'=>'S','I2'=>'S']);
    $all[]=$ls[0]+['order_closed'=>0]+$h;
}
$batch=$draft;
$batch['lines']=[['item'=>'I1','unit'=>'EA','qty'=>'8'],['item'=>'I2','unit'=>'EA','qty'=>'2']];
$db=new InvoiceStore($header,$details[0]);
$db->draft=$key+$batch;
$db->draft['state']='Allocated';
$batch['po']='';
$review=Fifo::calculate($batch,[['customer'=>'C2','created'=>'2025-01-01']+$all[0],['compatible'=>0]+$all[0],...$all],true);
$review['customer_scope']=true;
$db->draft['po']=Fifo::invoicePo($review['allocated']);
$db->draft['review']=json_encode($review);
requireSafe($db->draft['po']==='' && Fifo::invoicePo([$all[0]])==='001','PO text was changed.');
$response=static fn($type,$body)=>'<QBXML><QBXMLMsgsRs><'.$type.'QueryRs statusCode="0" requestID="1" iteratorRemainingCount="0">'.$body.'</'.$type.'QueryRs></QBXMLMsgsRs></QBXML>';
$itemNode=static fn($id)=>'<ItemInventoryRet><ListID>'.$id.'</ListID><Name>'.$id.'</Name><IsActive>true</IsActive><UnitOfMeasureSetRef><ListID>S</ListID></UnitOfMeasureSetRef></ItemInventoryRet>';
$mock=new QuickBooks\Mock([
    $response('Customer','<CustomerRet><ListID>C1</ListID><Name>Customer</Name><IsActive>true</IsActive></CustomerRet>'),
    $response('SalesOrder',$third.$second.$so),
    $response('Item',$itemNode('I2')),$response('Item',$itemNode('I1')),
    $response('InventorySite','<InventorySiteRet><ListID>W1</ListID><Name>Site</Name><IsActive>true</IsActive></InventorySiteRet>'),
    $response('SalesTaxCode','<SalesTaxCodeRet><ListID>T1</ListID><Name>Tax</Name><IsActive>true</IsActive><IsTaxable>true</IsTaxable></SalesTaxCodeRet>')
]);
$plan=InvoicePlan::make($db,$mock,$key,substr(uid(),0,24));
requireSafe(array_column($plan['rows'],'source_po')===['001','1',''] && !str_contains($plan['proposal'][1],'<PONumber>')
    && array_column($plan['rows'],'rate')===['2','3','4'] && array_column($plan['rows'],'allocated')===['7.5','0.5','2']
    && $plan['summary']['total']==='27.44' && substr_count($plan['proposal'][1],'<LinkToTxn>')===3,
    'Multiple product or order review mismatch.');
echo "Multi-product FIFO review and linked XML with split rates passed\n";
