<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/bootstrap.php';

use QuickBooks\Authorization;

$preferences = new class {
    public array $settings = [];
    public array $actual = [true, false, 2, 3];
    public function PutIsReadOnly(bool $value): void { $this->settings[] = $value; }
    public function PutUnattendedModePref(int $value): void { $this->settings[] = $value; }
    public function PutPersonalDataPref(int $value): void { $this->settings[] = $value; }
    public function __call(string $method, array $args): mixed {
        if ($args !== ['fixture']) throw new LogicException('Incorrect ticket.');
        return $this->actual[match ($method) {
            'WasAuthPreferencesObeyed' => 0, 'GetIsReadOnly' => 1,
            'GetUnattendedModePref' => 2, 'GetPersonalDataPref' => 3,
        }];
    }
};
$reject = static function (callable $action): void {
    try { $action(); } catch (DomainException) { return; }
    throw new LogicException('Unsafe scope accepted.');
};
$reject(fn() => Authorization::request($preferences, ''));
foreach (['read-only', 'read-write'] as $scope) {
    Authorization::request($preferences, $scope);
    requireSafe($preferences->settings === [$scope === 'read-only', 2, 3], 'Unexpected preferences.');
    $preferences->settings = [];
    $preferences->actual = [true, true, 2, 3];
    requireSafe(Authorization::verify($preferences, 'fixture', $scope)['readOnly'], 'Lost narrower grant.');
}
$preferences->actual = [true, false, 2, 3];
requireSafe(!Authorization::verify($preferences, 'fixture', 'read-write')['readOnly'], 'Invalid grant.');
$reject(fn() => Authorization::verify($preferences, 'fixture', 'read-only'));
foreach ([[false, false, 2, 3], [true, false, 1, 3], [true, false, 2, 2]] as $actual) {
    $preferences->actual = $actual;
    $reject(fn() => Authorization::verify($preferences, 'fixture', 'read-write'));
}
echo "SDK preference requests and grants checked\n";
