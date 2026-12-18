# Database contract

## 17 December 2026 • Actual initial synchronization

The active development schema now contains 33 scopes and 88,122 company rows. The preflight backup covers only the earlier 32 scopes. Schema and migration unchanged. No combined restore test. [Import report](audits/BC07_ACTUAL_INITIAL_SYNCHRONIZATION_REPORT.md) · [Reconciliation](audits/BC07_ACTUAL_SOURCE_CACHE_RECONCILIATION.md)

## 17 December 2026 • BC07 actual MySQL transaction validation

One disposable schema on the verified 3307 instance uses the pinned 21-table DDL, a dedicated DML account and separate worker lock. Development definitions and data matched before and after. No migration or runtime configuration change. [Actual MySQL validation](audits/BC07_ACTUAL_MYSQL_TRANSACTION_VALIDATION.md)

## 17 December 2026 • BC07 synchronization reliability

Migration 001 and the 21-table schema remain unchanged. Cache, seven checkpoints and a Sync publication activity digest commit together. A fresh reader checks operation, scope, digest and counts under the existing worker protocol. Failure or missing evidence requires review. [Implementation and validation](audits/BC07_SYNCHRONIZATION_RELIABILITY_IMPLEMENTATION.md)

## 17 December 2026 • BC07 preflight

Read-only checks found the expected 21 tables and 167 columns. A private authenticated backup covers all 32 existing scopes and migration metadata. The combined restore procedure remains untested. No migration or scope initialization. [Preflight](audits/BC07_PREFLIGHT_VERIFICATION.md) · [Plan](audits/BC07_SYNCHRONIZATION_EXECUTION_PLAN.md)

## 16 December 2026 • BC06 and BC07 status

BC07 used the existing development schema. Company, job, progress and activity records can outlive an interrupted cache transaction. Verify them separately from all seven checkpoints before considering recovery. Never repoint earlier records to the new company. Leave the server stopped until expressly released. [Actual integration audit](audits/BC06_BC07_ACTUAL_INTEGRATION_AUDIT.md).

The replacement's single read-only attempt failed at BeginSession (80042580). BC06 is blocked on first-time administrator permission. BC07 remains on hold.

## Manual installation contract • 15 December 2026

[Install guide](../database/install/README.md) · [Static and live metadata comparison](audits/DATABASE_IMPORT_PREPARATION_AUDIT.md). The [installer](../database/install/met_so_invoice_schema.sql) repeats the 21 canonical CREATE TABLE definitions in dependency order, adds a selected-target check and ends with the guarded version 1 record using the digest of database/schema.sql. The wrapper is an alternative to migrations/001.php. No structural changes or upgrade migration. The existing 3307 database is populated.

There is no required app_settings row. The optional [seed](../database/install/met_so_invoice_mock_data.sql) uses the desktop mock identity, its isolation marker and the same master and transaction mappings as the mock worker. Its fixed seen generation identifies this initial cache. It creates no jobs, logs, checkpoints or invoices. First synchronization assigns actual operation identifiers and timestamps. The [verifier](../database/install/verify_installation.sql) reads identity, objects, migration and synthetic coverage. It does not replace an independent DDL comparison or verify SDK behavior.

Only verified local MySQL 8.4 development. See SYSTEM_PLAN.md sections 11–12. Migration 001 executed on the approved development server. See BC03 execution evidence.

## Migration 001 dictionary

The following verbatim DDL defines each column, type, nullability, default, check, key and relationship including indexes implied by foreign keys. One authoritative schema file, versioned by digest. Company is a pinned identity hash. Timestamps are UTC. IDs and PO use case and space sensitive comparison. Capacities are storage limits, not rounding policies. Reject overflow and excess scale. Header and detail amounts are QB values, draft snapshots store unrounded extension strings separately.

- Customers, items, sites, codes, orders and invoices are QB caches. Seen marks a successful scan generation. Inactive or deleted rows stay addressable. Created and modified on transactions are QB timestamps. Edit sequence protects review freshness. Compatible flags restrict allocation.
- Link SO and allocation source IDs deliberately survive missing SOs and replaced details. No inferred historical line joins. Snapshot keeps original attributes, source and estimates. Draft review holds allocation and shortage evidence.
- Jobs own SDK message IDs and request history. Runs track counts, state records completed watermarks. Activity and issues contain sanitized diagnostics only. Settings store non-secret operational values. Restored locks future posting.
- Unique identifiers scope identities, references are searchable and may repeat. No cascading deletion. MySQL DDL can auto-commit. Stop on any partial install for inspection.

```sql
CREATE TABLE schema_migrations (
  version INT PRIMARY KEY, checksum CHAR(64) NOT NULL, installed TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE qb_companies (
  company CHAR(64) PRIMARY KEY, name VARCHAR(255) NOT NULL, path_hash CHAR(64) NOT NULL UNIQUE,
  verified_at DATETIME NULL, restored BOOLEAN NOT NULL DEFAULT FALSE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE customers (
  company CHAR(64) NOT NULL,
  list_id VARCHAR(64) NOT NULL, name VARCHAR(512) NOT NULL, description TEXT, active BOOLEAN NOT NULL,
  seen CHAR(32) NOT NULL, PRIMARY KEY(company,list_id), INDEX(company,name(110)),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE items (
  company CHAR(64) NOT NULL,
  list_id VARCHAR(64) NOT NULL, name VARCHAR(512) NOT NULL, description TEXT, active BOOLEAN NOT NULL,
  seen CHAR(32) NOT NULL, PRIMARY KEY(company,list_id), INDEX(company,name(110)),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE tax_codes (
  company CHAR(64) NOT NULL,
  list_id VARCHAR(64) NOT NULL, name VARCHAR(512) NOT NULL, description TEXT, active BOOLEAN NOT NULL,
  seen CHAR(32) NOT NULL, PRIMARY KEY(company,list_id), INDEX(company,name(110)),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE inventory_sites (
  company CHAR(64) NOT NULL,
  list_id VARCHAR(64) NOT NULL, name VARCHAR(512) NOT NULL, description TEXT, active BOOLEAN NOT NULL,
  seen CHAR(32) NOT NULL, PRIMARY KEY(company,list_id), INDEX(company,name(110)),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE invoice_drafts (
  company CHAR(64) NOT NULL,
  draft CHAR(32) NOT NULL, customer VARCHAR(64) NOT NULL, po VARCHAR(100) NOT NULL, txn_date DATE NOT NULL,
  state ENUM('Draft','Allocated','Ready','Processing','Posted','Failed','Verification Required','Cancelled') NOT NULL,
  version INT UNSIGNED NOT NULL, review JSON, created DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY(company,draft), INDEX(company,state,updated),
  FOREIGN KEY(company,customer) REFERENCES customers(company,list_id),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE sales_orders (
  company CHAR(64) NOT NULL,
  txn VARCHAR(64) NOT NULL, ref VARCHAR(64), customer VARCHAR(64) NOT NULL, po VARCHAR(100), txn_date DATE NOT NULL,
  created DATETIME(6) NOT NULL, modified DATETIME(6) NOT NULL, edit_seq VARCHAR(64) NOT NULL,
  currency VARCHAR(64), amount DECIMAL(38,10), tax DECIMAL(38,10), subtotal DECIMAL(38,10),
  deleted BOOLEAN NOT NULL DEFAULT FALSE, seen CHAR(32) NOT NULL, compatible BOOLEAN NOT NULL,
  closed BOOLEAN NOT NULL,
  PRIMARY KEY(company,txn), INDEX(company,customer,po,txn_date), INDEX(company,ref), INDEX(company,modified),
  FOREIGN KEY(company,customer) REFERENCES customers(company,list_id),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE sales_order_lines (
  company CHAR(64) NOT NULL,
  txn VARCHAR(64) NOT NULL, line_id VARCHAR(64) NOT NULL, pos INT UNSIGNED NOT NULL,
  item VARCHAR(64), description TEXT, unit VARCHAR(64), site VARCHAR(64), tax_code VARCHAR(64),
  qty DECIMAL(30,10), rate DECIMAL(32,12), amount DECIMAL(38,10),
  invoiced DECIMAL(30,10), closed BOOLEAN NOT NULL,
  PRIMARY KEY(company,txn,line_id), UNIQUE(company,txn,pos), INDEX(company,item),
  FOREIGN KEY(company,txn) REFERENCES sales_orders(company,txn),
  FOREIGN KEY(company,item) REFERENCES items(company,list_id),
  FOREIGN KEY(company,site) REFERENCES inventory_sites(company,list_id),
  FOREIGN KEY(company,tax_code) REFERENCES tax_codes(company,list_id),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE invoices (
  company CHAR(64) NOT NULL,
  txn VARCHAR(64) NOT NULL, ref VARCHAR(64), customer VARCHAR(64) NOT NULL, po VARCHAR(100), txn_date DATE NOT NULL,
  created DATETIME(6) NOT NULL, modified DATETIME(6) NOT NULL, edit_seq VARCHAR(64) NOT NULL,
  currency VARCHAR(64), amount DECIMAL(38,10), tax DECIMAL(38,10), subtotal DECIMAL(38,10),
  deleted BOOLEAN NOT NULL DEFAULT FALSE, seen CHAR(32) NOT NULL, compatible BOOLEAN NOT NULL,
  draft CHAR(32), verification VARCHAR(64) NOT NULL DEFAULT 'Unverified',
  UNIQUE(company,draft), FOREIGN KEY(company,draft) REFERENCES invoice_drafts(company,draft),
  PRIMARY KEY(company,txn), INDEX(company,customer,po,txn_date), INDEX(company,ref), INDEX(company,modified),
  FOREIGN KEY(company,customer) REFERENCES customers(company,list_id),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE invoice_lines (
  company CHAR(64) NOT NULL,
  txn VARCHAR(64) NOT NULL, line_id VARCHAR(64) NOT NULL, pos INT UNSIGNED NOT NULL,
  item VARCHAR(64), description TEXT, unit VARCHAR(64), site VARCHAR(64), tax_code VARCHAR(64),
  qty DECIMAL(30,10), rate DECIMAL(32,12), amount DECIMAL(38,10),
  PRIMARY KEY(company,txn,line_id), UNIQUE(company,txn,pos), INDEX(company,item),
  FOREIGN KEY(company,txn) REFERENCES invoices(company,txn),
  FOREIGN KEY(company,item) REFERENCES items(company,list_id),
  FOREIGN KEY(company,site) REFERENCES inventory_sites(company,list_id),
  FOREIGN KEY(company,tax_code) REFERENCES tax_codes(company,list_id),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE invoice_sales_order_links (
  company CHAR(64) NOT NULL,
  invoice VARCHAR(64) NOT NULL, so VARCHAR(64) NOT NULL, link_type VARCHAR(64), amount DECIMAL(38,10),
  PRIMARY KEY(company,invoice,so), FOREIGN KEY(company,invoice) REFERENCES invoices(company,txn),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE invoice_draft_lines (
  company CHAR(64) NOT NULL,
  draft CHAR(32) NOT NULL, pos INT UNSIGNED NOT NULL, item VARCHAR(64) NOT NULL,
  qty DECIMAL(30,10) NOT NULL CHECK(qty>0), unit VARCHAR(64) NOT NULL,
  PRIMARY KEY(company,draft,pos), FOREIGN KEY(company,draft) REFERENCES invoice_drafts(company,draft),
  FOREIGN KEY(company,item) REFERENCES items(company,list_id),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE invoice_allocations (
  company CHAR(64) NOT NULL,
  draft CHAR(32) NOT NULL, pos INT UNSIGNED NOT NULL, so VARCHAR(64) NOT NULL, line_id VARCHAR(64) NOT NULL,
  qty DECIMAL(30,10) NOT NULL CHECK(qty>0), rate DECIMAL(32,12) NOT NULL, snapshot JSON NOT NULL,
  PRIMARY KEY(company,draft,pos,so,line_id),
  FOREIGN KEY(company,draft,pos) REFERENCES invoice_draft_lines(company,draft,pos),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE qb_jobs (
  company CHAR(64) NOT NULL,
  operation CHAR(32) PRIMARY KEY, kind ENUM('verify','sync','full','post') NOT NULL, draft CHAR(32), version INT,
  state ENUM('queued','running','sending','uncertain','rejected','failed','done','review','confirmed') NOT NULL,
  message_id CHAR(24) UNIQUE, result VARCHAR(255), created DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CHECK ((kind='post' AND draft IS NOT NULL AND version IS NOT NULL AND message_id IS NOT NULL)
      OR (kind<>'post' AND draft IS NULL AND version IS NULL AND message_id IS NULL)),
  UNIQUE KEY one_active_post (company, (CASE WHEN kind='post' AND state IN
      ('queued','running','sending','uncertain','confirmed','done') THEN draft ELSE NULL END)),
  UNIQUE(company,draft,version), UNIQUE(company,operation), INDEX(company,state,created),
  FOREIGN KEY(company,draft) REFERENCES invoice_drafts(company,draft),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE qb_sync_state (
  company CHAR(64) NOT NULL,
  dataset VARCHAR(64) NOT NULL, checkpoint DATETIME NOT NULL, PRIMARY KEY(company,dataset),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE qb_sync_runs (
  company CHAR(64) NOT NULL,
  operation CHAR(32) NOT NULL, dataset VARCHAR(64) NOT NULL, processed INT UNSIGNED DEFAULT 0,
  status VARCHAR(128) NOT NULL, updated DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY(company,operation,dataset), FOREIGN KEY(company,operation) REFERENCES qb_jobs(company,operation),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE qb_request_logs (
  company CHAR(64) NOT NULL,
  operation CHAR(32) NOT NULL, request MEDIUMTEXT NOT NULL, request_hash CHAR(64) NOT NULL, response MEDIUMTEXT, recovery_response MEDIUMTEXT,
  created DATETIME DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY(company,operation),
  FOREIGN KEY(company,operation) REFERENCES qb_jobs(company,operation),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE reconciliation_issues (
  company CHAR(64) NOT NULL,
  issue CHAR(64) NOT NULL, related VARCHAR(64) NOT NULL, severity ENUM('warning','critical') NOT NULL,
  detail VARCHAR(255) NOT NULL, detected DATETIME DEFAULT CURRENT_TIMESTAMP, resolved BOOLEAN DEFAULT FALSE,
  PRIMARY KEY(company,issue), INDEX(company,resolved,severity),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE activity_logs (
  company CHAR(64) NOT NULL,
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, created DATETIME DEFAULT CURRENT_TIMESTAMP,
  workstation VARCHAR(255) NOT NULL, operation VARCHAR(64) NOT NULL, related VARCHAR(64),
  result VARCHAR(64) NOT NULL, category VARCHAR(64), detail VARCHAR(255), INDEX(company,created),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;

CREATE TABLE app_settings (
  company CHAR(64) NOT NULL,
  setting VARCHAR(64) NOT NULL, value_text VARCHAR(255) NOT NULL, PRIMARY KEY(company,setting),
  FOREIGN KEY(company) REFERENCES qb_companies(company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_bin;
```

## BC03 before first migration

Added a post metadata check and a functional unique index one_active_post on company and the draft for in-flight, uncertain, confirmed or finished posts. Other states yield NULL to permit reviewed new versions after conclusive pre-submit failure. The version key remains independent. qb_request_logs.request_hash pins the exact request bytes. recovery_response holds evidence separately from the original reply. No extra tables. The first installation is for the fresh approved development instance only. See audits/DATABASE_MIGRATION_EXECUTION_AUDIT.md for the execution record.

Migration 001 installed 2026-12-14 06:38:47 UTC. SHA-256 42ecd2c718573aade2471b8975ccc12ae4b8fd0f397c20d3d9c72ac5c09b46cc. Runtime identity [runtime account]@127.0.0.1 confirmed 8.4.13, port 3307, UUID [development UUID withheld], met_so_invoice_dev. 21 tables and PKs, 38 FKs, eight unique constraints, three checks and 51 indexes. All InnoDB utf8mb4_0900_bin. Leading zero, case and trailing space comparisons all distinct. No trigger, seed or additional database.

BC15 • MySQL Community Server 8.4.13 on [private host], 127.0.0.1 port 3317, UUID [restore UUID withheld]. Fresh no-service process, PID 9392. Checked expired bootstrap, rotated credential, confirmed no application schemas, users or other clients. Created met_so_invoice_dev with escaped grants on this target only. Installer and runtime each saw zero tables. Migration 001 at 07:00:13 UTC matched the primary checksum, all 21 InnoDB PKs, 38 FKs, 3 checks, 8 unique constraints, 51 indexes and exact comparison probes. Runtime [runtime account]@127.0.0.1. No primary DDL. The disposable server was stopped after proof of restore. See [restore audit](audits/BACKUP_RESTORE_COMPLETION_AUDIT.md).


## Offline continuation • same migration 001

No new database or DDL. Integration::company reserves a 12-hex-character prefix in the 64-character company key and derives the remaining digits from the mock set. An independent synthetic path_hash guards existing records. SDK configuration rejects the prefix. No company, mode or path is accepted from browser input. Backup scope and authenticated context remain company-specific. The launcher uses only [runtime account].

The mock worker stores the requested outcome in qb_jobs.result while queued or running, then replaces it with a result. Only an explicitly requested mock recovery can turn valid saved evidence for a held job into local completion. The operation, message ID, exact request and digest remain unchanged. Recovery uses a separate reply field for lost delivery. No second request. Done jobs provide per-source linked quantities and invoice replies when rebuilding the synthetic dataset. The mock fixture has one line per order. Real fulfillment still comes from SDK order details. Draft, invoice, order cache, verification, job and activity updates commit together on successful simulation. A restored scope remains locked.
