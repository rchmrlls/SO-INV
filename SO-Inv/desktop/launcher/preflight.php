<?php

declare(strict_types=1);
require dirname(__DIR__, 2) . '/app/bootstrap.php';
try {
    requireSafe(PHP_SAPI === 'cli' && PHP_VERSION_ID >= 80200 && PHP_VERSION_ID < 90000, 'Unsupported runtime.');
    foreach (['pdo_mysql', 'bcmath', 'dom', 'SimpleXML', 'openssl', 'mbstring'] as $module) {
        requireSafe(extension_loaded($module), 'Missing required PHP extension.');
    }
    new Config\Database();
    echo "READY\n";
} catch (Throwable) {
    fwrite(STDERR, "Development configuration, schema or database unavailable.\n");
    exit(2);
}
