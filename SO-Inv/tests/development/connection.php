<?php

declare(strict_types=1);
require dirname(__DIR__, 2) . '/app/bootstrap.php';

use QuickBooks\{Desktop, SdkError};

if (PHP_SAPI !== 'cli') exit(1);
try {
    requireSafe(getenv('QB_ENABLE_READS') === '1', 'QuickBooks reads are disabled. Confirm test company access before connecting.');
    $qb = new Desktop((string)getenv('QB_DEV_PATH'), (string)getenv('QB_IDENTITY_SHA256'));
    try {
        echo "Path and both names matched. Versions: " . implode(',', $qb->versions) . "\n";
        echo 'SDK preferences ' . json_encode($qb->permissions, JSON_THROW_ON_ERROR) . PHP_EOL;
    } finally {
        $qb->close();
    }
    echo "Session and connection closed\n";
} catch (Throwable $e) {
    $reason = $e instanceof DomainException ? $e->getMessage() : SdkError::describe($e, Desktop::$stage);
    fwrite(STDERR, $reason . PHP_EOL);
    exit(2);
}
