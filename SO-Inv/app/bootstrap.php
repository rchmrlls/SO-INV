<?php

declare(strict_types=1);

date_default_timezone_set('UTC');
ini_set('display_errors', '0');
spl_autoload_register(static function (string $class): void {
    if (preg_match('/^[A-Za-z]+\\\\[A-Za-z]+$/D', $class)) {
        $file = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';
        if (is_file($file)) require_once $file;
    }
});

function requireSafe(bool $condition, string $message): void
{
    if (!$condition) throw new DomainException($message);
}

function uid(): string
{
    return bin2hex(random_bytes(16));
}
