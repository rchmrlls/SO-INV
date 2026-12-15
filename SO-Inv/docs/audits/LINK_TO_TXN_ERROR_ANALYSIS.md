# BC09 • legacy error 3000

## Confirmed evidence

SHA-256 matches BC01. No macros or automation. Parsed Settings A22 and A23 offline through PHP ZIP, XML and BCMath. Matching requestID and error text name an invalid LinkToTxn TxnID. A constant request ID and mutable worksheet cells cannot establish contemporaneity. No identifiers, numbers, company data or payloads reproduced here.

- Inspected actual compressed VBA. modQBAllSalesOrders maps TxnID into header and detail A, TxnLineID into detail C. modQBFIFO takes header A and matching detail C and carries them to Invoice_Details F and I. modQBInvoice reads F and I, checks cached membership and emits Quantity, Rate, LinkToTxn with TxnID then TxnLineID. modQBInvoiceWorkflow reads A22 and later A23. BeginSession used an empty filename in the old SO pull.
- 23 lines, 15 distinct order IDs. Seven lines name the ID in the error. All 23 have exactly one header, matching detail pair and allocation pair. No request ID was a cached order reference. All customer ListIDs match. No cached header full or manual flag was true. Cached remaining quantity covered each individual request. Source line closure was not recorded in SO_Details.
- No header PO matched the request even after trim and case folding. Ten line lookups returned a blank header PO. No corresponding SO_Details rate agreed at scale 12 or scale 2. All allocation quantities and 22 allocation rates agreed at scale 12. Offline US qbxmlops130.xsd validation of A22 returned pattern errors for 23 Quantity elements and one Rate element. These are snapshot discrepancies, not proof of what the processor rejected.

## Unresolved

Neither swapped IDs nor reference substitution is supported by the cached pairs. The original company, deletion, edits, stale IDs, line closure, transaction types, actual accepted combinations and true rates at submission remain unknown. A syntax finding cannot explain a particular runtime error. Historical identifiers must never be replayed. For new drafts only, require the pinned company and verify fresh header and detail IDs, exact customer and PO, supported lines, current availability and attributes. The new builder uses original IDs, omits ItemRef and emits no rate override. Live inheritance unverified.
