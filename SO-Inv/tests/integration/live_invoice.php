<?php

declare(strict_types=1);

use QuickBooks\{Records,LinkedInvoice,Transport};
use Services\{Fifo,LiveInvoice,InvoiceCheck};

require dirname(__DIR__,2).'/app/bootstrap.php';

// Stand-ins only. No COM object, MySQL connection or private profile is used.
final class InvoiceStore
{
    public bool $mock=false, $lock=true, $fail=false;
    public string $company='fixture';
    public array $job=[], $draft=[];
    public function __construct(public array $header,public array $line) {}
    public function atomic(callable $work): void
    {
        $old=$this->job;
        try { $work(); } catch(Throwable $e) { $this->job=$old; throw $e; }
    }
    public function one(string $sql,array $a=[]): ?array
    {
        if (str_contains($sql,'FROM invoice_drafts')) return $this->draft?:null;
        if (str_contains($sql,'FROM customers')) return ['name'=>'Customer'];
        if (str_contains($sql,'IS_USED_LOCK')) return ['held'=>(int)$this->lock];
        if (str_contains($sql,'FROM qb_companies')) return ['company'=>$this->company];
        if (str_contains($sql,'FROM sales_orders')) return $this->header;
        if (str_contains($sql,'FROM qb_jobs')) return $this->job?:null;
        return null;
    }
    public function all(string $sql,array $a): array
    {
        if (str_contains($sql,'invoice_draft_lines')) return $this->draft['lines'];
        if (str_contains($sql,'SELECT l.*')) return [$this->line];
        return [str_contains($sql,'FROM sales_orders')?$this->header:$this->line];
    }
    public function run(string $sql,array $a): self
    {
        if (str_starts_with($sql,'INSERT INTO qb_jobs')) {
            requireSafe(!$this->job,'Duplicate.');
            $this->job=['draft'=>$a[2],'message_id'=>$a[4]??$a[3],'state'=>'sending','response'=>null,'recovery_response'=>null];
        }
        if (str_starts_with($sql,'INSERT INTO qb_request_logs')) $this->job+=['request'=>$a[2],'request_hash'=>$a[3]];
        if (str_starts_with($sql,'UPDATE qb_request_logs')) $this->job[str_contains($sql,'recovery_response')?'recovery_response':'response']=$a[0];
        if (str_starts_with($sql,'UPDATE qb_jobs')) $this->job['state']=str_contains($sql,"state='done'")?'done':$a[0];
        if ($this->fail && str_starts_with($sql,'UPDATE invoices SET draft')) throw new RuntimeException('Injected local failure.');
        return $this;
    }
    public function rowCount(): int { return 1; }
}

final class InvoiceProcessor implements Transport
{
    public array $permissions=['readOnly'=>false];
    public int $adds=0,$probes=0;
    public function __construct(public string $order,public string $invoice,public string $case) {}
    public function exchange(string $xml):string
    {
        preg_match('~<(\w+)QueryRq~',$xml,$m);
        $type=$m[1];
        $node=match($type) {
            'Customer'=>'<CustomerRet><ListID>C1</ListID><Name>Customer</Name><IsActive>true</IsActive></CustomerRet>',
            'Item'=>'<ItemInventoryRet><ListID>I1</ListID><Name>Item</Name><IsActive>true</IsActive><UnitOfMeasureSetRef><ListID>S</ListID></UnitOfMeasureSetRef></ItemInventoryRet>',
            'InventorySite'=>'<InventorySiteRet><ListID>W1</ListID><Name>Warehouse</Name><IsActive>true</IsActive></InventorySiteRet>',
            'SalesTaxCode'=>'<SalesTaxCodeRet><ListID>T1</ListID><Name>Code</Name><IsActive>true</IsActive><IsTaxable>'.($this->case==='taxable'?'true':'false').'</IsTaxable></SalesTaxCodeRet>',
            'Invoice'=>$this->invoice,
            'SalesOrder'=>$this->adds?str_replace('>2.5<','>3.5<',$this->order):$this->order
        };
        return '<QBXML><QBXMLMsgsRs><'.$type.'QueryRs statusCode="0" requestID="1" iteratorRemainingCount="0">'.$node.'</'.$type.'QueryRs></QBXMLMsgsRs></QBXML>';
    }
    public function submitApproved(LiveInvoice $service):string
    {
        $xml=$service->consume($this,'fixture');
        requireSafe(str_contains($xml,'<LinkToTxn><TxnID>SO1</TxnID><TxnLineID>L1</TxnLineID></LinkToTxn>'),'Wrong linkage.');
        $this->adds++;
        if ($this->case==='lost'||$this->case==='recover') throw new RuntimeException('No reply.');
        if ($this->case==='reject') return '<QBXML><QBXMLMsgsRs messageSetStatusCode="0"><InvoiceAddRs statusSeverity="Error" statusCode="3000" requestID="1"/></QBXMLMsgsRs></QBXML>';
        return $this->reply();
    }
    public function reply():string
    {
        return '<QBXML><QBXMLMsgsRs messageSetStatusCode="0"><InvoiceAddRs statusCode="0" requestID="1">'.$this->invoice.'</InvoiceAddRs></QBXMLMsgsRs></QBXML>';
    }
    public function storedResponse(string $id):string
    {
        $this->probes++;
        return $this->case==='recover'?$this->reply():'<QBXML><QBXMLMsgsRs messageSetStatusCode="9002"/></QBXMLMsgsRs></QBXML>';
    }
}
requireSafe(!class_exists(Config\Database::class,false) && !class_exists(QuickBooks\Desktop::class,false),'Standalone process only.');
class_alias(InvoiceStore::class,Config\Database::class);
class_alias(InvoiceProcessor::class,QuickBooks\Desktop::class);
putenv('DB_PORT=3307');
putenv('QB_SDK_ACCESS=read-write');
$order=str_replace('</Quantity>','</Quantity><UnitOfMeasure>EA</UnitOfMeasure><OverrideUOMSetRef><ListID>S</ListID></OverrideUOMSetRef>',file_get_contents(__DIR__.'/../fixtures/order.xml'));
[$h,$rows]=Records::transaction(simplexml_load_string($order),'SalesOrder',['I1'=>'S']);
$l=$rows[0];
$day=(new DateTimeImmutable('now',new DateTimeZone('Asia/Manila')))->format('Y-m-d');
$draft=['state'=>'Processing','customer'=>'C1','po'=>'001','txn_date'=>$day,'lines'=>[['item'=>'I1','unit'=>'EA','qty'=>'1']]];
$review=Fifo::calculate($draft,[$l+['order_closed'=>0]+$h]);
$id=substr(uid(),0,24);
$xml=LinkedInvoice::build($draft,$review,$id);
$hash=hash('sha256',$xml);
putenv('MET_APPROVED_INVOICE_SHA256='.$hash);
$plan=['id'=>$id,'proposal'=>[$review,$xml,$hash],'draftInput'=>$draft,'after'=>$h+['company'=>'fixture'],'line'=>$l];
$info=array_fill_keys(['set','site','tax','taxAmount','headerTax','taxPercent','currency'],'');
$invoice=str_replace(['SalesOrder','SO1','>23<','>10<','</Rate>','</InvoiceRet>','<TxnDate>2026-01-02'],
    ['Invoice','INV1','>0009<','>1<','</Rate><Amount>2</Amount>','<LinkedTxn><TxnType>SalesOrder</TxnType><TxnID>SO1</TxnID></LinkedTxn><Subtotal>2</Subtotal><SalesTaxTotal>0</SalesTaxTotal><BalanceRemaining>2</BalanceRemaining></InvoiceRet>','<TxnDate>'.$day],$order);
foreach (['busy','stale','success','reject','lost','recover','local'] as $case) {
    $db=new InvoiceStore($plan['after'],$l);
    $db->fail=$case==='local';
    $db->lock=$case!=='busy';
    $qb=new InvoiceProcessor($case==='stale'?str_replace('>2.5<','>10<',$order):$order,$invoice,$case);
    $service=new LiveInvoice($db,$qb,$plan,[$h,$l,'S',$info],['customers'=>'Customer','items'=>'Item'],static function(){});
    if (in_array($case,['busy','stale'],true)) {
        try { $service->run(); throw new RuntimeException('Invalid admission.'); } catch (DomainException) {}
        requireSafe(!$qb->adds && !$db->job,'Unexpected write.');
        continue;
    }
    $out=$service->run();
    if ($case==='local') {
        requireSafe($out['state']==='confirmed' && $out['verification']==='incomplete' && $db->job['state']==='confirmed','Lost confirmation.');
        $db->fail=false;
        $out=$service->recover();
    }
    $expected=match($case){'lost'=>'uncertain','reject'=>'rejected',default=>'done'};
    requireSafe($db->job['state']===$expected && ($expected!=='done'||$out['verification']==='verified'),'Unexpected state '.$case);
    $qb->adds=0; // present original source again so only the persistent duplicate guard can stop it
    try { $service->run(); throw new RuntimeException('Duplicate accepted.'); } catch (DomainException) {}
    requireSafe(!$qb->adds && $qb->probes===(int)in_array($case,['lost','recover'],true),'Unexpected dispatch.');
}
try {
    InvoiceCheck::response(str_replace('messageSetStatusCode','newMessageSetID="other" messageSetStatusCode',$qb->reply()),$id);
    throw new RuntimeException('Unrelated response accepted.');
} catch (DomainException) {}
$echoed=str_replace('messageSetStatusCode="0"', 'newMessageSetID="'.$id.'"', $qb->reply());
requireSafe(InvoiceCheck::response($echoed,$id)['txn']==='INV1','Matched direct response lost.');
foreach ([str_replace($id,'other',$echoed),str_replace('newMessageSetID','unknown',$echoed),
          str_replace('newMessageSetID','messageSetStatusCode="9002" newMessageSetID',$echoed)] as $bad) {
    try { InvoiceCheck::response($bad,$id); throw new RuntimeException('Unbound success.'); }
    catch (DomainException) {}
}
echo "Isolated dispatch, concurrency, stale source, rejection, recovery and no replay passed\n";
