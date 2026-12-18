# Changes

## 18 December 2026 • Customer-only selection

Actual desktop invoice preparation now selects by customer across eligible POs. [Verification](audits/MVP_COMPLETION_REPORT.md).

## 18 December 2026 • Attended invoicing

Connected targeted order retrieval, versioned saved allocations, confirmation and manual recovery to the existing worker and LiveInvoice service. Retained mock isolation and the development-only gate.

## 18 December 2026 • Actual desktop

Added pinned read-only startup, company counts, register filters, transaction details, unsaved FIFO preview and WebView2 restart checks. Preserved separate mock startup and posting restrictions.

## 18 December 2026 • First linked development invoice verified

The single attended write authorization is consumed. Preserve the verified request, allocation and recovery evidence. Never replay it. General posting remains disabled. See the [MVP report](audits/MVP_COMPLETION_REPORT.md).

## 18 December 2026 • [MVP attended recovery](audits/MVP_COMPLETION_REPORT.md)

The single extra attended read passed and is consumed. Matching SO unit sets now require fresh active item evidence. Existing flags remain unchanged. No SDK retry, database correction, sync or posting without new authorization.

## 18 December 2026 • [Accelerated MVP](audits/MVP_COMPLETION_REPORT.md)

Offline lint fixed. Added compatibility diagnostics, exact transaction reads, order balance previews and linked allocation checks. The approved read stopped at BeginSession. No retry, cache changes or posting without fresh scope approval. BC07 remains open.

## 18 December 2026 • [BC07 Excel investigation](audits/BC07_EXCEL_REFERENCE_REANALYSIS.md)

Added six read-only reports on Excel retrieval, field mapping, allocation, repository integrity and remediation. All 111 current excess pairs also occur in the historical worksheet. No implementation changes.

## 17 December 2026 • Actual initial synchronization

Recorded the single actual full import, independent verification, preservation checks and compatibility exceptions. The original terminal job remains unchanged. No application correction or retry. [Import report](audits/BC07_ACTUAL_INITIAL_SYNCHRONIZATION_REPORT.md) · [Reconciliation](audits/BC07_ACTUAL_SOURCE_CACHE_RECONCILIATION.md)

## 17 December 2026 • BC07 actual MySQL transaction validation

Verified actual commit, rollback, independent publication proof, isolation and volume behavior using synthetic source data. Only private harness bindings changed. The disposable database remains intact. [Actual MySQL validation](audits/BC07_ACTUAL_MYSQL_TRANSACTION_VALIDATION.md)

## 17 December 2026 • BC07 synchronization reliability

Added authenticated page diagnostics, verified cache totals, a run-specific publication digest, independent read-back, conservative terminal classifications and stale sync protection. No migration or new dependency. [Implementation and validation](audits/BC07_SYNCHRONIZATION_RELIABILITY_IMPLEMENTATION.md)

## 17 December 2026 • BC07 preflight

Resumed only the verified dedicated MySQL process. Documented previous partial operational state, clean candidate, protected backup, worker limitations and proposed import checks. No functionality or schema changes. [Preflight](audits/BC07_PREFLIGHT_VERIFICATION.md) · [Plan](audits/BC07_SYNCHRONIZATION_EXECUTION_PLAN.md)

## 17 December 2026 • BC06 attended verification passed

Recorded one successful live BC06 identity check, separate administrator consent and verified closure. The unexpectedly running dedicated instance was gracefully stopped under separate approval. [Live verification](audits/BC06_REPLACEMENT_COMPANY_VERIFICATION.md).

## 17 December 2026 • BC06 clean restart preparation

Recorded the sole replacement designation, path checks, sharing conflict, isolation risk and proposed administrator procedure. Preserved historical results and all application defaults. No SDK attempt or database access. [Preparation](audits/QB_CLEAN_RESTART_PREPARATION.md) · [Verification](audits/BC06_REPLACEMENT_COMPANY_VERIFICATION.md)

## 16 December 2026 • BC06 and BC07 status

Added explicit SDK scope and grant checks, declined-access guidance and pending feedback. Verified the earlier test company's administrator connection. Recorded incomplete BC07 evidence and the user's server hold and target change. No posting, migration or phase change. [Actual integration audit](audits/BC06_BC07_ACTUAL_INTEGRATION_AUDIT.md).

The replacement's single read-only attempt failed at BeginSession (80042580). BC06 is blocked on first-time administrator permission. BC07 remains on hold.

## 2026-12-14T13:27:12.1869922+08:00 • Phase 2 • B01

Added or changed Established approved directories, reference and environment audits, plan baseline, safety rules, ignore and Apache denial. Dependencies and configuration — Temporary MinGit, .env.example placeholders, no system settings changed. Node/npm for approved local assets and Framework compiler with WebView2 SDK for native shell only. No database execution or project removals. Fixes, checks and documentation listed in [audit](audits/B01_BUILD_AUDIT.md). Completed. No independent Phase 1 file. Shared web root requires continued denial. Git metadata initialized on main then relocated empty to TEMP/MET-SO-Inv-Build.git after sandbox startup failure.


## 2026-12-14T13:28:35.4736257+08:00 • Phase 2 • B02

Added or changed Added scoped 21-table DDL, schema dictionary, empty-target installer and PDO checks. Dependencies and configuration — Development variables and migration audit reference. No database execution or project removals. Fixes, checks and documentation listed in [audit](audits/B02_BUILD_AUDIT.md). Implemented — Not Verified. No verified MySQL target. Grant behavior, schema constraints and migrations require MySQL 8.4 validation.


## 2026-12-14T13:44:23.0748778+08:00 • Phase 2 • B03

Added or changed Built loopback guard, token and CSRF checks, navigation, Dashboard and local assets with license files. Dependencies and configuration — npm TEMP staging with scripts disabled, file hashes matched. Bootstrap 5.3.8 bundle includes Popper, Table 1.24.2, Icons 1.13.1, jQuery 3.7.1, SweetAlert2 11.26.3. No database execution or project removals. Fixes, checks and documentation listed in [audit](audits/B03_BUILD_AUDIT.md). Partially Implemented. Rendered template only. Last verified time is historical. WebView and DB rendering still pending.


## 2026-12-14T13:45:35.4511013+08:00 • Phase 2 • B04

Added or changed Implemented read allowlist, verified-path COM adapter, independent mock transport and SDK schema checks. Dependencies and configuration — Interactive PHP COM, installed Intuit US 13.0 validation schemas. No database execution or project removals. Fixes, checks and documentation listed in [audit](audits/B04_BUILD_AUDIT.md). Partially Implemented. No authorized session. Runtime version, identity, permissions and COM behavior unverified.


## 2026-12-14T13:46:16.8841381+08:00 • Phase 2 • B05

Added or changed Added paged master imports, inactive flags, progress and checkpoints. Dependencies and configuration — None. No database execution or project removals. Fixes, checks and documentation listed in [audit](audits/B05_BUILD_AUDIT.md). Implemented — Not Verified. Master lists refresh in full. Completed pages can be visible during interruption. Failed scopes retain their previous checkpoint. Database upserts unverified.


## 2026-12-14T13:48:11.6354689+08:00 • Phase 2 • B06

Added or changed Mapped order headers, original line positions, site, fulfillment and closure, bounded decimals and deletion markers. Preserved concurrent whitespace-only edits in app/bootstrap.php, app/Config/Database.php, database/migrations/001.php, app/Helpers/Guard.php, app/Controllers/Api.php, public/api/index.php, app/QuickBooks/{Transport,Mock,Xml,Desktop}.php, app/Models/Cache.php and app/Services/Sync.php. Dependencies and configuration — None. No database execution or project removals. Fixes, checks and documentation listed in [audit](audits/B06_BUILD_AUDIT.md). Implemented — Not Verified. Incomplete identity, timestamps or closure stop import. Unsupported groups remain incompatible. Live fulfillment and full-scan absence handling unverified.


## 2026-12-14T13:48:43.5368783+08:00 • Phase 2 • B07

Added or changed Added invoice cache and transaction link replacement in page transactions and invoice deletion handling. Dependencies and configuration — None. No database execution or project removals. Fixes, checks and documentation listed in [audit](audits/B07_BUILD_AUDIT.md). Partially Implemented. US InvoiceRet lacks TotalAmount. Actual total remains unavailable pending verified treatment. No line links inferred.


## 2026-12-14T13:49:37.7468142+08:00 • Phase 2 • B08

Added or changed Built read-only Bootstrap Table registers, details, paging, search and allowlisted sorting. Retained concurrent whitespace edits to public/assets/css/app.css and public/assets/js/app.js. Dependencies and configuration — None. No database execution or project removals. Fixes, checks and documentation listed in [audit](audits/B08_BUILD_AUDIT.md). Implemented — Not Verified. SQL metadata and WebView interaction unverified. Long order lists may truncate in the summary. Open details for individual links.


## 2026-12-14T13:50:52.3325544+08:00 • Phase 2 • B09

Added or changed Implemented local versioned draft persistence, locked transitions, reopening, item search and cancellation. Dependencies and configuration — None. No database execution or project removals. Fixes, checks and documentation listed in [audit](audits/B09_BUILD_AUDIT.md). Implemented — Not Verified. DB conflict and rollback checks outstanding. Changing scope resets current lines. Stored drafts are unaffected until save.


## 2026-12-14T13:51:32.4638666+08:00 • Phase 2 • B10

Added or changed Added independent deterministic FIFO with shared availability, exact keys, source snapshots and unrounded BCMath extensions. Dependencies and configuration — None. No database execution or project removals. Fixes, checks and documentation listed in [audit](audits/B10_BUILD_AUDIT.md). Completed. Verified with synthetic lines within supported scales. Unsupported or missing fields can block allocation. No live pricing evidence.


## 2026-12-14T13:52:13.8957373+08:00 • Phase 2 • B11

Added or changed Connected allocation snapshots, provisional review, explicit approval and shortage blocking. Preserved formatting changes in public/index.php, views/{layouts/main,register/index,master-data/index,invoices/index}.php, tests/unit/{schema,sync,states}.php and tests/integration/{render,xml}.php. Dependencies and configuration — None. No database execution or project removals. Fixes, checks and documentation listed in [audit](audits/B11_BUILD_AUDIT.md). Implemented — Not Verified. Version checks and review writes require DB verification. Totals are extensions only. Create Invoice remains disabled.


## 2026-12-14T13:52:51.9129533+08:00 • Phase 2 • B12

Added or changed Added active master checks and complete customer SO requery with exact PO, item and versioned allocation comparison. Dependencies and configuration — None. No database execution or project removals. Fixes, checks and documentation listed in [audit](audits/B12_BUILD_AUDIT.md). Partially Implemented. Mock detects a newly eligible older SO. Live races and company settings remain unverified. Posting disabled.


## 2026-12-14T13:53:59.7528127+08:00 • Phase 2 • B13

Added or changed Implemented serialized manual read worker, job queue, progress, startup classification and status-only recovery envelope. Dependencies and configuration — None. No database execution or project removals. Fixes, checks and documentation listed in [audit](audits/B13_BUILD_AUDIT.md). Partially Implemented. No DB-backed crash checks, live status lookup or clearing. Unresolved writes remain frozen. Worker assumes interactive launch.


## 2026-12-14T13:55:21.8044225+08:00 • Phase 2 • B14

Added or changed Added CLI-only mock posting workflow, durable request stages, linked XML builder and conservative response classification. Corrected duplicate bootstrap load after the first fixture run failed, and made changed-review state atomic. Dependencies and configuration — None. No database execution or project removals. Fixes, checks and documentation listed in [audit](audits/B14_BUILD_AUDIT.md). Partially Implemented. Live submission blocked. No company-specific field, number, tax or site verification. Confirmed replies remain locked for reconciliation. No authorized accounting target.


## 2026-12-14T13:56:12.9186239+08:00 • Phase 2 • B15

Added or changed Added cache scans, retained issues, activity register and expected versus posted comparison. Dependencies and configuration — None. No database execution or project removals. Fixes, checks and documentation listed in [audit](audits/B15_BUILD_AUDIT.md). Partially Implemented. Mock only. Line positions support diagnostic comparisons, never proof of historical links. No automatic resolution. Official totals, tax and discount semantics unresolved.


## 2026-12-14T14:03:58.1876592+08:00 • Phase 2 • B16

Added or changed Added settings, verification queue action, encrypted company backup and offline empty-schema restore with posting lock. Dependencies and configuration — PHP OpenSSL for AES-GCM, backup environment variables and DB_CHANGE_RECORD. No database execution or project removals. Fixes, checks and documentation listed in [audit](audits/B16_BUILD_AUDIT.md). Partially Implemented. In-memory encryption verified only. Database restore, memory use, ACLs and retention remain unverified.


## 2026-12-14T14:10:19.1652090+08:00 • Phase 2 • B17

Added or changed Built native x64 launcher, scoped startup checks, WebView restrictions, Apache challenge, CLI lease, and Inno recipe. Corrected read-only HOME variable collision in the loopback fixture and worker stat cache. Ignored build outputs and transient Apache log and PID are included in this inventory. Dependencies and configuration — Official NuGet WebView2 1.0.3537.50 in TEMP with signed loader, Framework compiler, private loopback server. No database execution or project removals. Fixes, checks and documentation listed in [audit](audits/B17_BUILD_AUDIT.md). Partially Implemented. Execution policy blocked direct script loading. Ran the commands individually without policy changes. No configured GUI startup, shutdown transaction, package or installer checks.


## 2026-12-14T14:15:30.7514130+08:00 • Phase 2 • B18

Added or changed Reviewed full tree, reconciled reports, added safety and build checks, restricted grants, retained draft lines across scope changes with server validation, checked status-only mock recovery, protected runtime files, and corrected progress counting. Dependencies and configuration — No new dependencies. UTC session setting and stricter scoped grants, PID and backup ignore rules. No database execution or project removals. Fixes, checks and documentation listed in [audit](audits/B18_BUILD_AUDIT.md). Blocked. Build completion blocked by unverified MySQL, company and SDK behavior, financial totals and live recovery, and unverified full desktop operation. No Phase 3 authorization.

The last comparison caught additional external whitespace-only edits in tests/integration/{xml,refresh,recovery,linked}.php, tests/unit/{fifo,compare,backup,safety}.php and workers/quickbooks_worker.php. Preserved these and repeated the full tests/build.ps1 command sequence successfully (exit 0). Updated the final inventory for the XML fixture hash after the second scan.

The SHA-256 inventory is a point-in-time snapshot at the end of the review (14 December 2026, approximately 14:16 Manila). Additional formatting saves observed on views/activity-logs/index.php, views/dashboard/index.php, desktop/launcher/preflight.php and database/restore.php. Preserved them. PHP lint across all source directories and the rendering check passed again. No change to runtime authorization.

Concurrent source formatting continued through the audit cutoff. The final sweep included app/Controllers/Api.php, app/Helpers/Decimal.php, app/Models/Cache.php and the following checksum refreshes — app/Models/Cache.php, app/Models/Register.php, app/QuickBooks/LinkedInvoice.php. App-wide PHP lint passed. This inventory records the cutoff, not future edits.

### 2026-12-14T14:26:01.7932146+08:00 • Build • BC01

Compared all 121 files, recorded the baseline and documented the exposed TEMP metadata and preservation procedure. Completed. No database connection or SQL execution. No persistent environment change. [Modification evidence](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md#bc01).

### 2026-12-14T14:27:10.6903040+08:00 • Build • BC02

Prepared a separate 8.4 configuration and installation runbook. Corrected BC01 document count to 30. Blocked. No database connection or SQL execution. No persistent environment change. [Modification evidence](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md#bc02).

### 2026-12-14T14:34:46.3915225+08:00 • Build • BC01 recheck

Read all 127 files or their digests. Preserved the 121-file BC01 baseline, 6 new files and 8 revisions. The database guard, example and two checks already contained changes beyond the existing log. Original temporary Git metadata remains intact. Completed. See [audit](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md) for files, configuration, DB and checks.

### 2026-12-14T14:35:26.0132399+08:00 • Build • BC02 preflight

Found a new user-local MySQL Community Server 8.4.13 instance at 127.0.0.1 port 3307, distinct from XAMPP. The user authorized setup only if still fresh and uncontested. In Progress. See [audit](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md) for files, configuration, DB and checks.

### 2026-12-14T14:37:31.6673146+08:00 • Build • BC02 verified

Verified MySQL Community 8.4.13 at 127.0.0.1:3307 and provisioned an empty met_so_invoice_dev with separate installer and runtime accounts on the isolated instance. Completed. See [audit](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md) for files, configuration, DB and checks.

### 2026-12-14T14:39:04.8037950+08:00 • Build • BC03

Reviewed the existing .env.example, app/Config/Database.php, tests/unit/schema.php and database/verify.php changes. Added active-post uniqueness, job metadata check, request digest and recovery evidence columns before the first installation. Updated simulation to persist the digest. Installed and verified migration 001. Completed. See [audit](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md) for files, configuration, DB and checks.

### 2026-12-14T14:41:05.1208717+08:00 • Build • BC04

Added hidden --offline-smoke mode and synthetic fixture checks. Rebuilt MET.exe. Verified MySQL-backed offline Dashboard, order, invoice, master, draft, settings and log rendering in WebView2, plus separate-connection draft reopening and cancellation. Completed. See [audit](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md) for files, configuration, DB and checks.

### 2026-12-14T14:41:59.7744337+08:00 • Build • BC05

Verified Enterprise 24.0 R22 x64, both processor registrations, CLI COM, Intuit schemas, runtime and matching interactive session. Added an independent canonical path pin before COM. Only the user-selected D-drive file may be queried. Partially Implemented. See [audit](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md) for files, configuration, DB and checks.

### 2026-12-14T14:43:17.9652067+08:00 • Build • BC06

The authorized path-pinned CLI attempt created QBXMLRP2.RequestProcessor and returned from OpenConnection2 in interactive session 3. BeginSession raised COM dispatch exception 80020009. No ticket, no version enumeration, no CompanyQuery and no company data. Constructor catch invoked CloseConnection. No EndSession required without a ticket. No raw exception payload published. The generic HRESULT does not establish a specific cause. Blocked. See [audit](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md) for files, configuration, DB and checks.

### 2026-12-14T14:44:40.2599910+08:00 • Build • BC07

All seven cache datasets and checkpoints publish atomically. A separate connection reports progress. Missing, duplicate and inconsistent page identities block the import. MySQL fixture checks covered initial and incremental import, updates, links, rollback and deletion. Partially Implemented. See [audit](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md) for files, configuration, DB and checks.

### 2026-12-14T14:45:53.9611423+08:00 • Build • BC08

Verified deterministic FIFO in PHP and draft persistence against isolated MySQL. Added rejection of repeated eligible source identities, invalid dates and timestamp offsets. Source edits, shortage holds, optimistic versions and cancellation checked. Completed. See [audit](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md) for files, configuration, DB and checks.

### 2026-12-14T14:47:11.6300744+08:00 • Build • BC09

Inspected saved request and response, cached relationships and actual decompressed VBA in memory. All 23 links have exact cached pairs. PO, rate and XSD discrepancies found. Cause unresolved. Partially Implemented. See [audit](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md) for files, configuration, DB and checks.

### 2026-12-14T14:52:14.3328929+08:00 • Build • BC10

Added an explicit locked CLI check of a Ready version through the pinned Desktop transport. Rechecks masters and customer-wide order pages, filters exact PO, compares the full allocation, persists material changes with prior sources and requires a new review. Partially Implemented. See [audit](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md) for files, configuration, DB and checks.

### 2026-12-14T14:53:19.2768402+08:00 • Build • BC11

Enforced connection-owned worker lock for post simulation, dequeue, restart and completion. Locked and validated prior job, draft and result transitions. Verified local duplicate controls at Build level. Completed. See [audit](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md) for files, configuration, DB and checks.

### 2026-12-14T14:55:56.3852607+08:00 • Build • BC12

Startup now checks the request digest, original message ID and response before classifying interrupted sends. Preserves status-only mock replies separately. Rejects contradictory success details. Mock dispatch releases its lock and blocks lost responses. Partially Implemented. See [audit](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md) for files, configuration, DB and checks.

### 2026-12-14T14:56:15.6848827+08:00 • Build • BC13

Kept the real transport read-only and the posting entry points disabled. Blocked. See [audit](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md) for files, configuration, DB and checks.

### 2026-12-14T14:58:03.5827578+08:00 • Build • BC14

Reconciliation checks checkpoint coverage, restore status, job outcomes, source mappings, customer, PO, date, exact fulfillment, missing sites, unexpected order links and pre-tax versus reported components. Partially Implemented. See [audit](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md) for files, configuration, DB and checks.

### 2026-12-14T15:01:14.2470678+08:00 • Build • BC15

Added authenticated readback before publishing the archive, locked empty-table checks and restore hold verification. Source and restored digests matched across 69 rows and 20 application tables. Second restore refused. Stopped the disposable process. Completed. See [audit](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md) for files, configuration, DB and checks.

### 2026-12-14T15:03:19.6570840+08:00 • Build • BC16

Rechecked every path and baseline digest, audited private environment actions, kept prior evidence and identified current status separately. Replayed offline commands and MySQL/desktop synthetic checks. Completed. See [audit](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md) for files, configuration, DB and checks.

### 2026-12-14T15:04:23.3330843+08:00 • Build • BC17

Readiness assessment completed. Local MySQL, desktop, drafts, FIFO, duplicate controls and synthetic restore verified. Actual SDK company session failed. Phase 2 remains incomplete. Completed. See [audit](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md) for files, configuration, DB and checks.


### 15 December 2026 • Phase 2 offline continuation

Added workstation mock startup, isolated fixture queries and invoice simulations, durable recovery, cumulative reconciliation, fulfillment labels, draft activity, mode guards and offline workflow checks. Kept the original binary, schema and SDK write denial. Documented the [nine deferred tasks](QB_DEFERRED_INTEGRATION.md) and [actual changes](audits/OFFLINE_BUILD_CONTINUATION_AUDIT.md). Administrator access deferred. No phase transition.


### 15 December 2026 • offline freeze 0.2-dev

Audited the existing implementation, desktop restarts, mock isolation, all thirteen approved requirements and the nine deferred integration tasks. Updated repository exclusions after private-file probes, preservation instructions and current status. No feature, dependency, schema or binary change. No commit, push or metadata relocation. [Final file comparison and validation](audits/OFFLINE_BUILD_FINALIZATION_AUDIT.md).

### 15 December 2026 • local preservation of 0.2-dev

Verified a private encrypted opening copy. Copied existing Git metadata to the project, retained the TEMP original and disabled local line-ending conversion. Added exclusions, a placeholder-only version of the workstation settings in a non-executable launcher example, recovery instructions and [preservation evidence](audits/REPOSITORY_PRESERVATION_AUDIT.md). Redacted private identifiers in historical documentation. No runtime or accounting change.

### 15 December 2026 • MySQL manual import preparation

Added the [installation package](../database/install/README.md), exact SQL ignore exceptions and [audit](audits/DATABASE_IMPORT_PREPARATION_AUDIT.md). Verified the existing schema and verifier read-only on MySQL 8.4.13. No new defaults, migrations, runtime changes, fresh import, service changes or SDK activity.

### 16 December 2026 • Phase 2 BUILD • BC06 authorization review

Added [VBA, PHP and Intuit evidence](audits/QB_AUTHORIZATION_REVIEW.md) and updated integration guidance, README, agent instructions, status, Build report and modification log. Offline lint, fixture, schema and rendering checks passed. No runtime fixes, removals, configuration, dependency, database or QuickBooks changes. Administrator-dependent work remains deferred.

### 16 December 2026 • Phase 2 BUILD • BC06 controlled attempts

Added SDK failure explanations and unit coverage. Updated the CLI, worker job results and desktop read status to distinguish a queued request from a completed check. Recorded [two failures before a ticket](audits/QB_CONNECTION_VERIFICATION.md) and the [authorization analysis](audits/EXISTING_QB_AUTHORIZATION_ANALYSIS.md). Syntax, isolated fixtures, XML, rendering and simulated UI checks passed. No transport, identity, database, persistent configuration, dependency or posting changes. No deletion or rename.

### 16 December 2026 • Phase 2 BUILD • BC06 permission scope and WebView2

Documented read-only, attended access and exclusion of sensitive fields. Added the [WebView2 message smoke check](../tests/integration/webview-messages.ps1). Both display fixtures passed using the inline commands. Direct script launch was blocked by Windows policy. See [the scope audit](audits/BC06_AUTHORIZATION_SCOPE_AUDIT.md).
