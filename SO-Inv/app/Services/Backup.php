<?php

declare(strict_types=1);

namespace Services;

use Config\Database;

final class Backup
{
    private string $key;
    private string $directory;
    private array $tables;

    public function __construct(private Database $db)
    {
        $key = (string)getenv('BACKUP_KEY_HEX');
        $dir = (string)getenv('BACKUP_DIR');
        $path = realpath($dir);
        requireSafe(preg_match('/^[a-f0-9]{64}$/Di', $key) && $dir !== '' && $path && is_dir($path)
            && preg_match('~^[A-Z]:\\\\~i', $path) && !str_contains(strtolower($path), '\\htdocs')
            && !str_starts_with(strtolower($path), strtolower(dirname(__DIR__, 2))), 'Private backup configuration required.');
        $this->key = hex2bin($key);
        $this->directory = $path;
        preg_match_all('/^CREATE TABLE ([a-z_]+) /m', file_get_contents(dirname(__DIR__, 2) . '/database/schema.sql'), $m);
        $this->tables = array_values(array_diff($m[1], ['schema_migrations']));
        requireSafe(count($this->tables) === 20, 'Schema inventory mismatch.');
    }

    public static function seal(string $key, string $context, array $value): string
    {
        $iv = random_bytes(12);
        $cipher = openssl_encrypt(json_encode($value, JSON_THROW_ON_ERROR), 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag, $context);
        requireSafe($cipher !== false, 'Backup encryption failed.');
        return base64_encode($iv . $tag . $cipher);
    }

    public static function open(string $key, string $context, string $line): array
    {
        $raw = base64_decode(trim($line), true);
        requireSafe($raw !== false && strlen($raw) > 28, 'Invalid archive.');
        $json = openssl_decrypt(substr($raw, 28), 'aes-256-gcm', $key, OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16), $context);
        requireSafe($json !== false, 'Archive authentication failed.');
        return json_decode($json, true, 64, JSON_THROW_ON_ERROR);
    }

    private function context(string $id, int $index): string
    {
        return $this->db->company . Database::digest() . $id . '-' . $index;
    }

    public function create(): array
    {
        $id = uid();
        $path = $this->directory . '/' . $id . '.met';
        $file = fopen($path . '.partial', 'xb');
        requireSafe((bool)$file, 'Backup path unavailable.');
        $n = 0;
        $write = function (array $data) use ($id, $file, &$n) {
            $line = self::seal($this->key, $this->context($id, $n++), $data) . "\n";
            requireSafe(fwrite($file, $line) === strlen($line), 'Incomplete backup.');
        };
        try {
            $this->db->run('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
            $this->db->atomic(function () use ($write) {
                requireSafe((bool)$this->db->one('SELECT company FROM qb_companies WHERE company=?', [$this->db->company]), 'Company unavailable.');
                foreach ($this->tables as $table) {
                    $rows = $this->db->run("SELECT * FROM $table WHERE company=?", [$this->db->company]);
                    while ($row = $rows->fetch()) $write([$table, $row]);
                }
            });
            $write(['end']);
            requireSafe(fflush($file) && fsync($file), 'Backup flush failed.');
        } finally {
            fclose($file);
        }
        $read = 0;
        foreach ($this->records($id, $path . '.partial') as $_) $read++;
        requireSafe($read + 1 === $n && !file_exists($path) && rename($path . '.partial', $path), 'Backup publication failed.');
        return ['file' => $id . '.met'];
    }

    private function records(string $id, string $path): \Generator
    {
        $file = fopen($path, 'rb');
        requireSafe((bool)$file, 'Archive missing.');
        try {
            $n = 0;
            $scope = false;
            while (($line = fgets($file)) !== false) {
                $data = self::open($this->key, $this->context($id, $n++), $line);
                if ($data === ['end']) {
                    requireSafe($scope && fgetc($file) === false && feof($file), 'Invalid archive end.');
                    return;
                }
                [$table, $row] = $data;
                requireSafe(in_array($table, $this->tables, true) && $row['company'] === $this->db->company, 'Unexpected backup scope.');
                if ($table === 'qb_companies') $scope = true;
                foreach (array_keys($row) as $key) requireSafe((bool)preg_match('/^[a-z_]+$/D', $key), 'Invalid column.');
                yield [$table, $row];
            }
            throw new \DomainException('Incomplete backup.');
        } finally {
            fclose($file);
        }
    }

    public function restore(string $id): void
    {
        requireSafe(
            PHP_SAPI === 'cli' && getenv('DB_CHANGE_RECORD') && preg_match('/^[0-9a-f]{32}$/D', $id),
            'Approved offline restore required.'
        );
        $db = $this->db;
        requireSafe((int)$db->one("SELECT GET_LOCK('met_so_invoice_dev_worker',0) acquired")['acquired'] === 1, 'Stop worker first.');
        try {
            $db->atomic(function () use ($db, $id) {
                foreach ($this->tables as $table) requireSafe(!$db->one("SELECT 1 FROM $table LIMIT 1 FOR UPDATE"), 'Restore requires empty tables.');
                foreach ($this->records($id, $this->directory . '/' . $id . '.met') as [$table, $row]) {
                    $fields = implode(',', array_keys($row));
                    $params = implode(',', array_fill(0, count($row), '?'));
                    $db->run("INSERT INTO $table ($fields) VALUES ($params)", array_values($row));
                }
                $db->run('UPDATE qb_companies SET restored=1,verified_at=NULL WHERE company=?', [$db->company]);
                requireSafe((bool)$db->one(
                    'SELECT company FROM qb_companies WHERE company=? AND restored=1 AND verified_at IS NULL',
                    [$db->company]
                ), 'Missing restore hold.');
            });
        } finally {
            $db->one("SELECT RELEASE_LOCK('met_so_invoice_dev_worker')");
        }
    }
}
