<?php

declare(strict_types=1);

namespace QuickBooks;

use DOMDocument;
use DOMElement;
use SimpleXMLElement;

final class Xml
{
    public const READ = [
        'Company',
        'Customer',
        'Item',
        'SalesTaxCode',
        'InventorySite',
        'SalesOrder',
        'Invoice',
        'TxnDeleted',
        'Preferences'
    ];

    public static function add(DOMElement $parent, string $tag, ?string $value = null): DOMElement
    {
        $node = $parent->ownerDocument->createElement($tag);
        if ($value !== null) $node->appendChild($parent->ownerDocument->createTextNode($value));
        $parent->appendChild($node);
        return $node;
    }

    public static function envelope(): DOMElement
    {
        $doc = new DOMDocument('1.0', 'utf-8');
        $doc->appendChild($doc->createProcessingInstruction('qbxml', 'version="13.0"'));
        $root = $doc->appendChild($doc->createElement('QBXML'));
        $set = self::add($root, 'QBXMLMsgsRq');
        $set->setAttribute('onError', 'stopOnError');
        return $set;
    }

    public static function request(string $type, ?string $from = null, ?string $iterator = null, ?string $customer = null): string
    {
        requireSafe(in_array($type, self::READ, true), 'Operation prohibited.');
        $set = self::envelope();
        $rq = self::add($set, $type . 'QueryRq');
        $rq->setAttribute('requestID', '1');
        if ($customer !== null && in_array($type, ['Customer', 'Item', 'InventorySite', 'SalesTaxCode'], true)) {
            self::add($rq, 'ListID', $customer);
            return $set->ownerDocument->saveXML();
        }
        if (in_array($type, ['Customer', 'Item', 'SalesOrder', 'Invoice'], true)) {
            $rq->setAttribute('iterator', $iterator === null ? 'Start' : 'Continue');
            if ($iterator !== null) $rq->setAttribute('iteratorID', $iterator);
            self::add($rq, 'MaxReturned', '200');
        }
        if (in_array($type, ['Customer', 'Item', 'InventorySite', 'SalesTaxCode'], true) && !$iterator) {
            self::add($rq, 'ActiveStatus', 'All');
        }
        if ($type === 'TxnDeleted') {
            foreach (['SalesOrder', 'Invoice'] as $kind) self::add($rq, 'TxnDelType', $kind);
            if ($from) self::add(self::add($rq, 'DeletedDateRangeFilter'), 'FromDeletedDate', $from);
        }
        if (in_array($type, ['SalesOrder', 'Invoice'], true)) {
            if (!$iterator && $from) self::add(self::add($rq, 'ModifiedDateRangeFilter'), 'FromModifiedDate', $from);
            if (!$iterator && $customer !== null) self::add(self::add($rq, 'EntityFilter'), 'ListID', $customer);
            self::add($rq, 'IncludeLineItems', 'true');
            self::add($rq, 'IncludeLinkedTxns', 'true');
        }
        return $set->ownerDocument->saveXML();
    }

    public static function parse(string $xml): SimpleXMLElement
    {
        requireSafe(!preg_match('/<!DOCTYPE|<!ENTITY/i', $xml) && !str_contains($xml, "\0"), 'Unsupported XML.');
        $node = @simplexml_load_string($xml, SimpleXMLElement::class, LIBXML_NONET);
        requireSafe($node !== false && $node->getName() === 'QBXML', 'Invalid QuickBooks response.');
        return $node;
    }

    public static function transactionRequest(string $type, string $txn): string
    {
        requireSafe(in_array($type, ['SalesOrder', 'Invoice'], true) && trim($txn) !== '', 'Invalid transaction query.');
        $set = self::envelope();
        $rq = self::add($set, $type . 'QueryRq');
        $rq->setAttribute('requestID', '1');
        self::add($rq, 'TxnID', $txn);
        self::add($rq, 'IncludeLineItems', 'true');
        self::add($rq, 'IncludeLinkedTxns', 'true');
        return $set->ownerDocument->saveXML();
    }

    public static function transactionQuery(Transport $transport, string $type, string $txn): SimpleXMLElement
    {
        $rs = self::response($transport->exchange(self::transactionRequest($type, $txn)), $type);
        $ret = $rs->{$type . 'Ret'};
        requireSafe(count($rs->children()) === 1 && count($ret) === 1 &&
            count($ret->TxnID) === 1 && (string)$ret->TxnID === $txn, 'Transaction response mismatch.');
        return $ret;
    }

    public static function query(Transport $transport, string $type, ?string $from = null, ?string $iterator = null, ?string $customer = null): SimpleXMLElement
    {
        return self::response($transport->exchange(self::request($type, $from, $iterator, $customer)), $type);
    }

    private static function response(string $xml, string $type): SimpleXMLElement
    {
        $set = self::parse($xml)->QBXMLMsgsRs;
        $rs = $set->{$type . 'QueryRs'};
        requireSafe(count($set) === 1 && count($set->children()) === 1 && count($rs) === 1 &&
            (string)$rs['requestID'] === '1', 'Missing or mismatched query response.');
        $code = (string)$rs['statusCode'];
        requireSafe(
            $code === '0' || ($code === '1' && !count($rs->children()) && $type !== 'Company'),
            'QuickBooks query failed (' . (int)$code . ').'
        );
        return $rs;
    }
}
