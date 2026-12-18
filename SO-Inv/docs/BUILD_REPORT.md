# MET SO-INVOICE • Phase 2 Build assessment

## 17 December 2026 • Actual initial synchronization

One attended full import published 87,069 cache rows, seven checkpoints and a matching run digest. Historical and disposable fingerprints matched. Business verification remains incomplete. [Import report](audits/BC07_ACTUAL_INITIAL_SYNCHRONIZATION_REPORT.md) · [Reconciliation](audits/BC07_ACTUAL_SOURCE_CACHE_RECONCILIATION.md)

## 17 December 2026 • BC07 actual MySQL transaction validation

Twelve real MySQL cases passed, including actual writer and reader disconnects. An application exception simulated loss of acknowledgement after a successful commit. Volume publication and independent verification passed with no reconciliation differences. [Actual MySQL validation](audits/BC07_ACTUAL_MYSQL_TRANSACTION_VALIDATION.md)

## 17 December 2026 • BC07 synchronization reliability

Verified 75 PHP files, five scripts, synthetic fault decisions and 82,035 observations over 149 pages. Before and after read-only comparisons matched the protected baseline. No live sync, database writes or service changes. [Implementation and validation](audits/BC07_SYNCHRONIZATION_RELIABILITY_IMPLEMENTATION.md)

## 17 December 2026 • BC07 preflight

Verified migration 001, 21 live InnoDB tables, empty candidate scope, idle worker lock and authenticated backups covering 32 scopes. Historical progress reached 22,400 invoices with no visible historical cache or checkpoints. Commit outcome remains unresolved. No live sync. [Preflight](audits/BC07_PREFLIGHT_VERIFICATION.md) · [Plan](audits/BC07_SYNCHRONIZATION_EXECUTION_PLAN.md)

## 17 December 2026 • BC06 attended verification passed

One live diagnostic passed all 15 connection, permission, identity and cleanup checks with exit 0. US qbXML 13.0 supported. No SDK retry, sync, SQL or posting. The dedicated server was found running and gracefully stopped with separate approval. No application changes. [Execution record](audits/BC06_REPLACEMENT_COMPANY_VERIFICATION.md).

## 17 December 2026 • BC06 clean restart preparation

Reviewed 60 documents, local Git objects, configuration, session checks and sync isolation. Path fingerprints agreed. Shared open failed. Offline syntax, permission fixtures, error handling, XML and render checks passed. No new live result or release decision. [Preparation](audits/QB_CLEAN_RESTART_PREPARATION.md) · [Verification](audits/BC06_REPLACEMENT_COMPANY_VERIFICATION.md)

## 16 December 2026 • BC06 and BC07 status

The administrator session, qbXML 13.0 CompanyQuery and session cleanup passed on the previous test company. WebView2 display checks used controlled outcomes. The full import last reported 22,000 invoices. Publication, cleanup for that job, repeat synchronization and register checks remain unverified. The new target has no verified session. Leave MySQL stopped. [Actual integration audit](audits/BC06_BC07_ACTUAL_INTEGRATION_AUDIT.md).

The replacement's single read-only attempt failed at BeginSession (80042580). BC06 is blocked on first-time administrator permission. BC07 remains on hold.

**16 December 2026 • BC06 scope review.** [WebView2 and authorization evidence](audits/BC06_AUTHORIZATION_SCOPE_AUDIT.md) confirms the desktop warning and success messages render with isolated job responses. No SDK success can be inferred from the display. Real posting remains disabled. Phase 2 BUILD only.

**16 December 2026 • BC06 follow-up.** The [controlled verification](audits/QB_CONNECTION_VERIFICATION.md) reached the local processor twice. A dialog blocked the first session. The second established the need for first-time administrator permission on the selected file. No connected company verification or sync. [Error display, evidence and change audit](audits/EXISTING_QB_AUTHORIZATION_ANALYSIS.md). The frozen tag remains intact. Phase 2 incomplete and posting disabled.

**16 December 2026 • Phase 2 authorization assessment.** [Workbook and worker comparison](audits/QB_AUTHORIZATION_REVIEW.md) supports reuse of the installed processor. The PHP client needs its own company authorization. Its read allowlist currently operates in PHP only. Documentation updated after offline checks. No new SDK evidence, change to v0.2-dev or release of BC06–14 or B18.

**15 December 2026 • installation SQL.** Prepared a [fresh-install package](../database/install/README.md) with canonical migration 001, optional synthetic ledger inputs and a read-only verifier. Confirmed the existing 3307 installation through metadata and 13 read-only result sets. No writes or new installation. See [comparison and limits](audits/DATABASE_IMPORT_PREPARATION_AUDIT.md). This work does not change the frozen application, SDK hold or Phase 2 status.

**Local preservation • 15 December 2026.** The permanent repository uses `.git` on `main`. The private opening snapshot passed SHA-256 verification. See the [preservation audit](audits/REPOSITORY_PRESERVATION_AUDIT.md) for the `v0.2-dev` baseline and verification record. Earlier Git observations describe their respective cutoffs. No new functional checks or phase transition. The workstation helper, compiled output and runtime state remain private.

**Frozen offline baseline • 0.2-dev • 15 December 2026** — [Finalization audit, traceability and complete inventory](audits/OFFLINE_BUILD_FINALIZATION_AUDIT.md). Offline Build completed. SDK verification deferred pending administrator authorization. Phase 2 incomplete, formal TEST unauthorized and production not ready. No application code changed at finalization.

**15 December 2026** • [Offline Build assessment](#offline-build-assessment) supersedes the earlier offline status. Administrator-dependent work is deferred.

**14 December 2026 • BC17** — Phase 2 remains blocked. See [continuation decision](#continuation-decision) for current evidence. Earlier milestone assessments are retained as dated history.

14 December 2026 • Windows development workstation • **Build incomplete. No phase transition.**

The approved scope is the local SO-to-invoice client in [SYSTEM_PLAN.md](SYSTEM_PLAN.md). The supplied Phase 2 directive is the available baseline. No independent Phase 1 artifact was in the workspace. QuickBooks remains authoritative. No macro, DB setup, QuickBooks request, installer or production activation was run against a live target. The desktop cannot yet be used to issue an invoice.

## Readiness declaration

| Area | Evidence-based status |
|---|---|
| PLAN STATUS | Finalized and approved by user report |
| BUILD STATUS | Partially implemented. Completion blocked |
| FORMAL TEST STATUS | Not started, not authorized |
| DEBUG STATUS | Dedicated phase not started, not authorized |
| PRODUCTION STATUS | Not ready, not authorized |
| QUICKBOOKS CONNECTION STATUS | Local installation detected. No authorized session |
| LINKED INVOICE CREATION STATUS | XSD and mock only. No live submission |
| DUPLICATE PREVENTION STATUS | Local controls in source. DB concurrency unverified |
| TRANSACTION RECOVERY STATUS | Mock status probes and interruption classification only. Live recovery blocked |
| DATABASE MIGRATION STATUS | DDL inspected. Zero executions. MySQL 8.4 target required |
| DESKTOP APPLICATION STATUS | x64 launcher compiled, offline paths and Apache checked. Full WebView2 launch unverified |
| DOCUMENTATION STATUS | B01–B18 reports, rules, schema, limitations and final audit recorded. No acceptance sign-off |
| PRODUCTION POSTING STATUS | Disabled. COM allowlist rejects all writes |

## Milestone disposition

B01 foundation and B10 FIFO reached their scoped Build gates. B02, B05, B06, B08, B09 and B11 have implementation with missing runtime verification. B03, B04, B07 and B12–B17 are partial. B18 review was performed and completion is blocked by these gaps. [Development status](DEVELOPMENT_STATUS.md) describes individual results. The [final audit](audits/FINAL_BUILD_AUDIT.md) is the file, configuration, dependency and change inventory for this report. See [changelog](CHANGELOG.md) for individual milestone reports, exact check commands and observed results.

## Traceability

| Rule | Implementation | Build evidence | Status |
|---|---|---|---|
| BR-001 | public/index.php, views/layouts/main.php, database/schema.sql | render.php and schema review | Dashboard entry verified |
| BR-002 | app/QuickBooks/{Desktop,Xml}.php, app/Services/Sync.php | xml.php allowlist and schema | Mock only |
| BR-003 | app/Services/{Drafts,Fifo}.php | fifo.php customer, spaces and leading zeros | PHP verified, DB pending |
| BR-004 | app/Services/Fifo.php | fifo.php and refresh.php | Fixture verified |
| BR-005 | app/Services/Fifo.php, app/QuickBooks/LinkedInvoice.php | fifo.php different rates, linked.php no override | Source math verified, inheritance blocked |
| BR-006 | app/Services/{Fifo,Review,Jobs}.php | fifo.php fractional shortage | Arithmetic verified, workflow pending |
| BR-007 | app/QuickBooks/LinkedInvoice.php | linked.php omits RefNumber, parses 0007 | Mock only |
| BR-008 | app/QuickBooks/Records.php, app/Services/{Fifo,Reconcile}.php | sync.php, fifo.php, compare.php | Mock only |
| BR-009 | app/Services/{Drafts,Review}.php, views/{drafts,invoices}/index.php | states.php | Persistence unverified |
| BR-010 | views/register/index.php, desktop/launcher/Launcher.cs | Code inventory, no print engine | Printing remains in QuickBooks |
| BR-011 | desktop/launcher/{Launcher.cs,httpd.conf}, app/Helpers/Guard.php | B17 loopback and launcher checks | Partial, GUI and MySQL pending |
| BR-012 | workers/quickbooks_worker.php, app/Services/{Sync,Refresh,Simulation}.php | sync.php, refresh.php | Mock only |
| BR-013 | desktop/launcher/preflight.php, app/Services/{Drafts,Fifo}.php | code review, fifo.php | Offline math verified, desktop pending |

## Implementation and limits

- Dashboard, invoice entry, draft management, order and invoice registers, master views, manual sync progress, reconciliation, logs and settings have PHP and local UI implementations. Dashboard shows last verified availability, not a real-time probe. Settings queues a company check. Database and GUI behavior still require a configured workstation.
- [Database dictionary](DATABASE_DESIGN.md) includes the complete 21-table MySQL 8.4 schema, keys and migration ownership. Installer 001 only targets an authorized empty development schema. XAMPP supplies MariaDB 10.4.32. No database was connected, created, migrated, seeded, backed up or restored. No credentials were provisioned. Live grants, foreign keys, SQL dialect, rollback, throughput, pagination and concurrent edit checks remain open.
- Enterprise 24.0 R22 x64, COM registration and local XSD files found. [SDK findings](audits/QUICKBOOKS_COMPATIBILITY_AUDIT.md) and [integration details](QB_INTEGRATION.md) distinguish schema from runtime support. No company identity supplied or assumed. Startup defaults to reads disabled. Manual refresh has no scheduler. Checkpoints replay overlap. Completed pages remain visible on interruption. Full-scan absence marking, deletion retention, inactive records, time zones and service interruptions require verification.
- [Workbook review](audits/EXCEL_REFERENCE_AUDIT.md) records a saved invalid-link rejection and tie-break conflict. The new independent FIFO engine uses date, creation, bytewise transaction ID and original position, shared remaining quantities and BCMath, up to 10 fractional quantity and 12 rate places. Amount extensions use 22 places. No currency policy or tax rate is inferred.
- Targeted refresh queries customer scope including previously unseen orders. Mock evidence showed an older order forces review. External edits are still possible. XML line links contain the original order and line IDs with quantity. No number is supplied. Mock responses demonstrate parsing only. Rates, warehouse, units, partial fulfillment, multiple source orders and company numbering need actual isolated verification. Group, serialized, lot, bin and special charge handling is restricted or incomplete. Unsupported records can interrupt import. Subtotal and tax remain distinct. An authoritative total is not inferred from InvoiceRet.
- Queue, version checks, uniqueness, row locks, client locking, worker advisory lock and durable request/response stages are implemented. Interrupted pre-send, sending, rejection, confirmed-but-unrecorded and uncertain outcomes have distinct handling. Development simulation takes only a Mock. No end-to-end persistence proof, no live message-set recovery or clearing, no automatic retry or release of verification holds. Full recording of verified application-created invoices, including Posted state, remains unfinished.
- Reconciliation flags missing records, duplicate references, links, quantity, rate, warehouse, fulfillment and amount differences. It retains evidence. Historical links are transaction-level. Line comparisons are positional diagnostics. No live tax, rounding or final payment verification and no automated accounting correction. The application-created invoice comparison needs a verified persisted draft link before it can work end to end.
- Per-launch token, challenge, exact Host and Origin, CSRF and navigation restrictions, dedicated Apache binding and outer web denial implemented. Validate Windows ACLs, local service ownership, closed ports, backup custody and WebView behavior during remaining Build work. No employee accountability. Private recovery payloads need DB access controls. AES-GCM record authentication checked in memory. Controlled restore needs a separate verified empty development schema and reconciliation. No installer built.
- Known limits include the temporary Git metadata location, local XAMPP paths and execution policy, the need for sufficient memory during large reads and exports, truncated register summaries, no tested shutdown during an in-flight request, and no real service failure validation. No pass claim for unknowns.

## Validation and follow-up

[Final checks](audits/B18_BUILD_AUDIT.md) include syntax for 52 PHP and five JavaScript files, 12 isolated PHP check scripts, Intuit XSD checks, Apache syntax and an offline launcher check. [B17](audits/B17_BUILD_AUDIT.md) records the compiler and dedicated HTTP smoke run. The first combined linked fixture failed on repeated bootstrap loading and was fixed. The first HTTP fixture hit the PowerShell HOME name and was corrected. Those checks then passed. No formal tests run.

Stay in Phase 2. First establish a separately authorized MySQL 8.4 development target, independent UUID, grants and backup evidence. Verify the schema, worker, persistence, crash decisions, restore and GUI there. Obtain explicit isolated company approval and identity before checking actual reads. Close the SDK, pricing, tax, totals, recovery and linking gaps under the applicable authorization. Require a new readiness audit. Only after Build and explicit Phase 3 approval use [the acceptance baseline](ACCEPTANCE_CRITERIA.md).

**BC01 • Completed** Compared all 121 files, recorded the baseline and documented the exposed TEMP metadata and preservation procedure. No committed source snapshot. Durable preservation requires separate authorization.

**BC02 • Blocked** Prepared a separate 8.4 configuration and installation runbook. Corrected BC01 document count to 30. No isolated instance established. Authorization pending. Port must be rechecked.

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

## Continuation decision

14 December 2026 • Phase 2 BUILD • **Do not advance to Phase 3.**

| Required declaration | Finding |
| --- | --- |
| PLAN STATUS | Finalized and approved |
| BUILD STATUS | Partially implemented. B18 and Phase 2 exit blocked |
| REPOSITORY INTEGRITY STATUS | Inventory reconciled. No commits or tracked source. TEMP remains at risk |
| MYSQL ENVIRONMENT STATUS | Verified dedicated MySQL 8.4.13 on 127.0.0.1 port 3307 |
| DATABASE MIGRATION STATUS | 001 applied and verified, 21 tables |
| DESKTOP STARTUP STATUS | Compiled launcher passed hidden WebView2 and single-instance checks, no login |
| QUICKBOOKS CONNECTION STATUS | Blocked at BeginSession, HRESULT 80020009 |
| SYNCHRONIZATION STATUS | Real MySQL with synthetic replies passed. Actual SDK import blocked |
| FIFO STATUS | Local deterministic and MySQL draft checks passed |
| PRE-POSTING REFRESH STATUS | Scope comparison passed with fixtures. Automatic SDK run unverified |
| DUPLICATE PREVENTION STATUS | Local worker, PHP and MySQL controls verified |
| SDK ERROR RECOVERY STATUS | Persistent restart cases passed with fixtures. SDK recovery unverified |
| LINKED INVOICE CREATION STATUS | Blocked, no authorized send. Number and inheritance unverified |
| RECONCILIATION STATUS | Local discrepancies detected. Real linked fulfillment unverified |
| BACKUP AND RESTORE STATUS | Synthetic encrypted round trip verified. Restore locked |
| README.md STATUS | Updated and reviewed |
| AGENTS.md STATUS | Updated and reviewed |
| MODIFICATION AUDIT STATUS | Reconciled to BC01 and resumption records |
| FORMAL TEST STATUS | Not authorized or started |
| DEBUG STATUS | Not authorized or started |
| PRODUCTION STATUS | Not authorized or started |
| PRODUCTION POSTING STATUS | Disabled |

### Findings against the continuation requirements

1. **Executive summary** — The desktop now runs against a real, isolated MySQL database. QuickBooks could not establish a session with the approved test company. There is no authenticated company result, invoice or production activation.
2. **Original blockers** — Missing MySQL evidence, unexecuted DDL, desktop startup, temporary Git metadata, duplicate and recovery gaps, actual integration, reconciliation and restore.
3. **Resolved** — Private MySQL, first migration, dashboard and register smoke, persistent drafts, local duplicate controls and synthetic encrypted restore.
4. **Remaining blockers** — Verified company session, full and incremental real reads, automatic refresh, real recovery protocol, supported linkage, inheritance and fulfillment. Separate posting permission is absent.
5. **Repository** — Main is unborn. Work tree is explicit and external TEMP metadata can be lost. No remote, index or tracked content. Preserve as described in [integrity procedure](audits/REPOSITORY_INTEGRITY_AUDIT.md).
6. **MySQL** — Dedicated user-local loopback 8.4.13 Community instance. Scoped grants and DPAPI protection. No service or XAMPP changes. See [environment](audits/MYSQL_ENVIRONMENT_AUDIT.md).
7. **Database history** — [Migration 001](audits/DATABASE_MIGRATION_EXECUTION_AUDIT.md) on both blank development targets. 21 PKs, 38 FKs, 8 unique constraints, 3 checks and 51 indexes. Primary contains only development fixtures from these checks. Secondary stopped after restore. No production SQL.
8. **Startup** — [Compiled WebView2 check](audits/DESKTOP_STARTUP_AUDIT.md) displayed seven sections in a hidden window. API read nine register datasets. Dashboard without login, persistent offline drafts and cancellation passed.
9. **Compatibility** — Enterprise Solutions 24.0 R22 x64, PHP x64 CLI COM, RequestProcessor and US schemas present. Session-supported versions unknown. See [compatibility](audits/QUICKBOOKS_COMPATIBILITY_AUDIT.md).
10. **SDK** — COM and OpenConnection2 succeeded. [BeginSession failed](audits/QB_CONNECTION_VERIFICATION.md). No ticket or CompanyQuery. Only the authorized D-drive file was targeted. Read-only attribute observed. Cause unknown.
11. **Sync** — [Seven-dataset publication](audits/QB_SYNCHRONIZATION_COMPLETION_AUDIT.md) passed mock XML with actual MySQL including rollback, overlap and tombstones. No real company import.
12. **FIFO** — [Exact customer and PO](audits/FIFO_IMPLEMENTATION_REAUDIT.md), date, UTC creation instant, TxnID and original position. Decimal shortage and shared availability checked. A missing fulfillment field cannot establish availability.
13. **Drafts** — Save, reopen over new PDO, edit, stale version rejection, approval invalidation, exact mapping, cancellation and shortage refusal passed.
14. **Pre-posting refresh** — Customer-wide lookup with exact filtering and re-review for an earlier eligible order passed using synthetic data. No live automatic verification. Manual recheck cannot authorize a send.
15. **Duplicates** — [Local gates](audits/DUPLICATE_PREVENTION_AUDIT.md) passed two-connection contention, 1062 active constraint and blocked resubmission. No SDK delivery guarantee.
16. **Recovery** — [Persistent evidence](audits/SDK_ERROR_RECOVERY_AUDIT.md) survived reopened connections in six cases. Status-only probe tested with mocks. Real recovery, clearing and resolution remain disabled.
17. **Linked invoice** — [BC13 stopped before execution](audits/LINKED_INVOICE_INTEGRATION_AUDIT.md). The [legacy error 3000 analysis](audits/LINK_TO_TXN_ERROR_ANALYSIS.md) found 23 matching source ID pairs across 15 orders, no matching cached PO or rate, and lexical schema discrepancies. Cause unproven. Never replay workbook XML.
18. **Numbering** — Offline request omits RefNumber. Mock reference retained. Real assignment unknown.
19. **Warehouse** — Site is preserved in the allocation. Missing site evidence is reported. No actual inheritance claim.
20. **Pricing** — Source rates, units, tax identity and exact local extensions retained. SDK inheritance remains unproved. No override or fallback.
21. **Reconciliation** — [Two synthetic scans](audits/RECONCILIATION_COMPLETION_AUDIT.md) returned ten stable findings. Subtotal and tax are separate. No inferred total or invented links. No real fulfillment confirmation.
22. **Backup and restore** — [Authenticated local round trip](audits/BACKUP_RESTORE_COMPLETION_AUDIT.md), 69 rows across 20 tables, matching digest, hold verified, nonempty restore refused. Other company scopes excluded. No off-machine or QuickBooks backup claim.
23. **Launcher** — Real MET.exe offline smoke exit 0 and concurrent instance exit 1 twice. No installer or packaged acceptance.
24. **Modifications** — [Final comparison](audits/FINAL_BUILD_CONTINUATION_AUDIT.md) and [per-milestone log](audits/BUILD_CONTINUATION_MODIFICATION_LOG.md). 30 added and 30 changed from 121 original paths. No removals.
25. **Build validation** — Replayed reviewed tests/build.ps1 commands under current execution policy. 64 PHP syntax, 5 JS syntax, 12 offline scripts including US XSD, Apache syntax, launcher self-check all passed. Replayed seven MySQL fixture scripts and hidden launcher after implementation. SDK failure remains separate.
26. **Documentation** — Current README, AGENTS, development status, change history, database design, SDK and milestone audits. Earlier results retained by cutoff.
27. **Known defects** — No working verified SDK session. No enabled end-to-end submit and reconciliation path. Incomplete recovery cannot be automatically cleared. Legacy inconsistencies remain unexplained.
28. **Limits** — Hidden UI checks only. Unsupported groups and special lines may block. Rounding and later fulfillment need review. Personal DPAPI access is required to reopen the backup. Source has no committed recovery point.
29. **External dependencies** — Administrator to open only the approved test company when safe and handle the integration prompt in the same session. Confirm both exact names if different. Recheck path, identity, version and scenario coverage before synchronization. Keep all SDK writes disabled. Independent authorization required for any later isolated invoice check and Git preservation.
30. **Readiness** — BC17 assessment complete. B18 and Phase 2 remain blocked under §33 and continuation §29. Return to BC06 after the session dependency is resolved. Do not start formal TEST without separate approval.

### BC17 • Completed

Readiness assessment completed. Local MySQL, desktop, drafts, FIFO, duplicate controls and synthetic restore verified. Actual SDK company session failed. Phase 2 remains incomplete. No actual synchronization, automatic live refresh, verified SDK recovery, linked creation, assigned number, inheritance or linked reconciliation. No permission for Phase 3 or production.


## Offline Build assessment

15 December 2026 • Phase 2 only

**OFFLINE BUILD: COMPLETED — ACTUAL QUICKBOOKS INTEGRATION DEFERRED PENDING ADMINISTRATOR AUTHORIZATION.**

### Decision

| Area | Status |
| --- | --- |
| Independent Build requirements | Completed within the requested offline scope |
| Offline application | Verified with the existing launcher, WebView2, local Apache, PHP and MySQL |
| Mock QuickBooks integration | Verified against fictional XML and persistent synthetic records |
| Actual QuickBooks SDK | Deferred at BC06. No retry or company access |
| Actual linked invoice creation | Disabled, unverified and separately restricted |
| Actual transaction recovery | Deferred. Mock evidence cannot verify the processor |
| Overall Phase 2 | Incomplete. B18 remains blocked |
| Formal Test | Not authorized or started |
| Production | Not ready. Posting disabled |

### Implementation and evidence

Previously the mock transport served CLI response lists only. The desktop had no end-to-end simulation, no distinct mock identity and no local publication of a confirmed invoice. The new process mode shares the existing preparation, FIFO, query, refresh, admission and verification services. The real COM transport remains separate and read-only. No request retries, contact with QuickBooks or company permission changes. The earlier generic failure is inconclusive. Administrator availability is an external dependency.

- **Workstation** — Double-click [Start-Mock.cmd](../desktop/Start-Mock.cmd). Windows accessibility checks against the existing MET.exe showed the correct disconnected mock banner, login-free Dashboard, manual sync success, five order references, partial fulfillment and a disabled simulation button on a new draft. The stable desktop scope holds the initial five orders. Automated invoice checks used separate synthetic scopes.
- **Workflow** — Reopened drafts, changed versions, cancellation, exact selections, 0.5 shortage and approval refusal passed. Ten cases allocated 7.5 at 45 and 2.5 at 48 across distinct sites. Separate links and tax references survived publication. An older approval returned for review. Rejection preserved its draft. Duplicate admission failed. A missing reply blocked new work until explicit recovery using the saved evidence. Incremental and full resync preserved two simulated invoices. Remaining quantity on the second source was 19.5 and a new scan found zero current discrepancies.
- **Validation** — Reviewed tests/build.ps1 commands passed 68 PHP files with php -l, five JS files with node --check, twelve offline scripts including XSD and mock checks, Apache syntax and launcher self-check. php database/verify.php confirmed the private server and schema. php -d error_reporting=-1 tests/development/offline.php passed twice in different scopes. php tests/development/recovery.php passed six synthetic restart cases. See the [offline audit](audits/OFFLINE_BUILD_CONTINUATION_AUDIT.md) for exact paths and results.
- **Database and environment** — Restarted only the existing private 3307 instance. No migration changes or new service. Two new encrypted synthetic archives passed authenticated readback. BC15 earlier verified an isolated restore. No restore was repeated against a populated target. Runtime secrets stayed in protected storage and process memory. No rebuild, package or dependency changes.
- **Limits and defects** — No outstanding failure observed in the exercised offline paths. The mock fixture is finite and single-line per source order. Its no-tax amounts and simulated references do not prove live tax behavior, numbering or source inheritance. Tests used scripted outcomes and connection restarts. No real SDK crash or power loss was induced. Visual startup and selected controls were checked. Invoice lifecycle coverage used the application API and worker services. No installer validation. No durable Git snapshot exists.
- **Maintenance** — README and AGENTS updated. The [audit inventory](audits/OFFLINE_BUILD_CONTINUATION_AUDIT.md) records added and changed files, validation, risks and baseline hashes. No deletions or renames. Prior evidence retained.

### Resumption

Continue offline as needed. Once administrator access is available, tell the developer to resume read verification with the approved company. Use [BC06–14 procedures](QB_DEFERRED_INTEGRATION.md). Obtain separate permission before any controlled isolated write. Keep posting disabled. Do not enter TEST, DEBUG or PRODUCTION.


## Final offline assessment

The prior 158-file handoff matched every checksum. The existing private MySQL server was already running and 001 remained intact. Replayed the full local command sequence, the fresh mock workflow and six restart cases. The workstation helper opened directly to Dashboard. Comparing the existing scope before and after normal close confirmed unchanged transaction evidence. Across two further launches in the new check scope, five drafts, seven operations and three request records remained intact and the Ready draft reopened with its review. The desktop scope already contained one simulated invoice at this cutoff. Its balances can differ from the earlier initial data.

No application, schema, binary or dependency changes. The only non-document edit hardened .gitignore after representative probes. One new finalization audit and nine modified files account for the freeze. No removals or renames. The [preservation procedure](audits/REPOSITORY_INTEGRITY_AUDIT.md) is proposed and has not run. The temporary repository has no source history. Prioritize approved private preservation and independent hash verification. Keep the administrator-dependent BC06–14 tasks deferred under the [resumption register](QB_DEFERRED_INTEGRATION.md). No SDK session or production action was attempted.
