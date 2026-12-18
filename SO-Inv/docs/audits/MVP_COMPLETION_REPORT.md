# Accelerated MVP • 18 December 2026

## 18 December • Customer-only invoice preparation

The actual desktop loads products for the selected customer and can refresh that customer’s open orders. No PO selection is required. FIFO retains source POs, units, rates, sites and links across orders. Matching source POs supply the invoice PO. Mixed POs leave it blank. Earlier drafts require a fresh preview and save before posting. The desktop cache check passed with both PO controls absent. Isolated XML tests passed for mixed, missing and leading-zero POs. No live SDK or accounting operation was performed for this change.

## 18 December • User-operated development workflow

**Implemented and verified through the confirmation boundary.** See the [operator instructions](../../README.md). Launch → Prepare Invoice → select customer → Get Sales Orders → add quantities → preview FIFO → save draft → review → Create Invoice → explicit confirmation. No unattended accounting, production access or full sync. Earlier entries describe prior configurations.

The authorized attended read verified the pinned company and effective grant. The administrator confirmed access only while open. The SDK optional preference alone cannot establish automatic login is off. The selected previously restricted order became compatible after matching the item set. One local draft was saved for one Pack and edited to two Packs. It remains unposted. Its saved allocation, revision and site survived reopening. A stale edit was rejected. Two of 1,471 open orders now qualify. The remaining 1,469 need individual evaluation.

A protected backup preceded changes. Comparison showed one updated order header, one added draft, line and allocation, and three activity entries. The prior verified invoice and its 49-Pack order balance, all 111 excess-invoiced lines, historical request evidence and global checkpoints remained intact. No additional InvoiceAdd or full sync occurred.

The normal launcher uses a launch-specific encrypted command queue and exclusive worker. The HTTP database connection stays read-only. Draft saves and scoped publications use transactions and independent readback. The worker validates the protected backup before each command. A single-use review binds the saved revision and linked XML to the launch. Fresh revalidation precedes the durable sending state and the original LiveInvoice dispatch. Independent invoice and order queries check the actual response and fulfillment. Verification holds remain blocked. A manual recovery uses the stored response, protected response journal or status-only check without resubmission.

Two WebView2 launches verified reopening, quantity editing, confirmation cancellation, denial without confirmation, worker rejection of a stale save, normal shutdown and matching database fingerprints. Syntax checks passed for 83 PHP and six JavaScript files. Isolated tests covered multi-product split rates, tax treatment, shortages, changed source or revision, rejection, lost reply, failed persistence and recovery. Recorded order and item evidence plus local master references produced repeatable schema-valid review XML offline. The new desktop submission and post-creation path was exercised with synthetic responses only. No live test invoice was authorized or created.

Restrictions include unsupported tracking or conversions, missing or inactive master references, fractional-cent extensions and mixed or unverified tax or currency terms. Review totals are estimates. A discrepancy requires inspection. The next live accounting event must be an intended, explicitly confirmed user transaction.

## 18 December • Actual-data desktop verified

Run `desktop\Start-Actual.cmd` for the designated development company. The private identity configuration is documented in [integration modes](../QB_INTEGRATION.md). The previous helper explicitly selected the desktop mock scope. It remains separate. Both paths use MET.exe, WebView2, local Apache and PHP. Actual startup checks the verified cache, holds the exclusive worker lease and skips recovery and queue consumption. Manual SDK sync remains gated. No SDK session or accounting write occurred.

Read-only counts verified 867 customers, 157 items, 2 tax codes, 8 inventory sites, 2,851 orders with 7,067 lines, 23,661 invoices with 46,363 lines and 6,096 order links. The last completed full sync was 17 December 2026 at 08:04:28 UTC. The later targeted invoice is represented by one posted draft, allocation, completed post job and request log. No pending drafts or unresolved jobs. Seven checkpoints remain intact.

WebView2 verified the dashboard, customer and product searches, order filters and quantities, invoice header, lines and link, draft, synchronization history, settings and FIFO preview. An exact verification filter fixes the earlier substring match on unverified invoices. The test waits for initial table data before searching. The verified order showed 50 ordered, 1 invoiced and 49 available. Previewing one Pack retained the source rate, site and tax code. Requesting 50 showed a shortage of one. Wrong customer, PO, unit, negative quantity, identity and mixed mode were blocked.

Two consecutive cache smoke runs and the normal launcher passed. Normal close released the worker lock and stopped local PHP and Apache. All 21 development tables matched the opening fingerprint after each run. PHP and JavaScript syntax, twelve isolated suites and mock rendering passed. Git CLI unavailable. Local SHA-256 comparisons tracked the work. No schema, production or historical scope changes.

Of 1,471 open orders, only one is currently eligible. The other 1,470 remain restricted pending evidence. The cache stores observed order units and currency IDs. It cannot establish missing unit-set XML. Refresh::evaluate already retrieves customer orders and filters by exact PO, but requires a prior review and does not publish a cache refresh. For a separately approved selection, retrieve that customer’s orders, match the exact PO and line identities, query associated active item sets and apply Records::transaction. After backup and drift checks, publish only verified matching orders and lines atomically, verify through a separate connection and leave checkpoints unchanged. Stop on missing, conflicting or unsupported evidence.

Draft saving requires separate approval for one scoped local draft, lines, allocation and activity record with version checks, backup and readback. Posting remains disabled. No new InvoiceAdd is requested.

**Phase 2 BUILD • First actual linked development invoice verified. The single write approval is consumed.** General posting remains disabled. Earlier entries below describe prior milestones.

## 18 December • Attended submission and reconciliation

The administrator granted attended read/write access only while the selected company is open and confirmed automatic login off. The SDK verified the pinned file, both names, effective write access and personal data exclusion. Fresh customer scope, order and line revisions, availability, pricing, site, unit set, tax, FIFO and schema checks matched the approved request.

LiveInvoice recorded one allocation, draft, job, message ID and exact request before one dispatch through Desktop. A worker lock, one-use request hash check and persisted job identity block replay. The successful direct reply echoed the correct identity but omitted messageSetStatusCode. The original parser held the request for verification. The status check returned zero. LinkedInvoice now accepts this omission only for a matching echoed ID and successful individual response. Recovery used the stored reply with dispatch disabled.

Independent invoice, order and item queries verified the exact approved transaction, source link, non-taxable line, zero tax, total and expected open balance with no discrepancies. Local readback confirmed Verified, Posted and done with the allocation retained. Private operation MVP-First-Invoice-20261218 holds the encrypted backup and evidence. Keep identifiers and financial details outside source control.

All 88,147 unrelated rows matched across dispatch. Separate desktop mock activity occurred before reconciliation. Normal window closure released the worker lock naturally. All 87,088 original company records matched the authenticated backup before finalization. All 88,310 unrelated rows matched across finalization, including checkpoints. No live full sync, retry, void or production access. The SDK session closed and the worker released its lock.

All 78 PHP files and five JavaScript files passed syntax checks. Twelve isolated suites passed, including dispatch, stale data, concurrency, rejection, missing status, lost persistence and recovery without replay. Next test partial fulfillment across multiple lines, FIFO across orders, taxable rounding and restart recovery through the desktop in isolation. Further live writes require new authorization.

## 18 December • First linked invoice preparation

One authorized read-only session verified the pinned company, order and line IDs, revision, exact customer, PO, open status, quantities, pricing, site, tax and active item set. The corrected mapper passed on fresh data. Session closed. No sync or permission changes.

Private operation MVP-2981-20261218-1029 contains the authenticated company backup (87,088 records), source proof, transaction scripts, encrypted proposal and independent verification. Local metadata checks needed an explicit index alias and file-based execution. A strict array comparison rejected reversed customer and reference field order. Rollback was acknowledged and the original baseline verified. Sorted fields matched strictly and XML matched byte for byte using the same message ID.

At 10:41:42 Manila independent readback confirmed one sales_orders.compatible change from 0 to 1, no other field changes and identical FIFO allocation and unsent XML. All 88,148 other rows including migration history matched SHA-256 45dbdfd50403b79e2cc765ee1619e476692be17a5ee2b3a7e3c63d72a065c5aa. The historic publication digest and checkpoints remain intact. No persisted draft, job, invoice or fulfillment change. The non-taxable line and zero order tax support a zero-tax estimate despite the header rate. QuickBooks must confirm the final treatment.

Both unique job indexes and uncertain recovery behavior were checked. Actual dispatch and recovery remain disabled. Fresh source revalidation, durable duplicate and recovery controls, explicit one-invoice approval and administrator-granted attended write access remain mandatory. Never dispatch the archived preview directly.

## 18 December • Single attended recovery and targeted reads

The earlier failed attempt's SDK log recorded 80042585 at 10:11:56 Manila, automatic login denied, followed by connection close. The outer COM exception alone did not identify it. SdkError now recognizes that code and message without exposing raw text. No automatic login or permission change.

On fresh approval the operator confirmed the F2 path, authorized user, closed dialog and no other sync. No MET, Excel or PHP worker was detected. Web Connector was present but idle by operator confirmation. The last logged connection had ended. QuickBooks was responsive, its window enabled without a popup. QuickBooks and the 64-bit PowerShell launcher were non-elevated in Windows session 2. PHP 8.2.35 x64 inherited that context. Verified dedicated 3307 and acquired exclusive worker lock. Same BC06 RP2 client, local mode 1, pinned file, mode 2 and qbXML 13.0. Path, both names and attended read-only checks passed (obeyed true, readOnly true, optional 2, protected data 3). EndSession, CloseConnection and lock release succeeded.

All seven transaction reads matched the requested IDs, cache edit sequences, modification times, customer and PO. Four open orders had 4, 3, 9 and 1 lines. All 17 carried populated OverrideUOMSetRef as the sole blocking feature. Two flagged invoices had five such lines combined. The clear invoice had one line with no trigger. Three distinct item reads covered the four selected order lines, two partially invoiced and two unfulfilled. Each selected line matched the cached item, unit, site, tax code, quantities and rate. All four override IDs equaled their item set IDs. This comparison covers four selected lines, not all 17 or the entire cache.

Records now accepts an SO override only with a single exact item and set ID match, a populated unit and current active master evidence. Cache shares item evidence only within one Sync import. Refresh resolves current item sets for matching orders. No conversion, inferred default, invoice relaxation or waiver for other unsupported features. No item evidence is added to persistent rows. Existing flags remain unchanged. See the [file comparison](BUILD_CONTINUATION_MODIFICATION_LOG.md).

Focused checks passed for matching, missing, duplicate, mismatched, inactive and combined feature cases, isolated cache context, refresh changes, FIFO, schema, recovery, SDK error privacy, syntax and rendering. The new mapper was tested offline after the authorized session closed. It has not yet run against a fresh SDK response. The single-line fourth order was the sole open source in its exact cached scope. An isolated conditional projection of eligibility using that observation passed one-unit FIFO, rate/site/tax and ID checks and local schema validation of the unsent linked request. No persisted flag, draft, authorization, SQL record or accounting transaction changed.

**Next gate.** Obtain one scoped approval for an attended read-only QuickBooks refresh of the candidate's exact customer and local PO scope, referenced masters and a guarded local correction of only that SO's eligibility if all versions, lines, matching unit sets and FIFO inputs still agree. Verify backup, identity, grants and exclusive lock, preserve the original digest and seven checkpoints, record separate before/after proof, and stop on drift. Require a new review before any posting. Live durable dispatch, duplicate and uncertain-outcome recovery, separate administrator write consent and approval of the exact transaction remain prerequisites.

## Earlier offline baseline and first attempt

## Changes and evidence

- Fixed the extra F in the offline worker helper. Linted only, never ran that database-writing helper.
- Records::transaction now returns a fourth result containing counts of the XML elements that block compatibility. No accounting values enter this result. The original three outputs retain their meaning. Added single-ID order and invoice reads with response identity checks. Ordinary UnitOfMeasure passed. OverrideUOMSetRef, bin, percentage, serial and lot each blocked independently. A group plus empty override retained both reasons. No classification relaxation or cache rewrite.
- The [VBA trace](BC07_EXCEL_SALES_ORDER_PROCESSING_ANALYSIS.md) confirms direct Quantity minus Invoiced and linked TxnID/TxnLineID. Kept exact PO, deterministic FIFO and separate rates. All 111 excess pairs also existed in Excel. Preview now distinguishes excess, missing, fulfilled, unsupported, rate problems and open lines. PO search keeps the selected string. Availability is before draft demand and subject to refresh. Excess lines cannot consume sibling supply.
- LinkedInvoice::build rejects inconsistent repeated source capacity, empty revision, negative price and wrong PO. Quantity plus line link passed the local US qbXML 13.0 schema. No custom number or price override. Live price, site, unit, tax, amount and numbering inheritance still require controlled verification.
- 75 PHP files lint clean and five public scripts pass node --check. Isolated safety, states, compare, sync, render, compatibility, refresh, linked and recovery scripts passed, including FIFO and XML dependencies. Cases include split quantities, sites and prices, exact PO and customer, partial, closed, exhausted and excessive lines, shortage, changed quantity/revision/rate/PO/closure, mismatched response, uncertain result and status-only recovery. Synthetic results only. HTML and asset checks do not verify desktop interaction or the new SQL against actual data. No live duplicate or posting verification.

## Operational boundary

User authorized one attended read-only check on the pinned D-drive test company. Verified dedicated 3307 and selected four open flagged orders with positive unit-bearing supply, two flagged invoices and one clear invoice using read-only SQL. All seven exact ID requests passed local schema checks. A busy lock stopped a preflight before COM. A later check found the lock free and no active target jobs.

The single SDK attempt reached Desktop::BeginSession and failed with COM 0x80020009. The outer code does not identify the underlying QuickBooks cause. No ticket, CompanyQuery, transaction or item responses. The constructor attempts cleanup and the worker lock release returned 1. No retry, permission change, synchronization, SQL data writes, service restart or InvoiceAdd. The approval is consumed. All 2,851 order and 23,636 invoice flags remain unresolved. The cache lacks the original trigger nodes.

## Shortest safe continuation

1. BC07. Obtain fresh attended authorization after checking the open company, user, modal dialogs and existing grant. Close the SO-INV worker first. Use SdkError::describe for sanitized inner error capture. Allow one CompanyQuery, the same bounded sample and up to four ItemQuery reads to compare override and item set IDs. Never conclude that a matching set alone proves safe conversion.
2. BC08–10. After source evidence, correct only proven cases and test exact scope, units and linked pricing. If required, separately authorize a transactionally verified refresh for the chosen customer and PO only with backup, identity and grant checks. Preserve history and checkpoints. No clean initializer or blind reclassification.
3. BC11–14. Verify desktop selection and refresh, then complete live durable submission and recovery behind the existing posting hold. Desktop::exchange currently permits reads only. Jobs::enqueue and inspectStored do not support real posting and recovery. Retain exclusive lock, version, persistent message ID and sending state before dispatch. Require status-only resolution of ambiguous outcomes. Review one exact customer, PO, allocation, amounts and schema-valid request before separate attended write permission and single-invoice approval. Independently requery invoice and affected orders, verify links, balances, assigned number and no duplicates.
4. BC15–17. Verify intended ordinary user, backup protection, recovery, package and remaining release gates before deployment. Keep automatic login and protected data off. No TEST or production transition here.

Defer historical invoice remediation beyond relevant links, historical excess analysis, performance work, cleanup and cosmetic changes. No unrelated invoice supplies FIFO quantities. Preserve customer separation and quarantine mismatches affecting selected transactions or recovery.

## Source inventory

Local main 1e7842a722ce0ac99a63b170795073e2b91090bc. Opening code matched the previous audit cutoff. Reviewed affected transport, mapper, cache, draft, allocation, refresh, job and simulation paths. Earlier version uncertainty remains. No commit or staging.

- app/QuickBooks/LinkedInvoice.php
- app/QuickBooks/Records.php
- app/QuickBooks/Xml.php
- app/Services/Drafts.php
- public/assets/js/app.js
- tests/development/offline.php
- tests/integration/compatibility.php
- tests/integration/linked.php
- tests/integration/refresh.php
- tests/unit/fifo.php
- views/invoices/index.php

Updated README, AGENTS, change log, development status and [hash inventory](BUILD_CONTINUATION_MODIFICATION_LOG.md). Outside these edits, the Bootstrap bundle and Bootstrap Table CSS changed during this run. Both opening hashes matched the local index and both current contents match after stripping whitespace. This does not establish runtime equivalence. Left untouched pending review.
