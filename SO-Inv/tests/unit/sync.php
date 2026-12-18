<?php

declare(strict_types=1);
require dirname(__DIR__, 2) . '/app/bootstrap.php';

use Services\Sync;
use QuickBooks\Mock;
use Models\Cache;

$pages = [];
foreach ([1, 0] as $n) {
    $pages[] = '<QBXML><QBXMLMsgsRs><CustomerQueryRs requestID="1" statusCode="0" iteratorID="a" iteratorRemainingCount="' . $n . '">
        <CustomerRet><ListID>C' . $n . '</ListID><FullName>Test</FullName><IsActive>false</IsActive></CustomerRet>
        </CustomerQueryRs></QBXMLMsgsRs></QBXML>';
}
$mock = new Mock($pages);
$rows = [];
foreach (Sync::pages($mock, 'Customer') as $page) $rows[] = Cache::master('Customer', $page->CustomerRet);
requireSafe(count($rows) === 2 && $rows[1]['active'] === 0 && str_contains($mock->sent[1], 'Continue'), 'Iterator error.');
echo "Two pages and inactive record checked\n";
[$head, $lines] = QuickBooks\Records::transaction(simplexml_load_file(__DIR__ . '/../fixtures/order.xml'));
requireSafe($head['po'] === '001' && $lines[0]['invoiced'] === '2.5' && $lines[0]['site'] === 'W1', 'SO mapping.');
echo "Sales Order mapping checked\n";
$xml = str_replace(['SalesOrder', '</InvoiceRet>'], ['Invoice', '<LinkedTxn><TxnID>S1</TxnID><TxnType>SalesOrder</TxnType></LinkedTxn></InvoiceRet>'], file_get_contents(__DIR__ . '/../fixtures/order.xml'));
[$inv, $detail, $links] = QuickBooks\Records::transaction(simplexml_load_string($xml), 'Invoice');
requireSafe($inv['amount'] === null && $links[0]['so'] === 'S1' && count($detail) === 1, 'Invoice mapping.');
echo "Synthetic invoice links checked\n";

// Exercise the actual transaction observer without loading a database driver or opening a connection.
$pdo = new class extends PDO {
    public bool $active=false;
    public bool $loseReply=false;
    public function __construct() {}
    public function beginTransaction(): bool { return $this->active=true; }
    public function inTransaction(): bool { return $this->active; }
    public function rollBack(): bool { $this->active=false; return true; }
    public function commit(): bool
    {
        $this->active=false;
        if ($this->loseReply) throw new RuntimeException('Lost reply');
        return true;
    }
};
$class=new ReflectionClass(Config\Database::class);
$session=$class->newInstanceWithoutConstructor();
$class->getProperty('db')->setValue($session,$pdo);
$events=[];
$observe=function(string $event) use (&$events) { $events[]=$event; };
$session->atomic(fn()=>1,$observe);
requireSafe($events===['Transaction started','Commit requested','Commit acknowledged'],'Acknowledgement stages.');
$events=[];
try { $session->atomic(fn()=>throw new RuntimeException('Abort'),$observe); } catch (RuntimeException) {}
requireSafe($events===['Transaction started','Rollback acknowledged'],'Rollback stages.');
$events=[];
$pdo->loseReply=true;
try { $session->atomic(fn()=>1,$observe); } catch (RuntimeException) {}
requireSafe($events===['Transaction started','Commit requested'],'Invented rollback.');
echo "PDO stand-in checked real transaction observation, rollback and acknowledgement loss\n";
