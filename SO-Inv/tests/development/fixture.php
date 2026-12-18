<?php

declare(strict_types=1);
require dirname(__DIR__, 2) . '/app/bootstrap.php';

use Config\Database;
use Models\Cache;

requireSafe(PHP_SAPI === 'cli' && getenv('QB_ENABLE_READS') === '0' && !getenv('QB_DEV_PATH')
    && getenv('QB_IDENTITY_SHA256') === 'c39209ebc2961f2189cb585fca09c7385f69725f224b07818f68db40b5617622'
    && ((getenv('DB_CHANGE_RECORD') === 'MET-BC03-20261214' && getenv('DB_PORT') === '3307')
        || (getenv('DB_CHANGE_RECORD') === 'MET-BC15-20261214' && getenv('DB_PORT') === '3317'
            && realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__DIR__ . '/backup.php') && ($argv[1] ?? '') === 'restored')), 'Isolated synthetic scope required.');
$db = new Database();
$c = $db->company;
$api = new Controllers\Api($db);

function seedFixture(Database $db): void
{
    $c = $db->company;
    $db->atomic(function () use ($db, $c) {
        $path = hash('sha256', 'BC synthetic offline fixture' . ($c === 'c39209ebc2961f2189cb585fca09c7385f69725f224b07818f68db40b5617622' ? '' : $c));
        $found = $db->one('SELECT path_hash FROM qb_companies WHERE company=?', [$c]);
        if (!$found) $db->run("INSERT INTO qb_companies(company,name,path_hash) VALUES(?,'Synthetic offline fixture',?)", [$c, $path]);
        else requireSafe($found['path_hash'] === $path, 'Existing company collision.');
        $cache = new Cache($db);
        foreach (['Customer' => 'C1', 'Item' => 'I1', 'InventorySite' => 'W1'] as $type => $id) {
            $cache->save($type, simplexml_load_string("<Record><ListID>$id</ListID><Name>Fixture $type</Name><IsActive>true</IsActive></Record>"), uid());
        }
        if (!$db->one('SELECT txn FROM sales_orders WHERE company=? AND txn=?', [$c, 'SO1'])) {
            $cache->save('SalesOrder', simplexml_load_file(__DIR__ . '/../fixtures/order.xml'), uid());
        }
    });
}

function draftInput(string $qty = '2.5'): array
{
    return [
        'action' => 'save',
        'customer' => 'C1',
        'po' => '001',
        'txn_date' => '2026-01-02',
        'lines' => [['qty' => $qty, 'item' => 'I1', 'unit' => '']]
    ];
}
function keyFor(array $draft): array
{
    return ['draft' => $draft['draft'], 'version' => (int)$draft['version']];
}
function blocked(callable $action): void
{
    try {
        $action();
    } catch (DomainException) {
        return;
    }
    throw new RuntimeException('Expected domain rejection.');
}
