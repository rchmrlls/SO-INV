# BC07-C • Candidate scope • 17 December 2026

**COMPLETED AND VERIFIED — class 1, clean and unused at inspection.** Rechecked the sole BC06 path with PHP realpath and compared lowercased path SHA-256 to the approved pin. Recomputed the application key from that lowercased path, LF, exact BC06 display name, LF and exact legal name. No new CompanyQuery. The [BC06 evidence](BC06_REPLACEMENT_COMPANY_VERIFICATION.md) remains the last SDK observation.

Of 32 company markers, 27 matched the legacy synthetic fixture formula in Jobs, four matched the reserved Integration mock marker and one matched the discontinued company chronology. No path hash collision. Candidate key counts were zero in each of the following groups.

| Group | Tables checked individually |
| --- | --- |
| Registration | qb_companies, app_settings |
| Masters | customers, items, tax_codes, inventory_sites |
| Transactions | sales_orders, sales_order_lines, invoices, invoice_lines, invoice_sales_order_links |
| Drafts | invoice_drafts, invoice_draft_lines, invoice_allocations |
| Operations | qb_jobs, qb_sync_state, qb_sync_runs, qb_request_logs, reconciliation_issues, activity_logs |

No inherited checkpoint, allocation, recovery evidence or unresolved accounting operation. No marker created. A matching path and both names can still recur after replacement. Reconfirm current file provenance and repeat both collision tests under the worker lock immediately before any separately approved write. Stop on any match. Preserve existing rows and investigate lineage. If a future replacement reproduces an occupied key, propose a generation identifier with versioned migration, foreign key and backup changes or a separate verified development database before proceeding. Neither change is needed for today's empty scope.

Future initialization is limited to one new company marker and a new full job, with independent SDK checks before any accounting reads beyond CompanyQuery. Never copy old IDs, job references or checkpoints. See the [execution plan](BC07_SYNCHRONIZATION_EXECUTION_PLAN.md).
