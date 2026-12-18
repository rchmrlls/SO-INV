<?php

declare(strict_types=1);
require __DIR__ . '/fixture.php';
seedFixture($db);
foreach (['dashboard', 'settings', 'progress'] as $op) requireSafe((bool)$api->handle(['action' => $op]), 'Missing page.');
foreach (['sales-orders', 'register', 'items', 'customers', 'inventory_sites', 'tax_codes', 'drafts', 'activity', 'issues'] as $name) {
    $data = $api->handle(['action' => 'list', 'dataset' => $name, 'sort' => 'name', 'limit' => 10, 'search' => 'Fixt']);
    requireSafe(isset($data['total'], $data['rows']), 'Invalid register response.');
}
$draft = $api->handle(draftInput());
$other = new Controllers\Api(new Config\Database());
$saved = $other->handle(['action' => 'open'] + keyFor($draft));
requireSafe($saved['po'] === '001' && count($saved['lines']) === 1, 'Draft not persisted.');
$other->handle(['action' => 'cancel'] + keyFor($saved));
requireSafe($api->handle(['action' => 'open'] + keyFor($draft))['state'] === 'Cancelled', 'Cancellation failed.');
echo "MySQL offline API, nine registers, save, separate connection reopen and cancellation passed\n";
