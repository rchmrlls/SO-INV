<?php

declare(strict_types=1);

namespace QuickBooks;

final class Desktop implements Transport
{
    public static string $stage = 'preflight';
    private \COM $processor;
    private ?string $ticket = null;
    private bool $verified = false;
    private bool $attempted = false;
    public readonly string $name;
    public readonly array $versions;
    public readonly array $permissions;
    public static function approvedPath(string $path): string
    {
        $actual = realpath($path);
        requireSafe(
            $actual !== false && is_file($actual) && strcasecmp($actual, $path) === 0 &&
                hash_equals((string)getenv('QB_APPROVED_PATH_SHA256'), hash('sha256', strtolower($actual))),
            'Development path not independently pinned.'
        );
        return $actual;
    }

    public function __construct(private string $path, private string $identity, ?callable $observe = null)
    {
        self::$stage = 'preflight';
        $scope = (string)getenv('QB_SDK_ACCESS');
        requireSafe(in_array($scope, ['read-only', 'read-write'], true), 'Confirm the SDK authorization scope first.');
        requireSafe(PHP_SAPI === 'cli' && getenv('APP_ENV') === 'development' && \Config\Integration::sdkReads()
            && hash_equals(\Config\Integration::company(), $identity)
            && class_exists('COM') && preg_match('~^[A-Za-z]:[\\\\/].+\.qbw$~iD', $path)
            && realpath($path) !== false, 'Authorized development company and COM required.');
        $path = self::approvedPath($path);
        self::$stage = 'COM creation';
        $this->processor = new \COM('QBXMLRP2.RequestProcessor', null, 65001);
        self::$stage = 'OpenConnection2';
        $this->processor->OpenConnection2('', 'MET SO-INVOICE Development', 1);
        try {
            self::$stage = 'authorization request';
            $preferences = $this->processor->AuthPreferences;
            Authorization::request($preferences, $scope);
            self::$stage = 'BeginSession';
            $this->ticket = $this->processor->BeginSession($path, 2);
            requireSafe($this->ticket !== null && $this->ticket !== '', 'QuickBooks did not issue a session ticket.');
            self::$stage = 'filename verification';
            if ($observe) $observe('Verifying company');
            $actual = realpath((string)$this->processor->GetCurrentCompanyFileName($this->ticket));
            requireSafe($actual !== false && strcasecmp($actual, realpath($path)) === 0, 'Company path mismatch.');
            self::$stage = 'version discovery';
            $versions = [];
            foreach ($this->processor->QBXMLVersionsForSession($this->ticket) as $version) {
                $versions[] = (string)$version;
            }
            $this->versions = $versions;
            requireSafe(in_array('13.0', $versions, true), 'US qbXML 13.0 required.');
            self::$stage = 'permission verification';
            $this->permissions = Authorization::verify($preferences, $this->ticket, $scope);
            self::$stage = 'CompanyQuery';
            $company = Xml::query($this, 'Company')->CompanyRet;
            $this->name = (string)$company->CompanyName;
            $legal = (string)$company->LegalCompanyName;
            requireSafe(
                count($company) === 1 && $this->name !== '' && $legal !== '' &&
                    hash_equals($identity, hash('sha256', strtolower($actual) . "\n" . $this->name . "\n" . $legal)),
                'Company identity mismatch.'
            );
            self::$stage = 'company verified';
            $this->verified = true;
        } catch (\Throwable $e) {
            try {
                $this->close();
            } catch (\Throwable $cleanup) {
                if ($observe) $observe('SDK setup cleanup failed');
                throw $cleanup;
            }
            if ($observe) $observe('SDK setup connection closed');
            throw $e;
        }
    }

    public function exchange(string $xml): string
    {
        $root = Xml::parse($xml);
        $set = $root->QBXMLMsgsRq;
        requireSafe(
            count($root->children()) === 1 && count($set) === 1 && count($set->children()) === 1,
            'Unexpected message set.'
        );
        $tag = $set->children()[0]->getName();
        requireSafe(
            !isset($set['newMessageSetID']) && !isset($set['oldMessageSetID']) && in_array($tag, array_map(fn($t) => $t . 'QueryRq', Xml::READ), true)
                && ($this->verified || $tag === 'CompanyQueryRq') && $this->ticket !== null,
            'Only verified reads allowed.'
        );
        return $this->processor->ProcessRequest($this->ticket, $xml);
    }

    public function close(): void
    {
        try {
            if ($this->ticket !== null && $this->ticket !== '') $this->processor->EndSession($this->ticket);
        } finally {
            $this->ticket = null;
            $this->processor->CloseConnection();
        }
    }

    public function submitApproved(\Services\LiveInvoice $job): string
    {
        requireSafe(
            !$this->attempted && $this->verified && $this->ticket !== null &&
                getenv('QB_SDK_ACCESS') === 'read-write' && $this->permissions['readOnly'] === false,
            'Attended write permission required.'
        );
        $xml = $job->consume($this, $this->identity);
        $this->attempted = true;
        return $this->processor->ProcessRequest($this->ticket, $xml);
    }

    public function storedResponse(string $messageId): string
    {
        requireSafe($this->verified && $this->ticket !== null, 'Verified session required.');
        return $this->processor->ProcessRequest($this->ticket, \Services\Jobs::probe($messageId));
    }
}
