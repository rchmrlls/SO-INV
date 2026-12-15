# MET SO-INVOICE

Convert MET_QuickBooks_Invoice_AddOn.xlsm into a single-workstation SO-to-invoice desktop client for QuickBooks Enterprise Solutions 24.0. Read docs/SYSTEM_PLAN.md and docs/BUSINESS_RULES.md first. Workbook read-only, never execute macros. PLAN approved → BUILD only → TEST → DEBUG → PRODUCTION. Explicit authorization required for each transition. No acceptance tests, production access, installation or live writes here.

Use strict native PHP 8, PDO and BCMath for business rules. Keep controllers, data access, services, DOM/SimpleXML and COM transport separate. MySQL 8.4 only. Local Apache loopback and WebView2 with minimal Windows launcher. Bootstrap 5, Icons, Table, SweetAlert2, vanilla Fetch and jQuery only for Table. No login or accounts. No LAN, secrets, payloads or company data in Git.

Only existing QuickBooks SOs. Exact customer ID and string PO, FIFO by date, creation instant, TxnID and position. Preserve rates, sites, units and taxes. Block shortages. Version offline drafts. Manual sync then automatic scope refresh before posting. QuickBooks assigns numbers and prints. Verify approved path and identity. Only listed reads in §14 and linked InvoiceAdd when separately authorized. No unlinked fallback, modification of posted transactions, duplicate submission or blind retry. Serialize persistent jobs, preserve recovery evidence and reconcile uncertain outcomes.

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
