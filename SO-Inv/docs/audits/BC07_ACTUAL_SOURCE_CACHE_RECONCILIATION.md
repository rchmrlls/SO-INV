# BC07 • Actual source-to-cache reconciliation

17 December 2026 • [Actual import](BC07_ACTUAL_INITIAL_SYNCHRONIZATION_REPORT.md) • One full job, no repeat

**Publication verified. Business suitability unresolved.** No separate QuickBooks report totals were available within this authorization. Every independent source count is unavailable. Retrieved counts come from the actual SDK iterator and accepted response records. The independent database reader verified the stored result. Neither proves independently counted source completeness.

## Reconciliation matrix

R = retrieved, P = parsed, V = validated, I = inserted, U = updated, C = unchanged, X = rejected, D = duplicate, M = missing required field, S = unsupported, E = excluded, Expected and Verified = committed rows or deletion effects. No parse failures or removed rows. The required-field counters do not describe optional field availability.

| Dataset | R | P | V | I | U | C | X | D | M | S | E | Expected | Verified | Result |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | --- |
| Customers | 867 | 867 | 867 | 867 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 867 | 867 | Match |
| Items | 157 | 157 | 157 | 157 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 157 | 157 | Match |
| Tax codes | 2 | 2 | 2 | 2 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 2 | 2 | Match |
| Inventory sites | 8 | 8 | 8 | 8 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 8 | 8 | Match |
| Sales Orders | 2,851 | 2,851 | 2,851 | 2,851 | 0 | 0 | 0 | 0 | 0 | 2,851 | 0 | 2,851 | 2,851 | All flagged |
| Order lines | 7,067 | 7,067 | 7,067 | 7,067 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 7,067 | 7,067 | Quantity review |
| Invoices | 23,660 | 23,660 | 23,660 | 23,660 | 0 | 0 | 0 | 0 | 0 | 23,636 | 0 | 23,660 | 23,660 | Compatibility review |
| Invoice lines | 46,362 | 46,362 | 46,362 | 46,362 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 46,362 | 46,362 | Count match |
| Invoice links | 36,516 | 36,516 | 6,095 | 6,095 | 0 | 0 | 0 | 0 | 0 | 30,421 | 30,421 | 6,095 | 6,095 | One customer mismatch |
| Deleted transactions | 61 | 61 | 61 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 61 | 0 | 0 | No matching header |

The nine cache tables contain 87,069 rows. Nineteen operational rows include one marker, one full job, seven progress rows, seven checkpoints and three activity entries. Total new rows 87,088. Combined totals are 33 scopes and 88,122 company rows. No new drafts, allocations or submission evidence.

## Verified checkpoints

Each stored value equals the independently read diagnostic dataset start, in UTC on 17 December. Detail rows and relationships share the parent checkpoint. Durations are sums of page measurements and exclude some event and commit overhead.

| Dataset | Pages | Checkpoint UTC | Page seconds |
| --- | ---: | --- | ---: |
| Customer | 5 | 07:41:00 | 6.419 |
| Item | 1 | 07:41:07 | 0.605 |
| SalesTaxCode | 1 | 07:41:08 | 0.207 |
| InventorySite | 1 | 07:41:09 | 0.297 |
| SalesOrder | 15 | 07:41:10 | 193.626 |
| Invoice | 119 | 07:44:24 | 1,187.870 |
| TxnDeleted | 1 | 08:04:21 | 0.602 |

## Integrity and exceptions

- All mapped headers had lines, nonblank transaction and customer identifiers and edit sequences. No blank item-list master identifiers or line identifiers. Leading zero POs remain visible on 785 orders and 1,173 invoices. Active records include 866 customers, 124 items, both tax codes and all eight sites.
- All 2,851 orders and 23,636 invoices have compatible=0. No order passed that flag. The mapper can flag group or special lines, serial/lot, site location, unit override or percentage pricing. No excluded special line nodes were counted. The cache stores a flag, not the triggering XML element. The precise reason per record cannot be established from this evidence. Preserve the restriction.
- 1,380 orders were closed. Both quantities existed on 7,048 order lines. Of these, 3,494 were equal, 3,443 had ordered greater than invoiced and 111 had invoiced greater than ordered across 65 orders. Eighty of the 111 were on open headers, 105 had a positive ordered quantity and none had a negative ordered quantity. No cause inferred. No FIFO or availability certification performed.
- Order lines missing item, site, unit, tax code, quantity, rate, amount or invoiced values numbered 4, 2,935, 107, 4, 12, 372, 9 and 11 respectively. Invoice line counts for the first seven were 14, 86, 147, 14, 55, 136 and 7. Flags overlap. No substitution or zero filling. The mapper deliberately leaves all official invoice totals null. No total was inferred from components. Master version history and separate closure reasons are not retained by this contract.
- Of 36,516 invoice relationship nodes, 30,421 were outside the supported SalesOrder type. The mapper excluded them and retained 6,095 distinct AMTTYPE header pairs across 2,333 invoices and 2,067 orders. All endpoints were present in the same company, with nonblank IDs and amounts. No duplicate pair or deleted endpoint. 3,719 pairs involved closed orders and 2,376 involved open orders. There is no invoice closure field or inferred line-level link.
- One pair linked different customer ListIDs. The stored names differ. The PO and top-level name segment match and the order is closed. These observations do not establish that the customers are interchangeable or that QuickBooks made an error. Preserve exact IDs and review privately.
- All 61 deletion events were parsed and validated. None matched a cached header to flag. The initial scope had no prior transactions, and deletion events are not inserted as new transactions. No standalone tombstone table or inferred removals.

## Next decision

Request narrowly scoped read-only investigation of the compatibility flags, quantity exceptions and mismatched relationship before relying on the cache. Verify the current source tree first. If approved, use a separately scoped attended SDK read of representative affected records only, recording reason counts without raw payloads. No automatic replay, corrective write, FIFO or posting. Repeat synchronization, ordinary-user access, desktop register checks and final BC07 assessment still require separate authorization.
