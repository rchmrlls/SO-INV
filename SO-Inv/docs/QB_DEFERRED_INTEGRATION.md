# Deferred QuickBooks integration

## 17 December 2026 • Actual initial synchronization

Initial publication is verified. Business reconciliation is incomplete. Hold repeat synchronization, register checks, ordinary-user verification and subsequent milestones pending separate approval. [Import report](audits/BC07_ACTUAL_INITIAL_SYNCHRONIZATION_REPORT.md) · [Reconciliation](audits/BC07_ACTUAL_SOURCE_CACHE_RECONCILIATION.md)

## 17 December 2026 • BC07 actual MySQL transaction validation

Disposable MySQL validation passed. The real initial synchronization, subsequent repeat and register checks remain deferred pending separate scope approval. [Actual MySQL validation](audits/BC07_ACTUAL_MYSQL_TRANSACTION_VALIDATION.md)

## 17 December 2026 • BC07 synchronization reliability

BC06 remains verified. The reliability code has synthetic evidence only. The first real full run, repeat, register checks and all later operations remain pending separate permission. [Implementation and validation](audits/BC07_SYNCHRONIZATION_RELIABILITY_IMPLEMENTATION.md)

## 17 December 2026 • BC07 preflight

Only the database preflight hold was lifted. The server may remain running. The initial import, repeat, register checks and later milestones remain deferred. [Preflight](audits/BC07_PREFLIGHT_VERIFICATION.md) · [Plan](audits/BC07_SYNCHRONIZATION_EXECUTION_PLAN.md)

## 17 December 2026 • BC06 attended verification passed

BC06 passed for the current target. The deferral continues for BC07 onward. No further SDK attempt, database startup or sync authorized. [Live verification](audits/BC06_REPLACEMENT_COMPANY_VERIFICATION.md).

## 17 December 2026 • BC06 clean restart preparation

The new target supersedes all prior selections. Hold at preflight pending resolution of the sharing conflict, independent identity, grant review and separate permission. Do not resume earlier work, start MySQL or run BC07 after the diagnostic. [Preparation](audits/QB_CLEAN_RESTART_PREPARATION.md) · [Verification](audits/BC06_REPLACEMENT_COMPANY_VERIFICATION.md)

## 16 December 2026 • BC06 and BC07 status

Only the former company's BC06 administrator gate passed. The replacement needs independent verification. MySQL is on hold by user direction. BC07 lacks publication evidence and repeat checks. Ordinary-user verification, real register display and BC08 onward remain deferred. [Actual integration audit](audits/BC06_BC07_ACTUAL_INTEGRATION_AUDIT.md).

The replacement's single read-only attempt failed at BeginSession (80042580). BC06 is blocked on first-time administrator permission. BC07 remains on hold.

## BC06–07 • 16 December 2026 • authorization scope

The current request resumes BC06 subject to [scope approval and administrator consent](QB_INTEGRATION.md). Verify the attended choice, effective preferences, company, versions, query and cleanup. Only after BC06 succeeds and the database safeguards pass may BC07 import into the dedicated company scope. Preserve the mock ledger. Stop after BC07 regardless of the older resumption sequence below. BC08–14 stay deferred.

## 16 December 2026 • BC06 resumed and stopped

This update supersedes the earlier pause for two completed connection attempts only. The user selected a different isolated D-drive company and confirmed both expected names. Its own application approval was reported, but QuickBooks then required first-time administrator permission for MET SO-INVOICE Development. No ticket or synchronization. [Verification timeline](audits/QB_CONNECTION_VERIFICATION.md). BC07–14 remain deferred.

Before any new check, obtain explicit resumption with the QuickBooks administrator available. Reconfirm custody, current canonical path and both names independently. Dismiss F2, Preferences and other dialogs before the attempt. Review the [SDK permission scope](QB_INTEGRATION.md#workbook-replacement) first. Stop if access exceeds the read-only scope. Do not alter an existing entry. No automatic retries. The older resumption procedure below remains conditional on these requirements.

15 December 2026 • Phase 2 BUILD • Actual SDK work paused at the user's request.

The administrator is unavailable for first-time integrated application authorization. The earlier generic BeginSession failure has no confirmed cause. Do not attribute it to permissions, product incompatibility or the observed file attribute without new evidence. No assumption about installed schema support establishes company behavior.

## Authorization boundaries

- **Read** means the user has resumed the previously permitted read-only scope on the single D-drive development file and its QuickBooks administrator has authorized the application. Never open the same-named C-drive file, the active default or a live company. Preserve attributes and permissions.
- **Write** means a separate explicit user approval identifying an isolated company, approved example orders, quantities, permitted operation and recovery plan. No such permission currently exists. Technical review and a separately controlled implementation are also required. The installed Desktop adapter remains read-only.
- **Evidence** stays in protected storage. Record outcomes and sanitized counts in reports. No credentials, company paths, raw transaction XML or confidential identifiers in Git.

## Frozen offline evidence and required file configuration

All nine tasks below remain deferred. For every row the named Read or Write boundary applies to the **same** separately verified, isolated D-drive company, with the application approved by its administrator in the active Windows session. Before a write or a recovery-state change, obtain separate operation-specific approval and verify a protected recoverable company backup. Keep the C-drive candidate excluded. Never alter the file attributes to get a check to pass.

| Task | Company data or configuration needed | Evidence at the offline freeze |
| --- | --- | --- |
| BC06 | Exact canonical path, independent display and legal names, supported US session version | Earlier COM pre-session evidence only. No connection attempted in finalization. |
| BC07 | Active and inactive masters, tax and site lists, eligible orders, invoices and known edits or deletions | Real MySQL with mock full and overlapping incremental imports, paging and rollback evidence. |
| BC08 | Same-day orders, exact POs including 001 and 1, multiple customers, repeated items and partially fulfilled lines | Local decimal allocation, split rates and warehouses, strict scope and shortage passed. |
| BC09 | Independent source header and line identities plus edit sequence and closure state | Synthetic pair checks and historical offline analysis. Legacy error remains unexplained. |
| BC10 | Independently prepared older eligible or modified order, closed line and shortage | Fixture refresh forced new review and retained previous allocation. |
| BC11 | Isolated approved draft, single workstation and verified idle queue | Local version, duplicate admission, worker lock and persistent state verified. |
| BC12 | Confirmed support for status retrieval and retained original message evidence | Six fixture cases and explicit simulated reply recovery passed. No live protocol established. |
| BC13 | Exact pre-approved source quantities, differing rates and sites, tax, units and automatic numbering enabled or verified | Local linked XML and SIM- references only. No approved accounting write. |
| BC14 | Authorized before/after order snapshots and invoice detail for the same operation | Synthetic resync and cumulative comparisons passed. No official total or real linked fulfillment verified. |

## Deferred register

| Task | Current work and reason deferred | Dependency and permission | Verification procedure | Expected result and exit criterion | Risk |
| --- | --- | --- | --- | --- | --- |
| BC06 connection | COM creation and OpenConnection2 previously passed. Session stopped before a ticket. | Same Windows session, administrator, Read | Run the pinned CLI connection check once. Check actual canonical path, supported versions, CompanyQuery names and cleanup. | Both independent names and path match, required US version is offered, ticket ends and connection closes. | Wrong company, generic COM error, file restrictions or missing grant. |
| BC07 synchronization | Real MySQL and synthetic pages passed. No verified company session. | BC06, representative records, Read and local scope backup | Inspect full masters, sites, tax codes, orders, invoices, returned links and deletions. Compare counts and control records. Repeat incremental and interrupt an import. | Exact identities, complete pages, inactive/deleted handling, stable overlapping checkpoints, no duplicated or partially published records. | Unsupported lists, filters, volumes and clock differences. |
| BC08 FIFO | Decimal ordering and drafts verified with fixtures. No authorized real sample. | BC07, suitable orders and Read | Compare exact PO including zeros, same-day ties, repeated items, partial fulfillment, closed lines, rates, units, sites and shortages with source. | Each allocation matches the independent eligible sequence, each source consumed once and no shortage approved. | Missing creation zone, line ordinal or fulfillment field. |
| BC09 source validation | Workbook snapshot has inconsistent POs, rates and schema values. Historical cause unknown. | Fresh unmodified order details and Read | Inspect a new eligible order using header and detail TxnIDs and line IDs, edit sequence, availability, customer and PO. Never replay workbook requests. | Every allocation maps uniquely to a verified open source. Missing or ambiguous links stop processing. | Stale company snapshot, unsupported groups and omitted closure state. |
| BC10 automatic refresh | Shared scope refresh verified locally. No current SDK data. | BC06–09, Read, independently prepared changed records | Run check_review on a Ready version and compare full customer-scope recalculation. Exercise an earlier eligible order, changed rate or site, shortage and disconnect. Recheck immediately before any future authorized send. | Material changes show previous and new allocations and require a new approval. Disconnection preserves draft. | External edits after a query, stale master data and races. |
| BC11 duplicate prevention | Database and PHP admission tested. No end-to-end SDK dispatch. | Authorized isolated harness, Read for observation. Write only for BC13 | Verify worker lock, stale client, repeated clicks, restart and unresolved gates with dispatch disabled. Correlate the one approved operation during BC13. | One durable operation per approved version and at most one linked creation. Zero retries on uncertainty. | Disconnect between submission and persistence. |
| BC12 SDK recovery | Original evidence and mock status recovery persist. Real processor status and clearing unverified. | Supported edition and protocol, authorization for status operations, Write for any creation or controlled change to processor state | Review installed protocol, verify message IDs, response storage and restart classifications in isolation before BC13. Use original ID for status only. Confirm locally and reconcile before any separately authorized clearing. | No repeated add. Unavailable or contradictory evidence remains locked. Clear only under verified procedure after durable reconciliation. | Lost processor state, false rejection or unsupported envelope. |
| BC13 linked invoice | Disabled. No actual creation, official reference or inherited field evidence. | BC06–12 proven safe, explicit Write and verified backups | Review edition-specific linked-field constraints. Capture before snapshot, approved allocation and one request. Verify returned TxnID, assigned number, lines, rates, sites, units, taxes and supported links. | Exactly one fully linked invoice with expected quantities and unchanged required attributes. Unsupported configurations blocked. | Error 3000, unintended overrides, numbering differences or absent site evidence. |
| BC14 reconciliation | Mock amount, cumulative quantities and hold checks pass. No actual linked response. | BC13 evidence and Read | Requery invoice and fulfillment. Compare mapped sources, rates, taxes, subtotal, available official amount, warehouse and exact quantities. Review all flags. | Every required field established or explicitly unresolved. No fabricated relationship or release based on incomplete evidence. | Later unrelated fulfillment, discounts, rounding and missing line associations. |

## Resumption procedure

1. Wait for the user to confirm administrator availability and resume SDK work. Close the mock desktop. Retain mock history and its protected encrypted backup. Never transfer its records or drafts into another scope.
2. Verify the target file's custody and both expected names independently. The same supplied name was provisionally used for display and legal names. Stop on disagreement. Have the administrator open only the approved development company in the same session and handle consent.
3. Start a fresh process with MET_MODE=sdk and MET_MOCK_SET absent. Supply the approved private path, its SHA-256 pin and the independently derived company hash per [integration guide](QB_INTEGRATION.md). Verify database identity, grants, backup and a new change record for that scope before writes. Set QB_ENABLE_READS=1 only for authorized checks. No automatic fallback.
4. Run `php -d extension=com_dotnet tests/development/connection.php` once under the authorized configuration. Stop on failure, preserve sanitized stage information, and investigate before another attempt. If verified, proceed through BC07–10 with manual sync and new provisional reviews.
5. Review the BC11–12 safeguards before considering a controlled BC13 change. A session approval never grants invoice permission. No live creation path is supplied here. BC14 follows actual evidence. Return to the Phase 2 gate and wait for separate Phase 3 approval.
