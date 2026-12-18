# BC07 • Excel reference reanalysis

18 December 2026, Manila • Phase 2 BUILD • Read-only investigation. BC07 remains open.

## A. Decision

Keep the committed import and the posting hold. All 111 negative balances already appear on matching order and line keys in the older workbook. Both implementations subtract QuickBooks Invoiced directly. Neither reconstructs fulfillment from invoice history. The most important difference for actual allocation is that VBA can cross POs and reuse one price. BR-003 and BR-005 forbid both.

The compatibility gate is separate. A populated unit correlates perfectly with the flag at document level. A plain unit passed isolated mapping. Five different XML children each independently produced the same flag and the import retained none of those children. Individual causes remain unresolved. Do not turn the correlation into a migration rule.

## B. Provenance

- Original `D:\Desktop\Automation\S.O. Invoicing\MET_QuickBooks_Invoice_AddOn.xlsm` and inspected project copy `C:\xampp\htdocs\SO-Inv\MET_QuickBooks_Invoice_AddOn.xlsm`. Both 5,739,297 bytes, modified 2 December 2026 17:31:05 local. Original fractional time 17:31:05.2914489 +08:00.
- Opening and closing SHA-256 `52C69D5873BCDE71949EC70E13011FFCC354B5CC24E9F0723DC15B0A531F9125` on both. This matches the [approved reference inventory](EXCEL_REFERENCE_AUDIT.md), its sheet layout, VML buttons and VBA paths. No separate exported BAS, CLS, FRM or FRX in the project inventory. Earlier analysis survives in that inventory, [authorization review](EXISTING_QB_AUTHORIZATION_ANALYSIS.md) and [link investigation](LINK_TO_TXN_ERROR_ANALYSIS.md).
- Macro-enabled OOXML ZIP. Read visible project metadata and module streams in xl/vbaProject.bin in memory via Node, with a second PHP ZIP read for comparison. No project unlock, Office automation, procedure calls, workbook save or source export. No VBA runtime or compiled-code equivalence claim.

## C. Inventory

36 VBA components, 65 procedure declarations. Numbers below count source lines including attributes. 18 standard modules, 17 document modules, one UserForm and no separate class module. The only worksheet handler is Sheet7. The form stream contains lblStatus. UpdateStatus sets its caption, repaints and yields via DoEvents. No separate control handler found.

| Component | Procedures and starting lines |
|---|---|
| ThisWorkbook | Workbook_Open 12, Workbook_BeforeClose 27 |
| Sheet7 | Worksheet_Change 10 |
| Sheet1–6, Sheet8–16 | Attributes only |
| frmSyncLoading | UpdateStatus 11 |
| modQBConnection | QB_TestConnection 20 |
| modQBRequest | QB_SendRequest 16, QB_TestRequest 99 |
| modQBRetrieve | QB_GetSalesOrder2025 9, QB_NodeText 288 |
| modQBAllSalesOrders | QB_GetAllSalesOrders 18, BuildSOQueryXML 284, ProcessSalesOrder 327, QB_XMLText 472 |
| modQBFIFO | QB_AllocateFIFO 6, FindItemListID 427, SortSOHeaders 470, CompareSOHeader 514, IsQBTrue 565, CountRequestedProducts 580 |
| modQBInvoice | QB_BuildInvoiceXML 9, QB_XmlEscape 226, QB_XmlNumber 239, QB_ValidateInvoiceXML 250, QB_SubmitInvoice 319, QB_InvoiceXMLText 435, QB_ValidateInvoiceReady 452, QB_SaveCreatedInvoice 538, QB_SaveNodeText 711, QB_SaveXMLText 727, QB_CreateInvoiceOneClick 742 |
| modQBAllInvoices | QB_GetAllInvoices 20, BuildInvoiceQueryXML 438, ProcessIncrementalInvoice 495, LoadInvoiceIndexes 740, GetLatestInvoiceModifiedDate 840, ParseQBDateTime 879, FormatQBDateTime 923, MakeInvoiceRow 937, LastDataRow 958, InvoiceXMLText 972 |
| modQBDeletedInvoiceTest | QB_TestDeletedInvoices 5 |
| modQBDeletedInvoices | QB_ProcessDeletedInvoices 5, RemoveDeletedInvoiceRows 136, RemoveDeletedInvoiceKeys 161, DeletedXMLText 190 |
| modQBInvoiceAudit | QB_AuditInvoiceDuplicates 5, AuditInvoiceSheet 54, GetAuditReportSheet 156, QB_AuditInvoiceSOLinks 179, QB_AuditInvoiceDetails 321, QB_AuditInvoiceAmounts 458 |
| modQBInvoiceWorkflow | QB_CreateInvoiceWorkflow 5, QB_SaveNodeText 414 |
| modInvoiceDropdowns | QB_SetupInvoiceFormDropdowns 5, QB_UpdateInvoicePOList 117, QB_SetupInvoiceItemDropdowns 214, QB_UpdateInvoiceItemList 224, QB_FillInvoiceItemDescription 370 |
| modInvoiceFormActions | QB_ClearInvoiceForm 5 |
| modQBSyncWorkflow | QB_SyncAllData 5 |
| modWorkbookLock | QB_AcquireWorkbookLock 8, QB_ReleaseWorkbookLock 47 |
| modWorkbookProtection | QB_ApplyWorkbookProtection 5 |
| QB_RestoreWorkbookWorkingState | QB_RestoreWorkbookWorkingState 4 |
| testQB | TEST_SO_2590_DIRECT_QB 3 |

Excel/VBA host, OLE Automation, Office 16, MSXML 6 and Forms 2 references, late-bound Scripting.Dictionary and QBXMLRP2.RequestProcessor. No Excel table, external link or connection parts, worksheet cell formulas or very hidden sheets found. Data validation uses three names on hidden Dropdown_Lists A1:C528. InvoiceCustomerList A2:A88 feeds B2, InvoicePOList B2:B528 feeds B4, InvoiceItemCodeList C2:C23 feeds A8:A27. These ranges describe the saved state.

| Visibility | Sheets and used dimensions |
|---|---|
| Visible | Invoice_Form A2:E23, Invoice_Details A1:M195, SO_Header A1:I2851, SO_Details A1:L7053 |
| Visible | Invoice_Header A1:K23657, QB_Invoice_Details A1:K45638, Invoice_SO_Links A1:F6095 |
| Visible | Settings A20:A24 holds test output, request, reply and state. QB_Sync_State A1:F3 holds LastInvoiceSync B2, SyncStatus B3 and exchange cells E2:F2 |
| Hidden | Dashboard and Logs A1, Dropdown_Lists, Invoice_Duplicate_Audit A1:D1, Invoice_Link_Audit A1:E1, Invoice_Detail_Audit A1:D1, Invoice_Amount_Audit A1:F279 |

## D–T. Execution path

The four VML buttons bind Sync, Allocate, Create and Clear below. The workbook can operate on old sheets after declining synchronization. QB_CreateInvoiceOneClick and the diagnostic queries are separate callable paths.

```mermaid
flowchart TD
 O[Workbook_Open acquires lock] --> Q{Sync now?}
 Q -->|yes or Sync button| S[QB_SyncAllData shows frmSyncLoading]
 S --> A[QB_GetAllSalesOrders clears three sheets and pages orders]
 A -->|success| I[QB_GetAllInvoices processes deletes and modified invoices]
 A -->|failure| X[Report failure and restore UI]
 I --> X
 X --> F[Invoice_Form customer date PO products quantities]
 Q -->|no| F
 F -->|Clear| C[QB_ClearInvoiceForm resets inputs and choices]
 F -->|Allocate| L[QB_AllocateFIFO]
 F -->|Create| G[QB_CreateInvoiceWorkflow checks A24 and B2 to B4]
 G --> L
 L -->|shortage or ambiguity| B[Stop with no successful allocation]
 L -->|success| D[Invoice_Details rows A to M]
 D -->|Create path| V[ValidateReady then BuildInvoiceXML A22 and ValidateInvoiceXML]
 V --> T{Confirm submission?}
 T -->|no| B
 T -->|yes| P[QB_SubmitInvoice writes pending then QB_SendRequest]
 P --> R[Store A23 and parse InvoiceAddRs]
 R -->|error or uncertain| U[Stop and inspect before any further action]
 R -->|success with both IDs| H[Mark submitted and QB_SaveCreatedInvoice]
 H --> K{Header and expected SO pairs found?}
 K -->|no| U
 K -->|yes| J[QB_GetAllInvoices]
 J -->|success| Z[Mark completed]
 J -->|failure| U
```

The companion reports below give D–G transport and retrieval, H–T processing and field sources, U–Z comparison and integrity, AA–AF and AH remediation. Evidence priority is VBA, workbook state, approved plan and rules, Intuit definitions, cache, recorded diagnostics, isolated reproductions and finally hypotheses. Approved rules govern decisions even where legacy behavior differs.

## AG. Preservation

Two initial consistent snapshots and a later read-only check matched across all 21 tables on independently pinned loopback MySQL Community 8.4.13, port 3307, met_so_invoice_dev. Verified installation, runtime identity, schema 001, grants, data directory and free worker lock. Each table used sorted SHA-256 of serialized associative rows, retaining duplicates, followed by hashing the ordered table digests. 88,123 rows including migration history, 87,069 cache rows in the imported scope. Combined fingerprint `e17e52501381dc3fb5918ade1cc69cd33a57e2d93946ccc31c5c749c5d75999c`. This covers flags, quantities, relationships, jobs, publication evidence, checkpoints, drafts, recovery and older scopes. It differs in scope from the [publication digest](BC07_ACTUAL_INITIAL_SYNCHRONIZATION_REPORT.md).

The listener was absent after a session interruption. Its cause is unknown. With fresh user permission only the pinned instance was started and left available. The parent process differed from the listening child. PID file and listener binary matched. An earlier shell quoting error prevented a comparison from starting. The completed PHP ZIP comparison below supersedes it.

Matching SHA-256 sets before and after, ordered by path, with no restore, decryption of accounting exchanges or cleanup:

| Evidence | Files | Combined digest |
|---|---:|---|
| Backup inventory | 40 | 5F6387316E7CE48F6DDC4458AA07C3E8FD1BA7263B9B2BC3EB84F405B491355B |
| Full operation folder | 2 | 4BA3CA9ADEF141AF277B4B458F603614F16D44ACC869F51CABB611810C9C4A97 |
| Validation artifacts | 24 | 10AFCA31451A6A6A8807706E5F1ECEC260D818DE7B8DBE67A42812445A3D036F |
| Disposable validation InnoDB table files | 21 | FA127078331901C4CB8030AE18A91E7515D6FA3DA71D0A3053645956F114E40F |

The last comparison covers physical files across the interruption. It does not independently verify logical rows or grants in that schema. No disposable login, SDK call, Excel execution, SQL data write, code change, sync or posting. The [modification log](BUILD_CONTINUATION_MODIFICATION_LOG.md) records documentation changes.

[Retrieval](BC07_EXCEL_SALES_ORDER_RETRIEVAL_ANALYSIS.md) · [Processing](BC07_EXCEL_SALES_ORDER_PROCESSING_ANALYSIS.md) · [Field map](BC07_EXCEL_QBXML_FIELD_MAPPING_COMPARISON.md) · [Comparison](BC07_EXCEL_SO_INV_BEHAVIORAL_COMPARISON.md) · [Proposal](BC07_EXCEL_BASED_REMEDIATION_PROPOSAL.md)
