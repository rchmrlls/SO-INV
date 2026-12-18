# BC07-D through F • Proposed execution plan • 17 December 2026

## 17 December 2026 • Actual initial synchronization

EXECUTED ONCE. The body below is historical evidence only. The active company scope is populated. Its empty-scope authorization has expired. Do not execute this plan again. [Import report](BC07_ACTUAL_INITIAL_SYNCHRONIZATION_REPORT.md) · [Reconciliation](BC07_ACTUAL_SOURCE_CACHE_RECONCILIATION.md)

## 17 December 2026 • BC07 actual MySQL transaction validation

The disposable MySQL prerequisite is now satisfied. The earlier readiness notes below are historical. The proposed one-shot command remains unexecuted and requires fresh approval and an empty development scope. Use only the original pinned development profile for a future authorized import, never the disposable account, lock or private harness. [Actual MySQL validation](BC07_ACTUAL_MYSQL_TRANSACTION_VALIDATION.md)

**NOT EXECUTED. NOT AUTHORIZED.** The database and empty scope are READY. The existing import is READY WITH LIMITATIONS. Complete source reconciliation and reliable ambiguous-commit reporting are BLOCKED until addressed. No server, schema, PHP limit or SDK changes proposed. Preserve [preflight](BC07_PREFLIGHT_VERIFICATION.md) and [historical evidence](BC07_PREVIOUS_SYNCHRONIZATION_ASSESSMENT.md).

## Current execution gate • reliability revision, 17 December 2026

**IMPLEMENTED — ACTUAL INTEGRATION UNVERIFIED.** The [implementation](BC07_SYNCHRONIZATION_RELIABILITY_IMPLEMENTATION.md) and [commit verification](BC07_COMMIT_OUTCOME_VERIFICATION.md) supersede the historical reporting limitations below. The existing full command has been revised to require protected diagnostics and new terminal evidence. No live attempt or SQL writes authorized. Keep all previous scopes untouched. A separate disposable MySQL exercise would provide additional assurance about driver, locking and resource behavior.

## Implementation and risks

- app/QuickBooks/Desktop.php and Authorization.php require a pinned file, ticket filename, qbXML 13.0, obeyed read-only grant, optional unattended preference 2, personal-data preference 3 and a single verified CompanyQuery. Separately confirm open-company-only access, automatic login off and administrator-approved settings. Recheck the actual open file and both names. Never reuse BC06 consent as execution authority.
- app/QuickBooks/Xml.php uses DOM, one allowlisted request, request ID, response type and status checks and SimpleXML with network access disabled. Customer, Item, SalesOrder and Invoice iterate in pages of 200. All masters include inactive records. Orders and invoices request lines and links. TxnDeleted selects only orders and invoices. Tax codes, sites and deletions have no page limit here. Large XML replies, COM copies, parsed trees and per-dataset seen-ID sets can coexist.
- app/Services/Sync.php checks decreasing remaining counts, continuation arithmetic, iterator availability, expected tags and unique IDs. app/Models/Cache.php upserts by company and source key and replaces local children and explicit invoice-to-order links. A full scan marks unseen masters inactive and unseen transaction headers deleted. TxnDeleted flags matching headers only. No standalone tombstone table. Track unmatched deletions separately.
- app/QuickBooks/Records.php requires TxnID, customer, edit sequence, dates, zoned timestamps and unique TxnLineID. Preserve ListID, product, string PO including zeros and spaces, UTC timestamps, closure, quantity, Invoiced, rate, site, unit, tax, amount and explicit links. Compute remaining by exact decimal subtraction only with valid operands and closure checks. Missing values never supply availability. No invented invoice total, link, location or price. Unsupported grouped lines can be omitted with compatible=0. Count and disclose those cases. Master rows store ID, name, description and activity but no source modification time or EditSequence. If master version history or unsupported line detail must be retained, obtain a separate design and migration decision before import.
- app/Services/Jobs.php, workers/quickbooks_worker.php and app/Config/Database.php serialize via the global named lock. Startup recovery can change existing jobs. Do not invoke the generic recovery loop on an old scope. Jobs::readNext can return true after recording failure. A command exit alone cannot certify publication. tests/development/sync.php seeds synthetic data and must never serve as a live entry point.
- app/Controllers/Api.php, app/Models/Register.php, views/synchronization/index.php and public/assets/js/app.js expose company-filtered jobs, runs, checkpoints and manual full or incremental requests. UI polling may expire before work finishes. desktop/launcher/Launcher.cs waits only briefly at shutdown. Use an attended, durable console and a separate read-only observer, keep the workstation awake and QuickBooks open. Do not launch the desktop during the run.

## Historical preflight capacity and recommendations

CLI memory_limit 512M and max_execution_time 0 were observed. Server packet limit 64 MiB, wait_timeout 28,800 seconds, undo truncation enabled. Approximately 14.8 GiB free on the data volume at startup. No measurement establishes sufficient peak memory or undo capacity. The previous job reached 22,400 invoices after about 16 minutes. A repeat interruption is credible. No cause established. An unpaged deletion reply or large lines, slow per-line writes, a long transaction retaining undo, idle connections, process loss or session closure can interrupt work. Never infer a timeout from elapsed time alone.

Before execution, add or approve a narrowly scoped observer around the existing import. Capture private page counts, row classifications, missing fields, unsupported nodes, link and line counts, canonical non-sensitive digests, peak memory, process lifetime, disk headroom, commit entry and return, and cleanup. Monitor undo where authorized. Keep the existing 200-row size and atomic transaction. Preserve terminal exceptions in sanitized form. Today Sync catches even a commit exception as “Interrupted - not published”. A lost acknowledgement is ambiguous. A progress update or SDK close may fail after commit. Separate these outcomes, withhold terminal success pending an independent committed read and preserve evidence on uncertainty. No automatic recovery or replay. No such implementation change was made here.

## D. Proposed single invocation after fresh approval only

Recheck hashes, listener, UUID, data path, exact grants, migration, backup freshness, worker absence, administrator settings and the [scope counts](BC07_COMPANY_SCOPE_VERIFICATION.md). Record written permission, backup digest and operation reference privately. Require approval for local writes and one attended SDK read session. Approve the evidence changes above before claiming complete reconciliation. The following is a proposed invocation of existing methods, not an installed runner. Review it again if instrumentation changes. No scheduling, background process, earlier recovery or second connection diagnostic.

Before the first marker, provide the existing private BACKUP_DIR outside the web root and DPAPI-derived BACKUP_KEY_HEX as temporary process variables. Use the protected parent or a new private diagnostic folder, never the immutable preflight backup set. Check writable space, exact company identity, active administrator, authorized preferences, data directory, grants and backup integrity independently. Archive progress in the protected directory only. No SDK retry on error.

Use a dedicated PowerShell child in the project root. Populate APP_ENV=development, DB_HOST=127.0.0.1, DB_PORT=3307, DB_NAME=met_so_invoice_dev, DB_SERVER_NAME and DB_UUID from independently verified pins, DB_USER and DB_PASSWORD from the private runtime profile, DB_CHANGE_RECORD from the new private operation record. Supply the exact BC06 literal QB_DEV_PATH, independently pinned QB_APPROVED_PATH_SHA256 and independently recomputed QB_IDENTITY_SHA256 from both confirmed names. Keep secrets out of commands, history and files. Only after those gates, the proposed full command is below. It is deliberately limited to a clean scope. Never run it as a repeat.

```powershell
$ErrorActionPreference = 'Stop'
$env:MET_MODE = 'sdk'
Remove-Item Env:MET_MOCK_SET -ErrorAction SilentlyContinue
$env:QB_ENABLE_READS = '1'
$env:QB_SDK_ACCESS = 'read-only'
@'
<?php
declare(strict_types=1);
require 'app/bootstrap.php';
use Config\{Database,Integration};
use QuickBooks\Desktop;
use Services\Jobs;
$dir=realpath((string)getenv('BACKUP_DIR'));
requireSafe(getenv('BACKUP_DIR') && $dir && is_dir($dir) && is_writable($dir) &&
    !str_contains(strtolower($dir),'htdocs') && !str_starts_with(strtolower($dir),strtolower(__DIR__)) &&
    preg_match('/^[a-f0-9]{64}$/Di',(string)getenv('BACKUP_KEY_HEX')),'Diagnostic settings');
requireSafe(PHP_SAPI==='cli' && getenv('DB_PORT')==='3307' &&
    Integration::sdkReads() && getenv('QB_SDK_ACCESS')==='read-only','Scope');
$path=Desktop::approvedPath((string)getenv('QB_DEV_PATH'));
$db=new Database();
$c=$db->company;
requireSafe($db->one('SELECT VERSION() v')['v']==='8.4.13','Version');
requireSafe((int)$db->one("SELECT GET_LOCK('met_so_invoice_dev_worker',0) n")['n']===1,'Busy');
try {
    $pin=hash('sha256',strtolower($path));
    requireSafe(!$db->one('SELECT 1 FROM qb_companies WHERE company=? OR path_hash=?',[$c,$pin]),'Collision');
    $ts=$db->all("SELECT TABLE_NAME t FROM information_schema.tables WHERE table_schema=DATABASE() AND TABLE_NAME<>'schema_migrations'");
    requireSafe(count($ts)===20,'Inventory');
    foreach($ts as ['t'=>$t]) requireSafe(preg_match('/^[a-z_]+$/D',$t) &&
        !$db->one("SELECT 1 FROM $t WHERE company=? LIMIT 1",[$c]),'Occupied');
    $db->run("INSERT INTO qb_companies(company,name,path_hash) VALUES(?,'Pending verification',?)",[$c,$pin]);
    $jobs=new Jobs($db);
    $op=$jobs->enqueue(['kind'=>'full'])['operation'];
    requireSafe($jobs->readNext() && $jobs->operation($op)['state']==='done','Review job');
    $check=new Database();
    requireSafe($check->company===$c && $check->one("SELECT result FROM qb_jobs WHERE company=? AND operation=? AND state='done'",
        [$c,$op])['result']===Services\SyncRun::DONE,'Terminal evidence');
    requireSafe((int)$check->one("SELECT COUNT(*) n FROM activity_logs WHERE company=? AND related=? AND operation='Sync publication'",
        [$c,$op])['n']===1,'Missing publication evidence');
    requireSafe((int)$check->one("SELECT COUNT(*) n FROM qb_sync_runs WHERE company=? AND operation=? AND status LIKE 'Completed and verified | verified=%'",[$c,$op])['n']===7 &&
        (int)$check->one('SELECT COUNT(*) n FROM qb_sync_state WHERE company=?',[$c])['n']===7,'Review publication');
    echo "Worker returned. Independent reconciliation required.\n";
} finally {
    requireSafe((int)$db->one("SELECT RELEASE_LOCK('met_so_invoice_dev_worker') released")['released']===1,'Review worker lock');
}
'@ | & 'C:\xampp\php\php.exe' -d extension=com_dotnet -d zend.exception_ignore_args=1 -d display_errors=0 -d log_errors=0
if ($LASTEXITCODE) { throw 'Stop and inspect private evidence. Do not retry.' }
```

Dispose of the child environment on exit. Stop on any discrepancy. An early failure may leave a new marker or persistent job. Never rerun the clean initializer. Take read-only evidence before requesting a recovery decision.

### Required evidence sequence

1. Record one new full job and claim under lock.
2. Establish one attended SDK session.
3. Verify path, permissions, versions and identity.
4. Record retrieval start for each dataset.
5. Count pages and remaining items, reject stalls and duplicates.
6. Confirm each terminal page and completeness.
7. Validate source values and child identities. Steps 4–7 interleave with uncommitted cache writes.
8. Mark publication attempt after all seven datasets pass. Checkpoints use dataset start times inside the same transaction.
9. Record successful commit return. On ambiguity stop and inspect from another connection.
10. Re-read all seven checkpoint names and times independently.
11. Verify the full committed matrix, unchanged historical scopes, job, activity, SDK closure and lock release.
12. Match the final job, activity entry, authenticated diagnostics and seven dataset results. Independently count sources only if separately permitted. Committed counts include retained rows. Declare completion only after reconciliation. The existing job label alone cannot meet this gate.

## E. Reconciliation worksheet • NOT EXECUTED

U means independent count unavailable. P means pending measurement. Children inherit the parent checkpoint. Deletion commits count observed effects, with unmatched source IDs explained separately.

| Dataset | Source | Retrieved | Validated | Inserted | Updated | Unchanged | Rejected | Duplicate | Missing field | Parse failure | Committed | Checkpoint | Verified |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| Customer | U | P | P | P | P | P | P | P | P | P | P | P | P |
| Item | U | P | P | P | P | P | P | P | P | P | P | P | P |
| SalesTaxCode | U | P | P | P | P | P | P | P | P | P | P | P | P |
| InventorySite | U | P | P | P | P | P | P | P | P | P | P | P | P |
| SalesOrder | U | P | P | P | P | P | P | P | P | P | P | P | P |
| Order lines | U | P | P | P | P | P | P | P | P | P | P | Parent | P |
| Invoice | U | P | P | P | P | P | P | P | P | P | P | P | P |
| Invoice lines | U | P | P | P | P | P | P | P | P | P | P | Parent | P |
| Invoice → order links | U | P | P | P | P | P | P | P | P | P | P | Parent | P |
| TxnDeleted | U | P | P | P | P | P | P | P | P | P | P | P | P |

Obtain independent QuickBooks report totals only where separately permitted with matching filters, cutoff, inactive and deleted handling. Keep unknowns when absent. Compare retrieved keys and canonical values to a pre-run snapshot and fresh post-commit reads by company. Classify distinct valid keys as new, changed or unchanged excluding run metadata, even for physically replaced children. Count rejected nodes separately. Flag missing fields, duplicates and parse failures without double counting. Compare header-to-line totals, positions, explicit relationship pairs, orphan references, quantities, dates and flags. Explain unmatched deletions, incompatible groups, concurrent source edits and filtered records. Compare all other scopes with the protected baseline. Stop on unexplained differences. Never fill unavailable counters with zeros.

## F. Separate repeat and register permissions

After a verified full import and new authorization, capture fresh baseline and backup, queue one kind=sync through Jobs under the same verified lock and company, without initialization or recovery. Refresh all masters and use prior UTC transaction and deletion checkpoints minus 300 seconds. Compare stable IDs, values, duplicate counts, link sets, inactive flags, deletion effects, checkpoint movement and every unrelated scope. Distinguish overlap and seen tokens from actual changes. Leave unobserved update, inactive and deletion cases pending. No manufactured QuickBooks transactions.

Separately approve desktop verification in the same confirmed SDK company with no queued work or recovery candidates. Compare dashboard totals, customer and item registers, tax and site information, order and invoice lists and details to company-filtered committed rows. Check exact POs, active filters, customer joins, line positions, quantities, rates, warehouse, links, closure and unsupported indicators. Compare Synchronization job, progress and checkpoints, Settings identity and last successful UTC time, and Activity timestamps against the same operation. Verify negative cases using identifiers confined to other scopes. Never display their payloads. No FIFO, posting, BC08 or acceptance testing.
