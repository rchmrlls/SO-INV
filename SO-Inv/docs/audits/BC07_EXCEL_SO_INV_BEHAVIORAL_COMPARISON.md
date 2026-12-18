# BC07 • Excel versus SO-INV

## U. Behavior matrix

VBA shorthand S = modQBAllSalesOrders, F = modQBFIFO, D = modInvoiceDropdowns, I = modQBInvoice, W = modQBInvoiceWorkflow, A = modQBAllInvoices. PHP paths are relative to app. Each class occupies the same-named .php file. Q = QuickBooks/, V = Services/, M = Models/. The [inventory](BC07_EXCEL_REFERENCE_REANALYSIS.md) provides exact procedure offsets.

| Process | Excel actual behavior | SO-INV actual behavior | Difference | Impact | Evidence | Recommendation |
|---|---|---|---|---|---|---|
| SDK | Open company, workbook grant | Pinned attended client | Identity checks | Wrong-company defense | S.QB_GetAllSalesOrders / Q Desktop::__construct | Retain separate grant |
| SO query | 100 per page | 200 per page | Limit | Timing only evidenced | S.BuildSOQueryXML / Q Xml::request | Retain |
| Scope | Bulk rebuild | Full, delta and refresh | Filters vary by operation | Freshness | S.QB_GetAllSalesOrders / V Sync::dataset, Refresh::evaluate | Preserve scope refresh |
| Customer | Trim name then unique ListID | Exact ID | Name resolution | Ambiguity and jobs | F.QB_AllocateFIFO / V Drafts::choices, Fifo::calculate | No parent expansion |
| PO | Dropdown and invoice value | Exact string predicate | Missing VBA source check | Cross-PO risk | D.QB_UpdateInvoicePOList, F.QB_AllocateFIFO / V Review::apply, Fifo::calculate | Enforce BR-003 |
| XML | MSXML text or blank | Guarded SimpleXML, null numerics | Defaults | False supply in VBA | S.QB_XMLText / Q Xml::parse, Records::transaction | Preserve unknowns |
| IDs | Carries ID pair | Validates unique line and revision | Stronger control | Prevent stale links | S.ProcessSalesOrder / Q Records::transaction | Keep |
| Header | Display and two flags | Combined closed, UTC and revision | Loses flag distinction | Harder investigation | S.ProcessSalesOrder / Q Records::transaction | Retain reasons when approved |
| Lines | Direct rows | Direct rows with group block | No implicit flattening | Parent can block | S.ProcessSalesOrder / Q Records::transaction | Classify explicitly |
| Quantity | Val, Double | Checked decimals | Null and precision | Unknown demand | S.ProcessSalesOrder / Q Records::decimal | Keep decimal checks |
| Remaining | G minus H | qty minus invoiced | Same inputs | No historical double count | S.ProcessSalesOrder / M Register::details, V Fifo::calculate | Report excess |
| Closure | Manual header only | Full, manual and line | Stricter | Prevent closed supply | F.IsQBTrue / Q Records::flag, V Fifo::calculate | Keep |
| Compatibility | No parent flag | One parent bit | No retained trigger | 26,487 flagged | S.ProcessSalesOrder, A.ProcessIncrementalInvoice / Q Records::transaction | Capture reasons |
| Product | Code to unique ID | Active choices, exact ID/unit | Unit partition | Prevent mixed units | F.FindItemListID / V Drafts::choices, Fifo::calculate | Keep |
| FIFO | Date and reference | Date, instant, ID, position | Ties | Different source selection | F.CompareSOHeader / V Fifo::calculate | BR-004 |
| Rate | Manual or first price | Per source | Price reuse prohibited | Split amounts | F.QB_AllocateFIFO / V Fifo::calculate | BR-005 |
| Site | Display name | Nullable ID | Bin distinct | Missing-site uncertainty | S.ProcessSalesOrder / Q Records::transaction, V Reconcile::compare | No substitution |
| Unit | Ignored | Text plus override guard | Override context lost | Unit correlation | F.QB_AllocateFIFO / Q Records::transaction | Investigate |
| Tax | No SO tax gate | Header tax total, line code | Partial context | Cannot infer full treatment | S.ProcessSalesOrder / Q Records::transaction, V Refresh::evaluate | Verify before posting |
| Existing invoices | Time window and deletion sweep | Independent full/delta and tombstones | Historical coverage | Registers only for this calculation | A.QB_GetAllInvoices / V Sync::dataset, M Cache::save | Keep separate |
| Relationships | SO untyped, invoice typed | Typed invoice header pairs | Direction and keys | No line attribution | S.ProcessSalesOrder, A.ProcessIncrementalInvoice / Q Records::transaction | Preserve IDs |
| InvoiceAdd | Quantity, Rate and link | Quantity and link, disabled | No rate override | Inheritance unproved | I.QB_BuildInvoiceXML / Q LinkedInvoice::build | Keep disabled |
| Shortage | Epsilon | Any positive residual | Precision | Underfill | F.QB_AllocateFIFO / V Fifo::calculate, Review::apply | BR-006 |
| Errors | Sheet flags and alerts | Persistent job, diagnostic and proof | Durable boundaries | Uncertain outcomes | W.QB_CreateInvoiceWorkflow / V Jobs::readNext, SyncProof::verify | No replay |
| Cleanup | Best-effort session close | Explicit close and worker release | Failure evidence | Recovery | modQBRequest.QB_SendRequest / Q Desktop::close, V Sync::run | Preserve evidence |

## V–W. Reason distribution and limitations

| Committed population | Headers | Lines | Headers with any unit | Any missing rate | Any missing site | Conclusion |
|---|---:|---:|---:|---:|---:|---|
| SO flagged | 2,851 | 7,067 | 2,851 | 90 | 1,305 | Specific trigger unknown for all |
| Invoice flagged | 23,636 | 46,338 | 23,636 | 77 | 55 | Specific trigger unknown for all |
| Invoice clear | 24 | 24 | 0 | 0 | 23 | No guard fired under current logic |

No SO was clear. Fifteen clear invoices even lack a quantity. Missing site or quantity does not imply incompatibility. The [recorded counters](BC07_ACTUAL_SOURCE_CACHE_RECONCILIATION.md) show no special/group line exclusions and no missing entire detail sets. Under the reviewed mapper and Sync::record counters, this leaves the union of SerialNumber, LotNumber, InventorySiteLocationRef, OverrideUOMSetRef and RatePercent as the explanation for 26,487 parent flags. The XPath tests node existence, including empty children. The parent bit cannot distinguish nodes, combinations or triggering lines. For each of the five **individual counts are unknown**. They must not be assigned zero or divided proportionally. Current evidence supports zero attributed solely to missing fields, excess quantity, closure, query projection or link mismatch. The 111 and one pair overlap other populations.

OverrideUOMSetRef is a priority hypothesis because of the unit split. UnitOfMeasure alone was negative as a trigger in both branch tests. Under the schema RatePercent excludes Rate on that line, so at most 90 SOs and 77 flagged invoices with missing rates could have that explanation on ordinary conforming lines. Bin, serial and lot counts cannot be derived from site IDs. Neither structural support nor accounting eligibility of the 24 is certified. [Processing](BC07_EXCEL_SALES_ORDER_PROCESSING_ANALYSIS.md) covers X and Y.

## Z. Integrity of the 35 files

The [opening and closing hash pairs](BUILD_CONTINUATION_MODIFICATION_LOG.md) are authoritative for this comparison. All 35 match the recorded closing hashes. Local main 1e7842a722ce0ac99a63b170795073e2b91090bc, 191 opening files outside Git, 50 modified indexed paths, 39 outside the index including ignored material. No staged blob differences in direct object/index review. No attribution, reset or staging.

T means HEAD blob matches the import opening SHA-256 and PHP tokens still match after dropping T_WHITESPACE, including literal contents in the comparison. H means opening matches HEAD and whitespace-stripped text matches but inline HTML tokens differ. P means the opening bytes already differed from HEAD. U means absent from HEAD. P and U cannot be reconstructed from that commit. F is a confirmed syntax regression against opening.

| File | Relevance | Result |
|---|---|---|
| app/Config/Database.php | DB identity, grants and transaction boundary | P |
| app/Config/Integration.php | Mode and company scope | P |
| app/Controllers/Api.php | HTTP entry only | P |
| app/Models/Cache.php | Mapper invocation and child publication | P |
| app/Models/MockLedger.php | Mock only | T |
| app/QuickBooks/Desktop.php | COM identity and exchange | P |
| app/QuickBooks/MockCompany.php | Mock only | T |
| app/QuickBooks/Records.php | XML mapping, flags, quantities and links | T |
| app/QuickBooks/SdkError.php | COM error handling | U |
| app/Services/Backup.php | Backup support | T |
| app/Services/Drafts.php | Draft scope | T |
| app/Services/Fifo.php | FIFO, outside import | T |
| app/Services/Jobs.php | Worker orchestration | P |
| app/Services/Reconcile.php | Reconciliation, outside initial mapping | T |
| app/Services/Refresh.php | Refresh, outside full import | T |
| app/Services/Simulation.php | Simulation only | T |
| app/Services/Sync.php | Pages, counters and publication | P |
| app/Services/SyncProof.php | Publication digest | U |
| app/Services/SyncRun.php | Run evidence and diagnostics | U |
| public/api/health.php | HTTP health only | T |
| tests/development/backup.php | Development helper | T |
| tests/development/connection.php | Development helper | P |
| tests/development/drafts.php | Development helper | T |
| tests/development/duplicates.php | Development helper | T |
| tests/development/fixture.php | Development helper | T |
| tests/development/offline.php | Development helper | F |
| tests/development/reconcile.php | Development helper | T |
| tests/development/recovery.php | Development helper | T |
| tests/development/refresh.php | Development helper | T |
| tests/development/startup.php | Development helper | T |
| tests/development/sync.php | Development helper | P |
| views/dashboard/index.php | View markup | H |
| views/invoices/index.php | View markup | H |
| views/settings/index.php | View markup | H |
| views/synchronization/index.php | View markup | P |

The extra F after `$jobs->recover();` in tests/development/offline.php worker line 21 makes return on line 22 fail PHP lint. The archived opening matched HEAD. The [executed CLI flow](BC07_SYNCHRONIZATION_EXECUTION_PLAN.md) uses app/bootstrap.php, Desktop, Database and Jobs, with no dependency on this helper. Neither attribution nor a failure of the real import follows.

Xml.php was outside the 35. Records.php and Fifo.php have strong opening/current token continuity. Cache.php, Desktop.php, Jobs.php, Sync.php, SyncRun.php and SyncProof.php remain material uncertainties for transport, counters and publication. The command passed source pins before invocation at 15:40:57 Manila on 17 December. File times fall at 15:48:27–15:52:22 before the 16:04:28 finish. Lazy autoloading and no per-load byte ledger prevent certifying an exact running tree. The verified digest establishes published rows only. No automatic rerun.

Read-only checks found 73 of 74 PHP files under app, tests, workers, views, public and database lint clean. All five public JavaScript files passed node --check. Isolated tests/unit/fifo.php passed eligibility, ordering, shared capacity, decimals, duplicates and timestamp cases. The [schema and mapper checks](BC07_EXCEL_QBXML_FIELD_MAPPING_COMPARISON.md) used synthetic inputs only. No desktop, mutable smoke, posting, acceptance or recovery tests. Section 33 remains blocked.

[Report](BC07_EXCEL_REFERENCE_REANALYSIS.md) · [Retrieval](BC07_EXCEL_SALES_ORDER_RETRIEVAL_ANALYSIS.md) · [Processing](BC07_EXCEL_SALES_ORDER_PROCESSING_ANALYSIS.md) · [Field map](BC07_EXCEL_QBXML_FIELD_MAPPING_COMPARISON.md) · [Proposal](BC07_EXCEL_BASED_REMEDIATION_PROPOSAL.md)
