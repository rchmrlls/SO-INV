<?php

declare(strict_types=1);

use Config\Database;

require dirname(__DIR__, 2) . '/app/bootstrap.php';

requireSafe(PHP_SAPI === 'cli' && ($argv[1] ?? '') === '--approved-empty-dev'
    && getenv('DB_CHANGE_RECORD'), 'Document target and backup review before install.');
$db = new Database(true);
requireSafe(!$db->all('SHOW TABLES'), 'Only an empty approved development schema is allowed.');
$schema = trim(file_get_contents(dirname(__DIR__) . '/schema.sql'));
$statements = array_filter(array_map('trim', explode(';', $schema)));
requireSafe(count($statements) === 21, 'Unexpected schema.');
foreach ($statements as $sql) {
    requireSafe(str_starts_with($sql, 'CREATE TABLE '), 'Unexpected migration.');
}
foreach ($statements as $sql) $db->run($sql);
$db->run('INSERT INTO schema_migrations(version,checksum) VALUES(1,?)', [Database::digest()]);
