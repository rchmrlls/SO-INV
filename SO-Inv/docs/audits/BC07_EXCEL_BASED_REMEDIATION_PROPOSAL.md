# BC07 • Remediation proposal and next authorization

18 December 2026 • Recommendations only. The clean initializer is consumed. Retain the verified publication and all historical evidence. No code, schema, permissions, flags, quantities or relationships were changed.

## AA. Confirmed defects and evidence gaps

1. A stray character breaks the offline test worker. This is the only demonstrated parser failure in the reviewed PHP tree.
2. Records::transaction discards the precise compatibility reason and scope. Sync::record counts unsupported headers but cannot distinguish unit context from bin, percentage or tracking requirements. This is an investigation and traceability gap. There is no evidence to conclude that all flags are false positives.
3. The cache collapses the two SO closure flags. Optional missing closure is rejected during mapping. That fail-closed behavior is stricter than Excel and the schema. No such exception was established in the import. Treat unknown status separately if a later business decision permits retaining it.
4. The review path and refresh check compatibility at different breadths. Pickers can show products on unusable orders. No evidence shows a posted wrong allocation. Unspecified site, tax and unit inheritance, document validity and line eligibility remain separate questions.

## AB. Legacy limitations to exclude

Keep exact customer and string PO, deterministic FIFO, source rate per split, site and unit identity, tax controls, nonzero shortage blocking, durable uncertainty handling and automatic scope refresh. Do not reproduce the empty file selection, pre-query sheet clears, optional-number coercion, name-only UI grouping, manual-only closure check, untyped SO links, omitted groups, editable or repeated price, epsilon underfill, stale SO data after Create or mutable worksheet submission marker. [Historical link error evidence](LINK_TO_TXN_ERROR_ANALYSIS.md) supports caution and cannot isolate a cause.

## AC and AE. Priorities and changes

Each row names the legacy comparator and current implementation. PHP paths start at app unless prefixed tests. Counts measure exposure, never predicted correction volume.

| ID and priority | Source and present behavior | Proposed change and reason | Data and compatibility impact | Required validation |
|---|---|---|---|---|
| R1 P0 | No Excel equivalent. tests/development/offline.php worker 21 contains an extra F. The [integrity review](BC07_EXCEL_SO_INV_BEHAVIORAL_COMPARISON.md) covers 35 files | Separately remove only that character after confirming ownership. Recover approved opening versions if available. Compare diffs for P/U files and pin reviewed runtime sources before future work. Section 33 | One broken test helper, no DB or flag change | PHP lint, reviewed isolated FIFO/XML cases, compare runtime dependencies. No execution of the mutable helper under audit authority |
| R2 P0 | modQBAllSalesOrders.ProcessSalesOrder and modQBAllInvoices.ProcessIncrementalInvoice ignore special nodes. QuickBooks/Records.php transaction and Services/Sync.php record collapse them | Add a pure reason classifier and aggregate reporting in a separate approved build. Distinguish presence, blank, supported context, unsupported semantics, affected line and whole-order risk. Keep existing blocking behavior until proven. BR-002, 005, 008, 012 | 2,851 SOs, 23,636 flagged and 24 control invoices. First use ephemeral counters only. No current reclassification | Synthetic one-feature, empty, multiple, nested group, unit-only and missing-field cases. Confirm counters match unique headers and reason intersections |
| R3 P1 | modQBFIFO.QB_AllocateFIFO skips nonpositive values. Models/Register.php list/details and Services/Fifo.php calculate lack a distinct excess reason | Show separate excess, missing, fulfilled and closed states before eligibility. Never coerce null or net excess against siblings. Preserve review hold where units or fulfillment are uncertain. BR-004, 006 | 111 excess on 65 orders, 19 unknown, 3,494 equal. Derived read-only display can use existing columns. No stored quantity or flag edit | Exact decimals, zero orders, fractions, nulls, mixed sibling and multiple request rows. Reconcile against matching source revisions |
| R4 P1 | modQBAllSalesOrders.ProcessSalesOrder records both header flags. QuickBooks/Records.php transaction merges them and requires line closure | Preserve separate header reasons in future evidence. If unknown status must be cached, add explicit unknown state and prevent eligibility. BR-002, 012 | 1,380 closed headers, historical reason split unknowable from bit. No missing closure failure proven. Durable change would need a new migration | Test each independent flag, absent and malformed states, contradictions and closed line under open parent |
| R5 P1 | modInvoiceDropdowns.QB_UpdateInvoiceItemList totals by customer and item. Services/Drafts.php choices, Services/Review.php apply, Services/Refresh.php evaluate and Services/Fifo.php calculate differ in when they check unsupported orders | Explain blocked choices consistently. Define one reviewed eligibility decision with item, exact PO, unit and closure reasons. Do not skip an earlier unknown source and allocate a later one. BR-003–006, 008, 012 | 1,471 open flagged headers and 3,443 positive lines. No count of attempted drafts available. No schema change needed for basic warning | Branch tests with unrelated unsupported products, same PO siblings, two customers, zeros/spaces, multiple units, stale revisions, mixed prices and sites |
| R6 P1 | modQBAllInvoices.ProcessIncrementalInvoice and QuickBooks/Records.php transaction retain header links. Models/Cache.php save replaces invoice pairs | Add a scoped endpoint discrepancy report. Compare customer IDs and verified hierarchy separately. Preserve the original pair and prohibit cross-ID supply. BR-003 and plan section 22 | One differing pair among 6,095. Read-only join sufficient for detection. No relationship edit | Exact ID, job/parent, renamed customer, missing endpoint, duplicate and same-PO different-customer controls |
| R7 P2 | modQBInvoice.QB_BuildInvoiceXML emits Rate. QuickBooks/LinkedInvoice.php build omits it and Services/Reconcile.php compare checks resulting lines | Keep disabled. Verify representation and future reconciliation separately before any change. No manual pricing or assumed site/tax defaults. BR-005, 007, 008, 012 | 224 multi-PO groups and 51 multi-rate groups are exposures. 2,935 SO lines lack site and 372 lack rate. Zero live posting attempts in this investigation | Synthetic split, field order, unit override, discounts, tax rounding, missing site and uncertain response cases. Any posting verification needs separate authority |

## AD and AF. Evidence and synchronization strategy

| ID | Can existing data suffice? | Fresh QuickBooks requirement | Synchronization decision |
|---|---|---|---|
| R1 | Source review only | None | None |
| R2 | No, flag is lossy | Targeted read first, wider read only to establish population counts | No sync for diagnosis. Future selective refresh if supported and approved. Complete re-read only for full coverage where historical XML is unavailable |
| R3 | Yes for reporting, no for accounting explanation | Targeted SO quantities, revision, unit and closure | No correction or repeat justified |
| R4 | No for original flag split | Only if exact reasons required | Future selected refresh or all affected headers if backfill explicitly required |
| R5 | Yes for basic consistency and tests | Need R2 evidence before relaxing any block | None for warnings |
| R6 | Yes for mismatch detection | Read both transactions and corresponding customers | No sync to diagnose |
| R7 | Yes for static guard tests | Read-only samples cannot prove resulting posting behavior | No repeat or submission authorized |

A follow-up read must compare company, TxnID, EditSequence, modification time and line IDs with the imported version. Mark changed or unavailable records separately. A present-day response cannot prove an earlier revision. Capture reason combinations, blank versus absent values and line versus header counts. Never include raw payloads, identifiers, personal data or tracking values in project reports. Do not treat a sample as a population distribution.

Preserve the existing atomic writer, digest protocol and seven checkpoints. A durable reason model would require separately reviewed versioned migration, installation DDL, backup and verification coverage, runtime checks and reconciliation changes. Keep migration 001 immutable. A delta based only on modification time will miss unchanged historical documents. No SQL backfill, reset, clean initialization, automatic retry or unrestricted full repeat is justified now.

## AH. Exact recommended authorization

First authorize **BC07 offline source verification and diagnostic preparation only**. Review the unresolved concurrent edits, correct the single test-helper typo, implement and test an isolated read-only reason counter with synthetic XML and no application data changes. No SDK session, SQL writes, new database, synchronization, posting or BC08.

After reviewing that implementation, separately authorize one attended, pinned, read-only session on the same approved development company, with current user confirmation, permissions, runtime, path and identity checks. Limit requests to CompanyQuery, SalesOrderQuery for the 65 exception orders and a small comparison set of open and closed orders, InvoiceQuery for flagged examples and the 24 controls, both mismatch endpoints and CustomerQuery for the two relevant customer IDs. Count optional node presence and combinations, units and overrides, closure, quantities, rate form, tracking and site context. Check relationship direction and hierarchy without inferring line matches. Stop after aggregate results and cleanup. No posting, retry, mutation or repeat sync.

Only after review decide whether broader read-only enumeration is needed. Register verification, ordinary-user verification, repeat synchronization and BC07 acceptance remain separate gates.

[Report](BC07_EXCEL_REFERENCE_REANALYSIS.md) · [Retrieval](BC07_EXCEL_SALES_ORDER_RETRIEVAL_ANALYSIS.md) · [Processing](BC07_EXCEL_SALES_ORDER_PROCESSING_ANALYSIS.md) · [Field map](BC07_EXCEL_QBXML_FIELD_MAPPING_COMPARISON.md) · [Comparison](BC07_EXCEL_SO_INV_BEHAVIORAL_COMPARISON.md)
