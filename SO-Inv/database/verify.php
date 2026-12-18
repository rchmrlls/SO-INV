<?php

declare(strict_types=1);

use Config\Database;

require dirname(__DIR__) . '/app/bootstrap.php';

requireSafe(PHP_SAPI === 'cli', 'CLI only.');
$db = new Database();
$identity = $db->one('SELECT VERSION() ver,@@version_comment vendor,@@hostname server_name,
    @@port port,@@server_uuid uuid,DATABASE() db,CURRENT_USER() db_account');
$tables = $db->all('SELECT TABLE_NAME,ENGINE,TABLE_COLLATION FROM information_schema.TABLES
    WHERE TABLE_SCHEMA=DATABASE() ORDER BY TABLE_NAME');
$sql = file_get_contents(__DIR__ . '/schema.sql');
preg_match_all('/^CREATE TABLE ([a-z_]+) /m', $sql, $m);
$names = $m[1];
sort($names);
requireSafe(count($names) === 21 && array_column($tables, 'TABLE_NAME') === $names, 'Table inventory mismatch.');
foreach ($tables as $t) {
    requireSafe($t['ENGINE'] === 'InnoDB' && $t['TABLE_COLLATION'] === 'utf8mb4_0900_bin', 'Unexpected table settings.');
}
$constraints = $db->all('SELECT CONSTRAINT_TYPE,COUNT(*) n FROM information_schema.TABLE_CONSTRAINTS
    WHERE TABLE_SCHEMA=DATABASE() GROUP BY CONSTRAINT_TYPE');
$counts = array_column($constraints, 'n', 'CONSTRAINT_TYPE');
requireSafe(
    (int)($counts['PRIMARY KEY'] ?? 0) === 21 && (int)($counts['FOREIGN KEY'] ?? 0) === substr_count($sql, 'FOREIGN KEY('),
    'Key count mismatch.'
);
$exact = $db->one("SELECT _utf8mb4'001' COLLATE utf8mb4_0900_bin <> _utf8mb4'1' zeros_ok,
    _utf8mb4'A' COLLATE utf8mb4_0900_bin <> _utf8mb4'a' case_ok,
    _utf8mb4'A' COLLATE utf8mb4_0900_bin <> _utf8mb4'A ' spaces_ok");
requireSafe(!in_array(0, array_values($exact)), 'PO comparison mismatch.');
$indexes = $db->all('SELECT TABLE_NAME,INDEX_NAME,NON_UNIQUE,GROUP_CONCAT(COLUMN_NAME ORDER BY SEQ_IN_INDEX) column_list
    FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE()
    GROUP BY TABLE_NAME,INDEX_NAME,NON_UNIQUE ORDER BY TABLE_NAME,INDEX_NAME');
requireSafe(
    count(array_filter($indexes, static fn($index) =>
    $index['TABLE_NAME'] === 'qb_jobs' && $index['INDEX_NAME'] === 'one_active_post' && !(int)$index['NON_UNIQUE'])) === 1,
    'Posting uniqueness missing.'
);
$history = $db->all('SELECT version,checksum,installed FROM schema_migrations');
echo json_encode(compact('identity', 'tables', 'constraints', 'indexes', 'exact', 'history'), JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT), PHP_EOL;
