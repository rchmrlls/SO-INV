<?php

declare(strict_types=1);

namespace Services;

use Config\{Database,Integration};
use QuickBooks\{Desktop,SdkError};

final class DesktopWorkflow
{
    private string $dir;
    private string $key;
    private string $session;
    private string $backup;
    private string $digest;

    public function __construct(private Database $db)
    {
        requireSafe(Integration::workflow() && !$db->mock, 'Development workflow unavailable.');
        new Backup($db);
        $this->key = hex2bin(getenv('BACKUP_KEY_HEX'));
        $this->session = getenv('DB_CHANGE_RECORD');
        $this->dir = realpath(getenv('BACKUP_DIR')).'/';
        if (PHP_SAPI !== 'cli') return;
        [$archive,$digest] = $this->read('initial','desktop');
        $this->backup=$this->dir.$archive;
        $this->digest=$digest;
        $this->verifyBackup();
    }

    private function verifyBackup(): void
    {
        requireSafe(is_file($this->backup) && hash_equals($this->digest,hash_file('sha256',$this->backup)),
            'Protected development backup unavailable.');
    }

    private function read(string $name, ?string $context=null): array
    {
        $file=$this->dir.$name.'.sealed';
        requireSafe(is_file($file),'Operation evidence unavailable. Do not resubmit.');
        return Backup::open($this->key,$this->db->company.'/'.($context??$name),file_get_contents($file));
    }

    private function write(string $name,array $data): void
    {
        $blob=Backup::seal($this->key,$this->db->company.'/'.$name,$data);
        $file=$this->dir.$name;
        $f=fopen($file.'.partial','xb');
        requireSafe((bool)$f,'Operation already claimed. Do not repeat.');
        try {
            requireSafe(fwrite($f,$blob)===strlen($blob) && fflush($f) && fsync($f),'Private journal unavailable.');
        } finally {
            fclose($f);
        }
        requireSafe(!file_exists($file.'.sealed') && rename($file.'.partial',$file.'.sealed'),'Operation already consumed.');
    }

    public function request(array $p): array
    {
        if ($p['action']==='workflow-status') {
            $id=$p['id']??'';
            requireSafe((bool)preg_match('/^[a-f0-9]{32}$/D',$id),'Invalid operation.');
            $name=$this->session.'-'.$id.'-result';
            return is_file($this->dir.$name.'.sealed') ? $this->read($name) : ['pending'=>true];
        }
        requireSafe(in_array($p['task']??'', ['orders','save','review','post','recover'],true),'Unsupported operation.');
        if ($p['task']!=='save') requireSafe(($p['attended']??false)===true,'Confirm the attended company first.');
        if ($p['task']==='post') requireSafe(($p['confirm']??false)===true,'Explicit confirmation required.');
        $id=uid();
        $this->write($this->session.'-'.$id.'-request',[time(),$p]);
        return ['id'=>$id];
    }

    private function worker(): void
    {
        requireSafe(PHP_SAPI==='cli' && Integration::workflow() && !$this->db->mock &&
            (int)$this->db->one("SELECT IS_USED_LOCK('met_so_invoice_dev_worker')=CONNECTION_ID() held")['held']===1,
            'Exclusive worker unavailable.');
    }

    public function poll(string $lease): void
    {
        $this->worker();
        foreach (glob($this->dir.$this->session.'-*-request.sealed') as $file) {
            $base=basename($file,'-request.sealed');
            if (!preg_match('/^'.preg_quote($this->session,'/').'-([0-9a-f]{32})$/D',$base,$m)) continue;
            if (!rename($file,$this->dir.$base.'-claimed.sealed')) continue;
            try {
                $blob=file_get_contents($this->dir.$base.'-claimed.sealed');
                [$when,$p]=Backup::open($this->key,$this->db->company.'/'.$base.'-request',$blob);
                requireSafe($when<=time() && time()-$when<60 && is_file($lease),'Desktop command expired. Reopen the draft.');
                $this->verifyBackup();
                $this->db->run('SET SESSION TRANSACTION READ WRITE');
                $out=['value'=>$this->execute($p,$m[1],$lease)];
            } catch (\Throwable $e) {
                $message=match(true) {
                    $e instanceof \DomainException => $e->getMessage(),
                    $e instanceof \com_exception => SdkError::describe($e,Desktop::$stage),
                    default => 'Check QuickBooks, the source references and local database.'
                };
                $this->write($base.'-error',[get_class($e),$e->getCode(),basename($e->getFile()),$e->getLine(),Desktop::$stage]);
                $out=['error'=>$message.' Check saved status before continuing. Never resubmit an uncertain invoice.'];
            } finally {
                putenv('MET_APPROVED_INVOICE_SHA256');
                putenv('QB_SDK_ACCESS');
                putenv('QB_ENABLE_READS=0');
                $this->db->run('SET SESSION TRANSACTION READ ONLY');
            }
            $this->write($base.'-result',$out);
            return;
        }
    }

    private function execute(array $p,string $id,string $lease): array
    {
        $db=$this->db;
        $key=['draft'=>$p['draft']??null,'version'=>$p['version']??null];
        $task=$p['task'];
        $this->worker();
        $open=$db->one("SELECT draft,message_id FROM qb_jobs WHERE company=? AND state IN
            ('queued','running','sending','confirmed','uncertain') LIMIT 1",[$db->company]);
        if ($task==='recover') {
            requireSafe($open && $open['draft']===$key['draft'] && preg_match('/^[a-f0-9]{24}$/D',$open['message_id']),
                'No matching unresolved invoice.');
        } else {
            requireSafe(!$open,'An operation needs verification. Open the affected draft before continuing.');
        }
        if ($task==='save') {
            $p['action']='save';
            $saved=(new Drafts($db))->save($p,true);
            requireSafe((new Drafts(new Database()))->open($saved)===$saved,'Check saved draft before editing again.');
            return $saved;
        }
        requireSafe($p['attended']===true,'Confirm QuickBooks is open.');
        if ($task==='post' || $task==='recover') {
            $message=$task==='recover'?$open['message_id']:($p['message']??'');
            requireSafe((bool)preg_match('/^[a-f0-9]{24}$/D',$message),'Invalid review.');
            [$session,$expires,$token,$plan]=$this->read('review-'.$message);
            requireSafe($plan['id']===$message && $plan['key']['draft']===$key['draft'],'Draft mismatch.');
            if ($task==='post') {
                requireSafe($p['confirm']===true && $session===$this->session && $expires>=time()
                    && $plan['key']===$key && hash_equals($token,$p['token']??''),'Review expired or changed. Review again.');
                requireSafe(!is_file($this->dir.'consumed-'.$message.'.sealed'),'Review already used. Check invoice status.');
                $this->write('consumed-'.$message,[$id,gmdate('c')]);
            }
        }
        putenv('QB_ENABLE_READS=1');
        putenv('QB_SDK_ACCESS=read-write');
        $qb=new Desktop(getenv('QB_DEV_PATH'),$db->company);
        try {
            requireSafe($qb->permissions===['obeyed'=>true,'readOnly'=>false,'unattended'=>2,'personal'=>3],
                'Attended development permission changed.');
            if ($task==='orders') {
                $scope=new OrderScope($db,$p['customer']);
                $before=$scope->local();
                $scope->fetch($qb);
                return $scope->publish($before,$id);
            }
            if ($task==='review') {
                $message=bin2hex(random_bytes(12));
                $plan=InvoicePlan::make($db,$qb,$key,$message);
                $token=uid();
                $this->write('review-'.$message,[$this->session,time()+600,$token,$plan]);
                return ['token'=>$token,'message'=>$message,'summary'=>$plan['summary'],'rows'=>$plan['rows']];
            }
            requireSafe(in_array($task,['post','recover'],true),'Unknown action.');
            $journal=function(string $event,array $data) use ($id,$lease,$message,$expires) {
                if ($event==='intent') {
                    clearstatcache(true,$lease);
                    requireSafe(is_file($lease) && time()<=$expires,'Desktop closed or review expired before submission.');
                }
                $this->write('job-'.$message.'-'.$id.'-'.$event,$data);
            };
            $service=new LiveInvoice($db,$qb,$plan,[],[],$journal);
            if ($task==='post') {
                putenv('MET_APPROVED_INVOICE_SHA256='.$plan['proposal'][2]);
                $result=$service->run();
            } else {
                // Local SQL may have failed after the independent response journal was flushed.
                [$original]=$this->read('consumed-'.$message);
                requireSafe((bool)preg_match('/^[a-f0-9]{32}$/D',$original),'Invalid original operation.');
                $name='job-'.$message.'-'.$original.'-response';
                $raw=null;
                if (is_file($this->dir.$name.'.sealed')) {
                    [$operation,$raw]=$this->read($name);
                    requireSafe($operation===substr(hash('sha256',$db->company.'/'.$message),0,32),
                        'Response does not belong to this request.');
                }
                $result=$service->recover($raw);
            }
            if (($result['verification']??'')==='verified') {
                $check=(new Database())->one("SELECT i.ref,i.txn,i.amount,i.verification,d.state FROM invoices i
                    JOIN invoice_drafts d ON i.company=d.company AND i.draft=d.draft JOIN qb_jobs j
                    ON j.company=d.company AND j.draft=d.draft WHERE i.company=? AND i.draft=? AND j.message_id=? AND j.state='done'",
                    [$db->company,$key['draft'],$message]);
                requireSafe($check && $check['state']==='Posted' && $check['txn']===$result['txn']
                    && $check['verification']==='Verified','Check invoice persistence. Do not resubmit.');
                return ['invoice'=>$check+['customer'=>$plan['summary']['customer']],'balances'=>$result['actual']['balances']];
            }
            if ($result['state']==='rejected') throw new \DomainException('QuickBooks rejected this request. Code '.$result['code']);
            throw new \DomainException(($result['ref']??'Invoice').' requires verification. Open the saved draft and use Verify existing invoice.');
        } finally {
            $qb->close();
        }
    }
}
