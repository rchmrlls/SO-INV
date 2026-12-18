<?php

declare(strict_types=1);

use QuickBooks\{LinkedInvoice, Mock};

require __DIR__ . '/xml.php';
require __DIR__ . '/../unit/fifo.php';
$draft['state'] = 'Processing';
$draft['lines'] = [$request, $request];
$xml = LinkedInvoice::build($draft, $result, substr(uid(), 0, 24));
validateRequest($xml);
foreach (['available'=>'12', 'edit_seq'=>'', 'rate'=>'-1', 'po'=>'1'] as $field=>$value) {
    $badReview = $result;
    $badReview['allocated'][1][$field] = $value;
    try {
        LinkedInvoice::build($draft, $badReview, substr(uid(), 0, 24));
        throw new RuntimeException('Invalid source accepted.');
    } catch (DomainException) {}
}
requireSafe(substr_count($xml, '<LinkToTxn>') === 3 && !preg_match('/<RefNumber>|<ItemRef>|<Rate>/', $xml), 'Bad links.');
$mock = new Mock(['<QBXML><QBXMLMsgsRs messageSetStatusCode="0"><InvoiceAddRs requestID="1" statusCode="0"><InvoiceRet><TxnID>T1</TxnID><RefNumber>0007</RefNumber></InvoiceRet></InvoiceAddRs></QBXMLMsgsRs></QBXML>']);
$reply = LinkedInvoice::outcome($mock->exchange($xml));
requireSafe($reply['ref'] === '0007' && count($mock->sent) === 1, 'Lost reference.');
$reject = LinkedInvoice::outcome('<QBXML><QBXMLMsgsRs messageSetStatusCode="0"><InvoiceAddRs requestID="1" statusSeverity="Error" statusCode="3000"/></QBXMLMsgsRs></QBXML>');
requireSafe($reject['state'] === 'rejected', 'Wrong rejection classification.');
foreach (['', '<QBXML/>', '<QBXML><QBXMLMsgsRs messageSetStatusCode="9002"/></QBXML>'] as $bad) {
    try {
        LinkedInvoice::outcome($bad);
        throw new RuntimeException('Uncertain result accepted.');
    } catch (DomainException) {
    }
}
echo "Three linked lines, mock number, rejection and uncertainty checked\n";
