<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/app/bootstrap.php';
use QuickBooks\Desktop;
requireSafe(PHP_SAPI==='cli' && getenv('QB_ENABLE_READS')==='1','Read authorization required.');
try {
    $qb=new Desktop((string)getenv('QB_DEV_PATH'),(string)getenv('QB_IDENTITY_SHA256'));
    try {
        echo "Path and both names matched. Versions: ".implode(',',$qb->versions)."\n";
    } finally {
        $qb->close();
    }
    echo "Session and connection closed\n";
} catch (Throwable $e) {
    $code=sprintf('%08X',$e->getCode() & 0xffffffff);
    $reason=$e instanceof DomainException ? $e->getMessage() : get_class($e);
    if (preg_match('/0x([0-9a-f]{8})/i',$e->getMessage(),$m)) $code=$m[1];
    $error=strip_tags($e->getMessage());
    foreach (['different.*company|another.*company'=>'A different file is open',
              'administrator|admin user'=>'Administrator approval required',
              'not auth|denied permission|not permitted'=>'Application not authorized',
              'read.only'=>'File is read-only',
              'already.*open'=>'File already open',
              'not open|could not start|cannot open|could not open'=>'Cannot open specified file',
              'access denied'=>'Access denied',
              'multi.user|single.user'=>'File open mode mismatch'] as $pattern=>$label) {
        if (preg_match('~'.$pattern.'~i',$error)) {$reason=$label;break;}
    }
    fwrite(STDERR,"Stopped at ".Desktop::$stage." ($code) $reason\n");
    exit(2);
}
