<?php

declare(strict_types=1);
require dirname(__DIR__) . '/app/bootstrap.php';
requireSafe(PHP_SAPI === 'cli' && ($argv[1] ?? '') === '--approved-empty-dev', 'Offline approval required.');
(new Services\Backup(new Config\Database()))->restore($argv[2] ?? '');
echo "Restored with posting locked. Full sync and reconciliation required.\n";
