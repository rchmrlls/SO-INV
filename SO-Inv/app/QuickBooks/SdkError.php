<?php

declare(strict_types=1);

namespace QuickBooks;

final class SdkError
{
    // Only fixed text and numeric codes may reach job records or the desktop.
    public static function describe(\Throwable $error, string $stage): string
    {
        $step = match ($stage) {
            'COM creation' => 'Starting the QuickBooks connector',
            'OpenConnection2' => 'Connecting to QuickBooks',
            'authorization request' => 'Requesting QuickBooks permissions',
            'permission verification' => 'Checking QuickBooks permissions',
            'BeginSession' => 'Opening the QuickBooks company',
            'filename verification' => 'Checking the company file',
            'version discovery' => 'Checking qbXML support',
            'CompanyQuery' => 'Checking the company identity',
            'company verified' => 'Reading or closing the QuickBooks session',
            default => 'Checking the QuickBooks setup',
        };
        $outer = sprintf('%08X', $error->getCode() & 0xffffffff);
        $text = strip_tags($error->getMessage());
        $code = preg_match('/\b(?:0x)?(80040[45][0-9a-f]{2}|8004258[057])\b/i', $text, $match)
            ? strtoupper($match[1]) : $outer;
        $hint = match ($code) {
            '8004040A' => 'A different company is open. Compare the F2 file location with the approved test path.',
            '80040410', '80040422' => 'The company file mode conflicts with this session. Ask the administrator to review it.',
            '80040414', '8004051F' => self::DIALOG,
            '80040418', '80042580' => self::FIRST_ACCESS,
            '80042585' => self::ATTENDED,
            '80042587' => self::DENIED,
            '8004041A', '80040420' => self::PERMISSION,
            '80040419', '8004041E' => 'QuickBooks reported a certificate problem. Ask the administrator to review the application details.',
            '8004041B' => 'QuickBooks could not lock the company file. Check for another operation in progress.',
            '80040408', '8004041D' => 'Check that the approved company is open in QuickBooks in this Windows session. Leave automatic login off.',
            default => match (true) {
                (bool)preg_match('/not allowed to log in automatically/i', $text) => self::ATTENDED,
                (bool)preg_match('/access denied by (the )?user/i', $text) => self::DENIED,
                (bool)preg_match('/\bmodal\b|dialog (box )?is (open|showing)/i', $text) => self::DIALOG,
                (bool)preg_match('/has not accessed.*before|first time/i', $text) => self::FIRST_ACCESS,
                (bool)preg_match('/different.*company|another.*company/i', $text) =>
                'Check that the open file matches the approved test path in F2.',
                (bool)preg_match('/administrator|not authori[sz]ed|permission to access|denied access/i', $text) => self::PERMISSION,
                (bool)preg_match('/read.only/i', $text) => 'Check file access with the administrator. Leave file attributes unchanged.',
                (bool)preg_match('/single.user|multi.user/i', $text) => 'Ask the administrator to check the company file mode.',
                (bool)preg_match('/access denied/i', $text) => 'Access was denied. Check Windows file access and QuickBooks permissions.',
                (bool)preg_match('/already.*open/i', $text) => 'Check the company already open in QuickBooks against the approved path.',
                (bool)preg_match('/not open|could not start|cannot open|could not open/i', $text) =>
                'Check that the approved company is open in the same Windows session.',
                default => 'Check the open company, any QuickBooks dialogs and the SDK log. The cause is unconfirmed.',
            },
        };
        $codes = $code === $outer ? $outer : "$outer / $code";
        return "$step failed ($codes). $hint";
    }

    private const ATTENDED = 'QuickBooks denied automatic login. Open the approved company in this Windows session and verify its path in F2. Leave automatic login off.';
    private const DIALOG = 'A QuickBooks dialog is blocking access. Close Product Information, Preferences or other open dialogs without changing settings.';
    private const FIRST_ACCESS = 'Authorization required. The QuickBooks administrator must approve MET SO-INVOICE Development for this test file before its first connection. Leave the Excel entries unchanged.';
    private const DENIED = 'QuickBooks reported that the user declined access. Ask the administrator to review the request before trying again.';
    private const PERMISSION = 'Ask the QuickBooks administrator to verify access for MET SO-INVOICE Development on this test file. Leave other entries unchanged.';
}
