<?php

declare(strict_types=1);

use QuickBooks\{Xml, Mock, Records};
use Services\{Jobs, Sync};

require dirname(__DIR__, 2) . '/app/bootstrap.php';

function expectBlock(callable $action): void
{
    try {
        $action();
    } catch (DomainException) {
        return;
    }
    throw new RuntimeException('Expected fail-closed behavior.');
}

expectBlock(fn() => Xml::parse('<!DOCTYPE QBXML><QBXML/>'));
expectBlock(fn() => Xml::request('InvoiceAdd'));
expectBlock(fn() => Xml::query(new Mock(['<QBXML><QBXMLMsgsRs><ItemQueryRs requestID="1" statusCode="0"/></QBXMLMsgsRs></QBXML>']), 'Customer'));
$bad = '<QBXML><QBXMLMsgsRs><SalesOrderQueryRs requestID="1" statusCode="0" iteratorRemainingCount="2"/></QBXMLMsgsRs></QBXML>';
expectBlock(fn() => iterator_to_array(Sync::pages(new Mock([$bad]), 'SalesOrder')));
$so = simplexml_load_file(__DIR__ . '/../fixtures/order.xml');
unset($so->SalesOrderLineRet);
expectBlock(fn() => Records::transaction($so));
expectBlock(fn() => Helpers\Decimal::check('1.00000000001'));
expectBlock(fn() => Helpers\Decimal::check(0.1));
expectBlock(fn() => Jobs::probe(''));
echo "Eight safety checks passed\n";
