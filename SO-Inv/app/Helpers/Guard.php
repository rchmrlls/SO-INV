<?php

declare(strict_types=1);

namespace Helpers;

final class Guard
{
    public const ORIGIN = 'http://127.0.0.1:18763';

    public static function check(bool $api): string
    {
        $secret = (string)getenv('MET_LAUNCH');
        $csrf = hash_hmac('sha256', 'MET API', $secret);
        if (
            !preg_match('/^[a-f0-9]{64}$/D', $secret)
            || !hash_equals($secret, $_SERVER['HTTP_X_MET_LAUNCH'] ?? '')
            || ($_SERVER['REMOTE_ADDR'] ?? '') !== '127.0.0.1'
            || ($_SERVER['HTTP_HOST'] ?? '') !== substr(self::ORIGIN, 7)
            || ($_SERVER['REQUEST_METHOD'] ?? '') !== ($api ? 'POST' : 'GET')
            || ($_SERVER['HTTP_ORIGIN'] ?? self::ORIGIN) !== self::ORIGIN
            || ($api && (($_SERVER['HTTP_ORIGIN'] ?? '') !== self::ORIGIN
                || ($_SERVER['CONTENT_TYPE'] ?? '') !== 'application/json'
                || !hash_equals($csrf, $_SERVER['HTTP_X_CSRF'] ?? '')))
        ) {
            http_response_code(403);
            exit;
        }
        header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'; object-src 'none'; base-uri 'none'; style-src 'self' 'unsafe-inline'; img-src 'self' data:");
        header('Cache-Control: no-store');
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: no-referrer');
        return $csrf;
    }
}
