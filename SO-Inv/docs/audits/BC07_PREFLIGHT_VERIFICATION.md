# BC07 preflight • 17 December 2026, Manila

**Preflight COMPLETED AND VERIFIED for the checks below. Execution readiness READY WITH LIMITATIONS. Synchronization NOT AUTHORIZED and NOT EXECUTED.** Phase 2 BUILD continues. BC06 remains [passed](BC06_REPLACEMENT_COMPANY_VERIFICATION.md). Its one session is consumed. No SDK, recovery, desktop launch, SQL data or schema changes, acceptance test, commit or publication in this preflight.

## Opening review

Read the controlling plan and rules, README, AGENTS, status, build report, database and integration guides, deferral, acceptance criteria, [clean restart](QB_CLEAN_RESTART_PREPARATION.md), BC06 verification, continuation log, environment, migration and earlier synchronization evidence. The 178-file inventory outside Git matched BC06 closing bytes. No repeat of the full historical audit. Git CLI unavailable. Read main HEAD 1e7842a722ce0ac99a63b170795073e2b91090bc and compared verified loose objects with the checksummed v2 index. Same 152 indexed paths and blob IDs, 22 existing modified paths and 26 outside index including ignored files. No mode or Git ignore semantics certification. No reassociation or remote access.

## A. Actual resumption and schema

The first guard compared the workstation name case-sensitively. The next invocation misbound the UUID file argument and exposed the expected UUID in local shell error output. No credential was printed. Both stopped before startup. Used the private helper's case-insensitive host comparison and explicit literal path and pattern. The expected host, executable and my.ini SHA-256 pins, existing data directory, auto.cnf UUID, version 8.4.13.1, loopback bind, free 3307 and absence of a competing dedicated process or installed service passed. Started the existing private server/bin/mysqld.exe hidden with its sole --defaults-file pointing to the private my.ini. No initialization, service changes, launcher, XAMPP MariaDB, restore instance or production access.

At 09:56:23 the PID file, executable and listener matched. Config/Database.php and database/verify.php verified MySQL Community 8.4.13 via TCP 127.0.0.1 port 3307, exact private host, UUID and data path, met_so_invoice_dev, strict mode, no roles and runtime account with only SELECT, INSERT, UPDATE, DELETE on the escaped development schema plus USAGE. Used reads, session settings and read transactions only. No SQL grants changed.

- Migration 001 alone matched the canonical LF SHA-256 `42ecd2c718573aade2471b8975ccc12ae4b8fd0f397c20d3d9c72ac5c09b46cc`.
- All 21 expected names, InnoDB, utf8mb4_0900_bin, 21 primary keys, 38 foreign keys, eight unique constraints, three checks, one_active_post uniqueness and exact PO comparison probes passed. Matched 167 column names/types to their table definitions including 17 decimals. Quantities 30,10, rates 32,12 and amounts 38,10. This checks runtime compatibility. It does not prove semantic equivalence of every index expression or default.
- No matching worker process, worker lock holder or other visible runtime connection during inspection. Account visibility is limited. The dedicated instance may remain running for the gate. [Previous state](BC07_PREVIOUS_SYNCHRONIZATION_ASSESSMENT.md) and [clean scope](BC07_COMPANY_SCOPE_VERIFICATION.md) record the actual inventory.

## Protected backup • COMPLETED AND VERIFIED

A new private BC07 directory under the dedicated profile's backups folder was created at 09:58:24. Exact location supplied privately. No overwrite. Backup finished at 09:58:27. SHA-256 of SHA256SUMS is `3567eee8845ed2890fd6ebdde12a5e3ff60f4e49acc7d284a0572dcc6f5a7ee7`. The index covers 33 nonempty files totaling 576,322 bytes excluding the index. Commands returned successfully.

Services/Backup::create is single-company. Used it for the desktop mock. For the other 31 scopes an in-memory exporter used the existing Backup::seal/open AES-256-GCM primitives, native schema order, [table,row] framing, company + schema digest + archive ID + hyphen + zero-based index context and authenticated end record. No SDK mode or synthetic key remapping. A repeatable-read transaction compared the desktop archive and exported the rest. Exclusive partial files were flushed, authenticated and renamed. The companion inventory.sealed uses Backup::open with context BC07-manifest-v1 and the private DPAPI-protected archive key. It maps IDs to scope, count and digest and contains SHOW CREATE TABLE definitions, migration row, digest and totals. Keep that file and key recovery material protected separately.

Second independent read verified all file checksums, decrypted and authenticated all 32 streams, compared the complete multiset of 1,034 company rows against live rows, checked one migration record and 21 DDL definitions. This is a logical development schema backup. It excludes server accounts, other databases and QuickBooks. No new archive restore was tested. The stock restore requires an empty destination and one matching company. A combined restore would require a separately reviewed isolated procedure. Never restore in place.

## Validation and decision

PHP lint on 72 files and Node syntax on five scripts passed. Offline authorization, SDK error, static schema, XML and render checks passed with SDK reads off. No fixture was used to establish live accounting results. [Execution plan](BC07_SYNCHRONIZATION_EXECUTION_PLAN.md) records the evidence gaps. Keep B18, BC08 and later phases blocked. No release under §33.
