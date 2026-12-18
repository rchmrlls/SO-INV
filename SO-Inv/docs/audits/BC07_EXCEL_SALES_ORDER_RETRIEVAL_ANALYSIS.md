# BC07 • Sales Order retrieval

## D. Connection and boundaries

ThisWorkbook.Workbook_Open calls modWorkbookLock.QB_AcquireWorkbookLock and offers modQBSyncWorkflow.QB_SyncAllData False. Manual sync uses the same routine with confirmation. It resets success flags, shows frmSyncLoading modelessly, sets status and screen state, calls modQBAllSalesOrders.QB_GetAllSalesOrders and only on success calls modQBAllInvoices.QB_GetAllInvoices. Lines 79–96 unload the form and restore UI state on exit. Workbook_BeforeClose handles save, cancel and lock release.

In modQBAllSalesOrders lines 6–11 and 89–127, modQBAllInvoices lines 195–245 and modQBRequest.QB_SendRequest lines 28–86 the main path uses the following calls, with VBA continuations joined.

```vb
Set qbRP = CreateObject("QBXMLRP2.RequestProcessor")
qbRP.OpenConnection2 "", QB_APP_NAME, QB_CONNECTION_LOCAL
qbTicket = qbRP.BeginSession("", QB_FILE_OPEN_DONT_CARE)
responseXML = qbRP.ProcessRequest(qbTicket, requestXML)
```

The connection constants mean MET QuickBooks Invoice Add-on, local 1 and mode 2. The processor interface is RP2. The installed COM binary version at historical execution is unknown. Empty filename relies on the open company. There is no independent file/name check, role verification or read-only request here. The shared sender accepts a request string, checks nonempty input, stores the error for rethrow and tries EndSession then CloseConnection using success flags. The bulk readers own separate sessions. No DoRequests path in these procedures. modQBConnection.QB_TestConnection and modQBRequest.QB_TestRequest are distinct diagnostics.

PHP app/QuickBooks/Desktop.php approvedPath, __construct, exchange and close use the separate MET SO-INVOICE Development identity, UTF-8 COM, explicit pinned path with mode 2, returned path, versions, Authorization::verify and CompanyQuery name checks. Only an allowed read passes exchange. No Excel permission or test identity transfers. Historical permission evidence is in [BC06](BC06_REPLACEMENT_COMPANY_VERIFICATION.md).

## E–F. Complete SalesOrderQueryRq inventory

All three use XML 1.0, qbXML 13.0 and a single QBXMLMsgsRq with stopOnError. These templates preserve element order. Braces represent variable or withheld values.

```xml
<?xml version="1.0"?>
<?qbxml version="13.0"?>
<QBXML><QBXMLMsgsRq onError="stopOnError">
<SalesOrderQueryRq requestID="1" iterator="Start"><MaxReturned>100</MaxReturned><IncludeLineItems>true</IncludeLineItems><IncludeLinkedTxns>true</IncludeLinkedTxns></SalesOrderQueryRq>
</QBXMLMsgsRq></QBXML>
```

The following are alternative bodies, each sent alone.

```xml
<SalesOrderQueryRq requestID="1" iterator="Continue" iteratorID="{returned ID}"><MaxReturned>100</MaxReturned><IncludeLineItems>true</IncludeLineItems><IncludeLinkedTxns>true</IncludeLinkedTxns></SalesOrderQueryRq>
<SalesOrderQueryRq requestID="1"><RefNumber>2025</RefNumber><IncludeLineItems>true</IncludeLineItems><IncludeLinkedTxns>true</IncludeLinkedTxns></SalesOrderQueryRq>
<SalesOrderQueryRq requestID="1"><TxnID>{private constant}</TxnID><IncludeLineItems>true</IncludeLineItems></SalesOrderQueryRq>
```

1. modQBAllSalesOrders.QB_GetAllSalesOrders 53–127 passes Start, empty ID and 100, then Continue with returned ID to BuildSOQueryXML 284–317. It requests the full accessible population including closed, fully and partly fulfilled orders. No customer ID/name, reference, PO, TxnID, transaction or modified date, status or IncludeRetElement restriction. No second targeted lookup during allocation, validation or Create. No proof that every accessible order was in a particular saved snapshot.
2. modQBRetrieve.QB_GetSalesOrder2025 40–58 sends the literal reference through QB_SendRequest. This is a reference number, not a year filter. It parses SalesOrderRet, clears both SO sheets and writes A:H and A:L with QB_NodeText. It omits the required downstream customer ID column I and does not populate the link sheet. Running it would invalidate the bulk cache.
3. testQB.TEST_SO_2590_DIRECT_QB 10–35 uses the distinct historical C3 Diagnostic identity, local mode, empty filename, hardcoded transaction ID, no link request and no iterator. The name alone does not establish which reference was returned. Neither diagnostic supplies the normal workflow.

PHP app/QuickBooks/Xml.php envelope/request 33–71 uses the same wrapper, requestID and include switches with MaxReturned 200. app/Services/Sync.php dataset 138–150 passes no lower bound for full, otherwise the prior checkpoint less 300 seconds UTC. Only initial requests carry filters. app/Services/Refresh.php evaluate uses the customer EntityFilter/ListID on the initial order query then exact customer and PO comparison locally. No ordinary full query difference explains the blanket flags.

## G. Parser and failure trace

- VBA clears SO_Header, SO_Details and Invoice_SO_Links **before** opening COM. It writes headings and starts counters at row 2. A later failure can leave empty or partial sheets. MSXML2.DOMDocument.6.0 runs synchronous LoadXML with validateOnParse false. Lines 133–176 require //SalesOrderQueryRs and statusCode 0, read iteratorID and convert iteratorRemainingCount via CLng(Val(...)).
- Lines 183–213 pass each direct SalesOrderRet, worksheets and advancing row counters to ProcessSalesOrder. Missing continuation ID with positive remaining raises an error. No explicit monotonic or page cardinality check. The loop ends at nonpositive remaining. Success and failure set QB_SalesOrderSyncSuccessful. Lines 238–250 attempt session and connection cleanup with suppressed cleanup errors.
- QB_XMLText 472–485 uses SelectSingleNode relative to the parent. It returns node.Text or an empty string. The [field map](BC07_EXCEL_QBXML_FIELD_MAPPING_COMPARISON.md) gives every write. No namespace translation, line validation or deduplication in this path.
- PHP Xml::parse/query 74 onward rejects DTD/entity declarations and NUL, uses LIBXML_NONET, requires one matching response with requestID 1 and accepts success or empty status 1 outside Company. Sync::pages 103–136 checks integer counts for successful iterated queries, strict decrease, continuation arithmetic, nonempty progress and ID. Sync::record, Models/Cache.php save and Records::transaction validate and publish within the transaction. Sync::run and SyncProof preserve run evidence. Failures do not authorize replay.

## Historical invoice dependency

modQBAllInvoices.QB_GetAllInvoices 106–245 uses QB_Sync_State B2 minus two minutes through Now. On missing B2 it uses the latest Invoice_Header J minus one day and raises if unavailable. It sets B3 RUNNING, indexes existing rows, and calls modQBDeletedInvoices.QB_ProcessDeletedInvoices with the same processor and ticket. That procedure requests Invoice deletions by date and clears matching headers, details, links and index keys.

BuildInvoiceQueryXML 438–483 includes ModifiedDateRangeFilter and both include flags on Start. Continue empties filterXML, also dropping the flags, while retaining batch size 100. Whether that affected any historical response is unverified. Status 1 has a separate no-data branch. ProcessIncrementalInvoice 495–738 upserts by invoice ID, invoice plus line ID, and invoice plus SO plus link type. It clears outdated details, skips blank line IDs, processes only direct InvoiceLineRet and SalesOrder links and shows no equivalent stale-link sweep for changed invoices. B2 and B3 record success or failure. A VOID memo prefix is a heuristic. Subtotal plus SalesTaxTotal is a calculated value.

This path serves registers, audit and post-create checks. FIFO reads neither invoice sheet nor relationships. PHP imports invoice history separately for register and reconciliation needs. Neither platform needs a historical invoice sum to calculate SO availability.

### What invoice compatibility can establish

The historical reader indexes TxnID to update existing headers and uses composite detail and relationship keys. CustomerRef is stored as data. Its ListID is not a component of those invoice keys. QB_SaveCreatedInvoice checks the returned invoice ID and suppresses repeated invoice/order/type entries. The separate modQBInvoiceAudit.QB_AuditInvoiceDuplicates and QB_AuditInvoiceSOLinks procedures are outside the normal allocation chain. Indexes and the Settings marker cannot prove that a second submission with a new TxnID is safe.

There is no Excel or approved arithmetic dependency on every historical invoice passing a posting suitability test. In PHP, Review::apply joins sales_orders to sales_order_lines and does not filter on invoices.compatible. Refresh::evaluate checks order suitability. Reconcile::compare checks the particular expected links, quantities, fields and fulfillment after a modeled creation. Retain complete historical synchronization and visible exceptions. Decide historical display support separately from source allocation and specific invoice verification. A historical flag is insufficient evidence either to reject unrelated supply or to certify the affected invoice.

[Report](BC07_EXCEL_REFERENCE_REANALYSIS.md) · [Processing](BC07_EXCEL_SALES_ORDER_PROCESSING_ANALYSIS.md) · [Field map](BC07_EXCEL_QBXML_FIELD_MAPPING_COMPARISON.md) · [Comparison](BC07_EXCEL_SO_INV_BEHAVIORAL_COMPARISON.md) · [Proposal](BC07_EXCEL_BASED_REMEDIATION_PROPOSAL.md)
