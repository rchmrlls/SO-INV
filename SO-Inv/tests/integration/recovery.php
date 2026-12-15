<?php

declare(strict_types=1);
require __DIR__ . '/xml.php';

use Services\Jobs;

$id = substr(uid(), 0, 24);
$probe = Jobs::probe($id);
validateRequest($probe);
requireSafe(substr_count($probe, $id) === 2 && !str_contains($probe, 'AddRq'), 'Unsafe recovery request.');
requireSafe(Jobs::recovery('running') === 'failed' && Jobs::recovery('sending') === 'uncertain'
    && Jobs::recovery('confirmed') === 'confirmed', 'Recovery transition.');
echo "Status-only probe schema and crash decisions checked\n";
$unknown = new QuickBooks\Mock(['<QBXML><QBXMLMsgsRs messageSetStatusCode="9002"/></QBXML>']);
requireSafe(Jobs::inspectStored($unknown, $id)['state'] === 'uncertain' && count($unknown->sent) === 1
    && !str_contains($unknown->sent[0], 'InvoiceAdd'), 'Unsafe recovery fallback.');
echo "Unknown stored response remains blocked\n";
