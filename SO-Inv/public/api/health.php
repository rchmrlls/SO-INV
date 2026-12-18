<?php

declare(strict_types=1);
$nonce = $_GET['n'] ?? '';
$key = (string)getenv('MET_LAUNCH');
if (($_SERVER['REMOTE_ADDR'] ?? '') !== '127.0.0.1' || ($_SERVER['HTTP_HOST'] ?? '') !== '127.0.0.1:18763'
    || !is_string($nonce) || !preg_match('/^[a-f0-9]{32}$/D', $nonce) || !preg_match('/^[a-f0-9]{64}$/D', $key)
) {
    http_response_code(403);
    exit;
}
header('Cache-Control: no-store');
echo base64_encode(hash_hmac('sha256', 'ready:' . $nonce, $key, true));
