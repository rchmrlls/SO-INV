<?php

declare(strict_types=1);
require dirname(__DIR__, 2) . '/app/bootstrap.php';

use QuickBooks\SdkError;

$cases = [
    [0x80020009, '<b>Source</b> A modal dialog box is showing in QuickBooks.', 'dialog is blocking'],
    [0x80020009, '0x8004051f', '80020009 / 8004051F'],
    [0x80040414, '', 'dialog is blocking'],
    [0x80040418, '', 'MET SO-INVOICE Development'],
    [0x80042580, '', 'before its first connection'],
    [0x80020009, '80042587', '80020009 / 80042587'],
    [0x80020009, 'Begin Session error = 80042585', '80020009 / 80042585'],
    [0x80020009, 'This application is not allowed to log in automatically', 'Leave automatic login off'],
    [0x80020009, 'Access denied by user', 'declined access'],
    [0x80020009, 'Begin Session error = 80042580', '80020009 / 80042580'],
    [0x80020009, 'This application has not accessed this QuickBooks data file before.', 'before its first connection'],
    [0x8004041A, '', 'administrator'],
    [-2147220470, '', 'different company'], // 0x8004040A as signed HRESULT
    [0x80020009, 'Access denied', 'Windows file access'],
    [0x80020009, 'File is read-only', 'attributes unchanged'],
    [0x80020009, '0x80040410', 'file mode'],
    [0x80020009, 'Certificate status unknown', 'cause is unconfirmed'],
];
foreach ($cases as [$code, $description, $expected]) {
    $error = new RuntimeException($description . ' D:\Private\Example.qbw <private/>', $code);
    $message = SdkError::describe($error, 'BeginSession');
    requireSafe(str_contains($message, $expected) && str_starts_with($message, 'Opening the QuickBooks company'),
        'Unexpected explanation for ' . sprintf('%08X', $code & 0xffffffff));
    requireSafe(strlen($message) <= 255 && !preg_match('/private|\.qbw|[<>]/i', $message), 'Unsafe job result.');
}
echo "SDK error explanations, privacy and storage limits checked\n";
