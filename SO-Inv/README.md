# MET SO-INVOICE

## User-operated invoicing • 18 December 2026

1. Start the dedicated development MySQL instance if separately authorized. With port 3307 available, double-click `desktop\Start-Actual.cmd`. Look for **Actual development data · Cached until refreshed**. Leave the separate mock launcher closed.
2. Open the approved development file in QuickBooks. Verify the path in F2 and close dialogs. Keep automatic login and personal data access off.
3. In **Prepare Invoice**, select a customer. Products load immediately from the cache. Use **Get Sales Orders** to refresh that customer’s open orders in QuickBooks. Changing the customer clears the requested lines. FIFO may use several POs. The invoice inherits a common PO or leaves it blank when they differ. Preview and save older unposted drafts again before review.
4. Select a product and unit, enter a quantity and click **Add item**. Repeat as needed. Edit quantities in the table or remove lines. Check the invoice date and **Preview FIFO allocation**.
5. **Save draft** stores the request and allocation locally. Use **Invoice Drafts → Open** to resume. Save after editing. **Review Invoice** checks QuickBooks and displays expected quantities, sites, rates, subtotal, tax and total.
6. Only for an intended development invoice, select **Create Invoice**, inspect the final review and select **Confirm and create invoice** once. Cancel to leave it unposted. The worker checks source data again. A changed source requires a new refresh, allocation, save and review.
7. Keep both windows open until the result appears. Check the assigned number and remaining quantities. Print in QuickBooks. If interrupted, inspect **Invoice Drafts** and **Invoice Register** first. Use **Verify existing invoice** on a processing or verification-required draft. Never recreate an uncertain request.

A retained development draft was used to exercise editing. It is not an instruction to invoice. Production and unrestricted posting remain disabled. For synthetic development close MET and use `desktop\Start-Mock.cmd`. See [configuration](docs/QB_INTEGRATION.md) and [verification](docs/audits/MVP_COMPLETION_REPORT.md).

## 18 December 2026 • First linked development invoice verified

The single attended write authorization is consumed. Preserve the verified request, allocation and recovery evidence. Never replay it. General posting remains disabled. See the [MVP report](docs/audits/MVP_COMPLETION_REPORT.md).

## 18 December 2026 • [MVP attended recovery](docs/audits/MVP_COMPLETION_REPORT.md)

The single extra attended read passed and is consumed. Matching SO unit sets now require fresh active item evidence. Existing flags remain unchanged. No SDK retry, database correction, sync or posting without new authorization.

## 18 December 2026 • [Accelerated MVP](docs/audits/MVP_COMPLETION_REPORT.md)

Offline lint fixed. Added compatibility diagnostics, exact transaction reads, order balance previews and linked allocation checks. The approved read stopped at BeginSession. No retry, cache changes or posting without fresh scope approval. BC07 remains open.

## 18 December 2026 • [BC07 Excel investigation](docs/audits/BC07_EXCEL_REFERENCE_REANALYSIS.md)

BC07 remains open. Workbook comparison corroborates all 111 excess pairs. The exact XML triggers for 26,487 flags remain unresolved. Offline helper lint failed. No posting or repeat synchronization.

## 17 December 2026 • Actual initial synchronization

The first real full import committed and verified all seven checkpoints. Business reconciliation remains incomplete. Every Sales Order was flagged incompatible. Do not replay or post. [Import report](docs/audits/BC07_ACTUAL_INITIAL_SYNCHRONIZATION_REPORT.md) · [Reconciliation](docs/audits/BC07_ACTUAL_SOURCE_CACHE_RECONCILIATION.md)

## 17 December 2026 • BC07 actual MySQL transaction validation

Real InnoDB publication and independent verification passed with generated data on the disposable schema. Active data matched the protected baseline. A live full import needs separate permission. [Actual MySQL validation](docs/audits/BC07_ACTUAL_MYSQL_TRANSACTION_VALIDATION.md)

## 17 December 2026 • BC07 synchronization reliability

Full and incremental imports now require a protected diagnostic directory and archive key. A completed job requires an independent cache and checkpoint comparison. The live initial import remains unauthorized. [Implementation and validation](docs/audits/BC07_SYNCHRONIZATION_RELIABILITY_IMPLEMENTATION.md)

## 17 December 2026 • BC07 preflight

BC06 remains verified. The dedicated 3307 server was resumed for read-only preflight and may remain running. The candidate scope was empty and the encrypted backup verified. Full synchronization needs separate authorization. [Preflight](docs/audits/BC07_PREFLIGHT_VERIFICATION.md) · [Plan](docs/audits/BC07_SYNCHRONIZATION_EXECUTION_PLAN.md)

## 17 December 2026 • BC06 attended verification passed

The newly designated development company passed one attended read-only BC06 check. MySQL is stopped. Sync and posting remain disabled. [Live verification](docs/audits/BC06_REPLACEMENT_COMPANY_VERIFICATION.md).

## 17 December 2026 • BC06 clean restart preparation

Phase 2 BUILD remains on hold for the newly designated development file. The filesystem check does not establish company identity. Keep the desktop mock-only, MySQL stopped and posting disabled. [Preparation](docs/audits/QB_CLEAN_RESTART_PREPARATION.md) · [Verification](docs/audits/BC06_REPLACEMENT_COMPANY_VERIFICATION.md)

## 16 December 2026 • BC06 and BC07 status

The original test company passed administrator verification with attended read/write permission. The live import has no recorded completion. The user selected a different file and directed that MySQL remain stopped. Treat earlier proposals and access results below as history. Do not resume the old job, reuse its identity or enable production posting. [Actual integration audit](docs/audits/BC06_BC07_ACTUAL_INTEGRATION_AUDIT.md).

The replacement's single read-only attempt failed at BeginSession (80042580). BC06 is blocked on first-time administrator permission. BC07 remains on hold.

## BC06 • Scope review • 16 December 2026

The [authorization proposal](docs/QB_INTEGRATION.md#bc06-authorization-scope) covers attended read-only access to the approved isolated company without special personal-data privileges. Confirm the scope before any preference change. The administrator must approve the client in QuickBooks. Read-only access prevents future linked invoice creation until a separately authorized change and renewed consent. Keep posting disabled. [WebView2 evidence and limitations](docs/audits/BC06_AUTHORIZATION_SCOPE_AUDIT.md).

## BC06 • QuickBooks requires first-time approval • 16 December 2026

Two pinned attempts reached QuickBooks. Closing the blocking dialog resolved the first error (`8004051F`). QuickBooks then reported that its administrator must approve **MET SO-INVOICE Development** for the selected test file (`80042580`). The workbook permissions did not authorize this session. No ticket, company response or synchronization. [Connection results](docs/audits/QB_CONNECTION_VERIFICATION.md) and [Excel comparison](docs/audits/EXISTING_QB_AUTHORIZATION_ANALYSIS.md).

Stay in Mock Mode with real reads and posting disabled. Leave Excel entries unchanged. For a future authorized check, confirm the exact test file in F2, then dismiss that window and Preferences. Arrange an administrator review of the client's requested access before connecting. The CLI and desktop now explain common SDK failures. A pending operation can be checked under Synchronization without queuing another request.

## QuickBooks authorization review • 16 December 2026

Keep using Mock Mode. MET SO-INVOICE can use the installed Desktop request processor. The workbook's approval does not establish permission for `MET SO-INVOICE Development`. Unless this client already has a matching grant on the approved development company, its QuickBooks administrator must authorize it. Ongoing attended access can then allow ordinary users to work within their permissions. Before seeking consent, review the [read-only permission gap and migration findings](docs/QB_INTEGRATION.md#workbook-replacement). No SDK work has resumed.

## Local database • 15 December 2026

**The current development database already exists. Skip both imports here.** Read-only inspection found MySQL Community 8.4.13 at `127.0.0.1:3307` with all 21 InnoDB tables, migration 001 and the existing mock ledger. XAMPP phpMyAdmin defaults to the separate MariaDB 10.4.32 server on 3306. That server is incompatible with this build. Use the [manual installation and verification guide](database/install/README.md) to reach the correct instance without switching XAMPP.

For a new authorized target only, create and explicitly select empty `met_so_invoice_dev` with utf8mb4_0900_bin. Import [the consolidated schema](database/install/met_so_invoice_schema.sql) once, run [the read-only verifier](database/install/verify_installation.sql) and confirm version 1. No defaults file. Optionally import [desktop mock data](database/install/met_so_invoice_mock_data.sql) before first launch and repeat verification. Keep the PHP installer as an alternative. Never apply both, reseed a populated system or continue after a partial install. The new files have static review and a live read-only verification result. A fresh import has not been run.

The private `desktop/Start-Mock.cmd` supplies process settings including DB_HOST=127.0.0.1, DB_PORT=3307, DB_NAME=met_so_invoice_dev, APP_ENV=development, MET_MODE=mock, MET_MOCK_SET=desktop and QB_ENABLE_READS=0. Keep the SDK path and pins empty. The [configuration section](database/install/README.md#configure-the-desktop) covers DB_SERVER_NAME, DB_UUID, DB_CHANGE_RECORD, scoped DB_USER, protected DB_PASSWORD and backup settings. No automatic .env loading. On the existing installation launch that helper with its owning Windows profile and confirm the Mock Mode and posting banners. Follow the desktop walkthrough below. The [database preparation audit](docs/audits/DATABASE_IMPORT_PREPARATION_AUDIT.md) documents remaining limitations.

Phase 2 BUILD for a single Windows x64 workstation. QuickBooks Enterprise 24.0 owns accounting. No login. No production access or real invoice creation. This is a development tree. Formal test, debug and deployment require separate approval.

## Offline baseline frozen • 15 December 2026

Version 0.2-dev, migration 001. [Final assessment and requirements matrix](docs/audits/OFFLINE_BUILD_FINALIZATION_AUDIT.md) · [Preservation record](docs/audits/REPOSITORY_PRESERVATION_AUDIT.md) · [Deferred integration](docs/QB_DEFERRED_INTEGRATION.md).

The standalone offline scope passed the Build checks. Phase 2 remains incomplete. No live SDK session, acceptance, deployment or real posting is authorized. The desktop ledger persists between launches, so example quantities below describe initial data only. Check remaining quantities in Sales Orders before using the example.

**Local version control.** Use Git from this directory on `main` without environment overrides. The verified annotated tag `v0.2-dev` points to initial commit `bf3581a8ee504956c0c59594b20934120ccc541b`. A documentation-only follow-up on main records verification. See the [preservation audit](docs/audits/REPOSITORY_PRESERVATION_AUDIT.md). The original TEMP metadata is historical. No remote is configured. Keep this tree and the encrypted opening snapshot private.

### Recovering the frozen source

1. From the original repository use an approved Git client to run `git fsck --full --strict` and `git rev-parse "v0.2-dev^{commit}"`. Compare with the preservation record. Stop on any discrepancy.
2. Use `git archive --format=zip --output=<new-private-archive> v0.2-dev` with a fresh path outside all web roots. Extract into a separate new protected folder. Compare all 152 files with the first 152 entries of private `reviewed.sha256`. Its final ten entries describe local exclusions. Never overwrite the active project. Keep `core.autocrlf=false` on any new working copy.
3. Git omits the private workbook, local startup helper, compiled launcher resources and runtime files. See the preservation record for Windows profile recovery. The non-executable `desktop/Start-Mock.cmd.example` has placeholders for machine pins and protected value names. Never bypass the identity checks. Restore approved local prerequisites independently. Neither snapshot backs up MySQL or a QuickBooks company. Do not start a reconstructed copy automatically.

## Offline development • 15 December 2026

Phase 2 only. QuickBooks administrator access is deferred. Keep real posting disabled. Mock Mode uses synthetic customers, Sales Orders, simulated invoices and recovery evidence in a separate local scope. Set MET_MODE=mock, MET_MOCK_SET=desktop, QB_ENABLE_READS=0. Clear QB_IDENTITY_SHA256, QB_DEV_PATH and QB_APPROVED_PATH_SHA256. SDK mode requires MET_MODE=sdk, no MET_MOCK_SET, and its own independently approved identity. Do not initiate an SDK session while authorization is pending.

### Start Mock Mode on this workstation

1. Double-click `desktop/Start-Mock.cmd` (existing private installation only) under the Windows profile that owns the private development server. It checks this workstation, the registered file hashes, UUID, listener and development schema. It starts the existing 3307 process if stopped, reads the protected runtime and backup values into the child environment and opens the existing MET.exe. It does not install or initialize anything. Leave the private server running. Close MET before switching configurations.
2. Check **Mock Mode Active** and **Real posting disabled** at the top. Five fictional Sales Orders were originally loaded through Synchronization. The number still open depends on previous simulations. To reload the synthetic ledger choose Synchronization → Sync Data. Full resynchronization preserves prior simulations. No scheduled sync or reset. Settings shows the mode and private backup folder.
3. Select **Create Invoice → Demo Market → PO 001 → Rice**. Enter **10**, add the item and use **Save & allocate FIFO**. Initially 7.5 cases come from North at 45 and 2.5 from South at 48. The simulated exempt total is 457.50. PO 1 and Sample Cafe are separate. After a successful simulation fewer cases remain. The Sales Orders register shows current quantities.
4. Correct any shortage before approval. Save, reopen, edit or cancel unposted drafts from Invoice Drafts. Approval alone creates nothing. Select the mock outcome, click **Simulate invoice** and confirm. A fresh scope comparison runs first. If sales orders changed, compare previous and new lines and approve again. Open Invoice Register for SIM- references and linked details.
5. Rejection keeps the draft for correction. A lost reply blocks further submissions. In Synchronization select **Recover simulated result** and check the original operation. Do not create another invoice. Missing or mismatched evidence stays blocked. Check Activity Logs and run Reconciliation. Earlier findings are retained with their resolution flags.

The desktop fixture is persistent and limited to the five seeded orders. Its exempt examples cannot verify real tax, official invoice numbering or live inheritance. Automated checks use separate random scopes. The startup helper requires this Windows profile, the existing protected installation and matching file hashes. If a check fails, review the private setup without reinitializing, changing execution policy or running the application as a different user.

See [offline report](docs/BUILD_REPORT.md#offline-build-assessment), [change inventory](docs/audits/OFFLINE_BUILD_CONTINUATION_AUDIT.md) and [deferred SDK requirements](docs/QB_DEFERRED_INTEGRATION.md). Phase 2 remains open. No SDK retry, accounting write or acceptance testing authorized.

## Historical Build status • 14 December 2026

Build remains blocked at the QuickBooks session. Local MySQL migration, synthetic draft operations, hidden WebView2 navigation and encrypted restore passed. The only permitted SDK operation is an approved development read in the pinned company. No live send path, real invoice number, confirmed inheritance or verified SDK recovery. See [the earlier report](docs/BUILD_REPORT.md#continuation-decision) and [modification inventory](docs/audits/FINAL_BUILD_CONTINUATION_AUDIT.md). Earlier B01–B18 entries below are historical.

## Setup and boundaries

Use native PHP 8.2 x64 ZTS (PDO MySQL, BCMath, DOM, SimpleXML, mbstring, OpenSSL), Apache 2.4, interactive CLI COM via -d extension=com_dotnet and Intuit Desktop SDK, WebView2 and .NET Framework. Node is for asset preparation and syntax checks only. Bootstrap 5, Table with jQuery, Icons and SweetAlert2 are the approved local UI. Inno Setup is for future packaging.

For a new workstation only, provision a separate Oracle [MySQL 8.4 LTS](https://dev.mysql.com/doc/refman/8.4/en/) instance bound to 127.0.0.1 on a dedicated port such as 3307. Disable remote and X protocol access. Have the DBA provision empty met_so_invoice_dev with utf8mb4_0900_bin, dedicated local DML grants only and a separate schema installer limited to that database. Verify server UUID independently and record backup and target authorization before migration. Never use XAMPP MariaDB, root, met_so_invoice_test or met_so_invoice in Build.

Use .env.example as a list of process environment variables. Keep values outside htdocs in protected Windows configuration. No real credentials in this tree. Keep QB_ENABLE_READS=0 unless a development file has been explicitly authorized through QuickBooks by the company administrator. No access to the currently open default company. See docs/QB_INTEGRATION.md.

app contains PHP logic, public is the dedicated loopback document root, views holds templates, workers runs in the interactive desktop, database contains migrations, desktop holds the shell, storage is private and tests is for isolated checks. Keep the parent .htaccess denial. Do not browse the shared XAMPP site.

## Intended operation and troubleshooting

Launch through the desktop shell only after database and schema checks. Sync manually then select the customer, save a draft, allocate FIFO and review provisional lines. Recheck live before any future submission. Never retry an uncertain invoice. Verify in QuickBooks, print there and retain recovery evidence. Keep encrypted backups off the web root. Restore only into a verified empty isolated development target with posting locked and reconcile first. When unavailable check DB identity, schema, worker, authorization and SDK version. No standalone or live readiness implied.

See docs/SYSTEM_PLAN.md, BUSINESS_RULES.md, DATABASE_DESIGN.md, ACCEPTANCE_CRITERIA.md, CHANGELOG.md, BUILD_REPORT.md and docs/audits for exact validation commands, evidence and open work.

Only if choosing the alternative PHP route on a verified empty database, after authorization, backup assessment and independent target checks, set DB_CHANGE_RECORD to the audit reference and run php database/migrations/001.php --approved-empty-dev once as the installer. Switch to dedicated DML grants. Use strict SQL mode, no roles and schema-only privileges with escaped literal underscores. Stop on a partial install. Set Windows process TZ and server time zone to UTC for DB timestamps. Run php tests/unit/schema.php for static checks only.

## Backup and restore

Configure BACKUP_DIR as a private local folder outside all document roots. Restrict its Windows ACL. Store a random 32-byte BACKUP_KEY_HEX (64 hex characters) separately with protected recovery access. Settings writes a company-scoped encrypted .met file. Preserve its original filename. Keep the application closed during restore. With explicit authorization, documented target, backup evidence and DB_CHANGE_RECORD use php database/restore.php --approved-empty-dev <32-hex-file-stem> only on a clean schema 1 development instance. Verify full sync, uncertain operations and reconciliation before considering release of the lock. No unlock command in Build. A backup does not restore QuickBooks.

## Windows shell

This development configuration expects C:\xampp\php and C:\xampp\apache. Install the x64 WebView2 runtime and extract the official [WebView2 SDK](https://learn.microsoft.com/en-us/microsoft-edge/webview2/) NuGet package 1.0.3537.50 to %TEMP%\MET-WebView2-1.0.3537.50. Package SHA-256 5EA526BBD728ADDA0DA4D31219267E96460494A427E4894C4E09D9F320F4B9AA. From a permitted PowerShell session run desktop\launcher\build.ps1 with the Framework64 compiler. The current workstation blocks script-file execution. See B17 for equivalent reviewed compiler steps. Start desktop\launcher\bin\MET.exe only after approved development configuration, backup decisions and migration. Requires running local MySQL. The shell checks schema, starts its own Apache -X on 127.0.0.1 port 18763 and starts the interactive PHP worker. XAMPP Control Panel and Excel are unnecessary. Local logs go to %LOCALAPPDATA%\MET-SO-Invoice-Dev. Never kill shared services. Review interrupted work on restart. The Inno Setup recipe is unbuilt and not authorized for deployment.

## Build validation and limitations

Run tests/build.ps1 from the root with the local compiler output and Intuit validator installed. It executes PHP syntax and isolated checks, Node syntax, Apache configuration and the CLI launcher self-check. tests/integration/loopback.ps1 is separate. Run it in a fresh PowerShell process with the port free. It starts and ends only a temporary dedicated Apache process and supplies invalid DB configuration. No live QuickBooks or database activity is required.

The SDK read worker operates only after configuration and consent. Actual SDK connection, full interactive acceptance and live recovery remain unverified. InvoiceAdd is unavailable in the desktop build. See [Build assessment](docs/BUILD_REPORT.md) and [file inventory](docs/audits/FINAL_BUILD_AUDIT.md). The workstation Git work tree uses a temporary external Git directory as explained in the audit. No commits.

## Historical Phase 2 assessment before BC01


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

## Build continuation

BC01 used TEMP. The [integrity audit](docs/audits/REPOSITORY_INTEGRITY_AUDIT.md) retains that history. The B01–B18 list is historical. See [current continuation status](docs/DEVELOPMENT_STATUS.md) and [Build report](docs/BUILD_REPORT.md).

For isolated 8.4 setup see [BC02](docs/audits/MYSQL_ENVIRONMENT_AUDIT.md). The example configuration must stay separate from XAMPP. No service installation was performed.

The original BC02 finding is historical. A private MySQL 8.4.13 instance was found on loopback port 3307. Current setup and verification evidence is tracked in docs/audits/MYSQL_ENVIRONMENT_AUDIT.md. Set DB_HOST, DB_SERVER_NAME and DB_CHANGE_RECORD as well as the schema, port, UUID and dedicated credentials.

BC02 setup completed on the dedicated private server. This workstation uses owner-protected DPAPI files outside the web root. Do not rerun initialization. Start only the existing private process with the dedicated option file after checking port and identity. No QuickBooks authorization follows from database setup.

**BC03 installed.** This workstation now has verified migration 001 on met_so_invoice_dev, MySQL 8.4.13 only. Skip the empty-instance instructions here. Verify with php database/verify.php under the scoped runtime environment. Never edit an applied schema in place.

BC04 verified hidden WebView2 startup against the real development database in a synthetic scope. tests/development/startup.php and MET.exe --offline-smoke require the fixture identity in tests/development/fixture.php, no QB path and QB_ENABLE_READS=0. These checks persist synthetic rows. The standard launcher continues to use process environment variables.

For a verified development session, privately supply QB_APPROVED_PATH_SHA256 in addition to QB_DEV_PATH and QB_IDENTITY_SHA256 as documented in docs/QB_INTEGRATION.md. The user-selected file has a read-only attribute. Never remove it or open another company as a fallback.

The BC06 SDK attempt reached OpenConnection2 but failed at BeginSession. Keep reads disabled until the authorized test company is open and the path, version and both names are verified. Never switch to whichever company is currently open.

BC07 changed sync publication. One MySQL transaction now covers all datasets and checkpoints. Synthetic XML with real MySQL passed interrupted and incremental checks. Production data and live SDK synchronization remain outside that evidence.

BC08 checked draft persistence, editing, allocation, approval invalidation and cancellation with synthetic data on MySQL. The allocator now refuses duplicate eligible source identities and invalid SDK timestamps.

BC15 verified a synthetic local backup and restore. Publish only authenticated `.met` files. A `.partial` file is incomplete. Protect the DPAPI profile and arrange separate key recovery. The disposable server was stopped. Never restore over 3307. This process does not back up QuickBooks.

## BC16 • remaining Build work

For authorized development verification, use the existing private 3307 server, the documented process variables and the current Windows profile. Map the protected runtime credential to DB_PASSWORD only in the child process. Keep the installer and admin secrets separate. The app does not automatically read the DPAPI files. Run database/verify.php before launching. Do not rerun provisioning. The optional tests/development scripts persist synthetic rows and require the documented restricted fixture environment. The offline build check runs none of those scripts.

A QuickBooks administrator must open the approved D-drive company in the same interactive session and handle integration consent. Run the pinned connection check before manual synchronization. Check returned names, version and exact filename first. Do not change file attributes or use an alternate file. Automatic pre-submit refresh, actual linked invoicing, source inheritance and reconciliation require further Build work. A CLI recheck or mock success cannot release posting. Recovery uses original evidence and keeps uncertainty blocked. The reconciliation screen flags missing information and cached discrepancies. See [SDK boundaries](docs/QB_INTEGRATION.md).
