# MET SO-INVOICE

## User-operated development desktop • 18 December 2026

The approved pinned development workflow supersedes the earlier read-only desktop restriction for explicit user actions. Preserve private pins, encrypted backup, request journals, draft revisions, source refresh and the single-use confirmation. No automatic session, synchronization, posting, job replay, developer test invoice or production access. The earlier one-invoice authorization remains consumed. See the [MVP report](docs/audits/MVP_COMPLETION_REPORT.md).

## Actual desktop • 18 December 2026

Use desktop/Start-Actual.cmd for read-only development cache inspection and unsaved FIFO previews. Keep desktop/actual.local.json private and Start-Mock.cmd separate. No startup recovery, queue processing, SDK session, draft writes, cache publication or posting in this mode. See the [MVP report](docs/audits/MVP_COMPLETION_REPORT.md).

## 18 December 2026 • First linked development invoice verified

The single attended write authorization is consumed. Preserve the verified request, allocation and recovery evidence. Never replay it. General posting remains disabled. See the [MVP report](docs/audits/MVP_COMPLETION_REPORT.md).

## 18 December 2026 • [MVP attended recovery](docs/audits/MVP_COMPLETION_REPORT.md)

The single extra attended read passed and is consumed. Matching SO unit sets now require fresh active item evidence. Existing flags remain unchanged. No SDK retry, database correction, sync or posting without new authorization.

## 18 December 2026 • [Accelerated MVP](docs/audits/MVP_COMPLETION_REPORT.md)

Offline lint fixed. Added compatibility diagnostics, exact transaction reads, order balance previews and linked allocation checks. The approved read stopped at BeginSession. No retry, cache changes or posting without fresh scope approval. BC07 remains open.

## 18 December 2026 • [BC07 Excel investigation](docs/audits/BC07_EXCEL_REFERENCE_REANALYSIS.md)

Preserve flags and historical quantities. No corrections, SDK calls, cleanup, replay or repeat without separate approval. The user authorized restarting only the verified dedicated 3307 instance and leaving it available. Keep posting disabled.

## 17 December 2026 • Actual initial synchronization

The authorization for one real full import is consumed. The scope is populated. Never rerun the clean initializer. Preserve all new and historical evidence. No SDK call, repeat, cleanup, corrective change or BC08 without fresh approval. [Import report](docs/audits/BC07_ACTUAL_INITIAL_SYNCHRONIZATION_REPORT.md) · [Reconciliation](docs/audits/BC07_ACTUAL_SOURCE_CACHE_RECONCILIATION.md)

## 17 December 2026 • BC07 actual MySQL transaction validation

Keep met_so_invoice_bc07_validation and its restricted account, private diagnostics and synthetic fault histories until separately authorized cleanup. Never use it as an application fallback. Leave the historical development job untouched. No live SDK, initialization of the real scope, replay, BC08 or posting authorization. [Actual MySQL validation](docs/audits/BC07_ACTUAL_MYSQL_TRANSACTION_VALIDATION.md)

## 17 December 2026 • BC07 synchronization reliability

Preserve stale full and sync jobs. Never infer rollback from an exception or replay an ambiguous outcome. Require the private diagnostic profile, run-specific publication evidence and separate attended read-only approval before a live full import. Do not change the existing backup or clean scope. [Implementation and validation](docs/audits/BC07_SYNCHRONIZATION_RELIABILITY_IMPLEMENTATION.md)

## 17 December 2026 • BC07 preflight

The operator authorized dedicated 3307 startup and read-only BC07 preflight only. Leave the verified server available. No further startup, SQL data changes, recovery or SDK call by implication. Preserve the stale running job, all earlier evidence and the new private backup. Require new scope approval before execution. [Preflight](docs/audits/BC07_PREFLIGHT_VERIFICATION.md) · [Plan](docs/audits/BC07_SYNCHRONIZATION_EXECUTION_PLAN.md)

## 17 December 2026 • BC06 attended verification passed

The single authorized attended BC06 attempt passed and is consumed. Keep MySQL stopped. Require new authorization before any SDK session or database startup. Preserve prior incomplete BC07 evidence and verify isolation before any new sync. [Live verification](docs/audits/BC06_REPLACEMENT_COMPANY_VERIFICATION.md).

## 17 December 2026 • BC06 clean restart preparation

Use only the exact D-drive target designated privately on 17 December. No previous target, pin, identity, consent or job carries forward. Require fresh independent path and name checks, administrator review and explicit one-attempt approval before COM. Keep MySQL stopped and BC07 frozen. [Preparation](docs/audits/QB_CLEAN_RESTART_PREPARATION.md) · [Verification](docs/audits/BC06_REPLACEMENT_COMPANY_VERIFICATION.md)

## 16 December 2026 • BC06 and BC07 status

Keep the dedicated MySQL instance stopped at the user's direction. Preserve the earlier company's incomplete BC07 evidence. Never resume that job against a replacement, assume a rollback or reuse its permission, path, identity or checkpoints. Require explicit new target confirmation and scope approval before COM. No automatic retry, posting, mock conversion or BC08. [Actual integration audit](docs/audits/BC06_BC07_ACTUAL_INTEGRATION_AUDIT.md).

The one approved attended read-only replacement attempt ended at BeginSession (80042580). That authorization to attempt is exhausted. Do not retry or broaden scope.

Convert MET_QuickBooks_Invoice_AddOn.xlsm into a single-workstation SO-to-invoice desktop client for QuickBooks Enterprise Solutions 24.0. Read docs/SYSTEM_PLAN.md and docs/BUSINESS_RULES.md first. Workbook read-only, never execute macros. PLAN approved → BUILD only → TEST → DEBUG → PRODUCTION. Explicit authorization required for each transition. No acceptance tests, production access, installation or live writes here.

Use strict native PHP 8, PDO and BCMath for business rules. Keep controllers, data access, services, DOM/SimpleXML and COM transport separate. MySQL 8.4 only. Local Apache loopback and WebView2 with minimal Windows launcher. Bootstrap 5, Icons, Table, SweetAlert2, vanilla Fetch and jQuery only for Table. No login or accounts. No LAN, secrets, payloads or company data in Git.

Only existing QuickBooks SOs. Exact customer ID, preserve individual source POs across customer-wide allocation in the actual desktop, FIFO by date, creation instant, TxnID and position. Preserve rates, sites, units and taxes. Block shortages. Version offline drafts. Manual sync then automatic scope refresh before posting. QuickBooks assigns numbers and prints. Verify approved path and identity. Only listed reads in §14 and linked InvoiceAdd when separately authorized. No unlinked fallback, modification of posted transactions, duplicate submission or blind retry. Serialize persistent jobs, preserve recovery evidence and reconcile uncertain outcomes.

Development met_so_invoice_dev only. Isolate test and production. Before any SQL writes verify server, environment, actual name, grants, authorization and backup and record the operation. Version migrations. No production USE or destructive SQL without authorization. Stop and disclose unexpected changes.

Inspect status and dependencies before editing. Preserve user changes. No unrelated refactors, undocumented dependencies, commits or pushes. Audit all actual changes including untracked files and risks. Run PHP -l, node --check, relevant isolated unit, XML and smoke checks per milestone report. Report failures and limitations. Maintain README.md, AGENTS.md, docs/CHANGELOG.md, DEVELOPMENT_STATUS.md, technical docs and docs/audits/Bnn_BUILD_AUDIT.md each milestone. Apply §33 gate before completion. Never equate mocks with live results.

For this workstation see docs/audits/FINAL_BUILD_AUDIT.md for the historical external Git directory and actual changes. Run tests/build.ps1 or equivalent reviewed commands. Keep desktop/launcher/bin and storage logs out of Git. The packaged build is unverified. Preserve the disabled live posting path. Tests use the local Intuit US schema. Review all local formatting edits before patching.

B18 remains blocked. Continue only Phase 2 BC01–BC17. Keep docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md and the SHA-256 baseline current through the final comparison. Preserve TEMP metadata without relocation, replacement, commits or pushes absent express authorization. Resolve dependencies before activation. See docs/DEVELOPMENT_STATUS.md.

BC02 found an existing user-local 8.4.13 instance. Do not reinitialize it. Preserve the external DPAPI files. Only the authorized isolated development schema is eligible for changes after identity and grant checks. Keep all QuickBooks writes disabled.

Migration 001 installed and verified on the dedicated development instance. Preserve database/schema.sql and its checksum. Use new versioned migrations for any future changes. Keep synthetic and approved QuickBooks company scopes disjoint.

Only the explicitly selected D-drive development file is authorized for SDK reads. The similarly named C-drive file is excluded. Validate independent path pin and expected company identity. Never change QBW attributes or enable InvoiceAdd.

The BC15 disposable restore server was stopped. Its directory is populated. Do not rerun initialization or restore against either existing directory. Keep the restored company locked and preserve all recovery evidence.

BC16 verified the temporary Git metadata is still on unborn main, with no tracked source. See docs/audits/FINAL_BUILD_CONTINUATION_AUDIT.md for the continuation comparison. Keep the original 121-file baseline intact. A future SDK session must remain pinned and read-only until separately authorized.


15 December 2026 • Administrator access deferred. Do not initiate COM sessions until the user resumes integration. Use MET_MODE=mock, QB_ENABLE_READS=0 and empty SDK identity, path and pin. Mock company keys are reserved. Keep simulated evidence, SIM- references and recovery inside these scopes. Never switch modes via HTTP or convert a simulation to an SDK job. Use tests/development/offline.php only with a fresh check scope. Continue the offline audit and modification log, preserve the original baseline and keep real posting disabled.


The workstation helper desktop/Start-Mock.cmd launches the existing binary with protected process settings. Keep this helper mock-only. Never clear the desktop ledger by resync. During this deferral use docs/QB_DEFERRED_INTEGRATION.md for BC06–14, docs/audits/OFFLINE_BUILD_CONTINUATION_AUDIT.md for actual changes and the 151-file cutoff for the offline comparison. Retain the 121-file BC01 inventory. Offline completion does not release B18.


Offline baseline 0.2-dev frozen on 15 December 2026. Consult docs/audits/OFFLINE_BUILD_FINALIZATION_AUDIT.md for the 158-file opening inventory, final hashes and BR-001–013 matrix. Retain all earlier baselines. No further features without a new request. The Git notes above describe earlier cutoffs. See docs/audits/REPOSITORY_PRESERVATION_AUDIT.md for the approved local baseline. Keep generated output, private configuration, credential containers, company data and recovery records outside Git. No automatic phase transition or SDK retry.

## Local preservation rules

Use the project .git on main without GIT_DIR or GIT_WORK_TREE. Keep core.autocrlf false for byte fidelity. Protect the original TEMP metadata, encrypted opening copy, history and annotated v0.2-dev tag. Never overwrite the tag, rewrite history or restore in place. Compare SHA-256 and inspect ignored files and full staged changes. Stage only individually reviewed paths. Never force-add, run blanket staging or include the workstation helper, workbook, credentials, machine identifiers, private logs, dumps, binaries, accounting exports or raw integration payloads. Check synthetic fixtures and templates separately. Maintain root HTTP denial and serve only public/ in the dedicated configuration.

This authorization covers only the initial preservation commit, its local tag and documentation of verification. Obtain explicit approval for any further snapshot, reassociation, commit, tag, remote or push. No external publication. Keep the application frozen and audit every operation. The private local helper remains mock-only. The example contains unconfigured placeholders. Keep BC06–14 deferred and observe every lifecycle, isolation, authorization and posting restriction above.

## Manual database installation and maintenance

The reviewed 0.2-dev install package is in database/install. Keep database/schema.sql and migration 001 immutable. Database::digest hashes the LF-normalized canonical file. Never stamp the wrapper hash or apply the PHP and SQL routes together. For future authorized changes add a versioned forward migration and update installation DDL, migration history, runtime checks, backup inventory, verification queries and documentation together. Compare all definitions, key dependencies, financial scales and recovery rules. Report static checks separately from any approved disposable import.

Use only independently verified MySQL Community 8.4 on 127.0.0.1:3307 and met_so_invoice_dev for this package. Never use XAMPP MariaDB. Require authorization, identity, exact grants, environment, backup review and private operation record before writes. Fresh installation requires a certified empty target and stop-on-error execution. Preserve existing databases, never silently bypass checks and stop on partial installs. No service changes or provisioning by implication. Keep synthetic data optional, reserved to the desktop mock marker and separate from schema, production and SDK workflows. Never seed an existing ledger. No required defaults today.

Keep SQL exclusions narrow. Review each allowed file, verify read-only checks, audit actual modifications and maintain database/install/README.md, README.md, AGENTS.md, database design, status, reports, change log and audit evidence. No passwords, private host identifiers, raw exports or backups. Preserve the frozen tag and obtain separate authority for commits, phase changes and further execution.

## Workbook authorization review • 16 December 2026

Keep the PHP client's distinct identity. Never borrow a workbook or diagnostic name, session ticket or permission record. Treat the development client as requiring company administrator consent unless its own matching grant is verified. The query allowlist does not request QuickBooks read-only privileges. Review [the authorization findings](docs/QB_INTEGRATION.md#workbook-replacement) before any separately authorized implementation or BC06 resumption. This review grants neither. Keep the SDK hold and all posting restrictions.

## BC06 • 16 December 2026

The user resumed controlled verification on a newly identified isolated D-drive test file. Both approved attempts ended at BeginSession. See [the connection record](docs/audits/QB_CONNECTION_VERIFICATION.md). QuickBooks explicitly requires first-time administrator approval for MET SO-INVOICE Development. No further attempt is authorized by this check. Keep mock defaults and posting disabled. Do not reuse the old target, workbook identity or a recent-file list. Reconfirm the current approved file and both names privately before any separately resumed check. Preserve encrypted exception records outside Git. Keep raw exception text, company data and SDK logs out of the UI and job results. Require BC06 success and database safeguards before BC07.

## BC06–07 authorization controls

Get explicit user approval of scope before setting SDK preferences. Only the QuickBooks administrator may grant access through the prompt. Never treat umpOptional as proof that automatic login is off. Confirm the attended choice separately. Recheck the canonical path, both expected names, effective permissions and runtime versions before BC07. No SDK writes or Excel permission changes. The [WebView2 check](tests/integration/webview-messages.ps1) uses injected job outcomes and provides display evidence only. Stop after BC07.
