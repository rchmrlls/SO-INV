<?php

declare(strict_types=1);
require dirname(__DIR__, 2) . '/app/bootstrap.php';
$sql = file_get_contents(dirname(__DIR__, 2) . '/database/schema.sql');
requireSafe(substr_count($sql, 'CREATE TABLE ') === 21 && substr_count($sql, 'ENGINE=InnoDB') === 21
    && !preg_match('/\b(DOUBLE|FLOAT|DROP|TRUNCATE|USE)\b/i', $sql), 'Unsafe DDL.');
putenv('APP_ENV=production');
try {
    new Config\Database();
    throw new RuntimeException('Expected environment rejection.');
} catch (DomainException $e) {
    echo "Static 21-table and production guard checks passed\n";
}
preg_match_all('/^CREATE TABLE ([a-z_]+) /m',$sql,$names);
requireSafe(count(array_unique($names[1]))===21 && substr_count($sql,'COLLATE=utf8mb4_0900_bin')===21
    && substr_count($sql,'PRIMARY KEY')===21 && str_contains($sql,'UNIQUE(company,draft,version)')
    && str_contains($sql,'message_id CHAR(24) UNIQUE'),'Schema key or collation drift.');
foreach (['DB_PORT=3306','DB_HOST=example.invalid','DB_NAME=met_so_invoice','DB_CHANGE_RECORD='] as $invalid) {
    foreach (['APP_ENV=development','DB_HOST=127.0.0.1','DB_SERVER_NAME=fixture','DB_PORT=3307','DB_CHANGE_RECORD=fixture',
        'DB_NAME=met_so_invoice_dev','DB_UUID=00000000-0000-0000-0000-000000000000',
        'DB_USER=fixture','DB_PASSWORD=fixture','QB_IDENTITY_SHA256='.str_repeat('0',64),$invalid] as $entry) putenv($entry);
    try {
        new Config\Database();
        throw new RuntimeException('Unexpected target accepted.');
    } catch (DomainException) {}
}
echo "Static keys, collations and four pre-connect guard checks passed\n";
