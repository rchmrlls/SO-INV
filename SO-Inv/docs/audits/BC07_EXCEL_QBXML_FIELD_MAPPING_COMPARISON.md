# BC07 • qbXML field map

Source keys below are workbook stream line numbers including attributes. S = modQBAllSalesOrders.ProcessSalesOrder 327–466 calling QB_XMLText 472–485. H = SO_Header, D = SO_Details. I = modQBAllInvoices.ProcessIncrementalInvoice 495–738 using InvoiceXMLText 972. P = app/QuickBooks/Records.php transaction with ref, decimal, time and flag helpers. app/Models/Cache.php save 30–65 publishes the arrays. Column names describe the PHP cache, not generated Excel formulas.

## Request and response contract

Installed Intuit US validator qbxmlops130.xsd SalesOrderQueryRqType and SalesOrderQueryRs, qbxml130.xsd SalesOrderRet 13380, SalesOrderLineRet 13213, TxnLineCore, TxnFieldsCore, SalesTaxData, InvoiceLineRet 12522, InvoiceLineAdd 12581, InvoiceRet and LinkToTxn inspected. The local release-specific definitions control this analysis. The public API pages did not expose usable field text during this review.

| Path | Excel normal sync | PHP full sync | Interpretation |
|---|---|---|---|
| SalesOrderQueryRq / requestID | 1 | 1 | No transaction selection by requestID |
| iterator / iteratorID | Start then Continue | Same | Session-local token |
| MaxReturned | 100 | 200 | Throughput difference |
| EntityFilter / ListID or FullName | Omitted | Omitted | PHP refresh can add ListID |
| RefNumber / TxnID | Diagnostic only | Omitted | No targeting on full path |
| ModifiedDateRangeFilter / TxnDateRangeFilter | Neither | Neither | PHP delta uses modified lower bound |
| PONumber / open status | No server predicate | No server predicate | PO is returned data. PHP filters downstream |
| IncludeLineItems | true | true | Both request lines |
| IncludeLinkedTxns | true | true | PHP consumes invoice-side SO pairs |
| IncludeRetElement | No projection | No projection | Cannot infer all optional elements were returned |
| SalesOrderQueryRs / SalesOrderRet | Direct children of selected response | Single validated response | Neither reconstructs SO rows from InvoiceRet |

## Sales Order header

| XML relative to SalesOrderRet | S line → sheet | P destination and consequences |
|---|---|---|
| TxnID | 349,358 → H A and D A | txn, required stable key |
| RefNumber | 350,359 → H B and D B | ref, display only in PHP |
| TxnDate | 360–361 → H C | txn_date, validated calendar date |
| CustomerRef/FullName | 363–364 → H D | No header name, resolve via customer master |
| PONumber | 366–367 → H E | po string, blank cannot satisfy a draft |
| TotalAmount | 369–370 → H F via Val | amount nullable decimal |
| IsFullyInvoiced | 372–373 → H G | closed combined by max |
| IsManuallyClosed | 375–376 → H H | closed combined by max |
| CustomerRef/ListID | 378–379 → H I despite eight headings | customer required, exact |
| EditSequence | Omitted | edit_seq required version |
| TimeCreated / TimeModified | Omitted | created / modified require zone, normalized UTC |
| CurrencyRef/ListID | Omitted | currency, no conversion |
| Subtotal / SalesTaxTotal | Omitted on SO | subtotal / tax nullable |
| ItemSalesTaxRef / SalesTaxPercentage / CustomerSalesTaxCodeRef | Omitted | Not retained as distinct header fields |
| LinkedTxn | 438–461 → Invoice_SO_Links A:F | SO side unused in P |

## Line extraction

```vb
Set lineNodes = soNode.SelectNodes("SalesOrderLineRet")
.Cells(detailRow, 9).value = remainingQty
.Cells(detailRow, 12).value = QB_XMLText(lineNode, "InventorySiteRef/FullName")
```

| Relative line path | S line → D | P destination or effect |
|---|---|---|
| Parent TxnID, RefNumber | 399–400 → A,B | txn and joined header ref |
| TxnLineID | 402–403 → C | line_id required, unique per parent |
| ItemRef/ListID | 405–406 → D | item nullable. Present ref without ID raises |
| ItemRef/FullName | 408–409 → E | Name from item master |
| Desc | 411–412 → F | description |
| Quantity | 392,414 → G | qty DECIMAL(30,10), no empty-to-zero |
| Invoiced | 393,415 → H | invoiced DECIMAL(30,10). QUANTYPE in schema |
| Remaining | 395,416 → I | Derived by Fifo::calculate, no remaining XML dependency |
| Rate | 418–419 → J | rate DECIMAL(32,12), nullable |
| Amount | 421–422 → K | amount DECIMAL(38,10), nullable |
| InventorySiteRef/FullName | 424–426 → L | P uses InventorySiteRef/ListID → site |
| IsManuallyClosed | Omitted | closed, requires known boolean |
| UnitOfMeasure | Omitted | unit string, empty if absent |
| SalesTaxCodeRef | Omitted | tax_code via ListID |
| TaxAmount / ClassRef | Omitted | Not retained |
| Position | Worksheet sequence | pos is encounter order among retained direct lines |
| OverrideUOMSetRef | Omitted | Presence blocks parent, set ID discarded |
| InventorySiteLocationRef | Omitted | Presence blocks parent, distinct from site |
| SerialNumber / LotNumber | Omitted | Either blocks parent, values discarded |
| RatePercent | No percentage parsing | Blocks parent. Rate and RatePercent are alternatives |
| SalesOrderLineGroupRet | Ignored by direct selection | Blocks parent and skips group. No flattening |

Many elements are optional in the XSD, including quantities, site, rate, Invoiced and closure flags. Structural optionality does not prove a safe allocation default. Missing closure causes an exception in P. Missing Quantity or Invoiced can commit as null. Neither case sets compatible to zero by itself. SO full and manual status are distinct from line manual closure. No independent line IsFullyInvoiced or standard remaining value is used.

## Invoice and link mapping

| XML | Excel evidence | PHP P and linked builder |
|---|---|---|
| InvoiceRet/TxnID, RefNumber, TxnDate, CustomerRef IDs and names, PONumber | I 578–590 → Invoice_Header A:F | Same identity fields except name via master, plus EditSequence |
| Subtotal, SalesTaxTotal, BalanceRemaining | I 574–587 → G:H | Component amounts only. No balance mapping here, official invoice amount left null |
| TimeCreated, TimeModified, Memo | I 549–552,588–590 → I:K, VOID prefix | UTC times. No equivalent prefix status |
| InvoiceLineRet | I 603–644 → QB_Invoice_Details A:K for parent IDs, line ID, item ID/name, description, quantity, rate, amount, site and tax names | Shared P keys for item, description, quantity, rate, amount, site, unit, tax and position. No SO fulfillment fields |
| InvoiceLineGroupRet and additional special siblings | Direct line loop skips | Group, DiscountLineRet, ShippingLineRet and SalesTaxLineRet recognized by guard. Guard names alone do not establish validity under each response type |
| LinkedTxn/TxnID, RefNumber, LinkType, Amount | S 438–461 takes linked ID/ref then SO ID/ref and type/amount. I 686–721 filters TxnType SalesOrder | Invoice ID, SO ID, link_type, amount. Duplicate target under an invoice raises. No line ID inferred |
| InvoiceAdd / CustomerRef, TxnDate, PONumber | modQBInvoice.QB_BuildInvoiceXML 83–98 | app/QuickBooks/LinkedInvoice.php build 11–48, same header shape plus newMessageSetID on envelope |
| InvoiceLineAdd / Quantity, Rate, LinkToTxn | VBA 184–191 includes both numeric fields then ID pair | PHP Quantity then TxnID and TxnLineID under LinkToTxn. No explicit Rate, ItemRef, UnitOfMeasure, InventorySiteRef or SalesTaxCodeRef |

The schema requires both IDs within LinkToTxn. It allows optional fields in the broader line structure. That alone does not certify every linked combination. [Intuit's linking guidance](https://static.developer.intuit.com/qbSDK-current/doc/pdf/QBSDK_ProGuide.pdf#page=251) supports specific-line selection. No invoice submission, live inheritance or financial outcome was tested.

## Isolated evidence

Five local XSD validations passed for the PHP Start and Continue reads, corresponding 100-row shapes and the reference-number shape. These used synthetic arguments. No SDK session. The two mapper types were exercised independently with minimal SimpleXML nodes. An ordinary line and a unit-only change both returned compatible 1. Each individual special line child listed above returned 0. These are branch tests with simplified content, not validated source payloads. Removing SO line closure yielded “Unknown closure flag.” An excess pair alone remained compatible. A request projection change or mandatory unit check cannot explain these branch results.

[Report](BC07_EXCEL_REFERENCE_REANALYSIS.md) · [Retrieval](BC07_EXCEL_SALES_ORDER_RETRIEVAL_ANALYSIS.md) · [Processing](BC07_EXCEL_SALES_ORDER_PROCESSING_ANALYSIS.md) · [Comparison](BC07_EXCEL_SO_INV_BEHAVIORAL_COMPARISON.md) · [Proposal](BC07_EXCEL_BASED_REMEDIATION_PROPOSAL.md)
