<?php

declare(strict_types=1);

use Services\Backup;

require __DIR__ . '/fixture.php';
$check = ($argv[1] ?? '') === 'restored';
$archive = new Backup($db);
if (!$check) {
    requireSafe(($argv[1] ?? '') === 'create' && getenv('DB_PORT') === '3307', 'Source required.');
    echo $archive->create()['file'] . PHP_EOL;
} else {
    requireSafe(
        getenv('DB_PORT') === '3317' && $db->one('SELECT company FROM qb_companies WHERE company=? AND restored=1 AND verified_at IS NULL', [$c]),
        'Restore hold missing.'
    );
    try {
        $archive->restore($argv[2]);
        throw new RuntimeException('Nonempty destination admitted.');
    } catch (DomainException $e) {
        requireSafe($e->getMessage() === 'Restore requires empty tables.', 'Unexpected refusal.');
    }
}
$tables = $db->all("SELECT TABLE_NAME t FROM information_schema.tables WHERE table_schema=DATABASE() AND TABLE_NAME<>'schema_migrations' ORDER BY TABLE_NAME");
requireSafe(count($tables) === 20, 'Table count.');
$proof = [];
$total = 0;
foreach ($tables as ['t' => $table]) {
    requireSafe((bool)preg_match('/^[a-z_]+$/D', $table), 'Unexpected name.');
    $proof[$table] = [];
    foreach ($db->all("SELECT * FROM $table WHERE company=?", [$c]) as $row) {
        if ($table === 'qb_companies') unset($row['restored'], $row['verified_at']);
        $proof[$table][] = hash('sha256', json_encode($row, JSON_THROW_ON_ERROR));
        $total++;
    }
    sort($proof[$table]);
}
echo $total . ' rows across 20 tables ' . hash('sha256', json_encode($proof, JSON_THROW_ON_ERROR)) . PHP_EOL;
