<?php

declare(strict_types=1);
require dirname(__DIR__, 2) . '/app/bootstrap.php';

use Services\Backup;

$key = random_bytes(32);
$record = ['test', ['qty' => '1.001']];
$line = Backup::seal($key, 'a-1', $record);
requireSafe(Backup::open($key, 'a-1', $line) === $record, 'Backup mismatch.');
try {
    Backup::open($key, 'a-2', $line);
    throw new RuntimeException('Reordered record accepted.');
} catch (DomainException) {
}
echo "In-memory encryption round trip and reordered record rejection passed\n";

foreach ([[random_bytes(32),$line],[$key,substr($line,0,-8)]] as [$badKey,$data]) {
    try {
        Backup::open($badKey,'a-1',$data);
        throw new RuntimeException('Invalid archive accepted.');
    } catch (DomainException) {
    }
}
echo "Wrong key and truncated record rejected\n";
