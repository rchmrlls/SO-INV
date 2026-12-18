<?php

declare(strict_types=1);

use Services\{Drafts, Jobs};
use QuickBooks\{Mock, LinkedInvoice};

require __DIR__ . '/refresh.php';
$db->one("SELECT RELEASE_LOCK('met_so_invoice_dev_worker')");
$success = '<QBXML><QBXMLMsgsRs messageSetStatusCode="0"><InvoiceAddRs requestID="1" statusCode="0"><InvoiceRet><TxnID>SIM</TxnID><RefNumber>0001</RefNumber></InvoiceRet></InvoiceAddRs></QBXMLMsgsRs></QBXML>';
$error = '<QBXML><QBXMLMsgsRs messageSetStatusCode="0"><InvoiceAddRs requestID="1" statusSeverity="Error" statusCode="3000"/></QBXMLMsgsRs></QBXML>';
foreach (
    [
        [$success, null, 'confirmed'],
        [$error, null, 'rejected'],
        [null, $success, 'confirmed'],
        [null, null, 'uncertain'],
        ['<QBXML/>', null, 'uncertain'],
        [null, '<QBXML/>', 'uncertain']
    ] as [$original, $reply, $expected]
) {
    // Unique synthetic scopes keep unresolved cases blocked across restarts.
    putenv('QB_IDENTITY_SHA256=' . hash('sha256', 'offline recovery ' . uid()));
    $db = new Config\Database();
    seedFixture($db);
    $api = new Controllers\Api($db);
    requireSafe((int)$db->one("SELECT GET_LOCK('met_so_invoice_dev_worker',0) acquired")['acquired'] === 1, 'Busy.');
    $p = ['kind' => 'post'] + keyFor(readyDraft());
    $jobs = new Jobs($db);
    $id = $jobs->enqueue($p, new Mock([]))['operation'];
    $key = [$db->company, $id];
    $job = $db->one('SELECT * FROM qb_jobs WHERE company=? AND operation=?', $key);
    $d = (new Drafts($db))->open($p);
    $xml = LinkedInvoice::build($d, $d['review'], $job['message_id']);
    $db->atomic(function () use ($db, $key, $xml, $original) {
        $db->run(
            'INSERT INTO qb_request_logs(company,operation,request,request_hash,response) VALUES(?,?,?,?,?)',
            [...$key, $xml, hash('sha256', $xml), $original]
        );
        $db->run("UPDATE qb_jobs SET state='sending' WHERE company=? AND operation=?", $key);
    });
    $db->one("SELECT RELEASE_LOCK('met_so_invoice_dev_worker')");
    $db = new Config\Database();
    requireSafe((int)$db->one("SELECT GET_LOCK('met_so_invoice_dev_worker',0) acquired")['acquired'] === 1, 'Busy.');
    $jobs = new Jobs($db);
    $probe = new Mock($reply === null ? [] : [$reply]);
    $jobs->recover($probe);
    $jobs->recover($probe);
    $row = $db->one('SELECT state,response,recovery_response FROM qb_jobs JOIN qb_request_logs USING(company,operation)
        WHERE company=? AND operation=?', $key);
    requireSafe($row['state'] === $expected && $row['response'] === $original && $row['recovery_response'] === $reply
        && $probe->sent === ($reply === null ? [] : [Jobs::probe($job['message_id'])]), 'Recovery evidence mismatch.');
    if ($expected !== 'rejected') {
        requireSafe((new Drafts($db))->open($p)['state'] === 'Verification Required', 'Draft released.');
        blocked(fn() => $jobs->enqueue(['kind' => 'post'] + keyFor(readyDraft()), new Mock([])));
    }
    $db->one("SELECT RELEASE_LOCK('met_so_invoice_dev_worker')");
}
echo "Six synthetic restart cases passed with durable evidence, status-only probes and unresolved blocks\n";
