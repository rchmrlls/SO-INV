## 7. Mandatory Approved Business Requirements

The following requirements have already been approved.

Do not change, reinterpret, or bypass them without explicit user approval.

### BR-001 — Authentication

The application must not contain:

- Login interface.
- Logout functionality.
- User registration.
- User accounts.
- Employee management.
- Role management.
- Permission management.
- Password reset functionality.

The application must open directly to the Dashboard.

Do not create authentication-related database tables.

QuickBooks integrated application authorization and Windows access controls must still apply.

### BR-002 — Sales Order Source

Retrieve existing Sales Orders from QuickBooks only.

Do not implement Sales Order creation or modification.

### BR-003 — Customer selection

In the actual development desktop select only a customer. Match its exact QuickBooks ListID and company throughout. Eligible open lines may span different POs. Keep each source PO as text including leading zeros. Use a shared PO on the invoice only when every allocated line agrees. Otherwise leave the invoice PO blank. Preserve the legacy exact-PO scope for mock workflows and existing recovery evidence.

### BR-004 — Allocation Priority

Automatically allocate quantities using FIFO.

The oldest eligible Sales Order must be fulfilled first.

Use deterministic tie-breaking:

1. Sales Order transaction date.
2. QuickBooks creation timestamp.
3. Stable QuickBooks transaction identifier.
4. Original Sales Order line position.

Compare this ordering with the workbook's actual VBA implementation when available.

If the legacy implementation materially conflicts with the approved FIFO requirement, document the conflict rather than silently changing behavior.

### BR-005 — Pricing

Inherit the original Sales Order line rate.

Do not use:

- Current product-master prices.
- Historical invoice pricing as a replacement.
- Average prices.
- Default prices.
- Manual rate overrides.

Preserve separate allocation lines when identical products have different source rates.

### BR-006 — Insufficient Quantity

Block invoice creation when requested quantities cannot be fully allocated.

Allow the user to save the draft, review shortages, correct quantities, and reallocate.

Never silently create a partially fulfilled invoice when the requested quantities exceed available quantities.

### BR-007 — Invoice Numbering

QuickBooks must assign the official invoice reference number.

Do not implement a custom invoice-number sequence.

Local draft references are permitted but must be clearly distinguishable from official invoice numbers.

Verify the actual SDK and company-specific automatic numbering behavior before enabling posting.

### BR-008 — Warehouse

Inherit the original Sales Order line inventory site.

Do not automatically replace or substitute inventory sites.

Preserve separate allocation lines when warehouses differ.

### BR-009 — Invoice Drafts

Allow saving, reopening, editing, reallocating, and cancelling unposted local invoice drafts.

A draft must not reserve quantities in QuickBooks or create an accounting transaction automatically.

### BR-010 — Invoice Printing

Use the existing QuickBooks invoice printing functionality.

Do not implement custom invoice printing, PDF generation, custom paper layouts, or a separate print engine.

### BR-011 — Deployment

Single Windows workstation only.

The application must not be exposed to the LAN or public internet.

### BR-012 — Synchronization

Manual synchronization with automatic targeted refresh before invoice posting.

Do not implement scheduled background synchronization.

### BR-013 — QuickBooks Availability

QuickBooks connection is required only for synchronization, posting, and related transaction recovery.

Allow the application to launch, display synchronized records, prepare drafts, and calculate provisional allocations when QuickBooks is unavailable.

---
