<?php

declare(strict_types=1);

namespace QuickBooks;

final class Authorization
{
    private const UNATTENDED_OPTIONAL = 2;
    private const PERSONAL_DATA_NOT_NEEDED = 3;

    public static function request(object $preferences, string $scope): void
    {
        requireSafe(in_array($scope, ['read-only', 'read-write'], true), 'Confirm the SDK authorization scope first.');
        $preferences->PutIsReadOnly($scope === 'read-only');
        // QuickBooks leaves the attended choice to the administrator.
        $preferences->PutUnattendedModePref(self::UNATTENDED_OPTIONAL);
        $preferences->PutPersonalDataPref(self::PERSONAL_DATA_NOT_NEEDED);
    }

    public static function verify(object $preferences, string $ticket, string $scope): array
    {
        $obeyed = $preferences->WasAuthPreferencesObeyed($ticket);
        $readOnly = $preferences->GetIsReadOnly($ticket);
        $unattended = $preferences->GetUnattendedModePref($ticket);
        $personal = $preferences->GetPersonalDataPref($ticket);
        requireSafe($obeyed === true && is_bool($readOnly), 'QuickBooks did not confirm the requested permissions.');
        requireSafe($readOnly || $scope === 'read-write', 'QuickBooks access exceeds the requested read-only scope.');
        requireSafe($unattended === self::UNATTENDED_OPTIONAL, 'Check the QuickBooks automatic login preference.');
        requireSafe($personal === self::PERSONAL_DATA_NOT_NEEDED, 'Check the QuickBooks personal data preference.');
        return compact('obeyed', 'readOnly', 'unattended', 'personal');
    }
}
