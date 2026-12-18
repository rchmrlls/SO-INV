# Development evidence • live posting disabled

## 18 December 2026 • Customer-only selection

Actual desktop invoice preparation now selects by customer across eligible POs. [Verification](audits/MVP_COMPLETION_REPORT.md).

## 18 December 2026 • Attended development workflow

Scoped retrieval, draft editing, review and explicit confirmation are implemented in BUILD. The [MVP report](audits/MVP_COMPLETION_REPORT.md) separates live read and local draft evidence from synthetic posting tests. No production release.

## 18 December 2026 • Actual desktop verified

The [desktop milestone](audits/MVP_COMPLETION_REPORT.md) passed in BUILD. One open order is eligible. Draft persistence and targeted refresh need separate approval. General posting remains disabled.

## 18 December 2026 • First linked development invoice verified

The single attended write authorization is consumed. Preserve the verified request, allocation and recovery evidence. Never replay it. General posting remains disabled. See the [MVP report](audits/MVP_COMPLETION_REPORT.md).

## 18 December 2026 • [MVP attended recovery](audits/MVP_COMPLETION_REPORT.md)

The single extra attended read passed and is consumed. Matching SO unit sets now require fresh active item evidence. Existing flags remain unchanged. No SDK retry, database correction, sync or posting without new authorization.

## 18 December 2026 • [Accelerated MVP](audits/MVP_COMPLETION_REPORT.md)

Offline lint fixed. Added compatibility diagnostics, exact transaction reads, order balance previews and linked allocation checks. The approved read stopped at BeginSession. No retry, cache changes or posting without fresh scope approval. BC07 remains open.

## 18 December 2026 • [BC07 Excel investigation](audits/BC07_EXCEL_REFERENCE_REANALYSIS.md)

BC07 remains open. Workbook comparison corroborates all 111 excess pairs. The exact XML triggers for 26,487 flags remain unresolved. Offline helper lint failed. No posting or repeat synchronization.

## 17 December 2026 • Actual initial synchronization

Publication verified. The company is no longer empty. Compatibility flags, one customer mismatch and 111 quantity exceptions require investigation. BC07 remains open. No ordinary-user or desktop register certification. [Import report](audits/BC07_ACTUAL_INITIAL_SYNCHRONIZATION_REPORT.md) · [Reconciliation](audits/BC07_ACTUAL_SOURCE_CACHE_RECONCILIATION.md)

## 17 December 2026 • BC07 actual MySQL transaction validation

The focused transaction gate passed on real MySQL with synthetic source data. Three validation scopes retained. No live QuickBooks import or multi-company restore. BC07 remains open and B18 blocked. [Actual MySQL validation](audits/BC07_ACTUAL_MYSQL_TRANSACTION_VALIDATION.md)

## 17 December 2026 • BC07 synchronization reliability

IMPLEMENTED — ISOLATED VALIDATION PASSED. BC06 preserved. All 24 fault categories exercised with synthetic components. Real transaction and SDK behavior remain unverified. No initialization, actual import, BC08, B18 or phase transition. [Implementation and validation](audits/BC07_SYNCHRONIZATION_RELIABILITY_IMPLEMENTATION.md)

## 17 December 2026 • BC07 preflight

BC07 preflight verified. Dedicated MySQL running under new authority. No new SDK session or SQL data changes. Candidate clean. Full import and reconciliation pending approval and resolution of reporting limitations. BC08, B18 and Phase 3 remain blocked. [Preflight](audits/BC07_PREFLIGHT_VERIFICATION.md) · [Plan](audits/BC07_SYNCHRONIZATION_EXECUTION_PLAN.md)

## 17 December 2026 • BC06 attended verification passed

BC06 passed on the newly designated file in one attended read-only session. The administrator confirmed the open-company restriction. CompanyQuery matched the expected identity and cleanup passed. MySQL was gracefully stopped under separate approval. Keep it stopped. BC07 requires new authorization and isolation review. B18 and Phase 3 remain blocked. [Live evidence](audits/BC06_REPLACEMENT_COMPANY_VERIFICATION.md).

## 17 December 2026 • BC06 clean restart preparation

BC06 blocked before COM. The sole new target resolved, but Windows denied shared read access. Both expected names, inherited permissions and one-attempt approval remain outstanding. Previous BC07 publication remains unknown. No MySQL startup, BC07, B18 or Phase 3. [Preparation](audits/QB_CLEAN_RESTART_PREPARATION.md) · [Verification](audits/BC06_REPLACEMENT_COMPANY_VERIFICATION.md)

## 16 December 2026 • BC06 and BC07 status

Original BC06 administrator session verified. Replacement BC06 pending. BC07 interrupted or incomplete, with publication unknown. MySQL must stay stopped. No ordinary-user result or real register proof. B18 blocked. Phase 2 BUILD only. [Actual integration audit](audits/BC06_BC07_ACTUAL_INTEGRATION_AUDIT.md).

The replacement's single read-only attempt failed at BeginSession (80042580). BC06 is blocked on first-time administrator permission. BC07 remains on hold.

**16 December 2026 • BC06 preflight.** [Scope and display audit](audits/BC06_AUTHORIZATION_SCOPE_AUDIT.md). The approved path resolved. WebView2 rendered both outcomes with offline fixtures. Actual BC06 authorization remains a prerequisite for BC07. No work beyond BC07 authorized.

**16 December 2026 • BC06 resumed, blocked at first-time authorization.** [Two controlled SDK attempts](audits/QB_CONNECTION_VERIFICATION.md) on the newly approved isolated file returned a dialog error, then a requirement for the QuickBooks administrator to grant MET SO-INVOICE Development access. No ticket, runtime versions, company response or synchronization. New CLI and worker messages and desktop job results checked offline. BC07–14 and B18 remain blocked or deferred. No further SDK attempt pending administrator review and explicit resumption.

**16 December 2026 • BC06 remains blocked.** [Static authorization review](audits/QB_AUTHORIZATION_REVIEW.md) found distinct workbook and PHP application names. No verified development grant or supported transfer. Review explicit SDK read-only preferences before seeking administrator consent. BC06–14 remain deferred and B18 remains blocked. No SDK retry or phase change.

**15 December 2026 • manual installation package.** Read-only confirmation found the existing MySQL 8.4.13 development database on 3307 with migration 001 and 21 tables. XAMPP defaults to MariaDB on 3306. No reinstall on this workstation. [Manual instructions](../database/install/README.md) and [audit](audits/DATABASE_IMPORT_PREPARATION_AUDIT.md) added in the working tree after v0.2-dev. Static checks and the read-only verifier completed. Neither import was executed. BUILD only, integration deferred, posting disabled.

**Local preservation • 15 December 2026.** The permanent repository uses `.git` on `main`. The private opening snapshot passed SHA-256 verification. See the [preservation audit](audits/REPOSITORY_PRESERVATION_AUDIT.md) for the `v0.2-dev` baseline and verification record. Earlier Git observations describe their respective cutoffs.

**Baseline freeze • 0.2-dev** — [Offline finalization](audits/OFFLINE_BUILD_FINALIZATION_AUDIT.md) completed on 15 December 2026. Existing offline behavior verified again, no application changes. Git preservation was pending at that cutoff. Stop further development. BC06–14 integration remains deferred pending administrator authorization. B18 and overall Phase 2 remain incomplete. No formal TEST or production.

**15 December 2026** • Independent offline Build scope completed. Mock Mode is available through desktop/Start-Mock.cmd. Administrator access is deferred. Read [offline results](BUILD_REPORT.md#offline-build-assessment) and [resumption register](QB_DEFERRED_INTEGRATION.md). Phase 2 remains open, B18 blocked, no live posting.

**14 December 2026 • prior BC01–17 decision** • Build remains blocked by the SDK session and linked transaction verification. See [current report](BUILD_REPORT.md#continuation-decision) and [audit](audits/FINAL_BUILD_CONTINUATION_AUDIT.md). Do not start Phase 3.

## Historical B01–B18 findings


- B01 Project Foundation — Completed. Established approved directories, reference and environment audits, plan baseline, safety rules, ignore and Apache denial. No independent Phase 1 file. Shared web root requires continued denial. Git metadata initialized on main then relocated empty to TEMP/MET-SO-Inv-Build.git after sandbox startup failure.
- B02 Database Foundation — Implemented — Not Verified. Added scoped 21-table DDL, schema dictionary, empty-target installer and PDO checks. No verified MySQL target. Grant behavior, schema constraints and migrations require MySQL 8.4 validation.
- B03 Frontend Foundation — Partially Implemented. Built loopback guard, token and CSRF checks, navigation, Dashboard and local assets with license files. Template and local HTTP checked. Last verified time is historical. WebView and DB rendering still pending.
- B04 QuickBooks Connection — Partially Implemented. Implemented read allowlist, verified-path COM adapter, independent mock transport and SDK schema checks. No authorized session. Runtime version, identity, permissions and COM behavior unverified.
- B05 Master Data Synchronization — Implemented — Not Verified. Added paged master imports, inactive flags, progress and checkpoints. Master lists refresh in full. Completed pages can be visible during interruption. Failed scopes retain their previous checkpoint. Database upserts unverified.
- B06 Sales Order Synchronization — Implemented — Not Verified. Mapped order headers, original line positions, site, fulfillment and closure, bounded decimals and deletion markers. Preserved concurrent whitespace-only edits in app/bootstrap.php, app/Config/Database.php, database/migrations/001.php, app/Helpers/Guard.php, app/Controllers/Api.php, public/api/index.php, app/QuickBooks/{Transport,Mock,Xml,Desktop}.php, app/Models/Cache.php and app/Services/Sync.php. Incomplete identity, timestamps or closure stop import. Unsupported groups remain incompatible. Live fulfillment and full-scan absence handling unverified.
- B07 Invoice Synchronization — Partially Implemented. Added invoice cache and transaction link replacement in page transactions and invoice deletion handling. US InvoiceRet lacks TotalAmount. Actual total remains unavailable pending verified treatment. No line links inferred.
- B08 Registers — Implemented — Not Verified. Built read-only Bootstrap Table registers, details, paging, search and allowlisted sorting. Retained concurrent whitespace edits to public/assets/css/app.css and public/assets/js/app.js. SQL metadata and WebView interaction unverified. Long order lists may truncate in the summary. Open details for individual links.
- B09 Draft Management — Implemented — Not Verified. Implemented local versioned draft persistence, locked transitions, reopening, item search and cancellation. DB conflict and rollback checks outstanding. B18 retains requested lines after scope changes and validates them on save. Stored drafts are unaffected until save.
- B10 FIFO Allocation — Completed. Added independent deterministic FIFO with shared availability, exact keys, source snapshots and unrounded BCMath extensions. Verified with synthetic lines within supported scales. Unsupported or missing fields can block allocation. No live pricing evidence.
- B11 Invoice Review — Implemented — Not Verified. Connected allocation snapshots, provisional review, explicit approval and shortage blocking. Preserved formatting changes in public/index.php, views/{layouts/main,register/index,master-data/index,invoices/index}.php, tests/unit/{schema,sync,states}.php and tests/integration/{render,xml}.php. Version checks and review writes require DB verification. Totals are extensions only. Create Invoice remains disabled.
- B12 Automatic Pre-Posting Refresh — Partially Implemented. Added active master checks and complete customer SO requery with exact PO, item and versioned allocation comparison. Mock detects a newly eligible older SO. Live races and company settings remain unverified. Posting disabled.
- B13 Persistent Job and Recovery Foundation — Partially Implemented. Implemented serialized manual read worker, job queue, progress, startup classification and status-only recovery envelope. No DB-backed crash checks, live status lookup or clearing. Unresolved writes remain frozen. Worker assumes interactive launch.
- B14 Linked Invoice Creation — Partially Implemented. Added CLI-only mock posting workflow, durable request stages, linked XML builder and conservative response classification. Corrected duplicate bootstrap load after the first fixture run failed, and made changed-review state atomic. Live submission blocked. No company-specific field, number, tax or site verification. Confirmed replies remain locked for reconciliation. No authorized accounting target.
- B15 Reconciliation and Logs — Partially Implemented. Added cache scans, retained issues, activity register and expected versus posted comparison. Mock only. Line positions support diagnostic comparisons, never proof of historical links. No automatic resolution. Official totals, tax and discount semantics unresolved.
- B16 Settings and Backup — Partially Implemented. Added settings, verification queue action, encrypted company backup and offline empty-schema restore with posting lock. In-memory encryption verified only. Database restore, memory use, ACLs and retention remain unverified.
- B17 Desktop Runtime — Partially Implemented. Built native x64 launcher, scoped startup checks, WebView restrictions, Apache challenge, CLI lease, and Inno recipe. Corrected read-only HOME variable collision in the loopback fixture and worker stat cache. Ignored build outputs and transient Apache log and PID are included in this inventory. Execution policy blocked direct script loading. Ran the commands individually without policy changes. No configured GUI startup, shutdown transaction, package or installer checks.
- B18 Build Completion — Blocked. Reviewed full tree, reconciled reports, added safety and build checks, restricted grants, retained draft lines across scope changes with server validation, checked status-only mock recovery, protected runtime files, and corrected progress counting. Build completion blocked by unverified MySQL, company and SDK behavior, financial totals and live recovery, and unverified full desktop operation. No Phase 3 authorization.

### BC01 Baseline and Repository Integrity Audit — Completed

Compared all 121 files, recorded the baseline and documented the exposed TEMP metadata and preservation procedure. No committed source snapshot. Durable preservation requires separate authorization.

### BC02 Isolated MySQL Environment Resolution — Blocked

Prepared a separate 8.4 configuration and installation runbook. Corrected BC01 document count to 30. No isolated instance established. Authorization pending. Port must be rechecked.

### BC01 recheck • Completed

Read all 127 files or their digests. Preserved the 121-file BC01 baseline, 6 new files and 8 revisions. The database guard, example and two checks already contained changes beyond the existing log. Original temporary Git metadata remains intact. No commit or lasting Git backup. Source protection still relies on the work tree and audit digests.

### BC02 preflight • In Progress

Found a new user-local MySQL Community Server 8.4.13 instance at 127.0.0.1 port 3307, distinct from XAMPP. The user authorized setup only if still fresh and uncontested. Freshness and grants must be rechecked during setup. The user-local instance is not a Windows service.

### BC02 verified • Completed

Verified MySQL Community 8.4.13 at 127.0.0.1:3307 and provisioned an empty met_so_invoice_dev with separate installer and runtime accounts on the isolated instance. The server is a user process. No automatic restart or service installation. Protected settings require the original Windows user.

### BC03 • Completed

Reviewed the existing .env.example, app/Config/Database.php, tests/unit/schema.php and database/verify.php changes. Added active-post uniqueness, job metadata check, request digest and recovery evidence columns before the first installation. Updated simulation to persist the digest. Installed and verified migration 001. Immutable installed digest. Further schema changes require a new version. Posting races and SDK behavior require separate checks.

### BC04 • Completed

Added hidden --offline-smoke mode and synthetic fixture checks. Rebuilt MET.exe. Verified MySQL-backed offline Dashboard, order, invoice, master, draft, settings and log rendering in WebView2, plus separate-connection draft reopening and cancellation. Hidden navigation and controller smoke checks only. No accounting activation or installer validation.

### BC05 • Partially Implemented

Verified Enterprise 24.0 R22 x64, both processor registrations, CLI COM, Intuit schemas, runtime and matching interactive session. Added an independent canonical path pin before COM. Only the user-selected D-drive file may be queried. File has the Windows read-only attribute. Leave it unchanged. Company identity, authorization and runtime versions need an SDK session.

### BC06 • Blocked

The authorized path-pinned CLI attempt created QBXMLRP2.RequestProcessor and returned from OpenConnection2 in interactive session 3. BeginSession raised COM dispatch exception 80020009. No ticket, no version enumeration, no CompanyQuery and no company data. Constructor catch invoked CloseConnection. No EndSession required without a ticket. No raw exception payload published. The generic HRESULT does not establish a specific cause. Needs the exact approved file open under its administrator and integrated application consent. No silent fallback.

### BC07 • Partially Implemented

All seven cache datasets and checkpoints publish atomically. A separate connection reports progress. Missing, duplicate and inconsistent page identities block the import. MySQL fixture checks covered initial and incremental import, updates, links, rollback and deletion. No real SDK synchronization. One transaction per run increases lock and undo space use. Confirm timestamp and deletion behavior on the authorized company.

### BC08 • Completed

Verified deterministic FIFO in PHP and draft persistence against isolated MySQL. Added rejection of repeated eligible source identities, invalid dates and timestamp offsets. Source edits, shortage holds, optimistic versions and cancellation checked. Synthetic data only. No live inheritance evidence.

### BC09 • Partially Implemented

Inspected saved request and response, cached relationships and actual decompressed VBA in memory. All 23 links have exact cached pairs. PO, rate and XSD discrepancies found. Cause unresolved. The snapshot cannot establish source state or company at send time. No historical ID sent to the SDK.

### BC10 • Partially Implemented

Added an explicit locked CLI check of a Ready version through the pinned Desktop transport. Rechecks masters and customer-wide order pages, filters exact PO, compares the full allocation, persists material changes with prior sources and requires a new review. SDK session blocked. No verified automatic pre-submit run against QuickBooks. A prior CLI result never authorizes posting.

### BC11 • Completed

Enforced connection-owned worker lock for post simulation, dequeue, restart and completion. Locked and validated prior job, draft and result transitions. Verified local duplicate controls at Build level. Limited to local MySQL and mock-only admission. No assurance of SDK-side processing or real invoice delivery.

### BC12 • Partially Implemented

Startup now checks the request digest, original message ID and response before classifying interrupted sends. Preserves status-only mock replies separately. Rejects contradictory success details. Mock dispatch releases its lock and blocks lost responses. Real SDK recovery retrieval, reconciliation after an actual creation and clearing remain unverified and disabled. No resubmission or unlock on ambiguity.

### BC13 • Blocked

Kept the real transport read-only and the posting entry points disabled. No verified SDK session, read sync, live refresh or SDK recovery evidence. Authorization covers reads only. No invoice created or inspected in QuickBooks.

### BC14 • Partially Implemented

Reconciliation checks checkpoint coverage, restore status, job outcomes, source mappings, customer, PO, date, exact fulfillment, missing sites, unexpected order links and pre-tax versus reported components. No actual linked transaction available. SDK line relationship and official total can be unavailable. Retained findings need manual review. Later independent fulfillment can trigger a discrepancy.

### BC15 • Completed

Added authenticated readback before publishing the archive, locked empty-table checks and restore hold verification. Source and restored digests matched across 69 rows and 20 application tables. Second restore refused. Stopped the disposable process. Local synthetic scope only. No QuickBooks file backup, cross-account key recovery or external disaster recovery demonstrated. Protected data directories retained.

### BC16 • Completed

Rechecked every path and baseline digest, audited private environment actions, kept prior evidence and identified current status separately. Replayed offline commands and MySQL/desktop synthetic checks. No durable Git snapshot. All source untracked. The TEMP preservation procedure needs separate approval. SDK blocker persists.

## Current milestone disposition

- Completed within Build scope — BC01–04, BC08, BC11, BC15–16. BC17 assesses readiness only.
- Partially Implemented — BC05, BC07, BC09–10, BC12 and BC14.
- Blocked — BC06 and BC13. B18 remains open. Next dependency is the exact authorized test company and its administrator session.

### BC17 • Completed

Readiness assessment completed. Local MySQL, desktop, drafts, FIFO, duplicate controls and synthetic restore verified. Actual SDK company session failed. Phase 2 remains incomplete. No actual synchronization, automatic live refresh, verified SDK recovery, linked creation, assigned number, inheritance or linked reconciliation. No permission for Phase 3 or production.


## 15 December 2026 • offline disposition

- BC01–04, BC15–17 • Baseline verified, dedicated MySQL restarted without installation, 001 unchanged, actual Windows mock Dashboard and manual sync verified. New synthetic encrypted backups passed readback. Previous disposable restore result retained.
- BC05–14 • No COM call. Mock workflow, synthetic ledger, review differences, posting outcome simulation, recovery and reconciliation completed within offline scope. No actual integration evidence added. Administrator-dependent work explicitly deferred.
- Next authorized phase remains BUILD. Wait for the user to resume SDK verification. Read permission alone cannot authorize any invoice check.
