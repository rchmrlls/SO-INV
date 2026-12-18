<?php
declare(strict_types=1);

// Standalone CLI process only. No real database, SDK or application configuration.
if (PHP_SAPI!=='cli' || class_exists('Config\Database',false)) exit(1);
require dirname(__DIR__,2).'/app/bootstrap.php';

use Services\{SyncRun,SyncProof,Jobs,Backup};

final class Responses implements QuickBooks\Transport
{
    public string $name='Synthetic';
    private int $offset=0;
    public static bool $large=false;
    public function __construct(string $path,string $id,callable $observe)
    {
        $observe('Verifying company');
        MemoryStore::fault('identity');
    }

    public function close(): void { MemoryStore::fault('sdk-cleanup'); }

    public function exchange(string $xml): string
    {
        $q=QuickBooks\Xml::parse($xml)->QBXMLMsgsRq->children()[0];
        $type=substr($q->getName(),0,-7);
        $more=(string)$q['iterator']==='Continue';
        if (!$more) $this->offset=0;
        $case=MemoryStore::$case;
        if ($case==='malformed') return '<QBXML>';
        if ($more && $case==='interrupt') exit(73);
        if ($more) MemoryStore::fault('pagination');
        if ($type==='Customer') MemoryStore::fault('first');
        $size=self::$large ? match($type) {
            'Invoice'=>25000,'SalesOrder'=>3000,'Customer'=>867,'Item'=>157,'InventorySite'=>8,
            'SalesTaxCode'=>2,default=>1
        } : 1;
        if ($type==='Customer' && in_array($case,['pagination','iterator','duplicate','interrupt'],true)) $size=201;
        $limit=(int)$q->MaxReturned;
        requireSafe(!$limit || $limit===200,'Page size.');
        $end=min($size,$this->offset+($limit ?: $size));
        $rows='';
        $template=file_get_contents(__DIR__.'/../fixtures/order.xml');
        for ($i=$this->offset;$i<$end;$i++) {
            $n=$i+1;
            if ($type==='TxnDeleted') {
                $rows='<TxnDeletedRet><TxnDelType>Invoice</TxnDelType><TxnID>INV1</TxnID></TxnDeletedRet>';
            } elseif ($type==='SalesOrder' || $type==='Invoice') {
                $order=self::$large ? $i%3000+1 : 1;
                $line=str_replace('>SO1<',">SO$order<",$template);
                if ($type==='Invoice') {
                    $line=str_replace(['SalesOrder',">SO$order<",'</InvoiceRet>'],['Invoice',">INV$n<",
                        "<LinkedTxn><TxnType>SalesOrder</TxnType><TxnID>SO$order</TxnID></LinkedTxn></InvoiceRet>"],$line);
                }
                if ($case==='validation') $line=str_replace('2026-01-02</TxnDate>','2026-02-31</TxnDate>',$line);
                if ($case==='line') $line=str_replace('>L1<','><',$line);
                if ($case==='excluded' && $type==='Invoice') $line=str_replace('</InvoiceRet>',
                    '<InvoiceLineGroupRet/><LinkedTxn><TxnType>Other</TxnType></LinkedTxn></InvoiceRet>',$line);
                $rows.=$line;
            } else {
                $tag=$type==='Item'?'ItemInventory':$type;
                $id=($type==='InventorySite'?'W':$type[0]).$n;
                if ($case==='duplicate' && $more) $id='C1';
                if ($case==='missing') $id='';
                $rows.="<$tag".'Ret><ListID>'.$id.'</ListID><Name>Private synthetic name</Name><IsActive>true</IsActive></'.$tag.'Ret>';
            }
        }
        if ($case==='edited' && $type==='Customer') $rows=str_replace('Private synthetic name','Edited fixture',$rows);
        $this->offset=$end;
        $remaining=$size-$end;
        if ($more && $case==='iterator') $remaining++;
        return "<QBXML><QBXMLMsgsRs><{$type}QueryRs requestID=\"1\" statusCode=\"0\" iteratorID=\"synthetic\" iteratorRemainingCount=\"$remaining\">$rows</{$type}QueryRs></QBXMLMsgsRs></QBXML>";
    }
}

final class Cursor
{
    private int $index=0;
    public function __construct(private array $rows=[]) {}
    public function fetch(): array|false { return $this->rows[$this->index++] ?? false; }
    public function rowCount(): int { return 1; }
}

final class MemoryStore
{
    public static string $case='';
    public static array $data=[], $job=[];
    public static bool $published=false;
    public static bool $attempt=false;
    public static int $rollback=0;
    public bool $mock=false;
    public string $company;
    public function __construct() { $this->company=hash('sha256','offline'); }
    public static function sdkReads(): bool { return true; }
    public static function fault(string $point): void
    {
        if (self::$case===$point) throw new RuntimeException('Injected '.$point);
    }

    public function atomic(callable $work, ?callable $observe=null): mixed
    {
        $before=self::$data;
        try {
            if ($observe) $observe('Transaction started');
            $result=$work();
            if (!$observe) return $result;
            $observe('Commit requested');
            self::$attempt=true;
        } catch (Throwable $e) {
            self::$data=$before;
            if ($observe) { self::$rollback++; $observe('Rollback acknowledged'); }
            throw $e;
        }
        if (in_array(self::$case,['lost-rollback','unknown'],true)) {
            self::$data=$before;
            throw new RuntimeException('Lost reply');
        }
        self::$published=true;
        self::fault('lost-commit');
        if (self::$case==='diagnostic') {
            $file=(new ReflectionProperty(SyncRun::class,'file'))->getValue(
                (new ReflectionFunction($observe))->getClosureThis());
            fclose($file);
        }
        $observe('Commit acknowledged');
        return $result;
    }

    public function one(string $sql,array $args=[]): ?array
    {
        if (str_contains($sql,' held')) {
            if (self::$published && self::$case==='db-cleanup') {
                self::$case='cleanup-observed';
                throw new RuntimeException('Database cleanup');
            }
            return ['held'=>(int)(self::$case!=='concurrent')];
        }
        if (str_contains($sql,'FROM qb_sync_state')) return null;
        if (str_contains($sql,'FROM qb_jobs')) {
            if (str_contains($sql,"kind IN ('full','sync')")) return null;
            if (str_contains($sql,'IS_USED_LOCK')) self::fault('before');
            return self::$job;
        }
        throw new LogicException($sql);
    }

    public function all(string $sql,array $args=[]): array
    {
        if (str_contains($sql,'FROM qb_sync_state')) {
            $points=self::$data['points'] ?? [];
            if (self::$published && self::$case==='point') unset($points['Invoice']);
            ksort($points);
            return array_values($points);
        }
        if (str_contains($sql,'FROM activity_logs')) {
            if (!self::$attempt) return [];
            self::fault('verify');
            self::fault('unknown');
            if (self::$case==='wrong-run') return [['result'=>str_repeat('a',64)]];
            return self::$data['proof'][$args[1]] ?? [];
        }
        if (str_contains($sql,"kind NOT IN ('sync','full')")) return [];
        throw new LogicException($sql);
    }

    public function run(string $sql,array $args=[]): Cursor
    {
        $d=&self::$data;
        if (preg_match('/^SELECT \* FROM (\w+) WHERE company=/',$sql,$m)) {
            requireSafe($args===[$this->company],'Scope filter.');
            $rows=array_values($d[$m[1]] ?? []);
            if (self::$published && $rows && self::$case==='cross') $rows[0]['company']='other';
            if (self::$published && $rows && self::$case==='changed') $rows[0]['name']='changed';
            return new Cursor($rows);
        }
        if (preg_match('/^SELECT txn FROM (\w+)/',$sql,$m)) {
            return new Cursor(array_values(array_filter($d[$m[1]] ?? [],fn($r)=>$r['deleted'])));
        }
        if (str_contains($sql,'Sync publication')) {
            self::fault('marker');
            $d['proof'][$args[2]][]=['result'=>$args[3]];
        } elseif (str_starts_with($sql,'INSERT INTO qb_sync_state')) {
            self::fault('checkpoint');
            $d['points'][$args[1]]=['dataset'=>$args[1],'checkpoint'=>$args[2]];
        } elseif (str_starts_with($sql,'UPDATE qb_jobs SET state=?,result')) {
            self::fault('status');
            self::$job['state']=$args[0];
            self::$job['result']=$args[1];
        } elseif (str_starts_with($sql,"UPDATE qb_jobs SET state='running'")) {
            self::$job['state']='running';
        } elseif (str_starts_with($sql,'UPDATE invoices SET deleted=1 WHERE company=? AND txn=')) {
            $d['invoices'][$args[1]]['deleted']=1;
        } elseif (preg_match('/^INSERT INTO (\w+)\(company,([a-z_,]+)\) VALUES.* AS incoming/',$sql,$m)) {
            self::fault('cache');
            $row=array_combine(explode(',','company,'.$m[2]),$args);
            $id=$row['list_id'] ?? $row['txn'] ?? $row['invoice'];
            $d[$m[1]][$id]=$row;
        } elseif (!preg_match('/^(UPDATE (qb_|customers|items|inventory_sites|tax_codes|sales_orders|invoices)|INSERT INTO (activity_logs|qb_sync_runs)|DELETE FROM (invoice_|sales_order_lines))/',$sql)) {
            throw new LogicException($sql);
        }
        return new Cursor();
    }
}

foreach (['Config\Database'=>MemoryStore::class,'Config\Integration'=>MemoryStore::class,
    'QuickBooks\Desktop'=>Responses::class] as $alias=>$fake) {
    requireSafe(!class_exists($alias,false) && class_alias($fake,$alias),'Test isolation.');
}
putenv('QB_ENABLE_READS=0');
putenv('QB_DEV_PATH');
putenv('QB_SDK_ACCESS=read-only');
$child=($argv[1] ?? '')==='interrupt';
$dir=$child ? getenv('BACKUP_DIR') : sys_get_temp_dir().'/bc07-'.uid();
if (!$child) requireSafe(mkdir($dir,0700),'Temporary diagnostics.');
putenv('BACKUP_DIR='.$dir);
$key=$child ? hex2bin(getenv('BACKUP_KEY_HEX')) : random_bytes(32);
putenv('BACKUP_KEY_HEX='.bin2hex($key));
$db=new MemoryStore();
$jobs=new Jobs($db);

function exercise(string $case, string $expected, bool $repeat=false): array
{
    global $dir,$key,$jobs,$db;
    MemoryStore::$case=$case;
    if (!$repeat) MemoryStore::$data=[];
    MemoryStore::$published=false;
    MemoryStore::$attempt=false;
    MemoryStore::$rollback=0;
    $id=$case==='interrupt' ? str_repeat('a',32) : uid();
    MemoryStore::$job=['operation'=>$id,'state'=>'queued','kind'=>'full','draft'=>null,'result'=>''];
    $error=null;
    try { $jobs->readNext(); } catch (Throwable $e) { $error=$e; }
    $job=MemoryStore::$job;
    requireSafe($job['state']===($expected===SyncRun::DONE?'done':($expected==='pending'?'running':'failed'))
        && ($expected==='pending' || str_starts_with($job['result'],$expected)), "$case state ".json_encode($job));
    $path="$dir/sync-$id.sealed";
    $times=[];$memory=[];$counts=[];$stages=[];
    foreach (file($path) as $i=>$line) {
        $event=Backup::open($key,"sync-v1/$db->company/$id/$i",$line);
        requireSafe($event['sequence']===$i && $event['run']===$id && $event['company']===$db->company &&
            !str_contains(json_encode($event),'Private synthetic name'),'Unscoped diagnostic.');
        $stages[]=$event['stage'];
        $m=$event['metrics'];
        if (isset($m['counts']['Customer'])) $counts=$m['counts'];
        if ($event['stage']==='Page staged') {
            $times[]=$m['page_ms'];
            $memory[]=$event['memory'];
        }
    }
    if ($expected===SyncRun::DONE) {
        requireSafe(MemoryStore::$published && in_array('Commit independently verified',$stages,true)
            && count(MemoryStore::$data['points'])===7,'Unverified completion.');
        foreach ($counts as $name=>$stats) {
            requireSafe($stats['source']===null && $stats['retrieved']===$stats['validated']+$stats['excluded']
                && $stats['verified']===$stats['expected'] && $stats['verified']===$stats['validated'],"Count $name");
        }
    }
    if ($case==='duplicate') requireSafe($counts['Customer']['duplicate']===1,'Duplicate count.');
    if ($case==='missing') requireSafe($counts['Customer']['missing']===1,'Missing count.');
    if ($case==='malformed') requireSafe($counts['Customer']['parse_failures']===1,'Parse failure count.');
    if ($case==='line') requireSafe($counts['SalesOrderLine']['missing']===1,'Missing line.');
    if ($case==='excluded') requireSafe($counts['Link']['excluded']===1 && $counts['InvoiceLine']['unsupported']===1,'Unsupported.');
    if ($case==='db-cleanup') requireSafe(in_array('Database cleanup failed',$stages,true),'Cleanup status.');
    if ($case==='cache') requireSafe(MemoryStore::$rollback===1 && !MemoryStore::$data,'Rollback.');
    if ($case==='lost-rollback') requireSafe(!MemoryStore::$published && !MemoryStore::$data,'Absent marker.');
    if ($case==='status') requireSafe($error && MemoryStore::$published && in_array('Terminal update unconfirmed',$stages,true),'Job status failure.');
    if ($case==='edited') requireSafe($counts['Customer']['updated']===1 && $counts['Customer']['unchanged']===0,'Edit.');
    if ($case==='repeat') requireSafe($counts['Customer']['unchanged']===1 && $counts['InvoiceLine']['inserted']===0,'Repeat.');
    if ($case==='large') {
        requireSafe(array_sum(array_column($counts,'retrieved'))===82035 && array_sum(array_column($counts,'rejected'))===0,'Volume reconciliation.');
        requireSafe($counts['Invoice']['verified']===25000 && $counts['InvoiceLine']['verified']===25000
            && $counts['SalesOrder']['verified']===3000 && $counts['SalesOrderLine']['verified']===3000
            && $counts['Link']['verified']===25000 && count($times)===149,'Volume.');
        echo json_encode(['pages'=>count($times),'retrieved'=>array_sum(array_column($counts,'retrieved')),
            'avg_ms'=>array_sum($times)/count($times),'min_ms'=>min($times),'max_ms'=>max($times),
            'elapsed_ms'=>$event['elapsed_ms'],'bytes'=>filesize($path),'current'=>memory_get_usage(),
            'peak'=>memory_get_peak_usage(),'memory_samples'=>array_map(fn($i)=>$memory[$i],[0,24,49,74,99,124,147,148])]),PHP_EOL;
    }
    echo "$case passed\n";
    return $counts;
}

if (($argv[1] ?? '')!=='pages') {
    if ($child) {
        exercise('interrupt','pending');
        exit(2);
    }
    $process=proc_open([PHP_BINARY,__FILE__,'interrupt'],[], $pipes);
    requireSafe(is_resource($process) && proc_close($process)===73,'Interruption injection.');
    $id=str_repeat('a',32);
    $partial=file("$dir/sync-$id.sealed");
    $last=array_key_last($partial);
    $page=Backup::open($key,"sync-v1/$db->company/$id/$last",$partial[$last]);
    requireSafe($page['stage']==='Page staged' && $page['metrics']['retrieved']===200,'Lost page evidence.');
    echo "Child exit after first page preserved authenticated progress\n";
    exercise('excluded',SyncRun::DONE);
    exercise('normal',SyncRun::DONE);
    exercise('repeat',SyncRun::DONE,true);
    exercise('edited',SyncRun::DONE,true);
    foreach (['before','first','pagination','iterator','duplicate','missing','line','malformed','validation','cache','checkpoint',
              'marker','lost-rollback','identity'] as $case) exercise($case,SyncRun::FAILED);
    exercise('lost-commit',SyncRun::DONE);
    exercise('unknown',SyncRun::UNKNOWN);
    foreach (['diagnostic','verify','sdk-cleanup','db-cleanup','point','wrong-run','cross','changed'] as $case) exercise($case,SyncRun::PARTIAL);
    exercise('status','pending');
    $old=MemoryStore::$job;
    $jobs->recover();
    requireSafe(MemoryStore::$job===$old && str_contains(Jobs::workerStatus(null,null),'unverified')
        && Jobs::workerStatus('7 | Connecting',7)==='Connecting'
        && str_contains(Jobs::workerStatus('7 | Connecting',8),'unverified'),'Stale job.');
    MemoryStore::$case='concurrent';
    try { $jobs->readNext(); throw new RuntimeException('Concurrent worker admitted.'); } catch (DomainException) {}
    echo "Stale and concurrent worker guards passed\n";
}
Responses::$large=true;
if (($argv[1] ?? '')==='pages') {
    $samples=[];
    $transport=new Responses('','',fn()=>null);
    $rows=0;
    foreach (Services\Sync::pages($transport,'Invoice') as $page) {
        foreach ($page->children() as $invoice) {
            QuickBooks\Records::transaction($invoice,'Invoice');
            $rows++;
        }
        unset($page,$invoice);
        $samples[]=memory_get_usage();
    }
    requireSafe($rows===25000,'Streaming count.');
    echo json_encode(['invoice_pages'=>count($samples),'min'=>min($samples),'max'=>max($samples),
        'first'=>$samples[0],'last'=>end($samples)]),PHP_EOL;
} else {
    exercise('large',SyncRun::DONE);
}
