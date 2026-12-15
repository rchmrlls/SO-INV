<?php
declare(strict_types=1);

use Config\{Database, Integration};
use Controllers\Api;
use Models\MockLedger;
use Services\Jobs;

require dirname(__DIR__,2).'/app/bootstrap.php';

function refused(callable $action): void
{
    try { $action(); } catch (DomainException) { return; }
    throw new RuntimeException('Unexpected admission.');
}

function worker(Database $db): Jobs
{
    requireSafe((int)$db->one("SELECT GET_LOCK('met_so_invoice_dev_worker',0) ok")['ok'] === 1, 'Busy.');
    $jobs = new Jobs($db);
    $jobs->recover();
    return $jobs;
}

function callApi(string $action, array $params = []): array
{
    global $api;
    return $api->handle(['action'=>$action]+$params);
}

function keyOf(array $draft): array
{
    return ['draft'=>$draft['draft'],'version'=>(int)$draft['version']];
}

function inputLine(string $qty): array
{
    return ['customer'=>'C1','po'=>'001','txn_date'=>'2026-12-15','lines'=>[['item'=>'I1','unit'=>'case','qty'=>$qty]]];
}

function ready(string $qty): array
{
    $draft = callApi('save',inputLine($qty));
    $allocated = callApi('allocate',keyOf($draft));
    return callApi('approve',keyOf($allocated));
}

function runJob(array $op, string $state): array
{
    global $jobs;
    requireSafe($jobs->readNext(), 'No work.');
    $row = callApi('operation',$op);
    requireSafe($row['state'] === $state, 'Expected '.$state.', got '.$row['state'].' / '.$row['result']);
    return $row;
}

try {
    requireSafe(PHP_SAPI==='cli' && Integration::mock() && getenv('DB_PORT')==='3307'
        && getenv('DB_CHANGE_RECORD')==='MET-OFFLINE-20261215'
        && preg_match('/^check-[a-f0-9]{32}$/D',(string)getenv('MET_MOCK_SET')), 'Fresh check scope only.');
    $db = new Database();
    $c = $db->company;
    requireSafe(!$db->one('SELECT company FROM qb_companies WHERE company=?',[$c]), 'Existing check scope.');
    $jobs = worker($db);
    (new MockLedger($db))->initialize();
    $api = new Api(new Database());
    refused(fn()=>callApi('queue',['kind'=>'verify']));
    refused(fn()=>callApi('queue',['kind'=>'post']));
    requireSafe(!Integration::sdkReads() && str_contains(callApi('settings')['mode'],'Mock Mode'), 'SDK path exposed.');
    runJob(callApi('queue',['kind'=>'full']), 'done');
    requireSafe(count(callApi('progress')['checkpoints'])===7 && (int)callApi('dashboard')['Open sales orders']===5,'Missing sync.');
    requireSafe(count(callApi('choices',['search'=>'Demo']))===1
        && array_column(callApi('choices',['customer'=>'C1']),'po')===['001','1']
        && array_column(callApi('choices',['customer'=>'C2']),'po')===['001']
        && count(callApi('choices',['customer'=>'C1','po'=>'001']))===2,'Selection scope.');
    $orders = callApi('list',['dataset'=>'sales-orders','search'=>'DEMO-SO-A']);
    requireSafe($orders['rows'][0]['fulfillment']==='Partially fulfilled', 'Order status.');
    refused(fn()=>callApi('save',['po'=>'01']+inputLine('1')));
    $d = callApi('save',inputLine('32'));
    $d = callApi('allocate',keyOf($d));
    requireSafe($d['review']['shortages'][0]['missing']==='0.5','Cross-scope allocation.');
    refused(fn()=>callApi('approve',keyOf($d)));
    refused(fn()=>callApi('simulate',['scenario'=>'success']+keyOf($d)));
    $edited = callApi('save',keyOf($d)+inputLine('2'));
    requireSafe(!$edited['review'],'Review not invalidated.');
    refused(fn()=>callApi('save',keyOf($d)+inputLine('1')));
    callApi('cancel',keyOf($edited));
    echo "Mock sync, dashboard, settings, customer/PO/product filters, shortage, edit and cancel passed\n";

    $stale = ready('1');
    $first = ready('10');
    $a = $first['review']['allocated'];
    requireSafe(array_column($a,'txn')===['SO-A','SO-B'] && array_column($a,'qty')===['7.5','2.5']
        && array_column($a,'rate')===['45','48'] && array_column($a,'site')===['NORTH','SOUTH']
        && $first['review']['estimate']==='457.5','Consolidation mismatch.');
    $post = ['scenario'=>'success']+keyOf($first);
    $op = callApi('simulate',$post);
    refused(fn()=>callApi('simulate',$post));
    refused(fn()=>(new Jobs(new Database()))->readNext());
    runJob($op,'done');
    refused(fn()=>callApi('simulate',$post));
    requireSafe(callApi('open',keyOf($first))['state']==='Posted','Posted draft missing.');
    $rows=callApi('list',['dataset'=>'register'])['rows'];
    requireSafe(count($rows)===1 && str_starts_with($rows[0]['ref'],'SIM-') && $rows[0]['source']==='Mock Mode'
        && bccomp($rows[0]['amount'],'457.5',10)===0, 'Invoice register.');
    $details=callApi('details',['dataset'=>'register','id'=>$rows[0]['txn']]);
    requireSafe(count($details['links'])===2 && array_column($details['lines'],'warehouse')===['North depot','South depot']
        && array_column($details['lines'],'tax_code')===['EXEMPT','EXEMPT'], 'Missing links or inherited sites and tax.');
    runJob(callApi('simulate',['scenario'=>'success']+keyOf($stale)),'review');
    $changed=callApi('open',keyOf($stale));
    requireSafe($changed['state']==='Allocated' && $changed['review']['previous'][0]['txn']==='SO-A'
        && $changed['review']['allocated'][0]['txn']==='SO-B','Stale sources unchanged.');
    $changed=callApi('approve',keyOf($changed));
    runJob(callApi('simulate',['scenario'=>'reject']+keyOf($changed)),'rejected');
    requireSafe(callApi('open',keyOf($changed))['state']==='Failed','Rejection lost.');
    echo "Consolidated simulation, rates, sites, tax, quantities, duplicate protection, re-review and rejection passed\n";

    $lost=ready('2');
    $saved=callApi('simulate',['scenario'=>'uncertain']+keyOf($lost));
    runJob($saved,'uncertain');
    $other=ready('1');
    refused(fn()=>callApi('simulate',['scenario'=>'success']+keyOf($other)));
    requireSafe(callApi('scan')['findings']>0 && callApi('open',keyOf($lost))['state']==='Verification Required','Hold missing.');
    $db->one("SELECT RELEASE_LOCK('met_so_invoice_dev_worker')");
    $db=new Database();
    $jobs=worker($db);
    $jobs->recover();
    requireSafe(callApi('operation',$saved)['state']==='uncertain', 'Restart lost hold.');
    runJob(callApi('recover-mock',$saved),'done');
    refused(fn()=>callApi('recover-mock',$saved));
    $finding=callApi('list',['dataset'=>'issues','search'=>$saved['operation']]);
    requireSafe((int)$finding['rows'][0]['resolved']===1, 'Recovered issue still presented as pending.');
    $log=$db->one('SELECT request_hash,request,response,recovery_response FROM qb_request_logs WHERE company=? AND operation=?',
        [$c,$saved['operation']]);
    requireSafe(hash('sha256',$log['request'])===$log['request_hash'] && $log['response']===null && $log['recovery_response'],
        'Recovery evidence changed.');
    runJob(callApi('queue',['kind'=>'sync']),'done');
    runJob(callApi('queue',['kind'=>'full']),'done');
    $lines=callApi('details',['dataset'=>'sales-orders','id'=>'SO-B'])['lines'];
    requireSafe(bccomp($lines[0]['remaining'],'19.5',10)===0 && callApi('list',['dataset'=>'register'])['total']===2
        && callApi('list',['dataset'=>'activity'])['total']>=6 && callApi('scan')['findings']===0, 'Cumulative reconciliation.');
    requireSafe(callApi('dashboard')['Unresolved operations']===0, 'Unresolved operation.');
    echo "Lost reply, restart, blocked duplicate, recovery, resync, cumulative fulfillment, reconciliation and activity passed\n";
    $backup=callApi('backup');
    requireSafe(is_file(getenv('BACKUP_DIR').'/'.$backup['file']),'Archive missing.');
    putenv('QB_ENABLE_READS=1');
    refused(fn()=>new Database());
    putenv('QB_ENABLE_READS=0');
    putenv('MET_MODE=sdk');
    putenv('MET_MOCK_SET');
    putenv('QB_IDENTITY_SHA256='.$c);
    refused(fn()=>new Database());
    putenv('QB_IDENTITY_SHA256='.hash('sha256','empty offline scope '.uid()));
    $sdk=new Api(new Database());
    refused(fn()=>$sdk->handle(['action'=>'simulate']+$post));
    refused(fn()=>$sdk->handle(['action'=>'open']+keyOf($first)));
    refused(fn()=>$sdk->handle(['action'=>'queue','kind'=>'sync']));
    requireSafe(!$sdk->handle(['action'=>'list','dataset'=>'register'])['rows'],'Mode crossover.');
    echo "Encrypted archive and SDK isolation passed, no COM session\n";
} catch (Throwable $e) {
    $reason=$e instanceof PDOException ? 'SQL '.($e->errorInfo[1]??$e->getCode()) : $e->getMessage();
    fwrite(STDERR,basename($e->getFile()).' '.$e->getLine().' '.$reason."\n");
    foreach ($e->getTrace() as $t) fwrite(STDERR,basename($t['file']??'').' '.($t['line']??0)."\n");
    exit(1);
}
