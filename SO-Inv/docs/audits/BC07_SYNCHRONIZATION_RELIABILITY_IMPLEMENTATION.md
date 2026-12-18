# BC07 • Synchronization reliability implementation

17 December 2026 • Phase 2 BUILD • **IMPLEMENTED — ISOLATED VALIDATION PASSED**. **IMPLEMENTED — ACTUAL INTEGRATION UNVERIFIED**. No import permission consumed or implied.

## Review and impact

Reviewed the plan, business rules, README, AGENTS, development and build reports, database design, integration and deferral guidance, acceptance criteria, changelog, restart, BC06 verification, four BC07 preflight reports and modification log. The 182-file opening inventory outside Git matched the previous closing hashes. Main at 1e7842a722ce0ac99a63b170795073e2b91090bc. Local object and v2 index inspection found no staged blob differences, 22 modified indexed paths and 30 outside the index including ignored material. Git CLI unavailable during the earlier audit. This comparison does not certify mode or ignore semantics. No unrelated edits, staging, commit or push.

The existing controller and synchronization buttons submit manual requests to Jobs. workers/quickbooks_worker.php owns the named lock, invokes recovery and claims reads. QuickBooks/Desktop and Authorization verify the ticket path, qbXML version, grant and name digest before other queries. Xml and Records handle allowlisted pages and mapping. Cache writes headers, children, supported links, deactivations and deletion flags. Sync previously stored progress through another connection but labelled any transaction exception as unpublished. A separate failure during cleanup could hide publication. Startup recovery could rewrite stale reads. Counts alone did not establish which transaction committed.

## Implementation inventory

| Path | Change |
| --- | --- |
| app/Config/Database.php | Optional atomic transaction observer and checks on transaction method results. |
| app/QuickBooks/Desktop.php | Optional stage and setup cleanup notifications using existing session checks. No grant expansion. |
| app/Models/Cache.php | Notify the sync observer after mapping and before persistence. The same mapping serves other callers. |
| app/Services/Sync.php | Separate writer, existing progress/lock owner, fresh verification reader, per-page resource and validation events, checkpoint evidence. |
| app/Services/SyncRun.php | New private authenticated event stream, counters and conservative terminal classification. |
| app/Services/SyncProof.php | New before and staged comparisons, run-specific publication digest and independent read-back. |
| app/Services/Jobs.php | Require read-only sync, keep stale sync rows, gate unresolved runs, expose stage and owner evidence and finish progress and job together. |
| public/assets/js/app.js and views/synchronization/index.php | Separate retrieved counts from verified totals, explain unmatched evidence, retain manual refresh. No percentage or new background request. |
| tests/unit/sync.php and tests/unit/sync_reliability.php | PDO observer checks, isolated transport and in-memory store, interruption, fault and volume exercises. |
| tests/development/sync.php | Pass proof object to fixture completion. Requires private diagnostic settings. Never run against the active schema for this milestone. |

No migration, new enum, dependency, SDK allowlist expansion, launcher change or resource tuning. See the [commit mechanism and fault matrix](BC07_COMMIT_OUTCOME_VERIFICATION.md), [performance report](BC07_LARGE_VOLUME_VALIDATION.md) and [updated command](BC07_SYNCHRONIZATION_EXECUTION_PLAN.md).

## Diagnostic contract

Use the existing private BACKUP_DIR and BACKUP_KEY_HEX profile. Never place diagnostics inside the frozen backup set, repository or web root. The worker opens sync-{operation}.sealed exclusively. Each line is a Backup::seal AES-256-GCM envelope. Authenticate using Backup::open with the binary archive key and associated data `sync-v1/{company}/{operation}/{zero-based sequence}`. Verify embedded scope, run and sequence. Read a complete authenticated prefix only. Preserve any malformed tail. A missing tail cannot prove terminal success.

Records contain UTC, monotonic milliseconds, random worker token, PID, operation, expected company digest, full or incremental kind, verification stage, dataset, page, transaction state, PHP limits, current, allocated and peak bytes. Company verification is a distinct event. Each accepted page records query timing, continuation input, remaining count when present, records, cumulative retrieval, processing and total page times including local overhead. Count snapshots occur at page and dataset boundaries. Checkpoint times, commit request and acknowledgement, independent comparison, cleanup and finalization are distinct. Fixed labels and numeric errors only. No names, transaction IDs, payloads, tickets or credentials. No per-record writes. Flush and fsync limit ordinary process loss. OS, power, storage and disk-full failures can still lose evidence.

The private finalization event is a candidate. The durable terminal outcome is the job and matching activity result in the separate final transaction. Missing final records require review even with a verified cache digest. A broken diagnostic writer prevents success. Operational progress survives a cache rollback on its own connection. A kill can leave a running job and an incomplete event stream. Never infer rollback from silence.

## Counter dictionary

- Independent source is null unless established separately. No independent totals supplied here. Retrieved and parsed count XML nodes in structurally accepted pages. Unparseable response envelopes count as page parse failures. Child counters cover visited parents. Unvisited nodes after an abort remain unvalidated.
- Validated means the mapper accepted required values before SQL. Rejected covers a failed parent and its unaccepted supported children. Duplicate and missing flags overlap rejection. Line keys are parent plus TxnLineID, supported links are invoice plus order. Deletion keys include type. Missing covers required identity and mapped fields, not nullable monetary values. Unsupported parents remain incompatible. Excluded group or unsupported relationship nodes are counted separately. Never infer missing rates or quantities.
- Inserted, updated and unchanged compare each final logical cache row to the same company key at baseline, excluding seen tokens. Removed counts prior keys absent after child replacement. Retained historical rows participate even on incrementals. Generation counts identify this run's mapped records and children. TxnDeleted reports matching flagged headers, classified by their net header change. Unmatched tombstones are excluded. These effects overlap header counts and are not additive accounting records.
- Expected is the staged company total or matched deletion count. Verified remains null until independent proof passes. Only then may the UI show a committed count. Validation, retrieval and staging counters alone never certify a commit.

## Preservation and validation

Before and after checks used the registered dedicated server and protected [preflight inventory](BC07_PREFLIGHT_VERIFICATION.md). Both checks matched SHA256SUMS, all 32 authenticated archives, the complete multiset of 1,034 company rows, migration 001 and 21 definitions including 167 inspected columns. No candidate marker or path collision. The unchanged complete inventory preserves the preflight zero counts across all 20 scoped tables. The sole previous full job remains running with one company marker, six matching progress rows and one activity entry. No worker lock owner observed. Twelve legacy uncertain and three mock review records remain isolated. No archive overwritten or restored. Combined restore remains unverified.

PHP lint passed on 75 files, Node syntax on five. Separate CLI checks passed for authorization, backup encryption, compare, FIFO, safety, schema, SDK errors, draft states, iterator and record fixtures, XML schemas, rendering and reliability. The proposed command passed PowerShell parsing and PHP lint only. No real data mutation or service change. No database-writing development scripts, actual COM, desktop UI automation, packaged self-check, disposable restore or Phase 3 tests. Live driver failures, concurrent lock behavior, WebView rendering and SDK throughput remain unverified. No authorization to initialize the new scope, recover old jobs, run BC08 or post.
