# Phase 2 • offline Build finalization

15 December 2026 • MET SO-INVOICE 0.2-dev • Local preservation review and offline checks only.

## Opening evidence and change record

The user requested a documented freeze, preservation plan and current offline checks. Reviewed README, AGENTS, plan, approved rules, report and development history, SDK guides, BC01 and continuation inventories, previous integrity and modification records and current application, worker, tests, server, launcher and installer inputs. All 158 opening SHA-256 values match the last handoff. The 151-file predecessor gained seven files and 30 revisions. No prior deletion. The prior report itself matches FCEC5D49AC90CE8B524D8B9F77135277C24DE60917B657136DA889C7ACEE03AB. Keep all prior work intact.

### Authorized validation scope before SQL

This entry extends MET-OFFLINE-20261215 and MET-BC03-20261214 only for the requested run of existing checks. Require the existing private [private host] server, 127.0.0.1 port 3307, UUID [development UUID withheld], development met_so_invoice_dev, scoped [runtime account] grants, installed 001 checksum, correct server binary and PID. Verify before proceeding. No DDL, service changes, installer, restore, QuickBooks or real SDK connection. No existing data in fresh check scopes to back up. Keep new evidence and the encrypted fixture backup. The prior BC15 archive and external protected configuration remain untouched.

Run tests/development/offline.php only in a fresh random synthetic check company and tests/development/recovery.php only with the previous fixture guard and isolated case keys. They can populate synthetic cache, draft, allocation, invoice, link, checkpoint, activity, request, job and issue rows. Use the existing mock desktop only after checking marker and quiescent queue. Do not change user drafts. Check restart persistence on the new workflow scope by comparing scoped data and reopening a saved version across ordinary launcher shutdown and restart.

### Repository guard

Read-only status at opening showed 149 untracked, nine ignored and zero tracked. The existing .gitignore missed private key containers, DPAPI files, private INI, partial archives, exchange formats, raw XML and plain SQL dumps. Exclude these while keeping migration SQL, canonical schema, synthetic order fixture and configuration examples eligible. Verify against samples and the complete Git file sets. Risk is hiding a required future asset. No application change planned.


## Final assessment

**Offline Build completed. Actual QuickBooks integration deferred pending administrator authorization. Overall Phase 2 incomplete. Formal TEST not authorized. Production not ready.** B18 remains open under the §33 gate. No further development is included.

This was an **audit-only application review**. No source-code modifications, rebuild, database migration, UI design or business-rule changes were necessary. Repository policy and documentation changed. All evidence concerns the existing workstation and isolated checks. No live invoice, SDK session or administrator prompt was attempted. No deployment or phase transition.

### Frozen implementation and dependency inventory

- Version 0.2-dev from Settings. The installer recipe uses 0.2 and is unbuilt. This baseline is an inventory, with no Git release tag. Project directories include 25 app files, 5 database files, 12 desktop files, 50 documentation files, 20 public files, 2 ignored runtime files, 26 test files, 11 view files, 2 workers and 6 root files. Empty directories database/seeds, storage/backups, storage/recovery and tests/acceptance contain no tracked inputs.
- PHP 8.2.35 x64 ZTS, PDO MySQL, BCMath, DOM, SimpleXML, mbstring and OpenSSL. Apache 2.4.58 Win64 on 127.0.0.1 port 18763 during use. MySQL Community 8.4.13 with migration 001 SHA-256 42ECD2C718573AADE2471B8975CCC12AE4B8FD0F397C20D3D9C72AC5C09B46CC. 21 InnoDB tables, 21 PKs, 38 FKs, eight unique constraints, three checks and 51 indexes. No application authentication schema.
- Node v24.22.1 for JS checks. Bundled Bootstrap 5.3.8, Bootstrap Icons 1.13.1 with fonts, Bootstrap Table 1.24.2, jQuery 3.7.1 and SweetAlert2 11.26.3 with local licenses. PHP CLI tests used the existing Intuit US 13.0 XSD. No downloads or new dependencies.
- Existing .NET Framework launcher and WebView2 runtime 158.0.4370.61 with local 1.0.3537.50 assemblies and loader. MET.exe SHA-256 16A7B8626406651EE6A2EB15A2735190A22F94FBB0FB0F4AAAB5ADCF7B60D9D9. Source, preflight, private Apache configuration, build script and Inno Setup recipe preserved. The installer file list omits the workstation mock wrapper. Do not infer packaged startup from desktop checks.
- Start-Mock.cmd uses a fixed workstation, hashes the existing option file and server binary, pins the server UUID, checks listener ownership, reads protected CurrentUser values in the child process, runs database/verify.php and opens the existing executable. If offline, it can start only the existing private process. The server was already listening, so no cold-start or service action occurred. No change to shared XAMPP configuration, unrelated services or MariaDB on 3306. The restored 3317 instance stayed offline. The private server stays running after closing MET.

## Isolation and transaction safety

1. **Configuration** — app/Config/Integration.php and Database.php derive a reserved company key from MET_MODE=mock and MET_MOCK_SET=desktop or check-&lt;32 hex&gt;. Mock requires development, disabled QB_ENABLE_READS=0 and empty SDK path, pin and identity. An existing row must match an independent synthetic marker. SDK mode rejects reserved identities. Browser input cannot choose a company scope or transport.
2. **Transport** — workers/quickbooks_worker.php initializes MockLedger only for the mock database. Jobs::readNext selects mock query handling before Desktop. The worker process can load com_dotnet. Desktop requires explicit SDK mode, valid pins, authorization configuration, canonical path, session filename, version and company-name verification. It permits only the query allowlist, with only CompanyQuery available before identity confirmation. No simulated fallback on an SDK error. No real add or recovery exchange is available through Desktop.
3. **Persistence** — Drafts, jobs, logs, invoice links and reconciliation are scoped by company. The versioned draft and operation are locked on admission. Database uniqueness includes operation, message ID, company/draft/version and one_active_post. Worker GET_LOCK serializes integration. The mock job carries a scenario and a unique message ID. Request and digest persist before exchange. The linked builder has no official numbering input. SIM- references and the Simulated verification field distinguish mock rows, including when the shared draft state says Posted.
4. **Recovery** — Simulation accepts only mock transports. A missing reply enters Verification Required. Additional posts are blocked. Recovery verifies original evidence and uses the stored processor result without retransmission. Confirmation requires matching synthetic identity, source allocations, links and fulfillment checks before local completion. The fixture ledger reconstructs balances only from completed operations. Reconcile uses cumulative fulfillment only for this synthetic scope. Live recovery, clearing and actual reconciliation remain unverified.
5. **Negative evidence** — The suite rejected a real-post queue action, mock connection verification, mixed settings, reserved mock identity in SDK mode, SDK-side mock submission, cross-scope opening, disabled SDK sync and conflicting admission. The clean empty identity check exercised a database namespace with SDK reads disabled. No company file was opened. Real authorization behavior cannot be concluded from these checks.

## Requirements traceability

All paths are relative to the project root. Evidence codes refer to the validation ledger below. No row asserts actual QuickBooks verification.

| Rule | Implementation location | Current evidence and boundary |
| --- | --- | --- |
| BR-001 No login | public/index.php, views/layouts/main.php, app/Helpers/Guard.php, database/schema.sql | A, B, D. Direct Dashboard, no account tables or user login. Launch token and CSRF are internal controls. |
| BR-002 Existing orders | app/QuickBooks/Desktop.php, Xml.php and Records.php in that folder, app/Services/Sync.php | A, C and source inspection. SDK path only queries existing orders. Synthetic orders remain in mock scope. BC07 actual source deferred. |
| BR-003 Customer and PO | app/Services/Drafts.php, Fifo.php, Refresh.php and database/schema.sql | A–C. Exact customer and PO, including 001 versus 1, case, spaces and out-of-scope quantities. BC08 real examples deferred. |
| BR-004 FIFO | app/Services/Fifo.php, app/QuickBooks/Records.php | A, C. Date, creation instant, bytewise TxnID and line position with shared source balance. Real timestamp and ordinal coverage deferred. |
| BR-005 Pricing | app/Services/Fifo.php, Review.php and app/QuickBooks/LinkedInvoice.php | A, C. Separate source rates 45 and 48. No manual rate override. BC13 actual inheritance unverified. |
| BR-006 Shortages | app/Services/Review.php, Jobs.php, Refresh.php and public/assets/js/app.js | A, C. Requested 32 against 31.5. Approval and simulation refused. Corrections invalidate prior allocations. |
| BR-007 Numbering | app/QuickBooks/LinkedInvoice.php, MockCompany.php, views/register/index.php | A, C. No outgoing RefNumber or official local sequence. SIM- only. BC13 numbering pending. |
| BR-008 Warehouse | app/Services/Fifo.php, Simulation.php, Reconcile.php and app/Models/Register.php | C. North and South retained on separate lines. Real site visibility and inheritance await BC13–14. |
| BR-009 Drafts | app/Services/Drafts.php, Review.php and views/invoices/index.php | C, D. Save, edit, stale refusal, cancellation, re-review, reopening and persistence. No reservation on save. |
| BR-010 Printing | app/Controllers/Api.php, public/assets/js/app.js, views/register/index.php | Static inspection. No print or PDF route or print engine. Printing remains with QuickBooks. No live print check. |
| BR-011 Workstation | desktop/launcher/Launcher.cs, httpd.conf, app/Helpers/Guard.php | A, D. Loopback, guarded launch, single-instance mutex, bounded navigation and shutdown. No LAN or packaged deployment check. |
| BR-012 Sync and refresh | app/Services/Jobs.php, Sync.php, Refresh.php, Simulation.php | A, C. Manual queue, full and incremental synthetic sync, older eligible source discovered and stale approval returned to review. Real BC07 and BC10 deferred. |
| BR-013 Availability | desktop/Start-Mock.cmd, app/Config/Integration.php, views/layouts/main.php | C, D. Dashboard and local drafts with reads disabled. No SDK connection required. MySQL remains mandatory. |

## Commands and measured results

Executed from C:\xampp\htdocs\SO-Inv. Preserved credentials in protected storage. Only process environment values used. Never substitute production credentials or run these validation fixtures against an accounting company.

### A • offline checks

Ran the reviewed command body of tests/build.ps1 under the existing Windows policy. The script is unchanged. Exact command forms are below, with one path argument per enumerated file.

```powershell
$ErrorActionPreference='Stop'
$php='C:\xampp\php\php.exe'
$files=Get-ChildItem app,public,database,workers,views,tests,desktop -Recurse -Filter '*.php'
foreach($file in $files){
    & $php -l $file.FullName | Out-Null
    if($LASTEXITCODE){throw "Syntax error in $file"}
}
Write-Output "$($files.Count) PHP files linted"
$javascript=Get-ChildItem public/assets -Recurse -Filter '*.js'
foreach($file in $javascript){
    node --check $file.FullName
    if($LASTEXITCODE){throw "JavaScript error in $file"}
}
Write-Output "$($javascript.Count) JavaScript files checked"
foreach($file in (Get-ChildItem tests/unit,tests/integration -Filter '*.php')){
    Write-Output $file.Name
    & $php -d error_reporting=-1 $file.FullName
    if($LASTEXITCODE){throw "Failed $file"}
}
$env:MET_ROOT=(Get-Location).Path.Replace('\','/')
$env:MET_RUNTIME=$env:MET_ROOT+'/storage/logs'
C:\xampp\apache\bin\httpd.exe -t -f "$env:MET_ROOT/desktop/launcher/httpd.conf"
if($LASTEXITCODE){throw 'Apache syntax failed'}
$proc=Start-Process -FilePath 'desktop/launcher/bin/MET.exe' -ArgumentList '--self-check' -WindowStyle Hidden -Wait -PassThru
if($proc.ExitCode){throw 'Launcher checks failed'}
Write-Output 'Offline launcher path checks passed'
```

Exit 0. 68 PHP and five JS syntax passes. Twelve scripts passed. Unit checks were backup, compare, fifo, safety, schema, states and sync. Integration scripts were linked, recovery, refresh, render and xml. They cover tamper rejection, decimal comparisons, FIFO, safety, static environment and schema checks, draft transitions, pagination, linked request XSD, status-only probes, new older sources, dashboard assets and XML. Apache reported Syntax OK. Launcher self-check passed. No compiler ran.

### B and C • private MySQL checks

Verified host, server binary path, option contents, existing UUID and PID/listener mapping, scoped runtime grants and schema. Loaded the private runtime credential and backup key via the existing Windows profile, as in desktop/Start-Mock.cmd. This run used the following command sequence after those environment checks. The earlier fixture identifiers are public test configuration, not credentials.

```powershell
$php='C:\xampp\php\php.exe'
$env:MET_MODE='mock'
$env:MET_MOCK_SET='desktop'
$env:QB_ENABLE_READS='0'
$env:QB_DEV_PATH=''
$env:QB_APPROVED_PATH_SHA256=''
$env:QB_IDENTITY_SHA256=''
$env:DB_CHANGE_RECORD='MET-OFFLINE-20261215'
$result=& $php database/verify.php
if($LASTEXITCODE){throw 'Database verification failed'}
# Checked that the existing mock company was not restored, the queue idle and the worker lock free.
$env:MET_MOCK_SET='check-'+[guid]::NewGuid().ToString('N')
& $php -d error_reporting=-1 tests/development/offline.php
if($LASTEXITCODE){throw 'Check failed'}
$env:MET_MODE=''
$env:MET_MOCK_SET=''
$env:QB_IDENTITY_SHA256='c39209ebc2961f2189cb585fca09c7385f69725f224b07818f68db40b5617622'
$env:DB_CHANGE_RECORD='MET-BC03-20261214'
& $php -d error_reporting=-1 tests/development/recovery.php
```

Exit 0. The active server was 8.4.13 Community, port 3307, [runtime account]@127.0.0.1, UUID and schema as approved above. One fresh mock workflow and six synthetic recovery scopes were populated. Exact filtering, allocation, versioning, cancellation, duplicate prevention and new review passed. Ten cases split 7.5 and 2.5 at 45 and 48, estimated 457.50. Simulated success, explicit rejection, lost delivery, locked conflicting attempts, reopen, explicit recovery, resync, cumulative fulfillment, final scan and mode separation passed. The synthetic check created one new authenticated encrypted archive outside htdocs. Six restart cases included original confirmation and rejection, stored success, missing response, malformed original and malformed recovered response. The earlier BC15 disposable restore evidence stands. No new restore.

Writes were normal scoped DML in the new companies only. This includes masters, order and invoice cache, detail replacement, links, drafts and allocation rows, request evidence, jobs, sync history and activity and findings. No schema, grant, account, service or server configuration changes. No historical data cleanup. The earlier check scopes and safety holds remain.

### D • startup, shutdown and restart

Started with `& .\desktop\Start-Mock.cmd` in a fresh process. Used Windows UI Automation to check only the new MET.exe window, launched after confirming no other MET process or port 18763 listener. Verified Dashboard, Mock Mode Active, QuickBooks not connected, Real posting disabled and the simulated invoices metric. Closed via CloseMainWindow and waited up to ten seconds. No change in the scoped draft, job, request, invoice, link and issue digest. The stable desktop already held one draft, one simulated invoice, five orders and six jobs before these checks. It need not have all five orders still open.

In the guarded mock environment selected the completed check scope check-0a47cc07e169434a9f422925949c84e3. Twice executed `Start-Process -FilePath (Resolve-Path -LiteralPath 'desktop\launcher\bin\MET.exe').Path -WindowStyle Normal`, checked the rendered mock Dashboard, closed only that new process normally and compared results from fresh PDO connections. Before launch and after each close selected scoped rows from invoice_drafts, invoice_draft_lines, invoice_allocations, qb_jobs, qb_request_logs, invoices, invoice_lines, invoice_sales_order_links and reconciliation_issues. Sorted SHA-256 hashes of JSON rows per table and included the API-reopened Ready draft. All three aggregate SHA-256 values were e2adc1e71ef5da9fc23c484ed72f610a5d3243710d574be600f413bab341c507. Five drafts, seven jobs and three request logs persisted. Worker lock was free and port 18763 released each time. Lease disposal signals the worker to exit and the launcher ends its own Apache child. Local WebView2 profile and private logs may change outside the worktree. No deliberate workstation crash, cold server restart, actual SDK failure or full GUI acceptance exercise.

## Repository and documentation disposition

See [repository integrity and proposed preservation](REPOSITORY_INTEGRITY_AUDIT.md) for the exact commands and authorization boundaries. Rechecked branch, HEAD, common directory, worktree, config, status, index, objects, refs and remotes. Git's hidden folder required -Force for inspection. An early unset shell variable prevented a read-only command and a reporting helper failed after an ignore probe. Corrected the inspection commands and repeated the comparisons. No source or Git side effects. The proposal parsed without syntax errors and was not run.

No history protects these files. Metadata and portable Git under TEMP could be lost. The inventory provides evidence of contents and cannot restore them. Next recommended activity is explicit authorization for a private, encrypted copy of the full tree and metadata followed by independent verification. Relocation, commit and push are separate decisions. No copy, reassociation, staging, commit, push, reset or cleanup performed. The user need not enable QuickBooks for preservation.

[Deferred integration](../QB_DEFERRED_INTEGRATION.md) retains BC06 session, BC07 actual sync, BC08 real FIFO, BC09 source validation, BC10 pre-submit refresh, BC11 duplicate admission, BC12 recovery, BC13 controlled creation and BC14 reconciliation. Only resume when the user confirms administrator access and resumes approved reads on the one pinned test file. A separate explicit authorization and verified safeguards are required before any isolated invoice operation. The earlier dispatch exception does not establish the cause. Real tax handling, numbering, linked rates, sites, units, transaction links and fulfillment remain unknown. Finite exempt mock records cannot settle those questions. No unresolved implementation failure appeared in the checks run here.

### Modification review

| Path | Previous state and reason | Change, affected area and risk | Validation |
| --- | --- | --- | --- |
| .gitignore | §7 missed private formats | Added private file exclusions and explicit source exceptions. Future legitimate XML or SQL may need individual review. | git check-ignore -v -n --no-index before and after. Existing nine ignored paths unchanged. Schema, versioned migration sample, examples and fixture eligible. |
| README.md | §14 described initial quantities and earlier status | Clarified current balances, freeze and protection limits. Risk of stale operator expectations. | Compared with desktop preflight, starter and current Git state. |
| AGENTS.md | §14 previous cutoff was 151 | Recorded frozen scope, approval boundaries and exclusions. Risk of weakening older rules. | Earlier restrictions retained, append only. |
| docs/BUILD_REPORT.md | §16 earlier workflow evidence only | Added final results, limits and decision. Risk of overstating live readiness. | Results A–D and read-only boundary checked. |
| docs/CHANGELOG.md | §14 last entry covered implementation | Recorded preservation review. Risk of implying new features. | Matched delta. |
| docs/DEVELOPMENT_STATUS.md | §15 offline continuation still latest | Named frozen version and blocked phases. Risk of phase ambiguity. | Compared against final declaration. |
| docs/QB_DEFERRED_INTEGRATION.md | §11 earlier register lacked a compact per-task file and evidence map | Added required configuration and latest offline evidence for nine deferred tasks. Risk of confusing permission types. | BC06–14 enumerated, prior criteria and explicit approvals retained. |
| docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md | §13 ended at prior handoff | Recorded preflight and final scope. Risk of missing incidental files. | Full filesystem and Git comparison. |
| docs/audits/REPOSITORY_INTEGRITY_AUDIT.md | §§6–7 prior high-level procedure | Added verified metadata status and proposed copy and commit review commands. Risk of accidental execution or exposing private files. | Read-only Git checks and parser only. Explicit authorization required. |
| docs/audits/OFFLINE_BUILD_FINALIZATION_AUDIT.md | §§10, 13, 15–17 no final freeze record | Created this traceability, evidence and inventory report. Risk of circular checksum. | Independent closing hash, self excluded below. |

Reviewed docs/SYSTEM_PLAN.md, BUSINESS_RULES.md, QB_INTEGRATION.md, DATABASE_DESIGN.md and B18_BUILD_AUDIT.md. No change needed to approved rules, immutable DDL, SDK restrictions or historic blocked milestone. Prior reports remain historical evidence. No unapproved dependency, issue bypass or undocumented source revision.

## SHA-256 inventory

Opening 158. Closing 159, with 149 unchanged, nine modified, one added and no deletions or renames. All 150 untracked and nine ignored paths are listed. U means untracked, I ignored. A means new, M modified and = unchanged. SELF denotes this report, whose digest is measured separately. To reconstruct opening content hashes, omit the new report and substitute the nine previous hashes below. Prior 121-file BC01 baseline, intermediate 151-file inventory and 158-file handoff are preserved.

### Prior hashes for revised files

```text
81721187DD17FD4352C1C906BF98E43EA94044214D4B07A99957DACC1A1CC5A1  .gitignore
49ADB6DB40FE9F3165B566A80A08D8D5269DDB8F10904F9CCF94F00F1055CD4A  AGENTS.md
CB07632AFADFC15A60A11FC3F1A070CC9B0468FF35DD2B5E7681849781977297  README.md
09E2D14D7B673FDD3AB918034051BCD479AD9E500FE806E5C777E95DAF8E9FF5  docs/BUILD_REPORT.md
8F74B38FD9A218C1BC55FE761E3F46E147B755211369BD7566BB01C13D976395  docs/CHANGELOG.md
EFFC16778B494992C2FFFF6838ED7BD51E1D0730684069A7A6576BF612946D2F  docs/DEVELOPMENT_STATUS.md
D46C58E09E0A1E96E7EA611AF8CB8D1D131A0AD16AFBA027A8EC891D027EAFC0  docs/QB_DEFERRED_INTEGRATION.md
CC88D7A7FE371E03C5DDA9D2B861C9EA24B5CB8BD990C5C82648E378C8F6C447  docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
C95FE5EB41401C9C80E71084B735697BFA1105F9445C80BFCDAA850DEB31CF97  docs/audits/REPOSITORY_INTEGRITY_AUDIT.md
```

### Final paths and hashes

```text
U  =  EDED9CDB86B5DF853319DAAE4CE9BA91FB66C3470F419E9E3D695469D9516B95  .env.example
U  M  9D3CCADDA39CD8260F2F7DB4EAAA5AA9C667ABE56F2B8C995B692C74063AFE33  .gitignore
U  =  FA28D421A28ED9B6F4B997D5119C2B8ADBACFF6E2DD119A179B71230F9664934  .htaccess
U  M  91FA9A059D1943C7D3127BD23B8CA1B5CC5F39F91EDDDBB29D6746DEFC4E587B  AGENTS.md
I  =  52C69D5873BCDE71949EC70E13011FFCC354B5CC24E9F0723DC15B0A531F9125  MET_QuickBooks_Invoice_AddOn.xlsm
U  M  8AEEBC0C43A648A454F433704F1BD02DC4B51F5E33AEC000EB5C1E1CA5ECE8C2  README.md
U  =  294B28DE73562FC74B2900F549676174D38268AF22D670DA26BAACC20F8E9030  app/Config/Database.php
U  =  443A2C3091161F88848AF731F761250DFB9DB6677660D4D22112128C86CC665F  app/Config/Integration.php
U  =  3418A282408C4E1C261A4271E539E9D9F1A14A65000CC4BEAE1F35EB58628CD1  app/Controllers/Api.php
U  =  1469B8022FBBFF815005ED36BAA1A618CB0061A2CB38C1F60EDF7E8C476851D4  app/Helpers/Decimal.php
U  =  EAF775DBEE28DCA04C12B06A2C0AC43C4E45749903055B405319B1574EBE95A4  app/Helpers/Guard.php
U  =  66087BA51BADCF06D85C0CD79AC2910078D25D017338A5FE895469E13372C3A3  app/Models/Cache.php
U  =  29B3FD911B6C34F4FB45D783B0438FA6826E94E96B3E523C1C0C1B782EBF23E9  app/Models/MockLedger.php
U  =  9ACE8C0629B3961CF1643A0E93FF9CE70B2104DFAAE3FD786272BB900AA536CB  app/Models/Register.php
U  =  6118233D0152131702FCE13280752358BE23E72859CFAC0A24C6562A64CABB99  app/QuickBooks/Desktop.php
U  =  4188D228FF308685736999C26BE1D54AF2377CC2551F6D43FECD2BC6BE4706F0  app/QuickBooks/LinkedInvoice.php
U  =  5C9481D8114A39141F0DCA1B867872C73FB59DDB641707682233B5C07EF9655D  app/QuickBooks/Mock.php
U  =  7F56C6ACC9DBD34AD786B46E20998F915FD4BCABC610859474649D13D56FEFD2  app/QuickBooks/MockCompany.php
U  =  E9F410CB438CD8E8D7BB42491438D36F41946E3F9F3F67FD27471D6ACF8704F7  app/QuickBooks/Records.php
U  =  3D4C4F645601630154989A5631BCD6BB0230C22CB720F6ED4E0AEC14E0001E3E  app/QuickBooks/Transport.php
U  =  91E84C8020BC28900EEA9228D88FF5B904837BB86094A4E6D99A8F2218AB9D4A  app/QuickBooks/Xml.php
U  =  976491D5BD531FDA92C1BCDF3E9E15D567AAD2B83B4211523F67D7D5ECD1741F  app/Services/Backup.php
U  =  A03BA51FB79E048DF89FF888445CE146C0F796FBB489129AFA8D352ED21DFD6B  app/Services/Drafts.php
U  =  7B7100D4D13095D623CEFD8B10192B6CE79C4CFE08D322F5A65D9439ADA1D19B  app/Services/Fifo.php
U  =  68193567B49ED4531E32C736FA9448D0008577E4187F107F843136F0384921EA  app/Services/Jobs.php
U  =  4E7F691AA9270777F9637F5B32A245A18C256D87A164ABA331CB404F17D61E6E  app/Services/Reconcile.php
U  =  E64FDDAFB9664603798D4A2EACBFE07B9E13662F7769215689C4B03C7154ADDF  app/Services/Refresh.php
U  =  01F5C3FC440CB960C3C9CC1B7DDFD94E1FD1383B83D49DC994733BFAE2847219  app/Services/Review.php
U  =  BE6303C3F087658C5C155059876052B1BA7251BB139BE398BB4A169370492787  app/Services/Simulation.php
U  =  236186D2AF8CD615416FBD3A1A00568CB34D990662DBB7EB735279E23071C0D4  app/Services/Sync.php
U  =  7C4FFB0C98B703B2C408AE7661301963A5E5F0D4A1AD2EC3F7B67E5660B75E3C  app/bootstrap.php
U  =  0A4D449A83C8FD5AFAA6DB0670477143999CF38A8E3BC7E941BA1337B82BCF74  database/migrations/001.php
U  =  F31972CC49AE97897F20077CAC4180FE68939A51D4BF5AAE23C824C9BF74BF66  database/mysql84-dev.ini.example
U  =  D87ECEBF3EAAC757CE9646F1638B6BD1FBBE99C2DC2D841FD9AC473D37898CCD  database/restore.php
U  =  42ECD2C718573AADE2471B8975CCC12AE4B8FD0F397C20D3D9C72AC5C09B46CC  database/schema.sql
U  =  4606AEE6A474D7B28D9C1F0231E8E57E22A4BE2DE550424EB83D2DA7AAA3FE43  database/verify.php
U  =  A6C16F196A84CDC4BE2AC60B251581B70B4AD4DFC8491C00DDABCEFAF09A3425  desktop/Start-Mock.cmd
U  =  D2ABC0CE71CAFB91DE4AA0EE8037B8788381D38655ED785737908A62FE066AB1  desktop/installer/MET.iss
U  =  D59428D1F3D7BDB0D4F9C3795339C817C979AB32AF11D3AD2A19106E62449D02  desktop/launcher/Launcher.cs
I  =  0AF8F1B807512AAE39C2AC1AA4D0CAE65CABECB6FD554B8439A5162A0D6ECA55  desktop/launcher/bin/LICENSE.txt
I  =  16A7B8626406651EE6A2EB15A2735190A22F94FBB0FB0F4AAAB5ADCF7B60D9D9  desktop/launcher/bin/MET.exe
I  =  E6C517412C245C0F0D65FC494D4F7BF883EBA3CFD7023C3F66CC1FE774EC0A22  desktop/launcher/bin/Microsoft.Web.WebView2.Core.dll
I  =  362EDE7ADC427FF631CD313418D6D331C01EB1F7874A5CA54911130739792145  desktop/launcher/bin/Microsoft.Web.WebView2.WinForms.dll
I  =  106423785C5B7EBA0A8E61D1837F2132E9C828E20AD530F565D981C1DF60DD90  desktop/launcher/bin/NOTICE.txt
I  =  2F965E10AED3B356A408978A0E6D74EB86E3E722DD008FA9AD39F68884479E85  desktop/launcher/bin/WebView2Loader.dll
U  =  7E170BC9EF1265A36EFE979370D8687BBDC4B62D2AA1B25EB15CE2CEDFB46C49  desktop/launcher/build.ps1
U  =  208ACB0AFD47BC9FCE3E5E87BAE105DB2440E2305DA205807C9F45A2BE651174  desktop/launcher/httpd.conf
U  =  05011D0D0750BF0F5CD312CF126CC0E712D083EC8169C6E206630951887FB215  desktop/launcher/preflight.php
U  =  6BFC8831576641BEB1FB5A1A1E28CBCD2028D85D6F8F2A66D1146FF76C3B5357  docs/ACCEPTANCE_CRITERIA.md
U  M  E5E2F78C9EA79D1558707C5582D4C4BD9FDBE51C53E1A57A4A0C3BF32B1E0B3A  docs/BUILD_REPORT.md
U  =  A47792091A72ADA4F52D74A9CCCF43115502A14523C08C77984CF0113FBD6D4B  docs/BUSINESS_RULES.md
U  M  9E276C810405C5FB7F1148657F2F34ADFE6D47CA69FFBBC5F56FA4902E697DE6  docs/CHANGELOG.md
U  =  9E9CB842A38EB6F123984FA1C17D9C2968986C1715EB10787D6BBCBCB25AC5A8  docs/DATABASE_DESIGN.md
U  M  E13883488C8FC347E5BC9383BF69B398EFFD69739E78AEDF218798FEAE23B894  docs/DEVELOPMENT_STATUS.md
U  M  89C05564CD205DFB57E202D7C432A5B9D66AF230ECD09A1A445E17FF8DAD1B40  docs/QB_DEFERRED_INTEGRATION.md
U  =  67CE2884CAE568ECA0FBF6A47CF93333583830BDD344097D1BE85EA5E25FFD39  docs/QB_INTEGRATION.md
U  =  C90613A3BBE94C81E5B24739CA77974BCB8CC42FA22D6569E2E16C34C19D473E  docs/SYSTEM_PLAN.md
U  =  1B3306C4A291569F5C5798A6373768EC4ABD6BA406950056CFB3878F721D2328  docs/audits/B01_BUILD_AUDIT.md
U  =  D1C9F638A317F3FEC7F0E245C9E918FC42BF3A6DD2DB8C1CEEA16CEF37A3875B  docs/audits/B02_BUILD_AUDIT.md
U  =  5895B8FB8E2006CFA4030348AC0F865055E26F9BBEAF2E49095D428D919EAB06  docs/audits/B03_BUILD_AUDIT.md
U  =  7FA66B8C7B3C0161343229AEED8D96769794BB7F4B456E29F356D320DA793A90  docs/audits/B04_BUILD_AUDIT.md
U  =  BA1809A619FB68CDEE00618006FB1F43635201414968DAC1B85BBBE2A3535213  docs/audits/B05_BUILD_AUDIT.md
U  =  2B400CC2494F3046A2A34CECBA2636EAD8650707163893B2C114721EEBCBCD20  docs/audits/B06_BUILD_AUDIT.md
U  =  2525EA1DC5BAFB81C7F56D86C1562E1C895B8874EB168D0285F15ABDB974F8D4  docs/audits/B07_BUILD_AUDIT.md
U  =  069C0E22320B66519EFE3B03B02BCBA6D759E10B82A7D3E4B8A5FC6ADE113871  docs/audits/B08_BUILD_AUDIT.md
U  =  F18B4EC12A5B72C78FD9516AB08512197ED8BED7CD9C7554437C4076E07D9FBD  docs/audits/B09_BUILD_AUDIT.md
U  =  57CD40041F61A484A2F61C46ED17E6C11A5F237241F72646985FCD1E8912EB19  docs/audits/B10_BUILD_AUDIT.md
U  =  A7A7F360F4C97612C66E829E315DB273977A58D4A1F20ECE919BB2455C23845C  docs/audits/B11_BUILD_AUDIT.md
U  =  101B4B3129AE1DE9C93D845DF36132FA73C7116CAA04294B712D899B803C21DA  docs/audits/B12_BUILD_AUDIT.md
U  =  9B0F8F9BEFA50D15BAA0E6460BC4F9C282DA2B9B2A4B0714EDE4F123FC9D3D2F  docs/audits/B13_BUILD_AUDIT.md
U  =  3AE5BFD064F06633FBE99A45013D814E990BBBBFE89C257E6C16010C00704407  docs/audits/B14_BUILD_AUDIT.md
U  =  5FAF9709905252C10B417FC435A70EA5AC3EB79851981F175A839F72053E46E0  docs/audits/B15_BUILD_AUDIT.md
U  =  375EF49FEEEBEB680F41C1D4721946CF70757E4006899145D2AC782752E00C4F  docs/audits/B16_BUILD_AUDIT.md
U  =  985A0D5A14CAB3BB00EAE6342480C27BD605288DC0D46B85E35C424877EDA27C  docs/audits/B17_BUILD_AUDIT.md
U  =  365C0A46D40D4DE4F8450451435D905EFC681B193309659067A862B0CD829D24  docs/audits/B18_BUILD_AUDIT.md
U  =  E55739AE13F114BC5C4E1390442A89EED89F5C10388F7C0E6A21332AA9637C81  docs/audits/BACKUP_RESTORE_COMPLETION_AUDIT.md
U  =  4A9A0E51E659ACAAF96A565B4BC4A537F56B29D5017F002278828E52897BEB7A  docs/audits/BUILD_CONTINUATION_BASELINE_AUDIT.md
U  M  3401FB057F0FCE3BDFA5D5C4346301F165357FCBEC78E5AF345EDBF6166E8931  docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
U  =  9852EDA73388F1117E10828FB0B5CEE6E7B1EB02EA403E9B972305AA6D4571BB  docs/audits/DATABASE_MIGRATION_EXECUTION_AUDIT.md
U  =  7F71B1C525812A03304B96BB6149302A438032F2AD8925E447CCA18789D25405  docs/audits/DESKTOP_STARTUP_AUDIT.md
U  =  29165082E6D6A9DF2551078ABFF517910FE9662A959EA2682073CD5D432C29EE  docs/audits/DUPLICATE_PREVENTION_AUDIT.md
U  =  0C9E73A9F6201F07311CB40377775F3FC36E97892EAAD0A167AAF3CE56091DBA  docs/audits/EXCEL_REFERENCE_AUDIT.md
U  =  DC90645F81D98162A5DD8C630D6E395DC25CD7AA9BD31D5A231F97E9C64EF2F2  docs/audits/FIFO_IMPLEMENTATION_REAUDIT.md
U  =  9007C2B2F034FE15B56477648394DE0BB1BC6DD8779F96C3D525FA8F69FA4505  docs/audits/FINAL_BUILD_AUDIT.md
U  =  CD8B9560BB20D7DDA650072AB857A23E72C8654A40EFC21A5FBE2EA1C21A7146  docs/audits/FINAL_BUILD_CONTINUATION_AUDIT.md
U  =  DEBF99FA5C6CE70760CF327610C5A8AD8918B54F4A285265BFB415877EEC0B8D  docs/audits/INITIAL_REPOSITORY_AUDIT.md
U  =  8850C622E0EA5C32404A8C58B6C932C0154B4DAAE6B36D85D4CE722925C6F902  docs/audits/LINKED_INVOICE_INTEGRATION_AUDIT.md
U  =  C9527BF9D9F7B249E9F723FA5B27C64902A3DD3BF385634A8A91EBEDBA97C98D  docs/audits/LINK_TO_TXN_ERROR_ANALYSIS.md
U  =  53F42076D64F346A3A5B7308CB1499234C7CA9247911BBDF0FA628BEB120B2D0  docs/audits/MYSQL_ENVIRONMENT_AUDIT.md
U  =  FCEC5D49AC90CE8B524D8B9F77135277C24DE60917B657136DA889C7ACEE03AB  docs/audits/OFFLINE_BUILD_CONTINUATION_AUDIT.md
U  A  SELF  docs/audits/OFFLINE_BUILD_FINALIZATION_AUDIT.md
U  =  9B5A22D270F9786D6F3E18B8891FBC47C95AD8AC71D941FDB428FD21D601746B  docs/audits/QB_CONNECTION_VERIFICATION.md
U  =  886187CEDFF793340D7B5C051184A6382BDFEACD9E9693A3CF462F792085B3C8  docs/audits/QB_DEVELOPMENT_COMPANY_AUDIT.md
U  =  412234294BF181B464F993606C9DDABF088F1E61173516142FB2DF89359118DB  docs/audits/QB_SYNCHRONIZATION_COMPLETION_AUDIT.md
U  =  C90A4B97B2D37A735061441D7ADB94E9086BDFFB5A8FC3456188674079EF275A  docs/audits/QUICKBOOKS_COMPATIBILITY_AUDIT.md
U  =  58B6913515EA1365642EC40E704513D8DAE7A2EAA087965451C02C326FD88655  docs/audits/RECONCILIATION_COMPLETION_AUDIT.md
U  M  E94D88E015F5AD626CFD0580EEAF4B0D4312BD18890706BF2FCE33522D0A5464  docs/audits/REPOSITORY_INTEGRITY_AUDIT.md
U  =  5CC468F3D9DB3FB2541B25C2793EC2A7061F39CB531F3035C7C0EA8E47A28FAA  docs/audits/SDK_ERROR_RECOVERY_AUDIT.md
U  =  99BC52ABDEAD53C0B89B35844134A20435CF32299758BEEF4096CC946BBC7DF5  public/api/health.php
U  =  B658F6A8BCDBCAEC210FFA92506DD6BBCA53ED2DC457B4B088E6E35DEABB253E  public/api/index.php
U  =  0FB3E11BD57E896C5A512AFD64864D28A37DE45D19835016C87CA1AD19EAD969  public/assets/bootstrap-icons/LICENSE
U  =  CB6FF176C31C590FA91F9B9870DB1E50A16D8BD1B9BF278F53CB4719B5FDC714  public/assets/bootstrap-icons/bootstrap-icons.min.css
U  =  F55513B7B591CB84A3B87FF0E34EA24D4831D6FEDC22E54B911CA64B5B544A15  public/assets/bootstrap-icons/fonts/bootstrap-icons.woff
U  =  6C75710364A1CA5604267716F6D28997B26319FDB078CF11E0B42AB66FF2EA61  public/assets/bootstrap-icons/fonts/bootstrap-icons.woff2
U  =  FB50E42CB539382385F8D66572FEF8EC08A34DD7DC00BA7A5CE0668D225DC35B  public/assets/bootstrap-table/LICENSE
U  =  EFA4D5F9891F62251320D67A85DA87DA958B1F3D61F78B9BFC9C862DE79385B6  public/assets/bootstrap-table/bootstrap-table.min.css
U  =  B7876C838DC2FFD5839EB4C4C72C5CF61A616652B0F79E70FB5B87A80069D290  public/assets/bootstrap-table/bootstrap-table.min.js
U  =  4620C84AD5CE8602FF65640ED6B7C8B78EBB9E036584F0EBC1CCC88206A4BB51  public/assets/bootstrap/LICENSE
U  =  E4FD49181388C48EC5040BD3FE66F57C29C8E67FCD8502B3354B96EC7AB47CC7  public/assets/bootstrap/bootstrap.bundle.min.js
U  =  32C9BE4DFDC37CF3F34BB96355F62BCBA77A5E04D236EE254C3051F6A6AE142D  public/assets/bootstrap/bootstrap.min.css
U  =  37E6A1E4752BDE85B18394CF97ADAA0A0404C09A9D13CD870E611DD0FD273945  public/assets/css/app.css
U  =  D4DB9EBE6F29F5168EAC45AD713F055623AC5D0DCD5BA92DA23D650AE012020D  public/assets/jquery/LICENSE.txt
U  =  0ADD48A12B6EB4F8764D296E52D4A0A4A14328E79581DBE0346A887B3C7E46AB  public/assets/jquery/jquery.min.js
U  =  29219CA058DD52D3FB492728C5BC3A2587E13F1B48A180BFEEBB0898091C42D5  public/assets/js/app.js
U  =  879AA33FEBA35B3428C6485FC17CDDD8C820D7A8780281AA945E60582A28C4B4  public/assets/sweetalert2/LICENSE
U  =  56A05A8123DA870CE3930F3F134280636DC098566E601C57E9FEAE543818D6B8  public/assets/sweetalert2/sweetalert2.min.css
U  =  8C455D695EB2B19C576120D54D31E81E567946216602D04CA2FB33F96C20847A  public/assets/sweetalert2/sweetalert2.min.js
U  =  14058C4397A257871BF313C0631D513DB84ED89762DE00B555E9FECE76915A95  public/index.php
I  =  80316B4AC7B11C249555D8F5BD485BA67664FAFE95DBEAE6F5ACE62D75405272  storage/logs/apache-error.log
I  =  BF836C6D9A327A1ADC3F764A4650FB2920815B008AD75D5C0C849A116006A4D7  storage/logs/httpd.pid
U  =  550A2B9CB883B441CED517154510D61C96D19F6685540090059291CBCCE52A1E  tests/build.ps1
U  =  6EB5D1EA7447EDD1019AEF502BD8CD733071DA6569D8E4B2A9B14B1F5822F59A  tests/development/backup.php
U  =  FA78FC7A378352B8D5F4FB5D0D31D821EC0D038F9B3EC76FFA3BAA583A3A2BE4  tests/development/connection.php
U  =  6F2854AF7ABCEBDB8410B2D71188D371996121390B515D7DDF1A5B080151B4AA  tests/development/drafts.php
U  =  BBF26EAC4DC7C42CEC2B2147A7214348FAE0ED3DD7E31141448B515BA61E58C6  tests/development/duplicates.php
U  =  2A737795F48B15DBA726776E9DDB01CBD81E69F37E76D91C0A2C0D8A86D29287  tests/development/fixture.php
U  =  6B03EA2E4051D74533330EBDE41104951B9D9A744316C81C2D58866FB4507DBC  tests/development/offline.php
U  =  2B434C7BB1BB893DCF05C9186B8A52C5BC6F392A0493DB752F98B5279DC0CA7B  tests/development/reconcile.php
U  =  6813E407DD5E01996906C45C8CE518A6FEF972640F2C0A56C9B985EFB4E43663  tests/development/recovery.php
U  =  044E035CE48C8CA2CF2B9E2DDADCC400A52AE0F4CB85FF3DCB510ADB411C2621  tests/development/refresh.php
U  =  EC4D9AC427DE0B6881C9BA1867EF7BB6CE11EA5319A8F5CE3F00BEBF342E6927  tests/development/startup.php
U  =  97AE70A0D55363268CAD8A7B6B62A0137A0C883D6C93BA558ABC55D5F4FA8B38  tests/development/sync.php
U  =  9CB9B3D279FCFBB25A24B6C9A6B0C1A7DA80E32ABC6C19FD44FF0119C796A5C9  tests/fixtures/order.xml
U  =  C8634C51918E036145DCED56F7033E9B391E6DFDE690FE416CE79C12603FC8BF  tests/integration/linked.php
U  =  A32D81FD4E6A16758320A7AB6DF87FA3F461BB4DA427CB573A5381C8E674EE34  tests/integration/loopback.ps1
U  =  C2B08AB6C923619692E597C22F38658A6752C8604F198844BF67D82D1BA1CB65  tests/integration/recovery.php
U  =  30E4B059C33253C39B3D398AE31B2CEC8823199ACEE60FD5702CD516F63B336D  tests/integration/refresh.php
U  =  70D823C4713C7427EE2F53A1595FD46CBE3413697F23F13B9758793B47438BEF  tests/integration/render.php
U  =  35AD0C269CF1952E9308A4163803064DE4090169A3BFED9840EC73D60280C1A3  tests/integration/xml.php
U  =  37D363F0C2696BEF3D0FCAA99FBE45B43161C60901D60B0B42CF4D44C8EBACA7  tests/unit/backup.php
U  =  464B22DC58DF97D28DF5CC3AFACCAA39ED579673BF8067B94EA375134B1AC818  tests/unit/compare.php
U  =  2475DB6DD925503CA095CAB80FD08EBCC2490FBA1747D74B27AA68F6945B0456  tests/unit/fifo.php
U  =  482ADB7474038674CF7426FFBD158D38FF633829EFB0EA6F24F8460D60E86F57  tests/unit/safety.php
U  =  4D381ADEA3039CFE7EF13AD01128473F9F1ADC6B8BE35DB091A771060509E2D5  tests/unit/schema.php
U  =  6B1248EA013A9789691D6B69790DF723068B850D2C47576AD93CD4625DD48155  tests/unit/states.php
U  =  43B22D4D4FBCC17A718EA8E0DF1A44ADBD3CA332D3A5257EEE468FB8F30FCA15  tests/unit/sync.php
U  =  2FB5E2EE6213D5979AC8A07EFC3D97D5A5B11596324A9D0E8036B894CA5AB0DA  views/activity-logs/index.php
U  =  406A03FB9FC32F9A968210E53884FE5429982EBEEBD25DF05107217F47B14A5C  views/dashboard/index.php
U  =  EB928E3752BCA03B6CB20E82CECBFC33A0F93FDC2D2C84AFCE5A79613A81D84E  views/drafts/index.php
U  =  8E3E90CDA0BE1995EA3FD87D127D45E62F92D370DD1CC357720283D6FF3C5B14  views/invoices/index.php
U  =  C26A013181877FBD0A3183016355301B80105B889C8945059F2F250A293A9E91  views/layouts/main.php
U  =  90508D279C2A1510DC2E0EC77703A33EBCAEE4616A538F2944A2E09EC35A37AC  views/master-data/index.php
U  =  A1D2948B971EFC772E389F8230FE30E61CE1E6651AEAA17A0C4981D4D8BD789F  views/reconciliation/index.php
U  =  6096B69E6E2281D7E795DC6357D7DF886804972A45DEB81A028CF1FC2ED1A1BF  views/register/index.php
U  =  04CE162FEBF124E548AE95C09A272A94BFD43B3667D7A781420E7D5605D782C9  views/sales-orders/index.php
U  =  3A7A0E8FBE41F7A49A18D4FEFB40E10939B49FC9FB375B435818987D995CC3D4  views/settings/index.php
U  =  41F62D300F766891EF13478AC9847BB27972142D75EA823E3A9B641755316A24  views/synchronization/index.php
U  =  8E42EF82F17D7FA7F2429BDC543CA6AEA555069731B3D8F2DA1DCD9A5793676F  workers/check_review.php
U  =  CEDE37EBD3BB3A347263B79323621F128655EAB086619420245119A2DEB09334  workers/quickbooks_worker.php
```
