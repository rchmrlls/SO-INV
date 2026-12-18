# BC07 • Processing and reconciliation

## H–I. Selection and line identity

Sheet7.Worksheet_Change 10–55 ignores multi-cell edits. B2 clears B4, rebuilds both lists and suppresses recursive events. A8:A27 changes call modInvoiceDropdowns.QB_FillInvoiceItemDescription. B4 changes do not drive the item list. QB_SetupInvoiceFormDropdowns and QB_UpdateInvoicePOList use trimmed text and case-insensitive dictionaries. The latter scans SO_Header D and E for the selected display name and nonempty PO. The stop-style validation list is a UI constraint. A typed or pasted value can still differ from a source PO. CStr after Excel cell coercion cannot restore lost leading zeros. No matching worksheet formula exists.

QB_UpdateInvoiceItemList 224–368 builds a set of SO IDs for the customer name, then totals positive SO_Details I by code E. It does not require B4, line status or unit. Descriptions are looked up by code. In modQBFIFO.QB_AllocateFIFO 81–151 the trimmed B2 display name must resolve case-insensitively to one nonblank SO_Header I ListID. Ambiguous IDs raise. No parent expansion, job normalization, fuzzy search or fallback to similarly named customers. B3 must be a date. B4 is required by modQBInvoiceWorkflow.QB_CreateInvoiceWorkflow 69–81 and QB_ValidateInvoiceReady but absent from the allocation predicate.

The VBA keys are SO_Header A and SO_Details A/C, carried to Invoice_Details F/I. Display references B/G cannot stand in for IDs. PHP app/Services/Drafts.php choices and app/Services/Review.php apply query scoped IDs and PO. Fifo::calculate independently checks exact strings including zeros, spaces and case. The committed cache includes 785 SO and 1,173 invoice POs starting with zero. The saved SO worksheet has only two PO values beginning with zero followed by a digit in the inspected cell representation. Different dates, formats and storage make this a warning about representation, not proof of a particular lost PO.

## J–K. Arithmetic, eligibility and the 111

modQBAllSalesOrders.ProcessSalesOrder 388–419 and modQBFIFO.QB_AllocateFIFO 287–332, selected source lines with continuations joined:

```vb
orderedQty = Val(QB_XMLText(lineNode, "Quantity"))
invoicedQty = Val(QB_XMLText(lineNode, "Invoiced"))
remainingQty = orderedQty - invoicedQty
lineKey = soTxnID & "|" & soLineID
availableQty.Add lineKey, Val(wsDetails.Cells(detailRow, "I").value)
If available > 0 Then
allocated = Application.Min(remainingNeeded, available)
availableQty(lineKey) = available - allocated
remainingNeeded = remainingNeeded - allocated
```

The dictionary initializes once per key. There is no invoice sum, absolute value, conversion, forced zero floor on the stored result or error raised solely for a negative balance. Val of blank text yields zero. A missing Invoiced can therefore expose the entire quantity. Val and Double also introduce decimal separator and precision risk.

| Condition | Excel result | Current PHP result |
|---|---|---|
| Manual header H true, 1 or yes | Skip header via IsQBTrue | Skip manually closed or fully invoiced header |
| Fully invoiced flag G alone | Stored, unused in loop | Included in header closed |
| Closed line | No line closure column | Skip before eligibility |
| Group | Nested rows omitted | Mark parent unsupported, skip group |
| Missing item | Cannot resolve a usable ID from that row | Nullable, cannot match nonempty requested item |
| Both quantities zero or equal | No allocation | Skip after compatibility and quantity checks |
| Positive order, zero or partial fulfillment | Use positive difference | Same decimal subtraction for compatible valid rows |
| Missing quantity or Invoiced | Blank becomes zero | Null retained, Decimal::check blocks a needed unknown |
| Excess invoicing | Store negative and skip, continue siblings | Compatible nonnegative inputs give nonpositive balance and skip. Current unsupported header can block first |
| Missing rate | Val yields zero or input supplies price | Null blocks a needed positive line, zero allowed |
| Blank site, unit or tax | No explicit gate | Site/tax nullable, exact unit required including empty string. Present master references checked during refresh |

PHP app/QuickBooks/Records.php transaction combines header flags but keeps line closure. app/Services/Fifo.php calculate filters deleted and closed sources, validates identifiers and uniqueness, requires matching source compatibility, subtracts at scale 10 and rejects negative Invoiced. app/Services/Refresh.php evaluate rejects any unsupported open order in the exact customer/PO scope even before narrowing to requested items. A valid synchronized record, an eligible line, a fulfilled line, an unsupported transaction and a quantity anomaly are different concepts. A single special line can block the header. A negative remainder alone never sets the mapper flag.

### X. Aggregate and historical comparison

7,067 lines comprise 3,443 positive, 3,494 equal, 111 negative and 19 unknown balances. Twelve lack Quantity, eleven lack Invoiced, four lack both. All 3,443 positive rows have open header and line flags. None establish approval to allocate.

| Excess population | Orders | Lines | Ordered zero | Fractional input | Missing site | Blank unit | Orders with another positive open line |
|---|---:|---:|---:|---:|---:|---:|---:|
| Open header | 39 | 80 | 1 | 16 | 51 | 1 | 39 |
| Closed header | 26 | 31 | 5 | 1 | 27 | 0 | 0 |

All 111 line manual flags were false, all rates populated, 105 ordered quantities positive, none negative and no excess smaller than 0.0000001. Counts overlap. The collapsed header flag cannot distinguish Excel's manual-only exclusion. Do not add unlike units or treat positive siblings as verified supply.

The saved SO_Details contains 7,052 unique order/line pairs. All pairs occur in the cache. 7,032 match both quantities within absolute difference below 0.0000001 per field. Nineteen additional pairs match only when missing PHP inputs are compared as zero for diagnosis. One other pair differs and went from negative to nonnegative. All **111 of 111** current negative pairs match both saved inputs. Excel had 112 negative results in I. For the saved rows no observed G minus H versus I difference exceeded that tolerance. The 15 additional cached pairs account for no current negative balance.

Comparison used direct stored G/H and exact ID pairs in memory, with BCMath at scale 10 for current excess and floating tolerance solely for Excel comparison. There was no writeback. This is strong independent historical corroboration of the symptom. Empty-path VBA cannot attest identical company, time, revision or units. It does not establish overbilling, a conversion factor or whether the original data was correct.

## L–N. Product, FIFO and pricing

- QB_AllocateFIFO 187–255 reads nonblank A codes from row 8, requires numeric positive C, writes D, takes the first matching description and reads optional E. FindItemListID 427–461 resolves trimmed case-insensitive SO_Details E to a unique nonblank D across all details. Different IDs raise even across unrelated orders. Description does not select a product. No active-item test, conversion or separate group allocation.
- SortSOHeaders and CompareSOHeader 470–555 quicksort transaction dates using CDate where valid, then compare both numeric references via CDbl or use vbTextCompare. Unparseable dates can retain the numeric default. Equal references lack a stable tie break. Within each order the scan is worksheet order. At 270–283 only matching customer ID, nonmanual header, exact order ID and item ID constrain supply. Neither PO nor full flag nor line flag nor unit participates.
- A request may take part of one line, several same-product lines or several orders. Repeated requests share the dictionary. Above 0.000001 unfilled, lines 350–359 raise before bulk output. A smaller residual can pass. Output A:M holds input row, item ID, code, description, requested, order ID, reference, date, line ID, allocated, rate, extended amount and site. Prior output can be cleared even on failure.
- A numeric nonnegative entered rate wins. Otherwise the first qualifying J becomes selectedRate and is written back to E. Lines 304–328 assign that same value to all splits for this input and multiply allocated by rate. No price master, averaging, discount interpretation or independent rounding policy. A later run can treat the written default as a manual price.
- PHP Fifo::calculate orders by date, UTC creation, bytewise TxnID and position, matches exact item and unit, keeps each source price and site, checks currency, uses scales 10/12/22 for quantity/rate/product and returns explicit shortages. Review::apply prevents approval with shortages. A populated picker entry alone does not pass those checks.
- Exposure only, ignoring compatibility for counting. Among positive open lines with item IDs, 224 customer/item/unit groups span multiple stored POs including possible blanks. 51 customer/PO/item/unit groups have more than one distinct nonnull rate. These are potential differences, not observed allocation failures.

## O–Q. Site, unit and tax

SO_Details L receives InventorySiteRef/FullName and flows to allocation M. No header site lookup, bin mapping, user substitution or fallback. Excel ignores UnitOfMeasure, OverrideUOMSetRef, SO tax references, percentage pricing and serial/lot handling in ordinary allocation. Invoice history does read tax code names. PHP preserves site and tax IDs and unit text, with no conversion. Missing site can occur on ordinary rows. Neither an empty reference nor an ignored reference proves that a default is safe. Header tax totals cannot recover the line treatment.

## R–T and Y. Creation and relationship controls

modQBInvoiceWorkflow.QB_CreateInvoiceWorkflow blocks SUBMISSION_PENDING and SUBMITTED markers in Settings A24, checks form, reallocates and requires success. modQBInvoice.QB_ValidateInvoiceReady checks IDs, rows and numeric ranges. QB_BuildInvoiceXML 42–209 independently resolves customer, verifies F against header A/I and F/I against details A/C, and uses J/K for positive quantity and nonnegative rate. It never verifies the order PO or re-reads open quantity. QB_XmlEscape escapes text. QB_XmlNumber formats up to eight fractional places. The request must fit 32,767 characters. QB_ValidateInvoiceXML checks parse, root, line presence and link counts. This is weaker than schema or semantic validation.

```text
A22 → QBXML / QBXMLMsgsRq stopOnError / InvoiceAddRq requestID 1 / InvoiceAdd
  CustomerRef/ListID from unique B2 match
  TxnDate from B3 as yyyy-mm-dd
  PONumber from trimmed B4 when nonempty
  InvoiceLineAdd per allocation
    Quantity J
    Rate K
    LinkToTxn → TxnID F, TxnLineID I
```

No custom RefNumber, ItemRef, site, bin, unit, tax, discount, amount, group add or whole-order LinkToTxnID. The link leaves omitted values to QuickBooks. The [Intuit SDK guide, chapter 17](https://static.developer.intuit.com/qbSDK-current/doc/pdf/QBSDK_ProGuide.pdf#page=251) distinguishes specific line links from whole-order import and warns against combining both for the same order. It does not establish this company's resulting price, site, tax, fulfillment or numbering. Explicit Rate is schema-representable but risks overwriting the intended price. The existing PHP builder omits it. Do not infer inheritance success from either request.

QB_SubmitInvoice 319–430 confirms, sets pending, calls QB_SendRequest, stores A23, checks InvoiceAddRs status, InvoiceRet, TxnID and RefNumber. On rejection or unreadable result stop. The workflow reparses, sets SUBMITTED, calls QB_SaveCreatedInvoice, verifies the local header and each expected order pair in Invoice_SO_Links, calls QB_GetAllInvoices and only then marks COMPLETED. This refreshes invoices alone. Worksheet flags and header links cannot prove line-level fulfillment or durable idempotency. See the [historical error 3000 assessment](LINK_TO_TXN_ERROR_ANALYSIS.md). Neither the rate nor the PO difference is a proven SDK error cause.

SO retrieval writes all direct LinkedTxn rows without a TxnType check. Incremental invoice retrieval restricts to SalesOrder. PHP Records::transaction reads only the invoice side for links. Of 36,516 links, 30,421 were other types. The 6,095 distinct AMTTYPE pairs connect 2,333 invoices to 2,067 orders. One pair differs by customer ListID with equal PO, both headers flagged and the order closed. The prior reconciliation reports different names with the same top-level segment. Possible job hierarchy, historical reassignment or mapping error remain unproved. No missing endpoint, inferred line match, ID merge or cross-customer allocation is justified.

[Report](BC07_EXCEL_REFERENCE_REANALYSIS.md) · [Retrieval](BC07_EXCEL_SALES_ORDER_RETRIEVAL_ANALYSIS.md) · [Field map](BC07_EXCEL_QBXML_FIELD_MAPPING_COMPARISON.md) · [Comparison](BC07_EXCEL_SO_INV_BEHAVIORAL_COMPARISON.md) · [Proposal](BC07_EXCEL_BASED_REMEDIATION_PROPOSAL.md)
