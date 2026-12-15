# Excel reference • read-only, 14 December 2026

MET_QuickBooks_Invoice_AddOn.xlsm under the private reference folder and project copy both SHA-256 52C69D5873BCDE71949EC70E13011FFCC354B5CC24E9F0723DC15B0A531F9125. Read OOXML ZIP members with .NET, extracted compressed VBA streams from the compound file in memory. No automation, macro execution or writes. Inspected relevant procedure source and selected supporting routines, not a full source certification.

## Worksheet mapping

No cell formulas detected. Hidden Dashboard and Logs are empty → Dashboard and activity. Invoice_Form validates three defined ranges InvoiceCustomerList, InvoicePOList and InvoiceItemCodeList on hidden Dropdown_Lists (A2:A88, B2:B528, C2:C23) → customer, PO and product selectors. VML buttons bind the four procedures below.

- Invoice_Details A:M through row 195 carries request row, item ID/code/description, requested qty, SO ID/ref/date/line, allocation, rate, amount and warehouse → drafts and allocations.
- SO_Header through 2851 holds ID, reference, date, customer, PO, total, full/manual flags and an unlabeled I used for ListID. SO_Details through 7053 holds SO ID/ref, line and item IDs, code, description, quantity, invoiced, remaining, rate, amount and warehouse → order register.
- Invoice_Header through 23657 holds ID, number, date, customer ID/name, PO, total, balance, created, modified and status. QB_Invoice_Details through 45638 holds ID/ref, line and item IDs, code, description, quantity, rate, amount, site, tax code. Invoice_SO_Links through 6095 pairs invoice and order IDs/refs with type and linked amount → register and transaction links.
- Settings test response/request/result/submission cells and QB_Sync_State key/value and last exchange → private logs, queue and checkpoints. Stored company and invoice query responses indicate status 0. Saved InvoiceAddRs error 3000 identifies invalid LinkToTxn TxnID. Cause unknown. Do not replay.
- Hidden Invoice_Duplicate_Audit (sheet/key/rows), Invoice_Link_Audit (row/invoice/order/type/issue) and Invoice_Detail_Audit (row/invoice/line/issue) show headings only. Invoice_Amount_Audit (invoice/ref/header/detail/difference/count) extends to 279. Legacy 0.01 tolerance and simple detail comparison cannot establish financial accuracy → classified reconciliation.

## Actual VBA paths

QB_SyncAllData confirms, runs SO then invoice on success, updates progress and restores state. OpenConnection2 and BeginSession with empty path use request processor and qbXML 13.0. SO iterator computes Quantity minus Invoiced. Invoice iterator uses modified range, keyed dictionaries, line and LinkedTxn nodes. Separate deleted invoice routines remove rows. Preserve tombstones and verify file identity instead.

QB_AllocateFIFO resolves trimmed display names to unique ListID, shares a remaining dictionary across rows and uses Double and epsilon. CompareSOHeader uses date then numeric or case-insensitive reference. This conflicts with BR-004. Use date, creation instant, bytewise TxnID and original position with exact PO and BCMath.

QB_CreateInvoiceWorkflow checks Settings A24 pending/submitted guard, B2:B4, allocates, validates, builds and reparses XML, submits, checks status, TxnID and RefNumber, saves, verifies header and SO links, resyncs and marks completed. modQBInvoice emits quantity and rate plus LinkToTxn IDs without custom number. Empty or unreadable response warns against resubmission. Replace worksheet flags with durable recovery. QB_ClearInvoiceForm confirms then clears B2:B4, A8:E27 and allocations and rebuilds choices. Desktop clearing must leave saved drafts intact.


Additional read-only analysis in [BC09](LINK_TO_TXN_ERROR_ANALYSIS.md).
