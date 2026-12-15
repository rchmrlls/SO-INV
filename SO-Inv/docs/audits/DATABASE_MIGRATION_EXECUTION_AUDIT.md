# BC03 • MET-BC03-20261214

Prerequisite inspection and authorization in MYSQL_ENVIRONMENT_AUDIT.md. MySQL 8.4.13 Community on loopback 3307. User authorized this dedicated fresh schema and synthetic checks only. Preflight returned zero tables. No user data to back up. Recheck real session, exact server UUID, vendor, hostname, TCP endpoint, schema, SQL mode and least privileges before every application connection. Use dedicated installer only for database/migrations/001.php --approved-empty-dev. DDL contains exactly 21 InnoDB CREATE TABLE statements. No USE, switch, seed, destructive operation or authentication table. Installer stops on any existing tables. Record version and checksum only after all DDL. Reopen as runtime for database/verify.php. Stop on partial DDL.

Approved post-migration development operations are isolated synthetic smoke records through application services, lock and failure checks and read-only SDK synchronization only after separate identity clearance. Preserve recovery evidence. No teardown or destructive database commands. Logical restore limited to a new empty development target. No production operations.

## Execution

Migration 001 installed 2026-12-14 06:38:47 UTC. SHA-256 42ecd2c718573aade2471b8975ccc12ae4b8fd0f397c20d3d9c72ac5c09b46cc. Runtime identity [runtime account]@127.0.0.1 confirmed 8.4.13, port 3307, UUID [development UUID withheld], met_so_invoice_dev. 21 tables and PKs, 38 FKs, eight unique constraints, three checks and 51 indexes. All InnoDB utf8mb4_0900_bin. Leading zero, case and trailing space comparisons all distinct. No trigger, seed or additional database.

## BC15 • additional authorized disposable target

MySQL Community Server 8.4.13 on [private host], 127.0.0.1 port 3317, UUID [restore UUID withheld]. Fresh no-service process, PID 9392. Checked expired bootstrap, rotated credential, confirmed no application schemas, users or other clients. Created met_so_invoice_dev with escaped grants on this target only. Installer and runtime each saw zero tables. Migration 001 at 07:00:13 UTC matched the primary checksum, all 21 InnoDB PKs, 38 FKs, 3 checks, 8 unique constraints, 51 indexes and exact comparison probes. Runtime [runtime account]@127.0.0.1. No primary DDL. See BACKUP_RESTORE_COMPLETION_AUDIT.md for hold verification and shutdown.
