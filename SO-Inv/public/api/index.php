<?php

declare(strict_types=1);
require dirname(__DIR__, 2) . '/app/bootstrap.php';
Helpers\Guard::check(true);
header('Content-Type: application/json');
try {
    $payload = json_decode(file_get_contents('php://input', false, null, 0, 131073), true, 20, JSON_THROW_ON_ERROR);
    requireSafe(is_array($payload), 'Invalid input.');
    $api = new Controllers\Api(new Config\Database());
    echo json_encode($api->handle($payload), JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode(['error' => $e instanceof DomainException ? $e->getMessage() : 'Operation unavailable. Check local configuration and logs.']);
}
