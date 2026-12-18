<?php

declare(strict_types=1);

namespace Config;

use PDO;

final class Database
{
    private PDO $db;
    public readonly string $company;
    public readonly bool $mock;

    public function __construct(bool $install = false)
    {
        $name = getenv('DB_NAME');
        $user = (string)getenv('DB_USER');
        $port = (int)getenv('DB_PORT');
        $this->mock = Integration::mock();
        $this->company = Integration::company();
        requireSafe(getenv('APP_ENV') === 'development' && $name === 'met_so_invoice_dev'
            && ctype_digit((string)getenv('DB_PORT')) && $port > 0 && $port < 65536 && $port !== 3306
            && getenv('DB_HOST') === '127.0.0.1' && getenv('DB_SERVER_NAME') && getenv('DB_CHANGE_RECORD') && preg_match('/^[a-z][a-z0-9_]+$/D', $user)
            && $user !== 'root' && getenv('DB_PASSWORD') && preg_match('/^[a-f0-9]{64}$/D', $this->company)
            && preg_match('/^[a-f0-9]{8}-(?:[a-f0-9]{4}-){3}[a-f0-9]{12}$/D', (string)getenv('DB_UUID'))
            && (!$install || PHP_SAPI === 'cli'), 'Development configuration required.');
        if (Integration::cached() || Integration::workflow()) {
            requireSafe($port === 3307 && (!getenv('MET_APPROVED_INVOICE_SHA256') && !getenv('QB_SDK_ACCESS')
                || (Integration::workflow() && PHP_SAPI === 'cli' && getenv('QB_SDK_ACCESS') === 'read-write')),
                'Invalid cached desktop configuration.');
        }
        $this->db = new PDO(
            "mysql:host=127.0.0.1;port=$port;dbname=$name;charset=utf8mb4",
            $user,
            getenv('DB_PASSWORD'),
            [
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::MYSQL_ATTR_MULTI_STATEMENTS => false,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
        $r = $this->one('SELECT DATABASE() db, VERSION() ver, @@server_uuid uuid, @@port port,
            @@version_comment vendor, @@hostname server_name, CURRENT_USER() account, @@bind_address binding, @@session.sql_mode modes, CURRENT_ROLE() roles');
        requireSafe($r['db'] === $name && preg_match('/^8\.4\.\d+/', $r['ver'])
            && str_starts_with($r['vendor'], 'MySQL Community Server') && !str_contains(strtolower($r['ver']), 'mariadb')
            && strcasecmp($r['server_name'], getenv('DB_SERVER_NAME')) === 0
            && str_starts_with($this->db->getAttribute(PDO::ATTR_CONNECTION_STATUS), '127.0.0.1 via TCP/IP')
            && $r['uuid'] === getenv('DB_UUID') && (int)$r['port'] === $port
            && in_array($r['account'], ["$user@localhost", "$user@127.0.0.1"], true)
            && $r['binding'] === '127.0.0.1' && $r['roles'] === 'NONE'
            && str_contains($r['modes'], 'STRICT_'), 'Database identity or mode mismatch.');
        $required = $install ? ['SELECT', 'INSERT', 'CREATE', 'INDEX', 'REFERENCES'] : ['SELECT', 'INSERT', 'UPDATE', 'DELETE'];
        $granted = [];
        foreach ($this->all('SHOW GRANTS') as $row) {
            $grant = reset($row);
            // A raw underscore in a database-level GRANT may match other schemas.
            if (preg_match('/^GRANT USAGE ON \*\.\* TO [^ ]+$/D', $grant)) continue;
            requireSafe(str_contains($grant, ' ON `met\\_so\\_invoice\\_dev`.* TO '), 'Require escaped schema-only grants.');
            $grant = str_replace('\\_', '_', $grant);
            $allowed = $install ? 'SELECT|INSERT|CREATE|INDEX|REFERENCES' : 'SELECT|INSERT|UPDATE|DELETE';
            requireSafe((bool)preg_match("/^GRANT (?:$allowed)(?:, (?:$allowed))* ON " .
                "\x60met_so_invoice_dev\x60\.\* TO [^ ]+$/D", $grant), 'Review database grants.');
            $granted = array_merge($granted, explode(', ', substr(explode(' ON ', $grant, 2)[0], 6)));
        }
        requireSafe(!array_diff($required, $granted), 'Missing required schema grants.');
        $this->run("SET SESSION time_zone = '+00:00'");
        if (!$install) {
            $versions = $this->all('SELECT version,checksum FROM schema_migrations');
            requireSafe(count($versions) === 1 && (int)$versions[0]['version'] === 1 &&
                hash_equals(self::digest(), $versions[0]['checksum']), 'Schema mismatch.');
            if (Integration::cached() || Integration::workflow()) {
                $this->run('SET SESSION TRANSACTION READ ONLY');
                $pin = json_decode(file_get_contents(dirname(__DIR__, 2) . '/desktop/actual.local.json'), true, 8, JSON_THROW_ON_ERROR);
                $path = (string)getenv('QB_DEV_PATH');
                $hash = hash('sha256', strtolower($path));
                requireSafe($r['ver'] === '8.4.13' && $pin['uuid'] === $r['uuid'] && $pin['path'] === $path
                    && $pin['pathHash'] === $hash && $hash === getenv('QB_APPROVED_PATH_SHA256')
                    && $pin['identity'] === $this->company
                    && hash('sha256', strtolower($path) . "\n" . $pin['name'] . "\n" . $pin['legal']) === $this->company
                    && $this->one("SELECT 1 FROM qb_companies c WHERE company=? AND name=? AND path_hash=?
                        AND restored=0 AND verified_at IS NOT NULL AND EXISTS
                        (SELECT 1 FROM qb_jobs j WHERE j.company=c.company AND kind='full' AND state='done')",
                        [$this->company, $pin['name'], $hash]), 'Verified QuickBooks cache unavailable. Check the company and database.');
            }
            if ($this->mock) {
                $existing = $this->one('SELECT path_hash FROM qb_companies WHERE company=?', [$this->company]);
                requireSafe(!$existing || hash_equals(Integration::marker($this->company), $existing['path_hash']), 'Mock company marker mismatch.');
            }
        }
    }

    public static function digest(): string
    {
        return hash('sha256', str_replace("\r\n", "\n", file_get_contents(dirname(__DIR__, 2) . '/database/schema.sql')));
    }

    public function run(string $sql, array $args = []): \PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($args);
        return $stmt;
    }

    public function all(string $sql, array $args = []): array
    {
        return $this->run($sql, $args)->fetchAll();
    }

    public function one(string $sql, array $args = []): ?array
    {
        return $this->run($sql, $args)->fetch() ?: null;
    }

    public function atomic(callable $action, ?callable $observe = null): mixed
    {
        requireSafe($this->db->beginTransaction(), 'Transaction unavailable.');
        try {
            if ($observe) $observe('Transaction started');
            $result = $action();
            if ($observe) $observe('Commit requested');
            requireSafe($this->db->commit(), 'Commit acknowledgement unavailable.');
            if ($observe) $observe('Commit acknowledged');
            return $result;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction() && $this->db->rollBack() && $observe) $observe('Rollback acknowledged');
            throw $e;
        }
    }
}
