<?php

declare(strict_types=1);

use QuickBooks\{Xml, Mock};

require dirname(__DIR__, 2) . '/app/bootstrap.php';

function validateRequest(string $xml): void
{
    $xsd = 'C:/Program Files/Intuit/IDN/Common/tools/validator/qbxmlops130.xsd';
    $doc = new DOMDocument();
    requireSafe($doc->loadXML($xml, LIBXML_NONET) && $doc->schemaValidate($xsd), 'SDK schema validation failed.');
}
foreach (Xml::READ as $type) validateRequest(Xml::request($type));
foreach (['Invoice', 'SalesOrder', 'TxnDeleted'] as $type) validateRequest(Xml::request($type, '2026-05-01T00:00:00+00:00'));
validateRequest(Xml::request('SalesOrder', null, null, 'C&1'));
validateRequest(Xml::request('Invoice', null, '123'));
$stub = new Mock(['<QBXML><QBXMLMsgsRs><CompanyQueryRs requestID="1" statusCode="0"><CompanyRet><CompanyName>Fixture</CompanyName></CompanyRet></CompanyQueryRs></QBXMLMsgsRs></QBXML>']);
requireSafe((string)Xml::query($stub, 'Company')->CompanyRet->CompanyName === 'Fixture', 'Response mismatch.');
try {
    Xml::request('InvoiceMod');
    throw new RuntimeException('Prohibited operation.');
} catch (DomainException) {
}
echo "Read request schemas and mock reply checked\n";
foreach (array_keys(Models\Cache::MASTERS) as $type) validateRequest(Xml::request($type, null, null, 'X1'));
