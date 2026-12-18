# BC07 • Actual MySQL transaction validation

17 December 2026, Manila • Phase 2 BUILD • **COMPLETED AND VERIFIED for the disposable MySQL tests**. The source was synthetic throughout. Live QuickBooks synchronization remains **NOT EXECUTED** and **NOT AUTHORIZED**. This report does not close BC07, B18 or the phase.

## Boundary and preparation

Reviewed the current plan, business rules, local instructions, [scope](BC07_COMPANY_SCOPE_VERIFICATION.md), [reliability implementation](BC07_SYNCHRONIZATION_RELIABILITY_IMPLEMENTATION.md), [proof protocol](BC07_COMMIT_OUTCOME_VERIFICATION.md), [earlier volume run](BC07_LARGE_VOLUME_VALIDATION.md) and [execution plan](BC07_SYNCHRONIZATION_EXECUTION_PLAN.md). The 188-file opening inventory matched the previous closing hashes. Local main HEAD 1e7842a722ce0ac99a63b170795073e2b91090bc. Object and index comparison found no staged blob differences, 27 pre-existing modified indexed files and 36 outside the index including ignored files. No mode or ignore certification, remote access, staging or history changes.

The private helper pins for the host, server executable, option file and auto.cnf UUID matched. Confirmed executable version 8.4.13.1, existing PID file, loopback listener, MySQL Community 8.4.13 runtime, data directory, development host, UUID, port 3307 and grants. The administrator connection initially selected no database. Both target and account were absent. A private operation log recorded approval, target, backup review and empty-target status before provisioning. No service or resource settings changed.

Created one database, **met_so_invoice_bc07_validation**, with utf8mb4_0900_bin. Checked the selected schema on a fresh administrator connection before DDL. The dedicated loopback account received SELECT, INSERT, UPDATE and DELETE on the escaped validation schema only, with no DDL, global administration or development grants. The only application schema visible to that account was the disposable one. No existing account changed. All test connections checked the fixed DSN, account, schema, UUID, host binding, version, port and data directory. The original application checks also covered role, mode and exact grants. Separate worker lock met_so_invoice_bc07_validation_worker. No acquisition or release of the development lock.

Reviewed database/install SQL, migrations/001.php, schema.sql, fixture setup, the synthetic response generator and relevant application paths. The installation package and legacy fixture bootstraps target development and were excluded. No wrapper, fixture seed, restore routine or migration entry point was run. Accepted only the pinned canonical LF SHA-256 `42ecd2c718573aade2471b8975ccc12ae4b8fd0f397c20d3d9c72ac5c09b46cc`. Split and checked exactly 21 distinct unqualified CREATE TABLE statements before execution. Rejected database selection, cross-schema qualification, dynamic SQL, destructive statements and unexpected DML. Installed these definitions only into the verified empty target and recorded version 1 with the canonical checksum. Verified 21 InnoDB tables, 167 columns, 21 primary keys, 38 foreign keys, eight unique constraints and three checks.

## Test method and limitations

The normal application deliberately pins its runtime to the active schema and worker lock. Private validation copies of Config/Database, Jobs, Sync and MockLedger substituted the validation schema and lock, instrumented real PDO connections and routed mock transport to the existing deterministic generator. A test hook called the real SyncProof verifier for negative checks. The application repository and its production guards were not modified for testing. SyncRun, SyncProof, Cache, XML, Records, grant checks, actual transaction observer, queue and finalization logic ran against MySQL. No in-memory database substitute was used for this matrix. The generator used synthetic SIM references, matching reference numbers and zero synthetic tax for the existing mock rules. SDK reads were disabled, SDK identity and path settings empty, COM absent. No actual QuickBooks queries, writes, approvals or file changes.

A private harness assertion passed a regex integer to a strict boolean check after creating the two synthetic markers. It stopped before the first queued job. Preserved the original attempt, corrected the harness cast, verified both markers and zero jobs and resumed only the focused tests. No application defect was established by this failure. No product or migration correction was required.

## Real InnoDB results

| Test | Evidence and result |
| --- | --- |
| 1. Atomic success | PASS. The full job returned done only after a separate reader verified one matching digest, all nine cache tables and seven checkpoints. Independent reads matched validated counts. |
| 2. Before publication | PASS. Injected error before writer begin. No new marker or cache/checkpoint difference. Failed with no publication verified. |
| 3. During publication | PASS. Interrupted the next source request after customer SQL. Independent connection saw the prior committed snapshot, real rollback returned successfully, unchanged fingerprint after failure. |
| 4. Confirmed rollback | PASS. After staging all datasets and checkpoints, checked current-run rows inside the writer and the original fingerprint outside. Forced an exception before marker insertion. InnoDB rollback acknowledged and original baseline retained. |
| 5. Actual writer loss | PASS. Restricted peer verified its own target user's validation process and disconnected only the writer immediately before the driver sent COMMIT. No rollback acknowledgement claimed. A new connection crossed the job-row barrier, found no marker and confirmed unchanged cache and checkpoints. |
| 6. Suppressed acknowledgement | PASS. Real PDO commit returned, then the harness threw before the application observed acknowledgement. Independent proof matched. One marker, seven points, verified completion and no replay. No wire-level COMMIT packet was dropped. |
| 7. Actual verifier loss | PASS. Disconnected only the verified reader before its verification transaction. Committed rows and marker remained. Result was committed with verification or cleanup incomplete. Counts remained unverified. Another full enqueue was refused. |
| 8. Terminal update failure | PASS. MySQL SIGNAL in the terminal transaction after verified publication prevented job completion. The status transaction rolled back. One publication marker and seven checkpoints persisted. Running row, pending progress and authenticated terminal warning retained. No retry. |
| 9. Evidence identity | PASS. Rejected the other company, displaced operation key, changed digest, changed invoice checkpoint and earlier digest. Changes were confined to reader transactions and rolled back. All-table fingerprints matched before and after each challenge and genuine evidence still passed. |
| 10. Repeat | PASS. Same fixture, fresh operation and digest. No duplicate header, line or link, unchanged customer and invoice classification, seven matching checkpoints. A separate customer edit counted one update. |
| 11. Serialization | PASS. Another real connection could neither acquire the held private named lock nor claim a job. |
| 12. Company isolation | PASS. Fingerprinted all 20 company tables in both directions. Running one company's tests left the other unchanged. |

The failed-no-publication decision requires pre-transaction evidence, a confirmed rollback or independent proof of absence once resolved. The acknowledged but unverifiable commit was never classified as rollback. A missing terminal update preserved evidence without success. A simultaneous lost acknowledgement and unavailable independent reader remains covered by the earlier isolated decision tests only. Treat that outcome as interrupted and unverified. No server kill, actual network partition, crash recovery, power loss or COMMIT response packet interception was tested.

## Large-volume publication

After the focused gate passed, a third reserved mock scope isolated the volume job from both fault histories. It ran from 15:24:43 to 15:26:50 Manila. Iterator limit 200, normal PHP and MySQL limits, 149 dataset pages. All seven checkpoint values matched. Retrieved, validated and read-back counts reconciled with zero recorded differences.

| Dataset | Count |
| --- | ---: |
| Customers | 867 |
| Items | 157 |
| Sales tax codes | 2 |
| Inventory sites | 8 |
| Sales Orders | 3,000 |
| Sales Order lines | 3,000 |
| Invoices | 25,000 |
| Invoice lines | 25,000 |
| Invoice-to-order relationships | 25,000 |
| Matched deletion effect | 1 |

82,034 physical cache rows and one deletion effect comprise 82,035 observations. The deletion flags one invoice already counted. A further independent connection reproduced digest `164fb63f93152760a82e4d29cb325c91b0329836a1f3d9d1b404205228c9d32d` over company, operation, ordered rows and exact checkpoints. All 25,000 relationships had both endpoints. No independent QuickBooks source total exists.

| Measurement | Observed |
| --- | ---: |
| Queue through terminal update | 126.835 s |
| Writer transaction including commit | 124.702 s |
| Staging window from publication start through digest staging | 121.510 s |
| Cumulative page processing including validation and SQL | 79.200 s |
| Driver COMMIT call | 3.055 s |
| Fresh verification transaction | 0.441 s |
| Verification stage including connection and diagnostics | 1.128 s |
| Mean / maximum page | 718.419 / 1,951.206 ms |
| PHP peak tracked allocation | 10,516,168 bytes |
| Authenticated diagnostic file | 814,464 bytes |
| Minimum free space sampled at page requests | 15,660,265,472 bytes |

Timings overlap. Staging includes XML, progress, validation, local SQL and storage flushes. No isolated SQL-engine CPU time was inferred. The runner checked disk and PHP allocation per source page and would stop below 5 GiB free or at 400 MiB allocated. Process CPU and working sets were sampled externally. An offline regression pass overlapped this run. No tuning or throughput prediction for live QuickBooks is justified. This fixture has one line per header and does not reproduce arbitrary company content.

## Preservation and closure

The protected development database was inspected read-only before creation and after the tests. Both complete reads matched 32 authenticated archives, one migration record, 21 table definitions and 1,034 company rows across 27 legacy fixtures, four mock markers and one historical company. The sorted row-hash multiset SHA-256 was `ea91abb9f38e9b28dca8fed0919739ffbc9cd04b4550254113ca12d721f901e1` both times. Backup SHA256SUMS remained `3567eee8845ed2890fd6ebdde12a5e3ff60f4e49acc7d284a0572dcc6f5a7ee7`. No restore performed. Multi-company restoration remains unverified.

The same 35 checkpoints, 35 request records, 72 drafts, 68 allocations and 23 reconciliation records were retained. The historical full job was still running in storage without a development lock holder. All six progress rows matched including 22,400 invoice observations. No terminal assumption. Candidate path hits and scoped rows remained zero, including checkpoints. No development schema, marker, job, recovery or accounting data change.

Regression checks passed for 75 PHP files, five JavaScript files, authorization, encrypted backup, comparison, FIFO, safety, schema, SDK errors, states, iterator and PDO observer, XML, rendering and the earlier isolated reliability and page-volume suites. No actual SDK, launcher, active-schema fixture scripts, formal acceptance or posting tests.

The disposable schema remains present. Three scoped synthetic histories contain 12 jobs in total, six done, five failed and one intentionally unresolved running record. Validation locks released. Retain the dedicated account, DPAPI containers, private harnesses, encrypted diagnostics and operation log pending separate cleanup permission. No automatic removal. Real import remains subject to a fresh [controlled authorization](BC07_SYNCHRONIZATION_EXECUTION_PLAN.md), identity, grant, backup and empty-scope checks. No live replay, repeat or BC08 permission.
