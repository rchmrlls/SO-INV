# Repository preservation opening record

15 December 2026, Manila (UTC+08). Phase 2 BUILD, frozen 0.2-dev. Observations taken before project edits, recorded after the exact opening copy was verified. No database, company or application action.

## 11:13–11:16 • inventory

The canonical root was `C:\xampp\htdocs\SO-Inv`. No .git file, directory, parent repository, links or junctions. Without explicit overrides Git did not discover a repository. No persistent or inherited GIT_DIR, GIT_WORK_TREE, GIT_COMMON_DIR or GIT_INDEX_FILE. Read the §4 documents including the previous preservation procedure, system plan, business rules and freeze inventory. The 159 files matched the frozen checksums including the finalization audit whose opening SHA-256 was `F949B15C4326289029567DB731816D56E0EC5CC97A9466A619D177B737DD1929`. Its historical hashes identify the original private documents.

With process-only GIT_DIR set to `%TEMP%\MET-SO-Inv-Build.git` and GIT_WORK_TREE set to the project, Git 2.56.1.windows.2 resolved the Git directory and common directory to the same hidden folder under `%LOCALAPPDATA%\Temp`. The short Windows profile alias denotes that same folder. A single worktree entry showed the metadata path and zero HEAD. No pointer, persistent core.worktree, linked worktree, alternates or worktree-specific configuration. Symbolic HEAD refs/heads/main, unborn. No revisions, packed or loose objects, references, index, tracked or staged files, remotes, active hooks or reflogs. Empty diffs. Full fsck reported no default references. No configured author. The operator later provided the author and tagger identity directly.

Local core settings were repositoryformatversion=0, filemode=false, bare=false, logallrefupdates=true, symlinks=false, ignorecase=true. Inherited autocrlf=true. The original Git folder contains HEAD, config, description, info/exclude and 14 hook samples plus eight directories. 18 files, 27,252 bytes. The worktree contained 50 directories and 159 files totaling 8,474,673 bytes. No additional file streams found. Empty worktree paths were database/seeds, storage/backups, storage/recovery and tests/acceptance.

Read-only inspection used Get-Item and Get-ChildItem -Force, Get-Acl, Get-FileHash -Algorithm SHA256, environment checks, git rev-parse --show-toplevel --absolute-git-dir --git-common-dir, symbolic-ref HEAD, rev-parse --verify HEAD, worktree list --porcelain, for-each-ref, config --local --list, remote, ls-files, diff, diff --cached, status --porcelain=v1 --untracked-files=all --ignored and fsck --full. Historical explicit Git variables must remain unset in normal use.

## Complete opening sets

The private manifest identifies every file by relative path, size, SHA-256, attributes and UTC write time, with directory entries. Its digest and recovery procedure are in the [preservation audit](REPOSITORY_PRESERVATION_AUDIT.md). The 150 paths below were untracked. Only the machine helper was subsequently excluded from this set.

```text
.env.example
.gitignore
.htaccess
AGENTS.md
README.md
app/Config/Database.php
app/Config/Integration.php
app/Controllers/Api.php
app/Helpers/Decimal.php
app/Helpers/Guard.php
app/Models/Cache.php
app/Models/MockLedger.php
app/Models/Register.php
app/QuickBooks/Desktop.php
app/QuickBooks/LinkedInvoice.php
app/QuickBooks/Mock.php
app/QuickBooks/MockCompany.php
app/QuickBooks/Records.php
app/QuickBooks/Transport.php
app/QuickBooks/Xml.php
app/Services/Backup.php
app/Services/Drafts.php
app/Services/Fifo.php
app/Services/Jobs.php
app/Services/Reconcile.php
app/Services/Refresh.php
app/Services/Review.php
app/Services/Simulation.php
app/Services/Sync.php
app/bootstrap.php
database/migrations/001.php
database/mysql84-dev.ini.example
database/restore.php
database/schema.sql
database/verify.php
desktop/Start-Mock.cmd
desktop/installer/MET.iss
desktop/launcher/Launcher.cs
desktop/launcher/build.ps1
desktop/launcher/httpd.conf
desktop/launcher/preflight.php
docs/ACCEPTANCE_CRITERIA.md
docs/BUILD_REPORT.md
docs/BUSINESS_RULES.md
docs/CHANGELOG.md
docs/DATABASE_DESIGN.md
docs/DEVELOPMENT_STATUS.md
docs/QB_DEFERRED_INTEGRATION.md
docs/QB_INTEGRATION.md
docs/SYSTEM_PLAN.md
docs/audits/B01_BUILD_AUDIT.md
docs/audits/B02_BUILD_AUDIT.md
docs/audits/B03_BUILD_AUDIT.md
docs/audits/B04_BUILD_AUDIT.md
docs/audits/B05_BUILD_AUDIT.md
docs/audits/B06_BUILD_AUDIT.md
docs/audits/B07_BUILD_AUDIT.md
docs/audits/B08_BUILD_AUDIT.md
docs/audits/B09_BUILD_AUDIT.md
docs/audits/B10_BUILD_AUDIT.md
docs/audits/B11_BUILD_AUDIT.md
docs/audits/B12_BUILD_AUDIT.md
docs/audits/B13_BUILD_AUDIT.md
docs/audits/B14_BUILD_AUDIT.md
docs/audits/B15_BUILD_AUDIT.md
docs/audits/B16_BUILD_AUDIT.md
docs/audits/B17_BUILD_AUDIT.md
docs/audits/B18_BUILD_AUDIT.md
docs/audits/BACKUP_RESTORE_COMPLETION_AUDIT.md
docs/audits/BUILD_CONTINUATION_BASELINE_AUDIT.md
docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
docs/audits/DATABASE_MIGRATION_EXECUTION_AUDIT.md
docs/audits/DESKTOP_STARTUP_AUDIT.md
docs/audits/DUPLICATE_PREVENTION_AUDIT.md
docs/audits/EXCEL_REFERENCE_AUDIT.md
docs/audits/FIFO_IMPLEMENTATION_REAUDIT.md
docs/audits/FINAL_BUILD_AUDIT.md
docs/audits/FINAL_BUILD_CONTINUATION_AUDIT.md
docs/audits/INITIAL_REPOSITORY_AUDIT.md
docs/audits/LINKED_INVOICE_INTEGRATION_AUDIT.md
docs/audits/LINK_TO_TXN_ERROR_ANALYSIS.md
docs/audits/MYSQL_ENVIRONMENT_AUDIT.md
docs/audits/OFFLINE_BUILD_CONTINUATION_AUDIT.md
docs/audits/OFFLINE_BUILD_FINALIZATION_AUDIT.md
docs/audits/QB_CONNECTION_VERIFICATION.md
docs/audits/QB_DEVELOPMENT_COMPANY_AUDIT.md
docs/audits/QB_SYNCHRONIZATION_COMPLETION_AUDIT.md
docs/audits/QUICKBOOKS_COMPATIBILITY_AUDIT.md
docs/audits/RECONCILIATION_COMPLETION_AUDIT.md
docs/audits/REPOSITORY_INTEGRITY_AUDIT.md
docs/audits/SDK_ERROR_RECOVERY_AUDIT.md
public/api/health.php
public/api/index.php
public/assets/bootstrap-icons/LICENSE
public/assets/bootstrap-icons/bootstrap-icons.min.css
public/assets/bootstrap-icons/fonts/bootstrap-icons.woff
public/assets/bootstrap-icons/fonts/bootstrap-icons.woff2
public/assets/bootstrap-table/LICENSE
public/assets/bootstrap-table/bootstrap-table.min.css
public/assets/bootstrap-table/bootstrap-table.min.js
public/assets/bootstrap/LICENSE
public/assets/bootstrap/bootstrap.bundle.min.js
public/assets/bootstrap/bootstrap.min.css
public/assets/css/app.css
public/assets/jquery/LICENSE.txt
public/assets/jquery/jquery.min.js
public/assets/js/app.js
public/assets/sweetalert2/LICENSE
public/assets/sweetalert2/sweetalert2.min.css
public/assets/sweetalert2/sweetalert2.min.js
public/index.php
tests/build.ps1
tests/development/backup.php
tests/development/connection.php
tests/development/drafts.php
tests/development/duplicates.php
tests/development/fixture.php
tests/development/offline.php
tests/development/reconcile.php
tests/development/recovery.php
tests/development/refresh.php
tests/development/startup.php
tests/development/sync.php
tests/fixtures/order.xml
tests/integration/linked.php
tests/integration/loopback.ps1
tests/integration/recovery.php
tests/integration/refresh.php
tests/integration/render.php
tests/integration/xml.php
tests/unit/backup.php
tests/unit/compare.php
tests/unit/fifo.php
tests/unit/safety.php
tests/unit/schema.php
tests/unit/states.php
tests/unit/sync.php
views/activity-logs/index.php
views/dashboard/index.php
views/drafts/index.php
views/invoices/index.php
views/layouts/main.php
views/master-data/index.php
views/reconciliation/index.php
views/register/index.php
views/sales-orders/index.php
views/settings/index.php
views/synchronization/index.php
workers/check_review.php
workers/quickbooks_worker.php
```

The nine originally ignored files remained private.

```text
MET_QuickBooks_Invoice_AddOn.xlsm
desktop/launcher/bin/LICENSE.txt
desktop/launcher/bin/MET.exe
desktop/launcher/bin/Microsoft.Web.WebView2.Core.dll
desktop/launcher/bin/Microsoft.Web.WebView2.WinForms.dll
desktop/launcher/bin/NOTICE.txt
desktop/launcher/bin/WebView2Loader.dll
storage/logs/apache-error.log
storage/logs/httpd.pid
```
