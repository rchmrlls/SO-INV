<?php

declare(strict_types=1);

namespace Models;

use Config\{Database, Integration};
use QuickBooks\{MockCompany, Xml, LinkedInvoice};

final class MockLedger
{
    public function __construct(private Database $db)
    {
        requireSafe(
            PHP_SAPI === 'cli' && $db->mock && Integration::mock() && $db->company === Integration::company()
                && (int)$db->one("SELECT IS_USED_LOCK('met_so_invoice_dev_worker')=CONNECTION_ID() held")['held'] === 1,
            'Isolated simulation worker required.'
        );
    }

    public function initialize(): void
    {
        $db = $this->db;
        $marker = Integration::marker($db->company);
        $row = $db->one('SELECT path_hash FROM qb_companies WHERE company=?', [$db->company]);
        if (!$row) {
            $db->run(
                "INSERT INTO qb_companies(company,name,path_hash) VALUES(?,'Mock Mode - synthetic company',?)",
                [$db->company, $marker]
            );
        } else {
            requireSafe(hash_equals($marker, $row['path_hash']), 'Mock company mismatch.');
        }
    }

    // Rebuild synthetic balances from completed linked requests, never from invoice totals.
    public function transport(?array $job = null): MockCompany
    {
        $history = $this->db->all("SELECT j.message_id, l.request, l.request_hash, COALESCE(l.response,l.recovery_response) reply
            FROM qb_jobs j LEFT JOIN qb_request_logs l USING(company,operation)
            WHERE j.company=? AND j.kind='post' AND j.state='done' ORDER BY j.created,j.operation", [$this->db->company]);
        $used = $invoices = [];
        foreach ($history as $entry) {
            $result = LinkedInvoice::outcome($entry['reply']);
            $set = Xml::parse($entry['request'])->QBXMLMsgsRq;
            requireSafe(
                hash_equals($entry['request_hash'], hash('sha256', $entry['request']))
                    && (string)$set['newMessageSetID'] === $entry['message_id']
                    && $result['state'] === 'confirmed' && $result['txn'] === 'SIM-' . $entry['message_id'],
                'Simulation history is incomplete.'
            );
            foreach ($set->InvoiceAddRq->InvoiceAdd->InvoiceLineAdd as $line) {
                $id = (string)$line->LinkToTxn->TxnID;
                $used[$id] = bcadd($used[$id] ?? '0', (string)$line->Quantity, 10);
            }
            $invoices[] = Xml::parse($entry['reply'])->QBXMLMsgsRs->InvoiceAddRs->InvoiceRet->asXML();
        }
        return new MockCompany($used, $invoices, $job);
    }
}
