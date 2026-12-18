<?php

declare(strict_types=1);

namespace Config;

final class Integration
{
    private const PREFIX = 'feedface0000';

    public static function mock(): bool
    {
        $mode = getenv('MET_MODE');
        requireSafe(in_array($mode, [false, '', 'sdk', 'mock'], true), 'Invalid integration mode.');
        return $mode === 'mock';
    }

    public static function company(): string
    {
        $identity = (string)getenv('QB_IDENTITY_SHA256');
        if (!self::mock()) {
            requireSafe(!str_starts_with($identity, self::PREFIX) && !getenv('MET_MOCK_SET'), 'Mock scope unavailable in SDK mode.');
            return $identity;
        }
        $set = (string)(getenv('MET_MOCK_SET') ?: 'desktop');
        requireSafe(getenv('APP_ENV') === 'development' && getenv('QB_ENABLE_READS') === '0'
            && !$identity && !getenv('QB_DEV_PATH') && !getenv('QB_APPROVED_PATH_SHA256')
            && preg_match('/^(desktop|check-[0-9a-f]{32})$/D', $set), 'Mixed integration settings prohibited.');
        return self::PREFIX . substr(hash('sha256', 'MET synthetic v1/' . $set), strlen(self::PREFIX));
    }

    public static function workflow(): bool
    {
        return getenv('MET_MODE') === 'sdk' && (bool)getenv('MET_RUNTIME')
            && (bool)preg_match('/^MVP-Workflow-[a-f0-9]{32}$/D', (string)getenv('DB_CHANGE_RECORD'));
    }

    public static function cached(): bool
    {
        return getenv('MET_MODE') === 'sdk' && getenv('QB_ENABLE_READS') === '0'
            && (bool)getenv('MET_RUNTIME');
    }

    public static function sdkReads(): bool
    {
        return !self::mock() && getenv('MET_MODE') === 'sdk' && getenv('QB_ENABLE_READS') === '1'
            && in_array(getenv('QB_SDK_ACCESS'), ['read-only', 'read-write'], true)
            && (bool)getenv('QB_DEV_PATH') && preg_match('/^[a-f0-9]{64}$/D', (string)getenv('QB_APPROVED_PATH_SHA256'))
            && preg_match('/^[a-f0-9]{64}$/D', self::company());
    }

    public static function marker(string $company): string
    {
        return hash('sha256', 'MET Mock Mode/' . $company);
    }
}
