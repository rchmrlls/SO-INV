<?php

declare(strict_types=1);

namespace Services;

/** One append-only authenticated stream per attempt. Only fixed labels and metrics enter it. */
final class SyncRun
{
    public const DONE = 'Completed and verified';
    public const FAILED = 'Failed - no publication verified';
    public const UNKNOWN = 'Interrupted - outcome unverified';
    public const PARTIAL = 'Committed - verification or cleanup incomplete';

    private $file;
    private string $key;
    private int $sequence = 0;
    private int $start;
    private array $context;
    public array $counts = [];
    public string $stage = 'Waiting for execution';
    public string $transaction = 'Publication not started';
    public bool $verified = false;
    public bool $committed = false;
    public bool $absent = false;
    public bool $broken = false;
    public bool $attempted = false;
    public bool $started = false;
    public string $failure = '';
    public string $dataset = '';
    public int $page = 0;

    public function __construct(public readonly string $company, public readonly string $operation, string $kind)
    {
        $dir = realpath((string)getenv('BACKUP_DIR'));
        $key = (string)getenv('BACKUP_KEY_HEX');
        requireSafe(
            PHP_SAPI === 'cli' && getenv('BACKUP_DIR') && $dir && is_dir($dir)
                && !str_contains(strtolower($dir), 'htdocs') && !str_starts_with(strtolower($dir), strtolower(dirname(__DIR__, 2)))
                && preg_match('/^[a-f0-9]{64}$/Di', $key) && preg_match('/^[a-f0-9]{64}$/D', $company)
                && preg_match('/^[a-f0-9]{32}$/D', $operation) && in_array($kind, ['full', 'sync'], true),
            'Private synchronization diagnostics required.'
        );
        $this->key = hex2bin($key);
        $this->start = hrtime(true);
        $this->context = [
            'run' => $operation,
            'company' => $company,
            'kind' => $kind,
            'pid' => getmypid(),
            'worker' => uid(),
            'started' => gmdate('c'),
            'memory_limit' => ini_get('memory_limit'),
            'max_execution_time' => ini_get('max_execution_time')
        ];
        $this->file = fopen($dir . '/sync-' . $operation . '.sealed', 'xb');
        requireSafe((bool)$this->file, 'Diagnostic creation failed.');
        foreach (SyncProof::TABLES + ['TxnDeleted' => ''] as $name => $_) {
            $this->counts[$name] = [
                'source' => null,
                'retrieved' => 0,
                'parsed' => 0,
                'validated' => 0,
                'rejected' => 0,
                'duplicate' => 0,
                'missing' => 0,
                'unsupported' => 0,
                'excluded' => 0,
                'parse_failures' => 0,
                'inserted' => 0,
                'updated' => 0,
                'unchanged' => 0,
                'removed' => 0,
                'expected' => null,
                'verified' => null
            ];
        }
        $this->event('Waiting for execution');
    }

    public function event(string $stage, array $metrics = []): void
    {
        $this->stage = $stage;
        try {
            $i = $this->sequence;
            $data = $this->context + [
                'sequence' => $i,
                'utc' => gmdate('c'),
                'stage' => $stage,
                'transaction' => $this->transaction,
                'dataset' => $this->dataset,
                'page' => $this->page,
                'elapsed_ms' => self::ms($this->start),
                'memory' => memory_get_usage(),
                'allocated' => memory_get_usage(true),
                'peak' => memory_get_peak_usage(),
                'metrics' => $metrics
            ];
            $line = Backup::seal($this->key, "sync-v1/$this->company/$this->operation/$i", $data) . "\n";
            requireSafe(
                fwrite($this->file, $line) === strlen($line) && fflush($this->file) && fsync($this->file),
                'Diagnostic persistence failed.'
            );
            $this->sequence++;
        } catch (\Throwable $e) {
            $this->broken = true;
            throw $e;
        }
    }

    public static function ms(int $from): float
    {
        return round((hrtime(true) - $from) / 1e6, 3);
    }

    public function transaction(string $stage): void
    {
        if ($stage === 'Rollback acknowledged') $this->failure = $this->failure ?: $this->stage;
        $this->transaction = $stage;
        if ($stage === 'Transaction started') $this->started = true;
        if ($stage === 'Commit acknowledged') $this->committed = true;
        if ($stage === 'Rollback acknowledged') $this->absent = true;
        $this->event($stage);
        if ($stage === 'Commit requested') $this->attempted = true;
    }

    public function outcome(bool $clean): string
    {
        if ($this->committed) return $this->verified && $clean && !$this->broken ? self::DONE : self::PARTIAL;
        return !$this->started || $this->absent ? self::FAILED : self::UNKNOWN;
    }

    public function note(string $stage, array $metrics = []): void
    {
        // A secondary logging error must never skip cleanup or independent verification.
        try {
            $this->event($stage, $metrics);
        } catch (\Throwable) {
            $this->broken = true;
        }
    }
}
