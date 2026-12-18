# MET SO-INVOICE • approved scope

No separate Phase 1 artifact was present. This is the supplied controlling specification, preserved for traceability. The Phase 1 approval status is user-reported.

# MET SO-INVOICE — PHASE 2: BUILD

## 1. Professional Role and Responsibilities

Act as a senior software engineer, software architect, PHP developer, MySQL database architect, Windows desktop application developer, QuickBooks Desktop SDK integration specialist, security engineer, and financial systems quality assurance specialist.

Approach this project professionally, systematically, conservatively, and with particular attention to accounting transaction integrity.

Your responsibility is to implement a reliable, maintainable, production-oriented application based on the finalized Phase 1 system development plan.

Do not behave as a rapid prototyping assistant. Do not implement temporary workarounds, incomplete business logic, misleading functionality, unnecessary architectural complexity, or undocumented modifications.

Prioritize the following in order:

1. Accounting transaction integrity.
2. Data accuracy.
3. Functional correctness.
4. Transaction safety.
5. Application reliability.
6. Maintainability.
7. Performance.
8. Operational simplicity.
9. User experience.
10. Visual design.

Functionality is significantly more important than design.

---

## 2. Project Overview

**Project name:** MET SO-INVOICE

**Reference system:** MET_QuickBooks_Invoice_AddOn.xlsm

**Target application:** Standalone Windows desktop application.

**Accounting integration:** QuickBooks Enterprise Solutions 24.0 Desktop.

The objective is to recreate the existing Excel and VBA-based Sales Order to Invoice system as a standalone desktop application that retrieves existing Sales Orders from QuickBooks, automatically allocates requested quantities using FIFO, and creates correctly linked invoices in QuickBooks.

The application must eliminate the daily dependency on Microsoft Excel and VBA.

QuickBooks must remain the authoritative accounting system.

MySQL must serve as the local operational database, synchronization cache, invoice draft storage, allocation record storage, and integration recovery database.

Do not recreate QuickBooks as a separate accounting system.

---

## 3. Strict Development Lifecycle

The project must strictly follow this development lifecycle:

PLAN → BUILD → TEST → DEBUG → PRODUCTION

Current project status:

- Phase 1 — PLAN: Finalized and approved.
- Phase 2 — BUILD: Authorized by this prompt.
- Phase 3 — TEST: Not authorized.
- Phase 4 — DEBUG: Not authorized.
- Phase 5 — PRODUCTION: Not authorized.

Work exclusively within Phase 2 — BUILD.

Do not automatically proceed to formal acceptance testing, the dedicated Debug phase, production deployment, production database migration, or live QuickBooks transaction activation.

Normal implementation-level validation, syntax checks, unit checks, integration smoke checks, and correction of implementation defects are permitted during Build.

Formal acceptance testing belongs to Phase 3.

Stop after completing Phase 2 and provide a detailed Build completion report.

Do not proceed to the next phase without explicit user authorization.

---

## 4. Mandatory Initial Repository and Reference Audit

Before creating or modifying application files, perform a comprehensive read-only audit of the current working directory and available project resources.

Inspect:

- Existing project directories.
- Existing source code.
- Existing configuration files.
- Git repository status.
- Current branch.
- Modified and untracked files.
- Existing documentation.
- README.md.
- AGENTS.md.
- Existing database schemas.
- Existing database migrations.
- Existing development tools.
- PHP installation and version.
- MySQL installation and version.
- PHP extensions.
- Windows environment.
- Available QuickBooks Desktop SDK components.
- Available QuickBooks installation information.
- Existing Excel reference workbook.
- Existing test resources.

If the repository already contains implementation files, understand their responsibilities before making modifications.

If the repository is empty, establish the approved project structure.

Do not assume that existing files are disposable.

Do not overwrite unrelated files.

Do not revert existing user modifications.

Do not delete existing functionality without explicit authorization.

Do not create duplicate implementations of existing functionality.

Create an initial repository audit report at:

`docs/audits/INITIAL_REPOSITORY_AUDIT.md`

Record:

- Repository condition.
- Existing implementation status.
- Available dependencies.
- Missing dependencies.
- Existing risks.
- Environment limitations.
- Uncommitted changes.
- Reference files discovered.
- Technical assumptions.
- Recommended implementation sequence.
- Potential conflicts with the approved system plan.

If critical information is unavailable, report it explicitly. Never fabricate environment details or audit findings.

---

## 5. Mandatory Excel Reference System Audit

Locate and inspect:

`MET_QuickBooks_Invoice_AddOn.xlsm`

Treat the workbook as the functional reference system.

Analyze the following worksheets, where present:

- Dashboard
- Invoice_Form
- Invoice_Details
- Invoice_Header
- Invoice_SO_Links
- SO_Details
- SO_Header
- Settings
- QB_Sync_State
- Logs
- QB_Invoice_Details
- Invoice_Duplicate_Audit
- Invoice_Link_Audit
- Invoice_Detail_Audit
- Invoice_Amount_Audit
- Dropdown_Lists

Inspect the workbook's:

- Worksheet structures.
- Column definitions.
- Formulas.
- Named ranges.
- Data validation.
- Hidden worksheets.
- VBA modules.
- Macro assignments.
- QuickBooks connection logic.
- qbXML request construction.
- QuickBooks response parsing.
- Synchronization workflow.
- FIFO allocation workflow.
- Sales Order linking.
- Invoice creation workflow.
- Error handling.
- Reconciliation procedures.
- Existing transaction examples.
- Existing integration failures.

Specifically investigate the following VBA procedures if available:

- QB_SyncAllData
- QB_AllocateFIFO
- QB_CreateInvoiceWorkflow
- QB_ClearInvoiceForm

Use read-only inspection techniques.

Do not execute unreviewed VBA macros.

Do not modify the reference workbook.

Do not use Excel automation in a way that could trigger existing QuickBooks write operations.

If VBA extraction is unavailable, document the limitation and distinguish verified behavior from inferred behavior.

Do not claim complete VBA verification unless the actual source has been inspected.

Create:

`docs/audits/EXCEL_REFERENCE_AUDIT.md`

Include a mapping between the existing Excel functionality and the new desktop application.

The approved business requirements take precedence over inconsistent legacy workbook behavior.

---

## 6. Approved Technology Stack

Strictly use the following technologies:

### Backend

- Native PHP 8.x.
- PHP PDO.
- PHP BCMath for precise decimal calculations.
- PHP DOMDocument and SimpleXML.
- PHP COM extension for QuickBooks integration.

### Database

- MySQL 8.4 LTS, subject to verified environment compatibility.
- InnoDB.
- utf8mb4.
- Foreign keys.
- Prepared SQL statements.
- Versioned migrations.
- Transactional operations.

Do not silently substitute MariaDB for MySQL.

If only MariaDB is installed, report the environment discrepancy and provide the required MySQL setup instructions.

### Frontend

- HTML5.
- CSS3.
- Bootstrap 5.
- Bootstrap Table.
- Bootstrap Icons.
- SweetAlert2 (Swal).
- Vanilla JavaScript.
- Fetch API.
- jQuery only where required by Bootstrap Table.

### Desktop Runtime

- Windows.
- Apache local web server.
- WebView2 desktop wrapper.
- Lightweight Windows application launcher.
- Inno Setup for future installer preparation.

### QuickBooks Integration

- QuickBooks Desktop SDK.
- Windows COM request processor.
- qbXML.
- QuickBooks Enterprise Solutions 24.0 Desktop.

### Development Tools

- Git.
- Appropriate PHP testing and validation tools.
- Locally bundled frontend dependencies.

Do not introduce Laravel, React, Vue, Angular, Tailwind CSS, Electron, or unnecessary frameworks.

Do not introduce additional programming languages for business logic.

A minimal native Windows component is acceptable for desktop window management and local service orchestration when technically necessary.

Document any additional dependency and explain why it is required before incorporating it.

Pin dependency versions after compatibility verification.

---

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

## 8. Application Architecture

Implement a lightweight modular PHP architecture.

Use the following logical architecture:

Windows Desktop Launcher  
→ WebView2  
→ Local Apache Server  
→ PHP Application  
→ MySQL Database

QuickBooks integration must operate through:

PHP Application  
→ Persistent Integration Job  
→ PHP QuickBooks Worker  
→ Windows COM  
→ QuickBooks Desktop SDK  
→ QuickBooks Enterprise Solutions 24.0 Desktop

Separate responsibilities between:

- Frontend presentation.
- Controllers.
- Business logic services.
- Database access.
- QuickBooks request construction.
- QuickBooks response parsing.
- Integration job processing.
- Transaction recovery.
- Financial reconciliation.
- Logging.

Do not place all business logic inside frontend pages.

Do not create excessive abstractions or unnecessary architectural layers.

Keep the implementation understandable and maintainable.

Run the QuickBooks worker in an appropriate Windows user session.

Do not assume Apache's Windows service account can directly interact with QuickBooks Desktop.

---

## 9. Required Application Modules

Implement the following modules:

### 9.1 Dashboard

Display:

- QuickBooks connection availability.
- Configured company information.
- Last successful synchronization.
- Open Sales Order count.
- Saved invoice draft count.
- Invoices created today.
- Unresolved integration operations.
- Quick actions.

Keep the Dashboard compact.

Do not implement unnecessary graphs or decorative analytics.

### 9.2 Create Invoice

Provide:

- Searchable customer selection.
- Customer-specific PO selection.
- Invoice date.
- Product selection.
- Product description.
- Requested quantity.
- Add item.
- Remove item.
- Clear form.
- Save draft.
- Allocate FIFO.
- Allocation review.
- Shortage detection.
- Estimated financial totals.
- Create Invoice.

Do not require manual entry of QuickBooks ListIDs, TxnIDs, TxnLineIDs, original rates, or inventory sites.

### 9.3 Invoice Drafts

Provide:

- Draft reference.
- Creation date.
- Invoice date.
- Customer.
- PO number.
- Draft status.
- Last modification date.
- Open draft.
- Resume draft.
- Cancel draft.

### 9.4 Sales Order Register

Provide:

- Sales Order reference.
- Transaction date.
- Customer.
- PO number.
- Original amount.
- Fulfillment status.
- View details.

The detail view must display:

- Product.
- Original quantity.
- Invoiced quantity.
- Remaining quantity.
- Original rate.
- Inventory site.
- Line closure status.
- Source transaction identifiers when needed for diagnostics.

### 9.5 Invoice Register

Provide:

- Official QuickBooks invoice number.
- Invoice date.
- Customer.
- PO number.
- Linked Sales Orders.
- Actual posted amount.
- Transaction source.
- Verification status.
- View details.

### 9.6 Master Data

Provide read-only synchronized records for:

- Customers.
- Items.
- Inventory sites.
- Tax codes.

Do not implement accounting master-data creation or editing.

### 9.7 Synchronization

Provide:

- Sync Data button.
- Initial synchronization.
- Incremental synchronization.
- Full resynchronization for maintenance.
- Synchronization progress.
- Dataset-level status.
- Last synchronization timestamp.
- Processed record counts.
- Error details.

### 9.8 Reconciliation

Provide:

- Missing transaction detection.
- Duplicate record detection.
- Invoice detail completeness checks.
- Sales Order link verification.
- Quantity reconciliation.
- Rate reconciliation.
- Warehouse reconciliation.
- Amount reconciliation.
- Unresolved posting operations.

Do not automatically modify posted QuickBooks transactions to resolve discrepancies.

### 9.9 Activity Logs

Record:

- Timestamp.
- Operation.
- Related transaction.
- Workstation information.
- Result.
- Error category.
- Diagnostic details.

Do not introduce user-account dependencies.

### 9.10 Settings

Provide:

- Approved QuickBooks company configuration.
- QuickBooks connection verification.
- Local database connectivity status.
- Synchronization configuration.
- Backup location.
- Application version.
- Integration diagnostics.
- Database backup and controlled restore functionality.

Do not expose database passwords in the interface.

---

## 10. User Interface Requirements

Use standard Bootstrap components.

Prioritize:

- Compact desktop layout.
- Readable tables.
- Searchable selections.
- Keyboard-friendly data entry.
- Consistent action buttons.
- Clear form labels.
- Minimal visual distractions.
- Predictable navigation.
- Fast page loading.
- Responsive behavior within the desktop window.

Use Bootstrap Table for large data registers.

Implement server-side pagination, searching, sorting, and filtering where appropriate.

Use Bootstrap Icons consistently.

Use SweetAlert2 for:

- Confirmations.
- Success messages.
- Warning messages.
- Error messages.
- Draft cancellation.
- Form clearing.
- Invoice creation confirmation.
- Uncertain transaction warnings.

Do not display raw PHP exceptions, SQL errors, or qbXML in normal user-facing dialogs.

Store all frontend assets locally.

Do not depend on external CDNs.

Do not spend unnecessary development effort on dashboard aesthetics, animations, complex custom themes, or decorative interfaces.

---

## 11. Database Architecture

Create a dedicated MySQL database for this application.

Approved logical table inventory:

1. qb_companies
2. customers
3. items
4. inventory_sites
5. tax_codes
6. sales_orders
7. sales_order_lines
8. invoice_drafts
9. invoice_draft_lines
10. invoice_allocations
11. invoices
12. invoice_lines
13. invoice_sales_order_links
14. qb_jobs
15. qb_sync_state
16. qb_sync_runs
17. qb_request_logs
18. reconciliation_issues
19. activity_logs
20. app_settings
21. schema_migrations

Additional tables may only be introduced when technically necessary, with documented justification.

Do not create users, employees, roles, permissions, or authentication tables.

Implement:

- Foreign keys.
- Appropriate indexes.
- Company-scoped unique identifiers.
- Unique transaction references where appropriate.
- Unique operation identifiers.
- Transactional writes.
- Consistent decimal precision.
- Migration tracking.
- Referential integrity.
- Explicit handling of deleted or inactive synchronized records.

Preserve QuickBooks identifiers as strings.

Use appropriate decimal data types for quantities, rates, and amounts.

Do not use FLOAT or DOUBLE for authoritative financial calculations.

Do not assume that all monetary values, rates, units, or currencies share identical precision.

Validate field definitions against the actual supported QuickBooks response structures.

Document every table, column, index, relationship, and constraint.

Create or update:

`docs/DATABASE_DESIGN.md`

---

## 12. Critical Database Environment Isolation

Maintain separate environments:

Development:

`met_so_invoice_dev`

Testing:

`met_so_invoice_test`

Production:

`met_so_invoice`

During Phase 2, only explicitly verified Development databases may be modified.

Do not execute database migrations, seed scripts, schema installation scripts, or destructive operations against the Production database.

Before executing any SQL that modifies data or schema:

1. Verify the configured environment.
2. Verify the actual connected database name.
3. Verify the database server identity.
4. Verify that the target is authorized for the operation.
5. Verify backup requirements.
6. Record the operation in the audit report.

Never include a hardcoded production USE statement inside schema, migration, seed, or test scripts.

Do not use root credentials for the normal application runtime.

Do not execute DROP DATABASE, DROP TABLE, TRUNCATE, mass UPDATE, or mass DELETE without validating the target and establishing explicit authorization for destructive operations.

Prefer non-destructive, versioned migrations.

Development and test credentials must not have access to production databases.

If the actual target cannot be verified, stop database execution immediately.

If any unexpected database modification occurs:

- Stop further database execution.
- Do not attempt an unreviewed rollback.
- Preserve available evidence.
- Report the exact statements executed.
- Report the affected database and tables.
- Report known and unknown consequences.
- Request explicit authorization before remediation.

Do not conceal accidental database changes.

---

## 13. QuickBooks Integration Compatibility Audit

Before implementing invoice posting, verify the actual environment.

Inspect:

- Installed QuickBooks product.
- Installed QuickBooks release.
- Installed QuickBooks architecture.
- PHP architecture.
- PHP COM extension availability.
- QuickBooks Desktop SDK installation.
- COM request processor registration.
- Supported qbXML versions.
- Windows session requirements.
- Company-file authorization requirements.

Use official Intuit QuickBooks Desktop SDK documentation.

Use official PHP COM documentation.

Do not invent SDK methods, qbXML elements, supported attributes, response fields, or transaction behavior.

Validate every implemented qbXML request against the appropriate SDK documentation.

The reference workbook's qbXML 13.0 requests are historical references, not automatic proof of compatibility.

Do not arbitrarily select a newer qbXML version without verifying support.

Create:

`docs/audits/QUICKBOOKS_COMPATIBILITY_AUDIT.md`

If QuickBooks is unavailable, implement a clearly separated mock transport for development.

Never represent mock responses as actual QuickBooks integration results.

Do not declare live integration operational without an actual authorized SDK connection.

---

## 14. QuickBooks Operation Restrictions

Permitted read operations, subject to verified SDK support:

- CompanyQueryRq
- CustomerQueryRq
- ItemQueryRq
- SalesOrderQueryRq
- InvoiceQueryRq
- InventorySiteQueryRq
- SalesTaxCodeQueryRq
- PreferencesQueryRq
- TxnDeletedQueryRq

The only approved accounting transaction creation operation is:

`InvoiceAddRq`

During Phase 2, accounting write operations must remain restricted to an explicitly authorized isolated development company.

If no isolated development company is available, do not execute actual invoice creation requests.

Prohibited operations:

- SalesOrderAddRq
- SalesOrderModRq
- InvoiceModRq
- TxnDelRq
- CustomerAddRq
- Item creation.
- Item modification.
- Inventory adjustments.
- Direct QBW file modification.
- Production invoice creation.

Do not use QuickBooks Online APIs.

Do not bypass QuickBooks integrated application authorization.

Implement a centralized QuickBooks operation allowlist.

Do not allow frontend requests to submit arbitrary qbXML directly to QuickBooks.

---

## 15. Company Identity Verification

Before synchronization or posting, validate the connected QuickBooks company.

Do not rely solely on the company display name.

Use the approved company-file path and available verified company identity information.

Development and production company configurations must be isolated.

Reject unexpected company-file connections.

Fail closed when the company identity cannot be established.

The application must not silently switch to whichever QuickBooks company file happens to be open.

Record company verification results in the integration logs.

---

## 16. Synchronization Engine

Implement:

- Initial synchronization.
- Manual incremental synchronization.
- Manual full resynchronization.
- Automatic targeted pre-posting refresh.

Synchronize datasets in dependency order:

1. Company information.
2. Customers.
3. Items.
4. Tax codes.
5. Inventory sites.
6. Sales Order headers and lines.
7. Invoice headers and lines.
8. Supported Sales Order and invoice relationships.
9. Deleted and modified transaction reconciliation.

Use supported QuickBooks query iterators and modification filters where appropriate.

Implement persistent synchronization checkpoints.

Use idempotent upserts.

Prevent duplicate synchronized records.

Preserve valid existing records when synchronization fails.

Update related headers and details consistently.

Advance synchronization checkpoints only after successful completion of the relevant synchronization scope.

Account for timestamp precision, checkpoint overlap, deleted transactions, inactive records, and interrupted synchronization.

Do not retrieve the entire historical transaction dataset during every ordinary synchronization.

Do not automatically repost historical invoices.

Provide progress reporting and diagnostic information.

---

## 17. FIFO Allocation Engine

Implement FIFO allocation as an independent PHP business logic service.

Input:

- Customer ListID.
- Exact PO number.
- Requested item ListID.
- Requested quantity.
- Invoice date.
- Eligible Sales Order lines.
- Applicable units of measure.

A Sales Order line is eligible only when:

- Customer matches exactly.
- PO matches exactly.
- Item matches.
- Transaction is not deleted.
- Sales Order is not closed.
- Source line is not closed.
- Available quantity is positive.
- Source transaction identifiers are valid.
- Units and other required transaction attributes are compatible.

Sort eligible lines according to approved deterministic FIFO rules.

Allocate the oldest eligible line first.

For each allocation, preserve:

- Original SO TxnID.
- Original SO TxnLineID.
- Source Sales Order reference.
- Source version information.
- Item ListID.
- Customer ListID.
- Original available quantity.
- Allocated quantity.
- Original rate.
- Original warehouse.
- Applicable tax reference.
- Unit of measure.
- Estimated amount.

Track total allocations across the entire draft.

Prevent repeated requested products from allocating the same source quantities more than once.

Do not automatically substitute products, warehouses, rates, customers, or PO numbers.

If requested quantities cannot be fully allocated, report the exact shortages and block invoice posting.

Offline allocations must be identified as provisional.

Do not assume local historical invoice totals provide sufficient proof of current QuickBooks fulfillment status.

---

## 18. Draft Management and State Machine

Implement the following draft lifecycle:

- Draft
- Allocated
- Ready
- Processing
- Posted
- Failed
- Verification Required
- Cancelled

Enforce valid state transitions on the backend.

Do not rely solely on frontend controls.

Processing, Posted, and Verification Required drafts must not be freely editable.

Any modification to customer, PO, products, quantities, or relevant transaction attributes must invalidate the previous allocation or review state.

Implement draft versioning to prevent stale requests.

Preserve draft data during connection failures and rejected QuickBooks requests.

Do not allow a posted draft to be submitted again.

A saved draft must not create a QuickBooks transaction or reserve Sales Order quantities automatically.

---

## 19. Mandatory Automatic Pre-Posting Refresh

Before creating an invoice, perform a live targeted QuickBooks refresh.

The refresh must evaluate the currently eligible Sales Order scope for the selected customer, PO, and requested items, including newly created or modified orders that could affect FIFO priority.

Do not refresh only previously allocated Sales Order IDs if doing so would miss newly eligible older orders.

Revalidate:

- Company identity.
- Customer.
- PO.
- Item references.
- Sales Order status.
- Source-line closure.
- Available quantities.
- FIFO ordering.
- Source rates.
- Inventory sites.
- Units of measure.
- Tax references.
- Relevant transaction compatibility.

Compare the refreshed allocation with the reviewed allocation.

If material differences exist:

- Stop posting.
- Recalculate the allocation.
- Display the differences.
- Require another review and confirmation.

If quantities are insufficient, block posting.

Do not silently submit a materially changed invoice.

Serialize local posting operations.

Recognize that external QuickBooks edits may still occur outside the local application's control.

Do not claim that a MySQL lock alone prevents all QuickBooks concurrency risks.

---

## 20. Invoice Creation and Sales Order Linking

Implement line-level Sales Order linking using the verified QuickBooks SDK LinkToTxn mechanism.

Validate the exact required qbXML structure and supported field combinations using official documentation.

Do not assume that all fields can be combined with LinkToTxn without restrictions.

Support:

- One Sales Order to one invoice.
- Multiple Sales Orders to one invoice.
- One Sales Order to multiple invoices.
- Partial Sales Order line fulfillment.
- Multiple rates for the same item.
- Multiple inventory sites where supported.

Enforce the same customer throughout and preserve each allocated line’s source PO.

Preserve source-line allocations.

Do not consolidate underlying posting lines if consolidation would destroy source transaction relationships or change pricing, tax, unit, or warehouse behavior.

Do not create an unlinked invoice as a workaround for a failed linked invoice request.

Use QuickBooks automatic numbering.

Retrieve and record the actual official QuickBooks invoice reference after creation.

Apply applicable QuickBooks tax and transaction configuration.

Do not hardcode VAT assumptions.

Unsupported transaction configurations must fail safely with an understandable diagnostic message.

---

## 21. Duplicate Invoice Prevention and Error Recovery

Treat duplicate prevention as a critical requirement.

Implement transaction recovery before enabling invoice creation.

Required protections:

- Unique persistent posting operation IDs.
- Database uniqueness constraints.
- Backend duplicate submission prevention.
- Frontend submission locking.
- Serialized integration worker.
- Persistent request payloads.
- Persistent response payloads.
- SDK-supported message recovery.
- Uncertain transaction detection.
- Startup recovery.
- Reconciliation before retrying.

Investigate and implement the supported QuickBooks Desktop SDK error-recovery mechanism, including message-set identifiers where applicable.

Persist the required recovery information before sending a write request.

Never blindly retry InvoiceAddRq when the previous request outcome is uncertain.

Distinguish:

- Request never submitted.
- Definitive QuickBooks rejection.
- Confirmed successful creation.
- Confirmed creation with local persistence failure.
- Unknown posting outcome.
- Reconciliation required.

A MySQL rollback cannot reverse an already created QuickBooks invoice.

Do not treat QuickBooks and MySQL as a single atomic database transaction.

Where necessary, use a recoverable persistent transaction workflow.

Preserve sufficient information to safely reconcile an interrupted request.

Block additional conflicting posting operations while relevant unresolved transactions exist.

---

## 22. Reconciliation Requirements

Implement reconciliation between:

- Requested quantities.
- Allocated quantities.
- Actual posted quantities.
- Original Sales Order rates.
- Posted rates.
- Source warehouses.
- Posted warehouses.
- Expected amounts.
- Actual QuickBooks amounts.
- Supported transaction relationships.
- Updated Sales Order fulfillment.

Distinguish estimated local totals from actual QuickBooks totals.

Account for tax, discounts, rounding, currency, units, and supported transaction configuration.

Do not assume all invoice totals are equal to a simple sum of quantity multiplied by rate.

Do not fabricate historical source-line relationships that are not returned by QuickBooks.

When the SDK only exposes transaction-level links or aggregate fulfillment information, document the verification limitation.

Retain original persisted allocation records for application-created invoices.

Classify reconciliation findings according to severity.

Do not automatically alter posted accounting transactions.

---

## 23. Security Without Login

Do not implement application authentication.

However, implement local application security.

Required safeguards:

- Bind Apache to 127.0.0.1.
- Restrict MySQL network exposure.
- Protect configuration and storage directories.
- Keep secrets outside the public document root.
- Use least-privilege database credentials.
- Use prepared statements.
- Implement CSRF protection.
- Validate request origins and allowed hosts.
- Use per-launch internal security tokens.
- Restrict WebView navigation.
- Prevent arbitrary external requests from invoking local accounting operations.
- Restrict raw qbXML access.
- Protect integration logs.
- Enforce single-instance behavior.
- Prevent unauthorized production configuration changes.

Do not confuse internal launch-token protection with a user-facing login system.

Do not store credentials, company files, sensitive transaction dumps, or recovery payloads in Git.

Do not claim individual employee accountability when the application has no user accounts.

---

## 24. Desktop Application Requirements

Prepare the desktop architecture so that the application can eventually be launched through a Windows shortcut.

The desktop launcher must:

- Check required services.
- Verify database availability.
- Enforce single-instance operation.
- Check schema compatibility.
- Open WebView2.
- Open the Dashboard directly.
- Restrict navigation to approved local application endpoints.
- Preserve existing data during shutdown.
- Support controlled error recovery.

The user should not need to manually open XAMPP, launch a browser, type localhost, open Excel, or execute PHP scripts.

Do not require administrator privileges for routine operation unless technically unavoidable and documented.

Do not terminate unrelated Apache, PHP, MySQL, or QuickBooks processes.

Do not automatically overwrite existing workstation services or configurations.

Prepare packaging resources during Build.

Do not install or deploy to production.

Do not claim the application is a fully functioning standalone executable unless the actual launcher and packaging have been implemented and verified.

---

## 25. Approved Project Directory Structure

Use the following logical structure:

- app/
  - Config/
  - Controllers/
  - Models/
  - Services/
  - QuickBooks/
  - Helpers/
- public/
  - index.php
  - api/
  - assets/
    - bootstrap/
    - bootstrap-table/
    - bootstrap-icons/
    - sweetalert2/
    - jquery/
    - css/
    - js/
- views/
  - layouts/
  - dashboard/
  - invoices/
  - drafts/
  - sales-orders/
  - master-data/
  - synchronization/
  - reconciliation/
  - activity-logs/
  - settings/
- database/
  - schema.sql
  - migrations/
  - seeds/
- workers/
  - quickbooks_worker.php
- desktop/
  - launcher/
  - installer/
- storage/
  - logs/
  - backups/
  - recovery/
- tests/
  - unit/
  - integration/
  - acceptance/
  - fixtures/
- docs/
  - audits/
  - SYSTEM_PLAN.md
  - BUSINESS_RULES.md
  - DATABASE_DESIGN.md
  - QB_INTEGRATION.md
  - ACCEPTANCE_CRITERIA.md
  - DEVELOPMENT_STATUS.md
  - CHANGELOG.md
  - BUILD_REPORT.md
- .env.example
- .gitignore
- README.md
- AGENTS.md

Adapt the physical structure only when necessary.

Document and justify any deviation.

---

## 26. Strict Implementation Milestones

Implement one milestone at a time in dependency order.

### B01 — Project Foundation

- Perform initial audit.
- Inspect the reference workbook.
- Establish project directories.
- Establish environment configuration.
- Establish coding standards.
- Establish documentation.
- Establish Git and ignore rules.

### B02 — Database Foundation

- Create logical and physical schema.
- Implement versioned migrations.
- Implement database connection.
- Implement environment safeguards.
- Implement integrity constraints.
- Document schema.

### B03 — Frontend Foundation

- Bundle approved dependencies.
- Create Bootstrap layout.
- Create navigation.
- Create Dashboard.
- Confirm no login interface exists.

### B04 — QuickBooks Connection

- Verify SDK compatibility.
- Implement transport interface.
- Implement COM connection.
- Implement company validation.
- Implement safe read-only verification.
- Implement separate mock transport.

### B05 — Master Data Synchronization

- Customers.
- Items.
- Tax codes.
- Inventory sites.

### B06 — Sales Order Synchronization

- Sales Order headers.
- Sales Order details.
- Fulfillment information.
- Closure and deletion handling.

### B07 — Invoice Synchronization

- Invoice headers.
- Invoice details.
- Supported transaction relationships.

### B08 — Registers

- Sales Order Register.
- Invoice Register.
- Master Data views.
- Server-side Bootstrap Table operations.

### B09 — Draft Management

- Create draft.
- Save draft.
- Reopen draft.
- Edit draft.
- Cancel draft.
- Draft state transitions.

### B10 — FIFO Allocation

- Eligibility rules.
- Deterministic ordering.
- Quantity allocation.
- Source-line mapping.
- Shortage detection.
- Decimal calculations.

### B11 — Invoice Review

- Allocation details.
- Source rates.
- Warehouse details.
- Estimated financial totals.
- Review state.

### B12 — Automatic Pre-Posting Refresh

- Live source-order validation.
- FIFO scope refresh.
- Material-change detection.
- Review invalidation.

### B13 — Persistent Job and Recovery Foundation

- Posting operation identifiers.
- Integration queue.
- Worker locking.
- Persistent request recovery.
- Duplicate prevention.
- Uncertain outcome handling.

### B14 — Linked Invoice Creation

- Verified InvoiceAdd request construction.
- Line-level linking.
- QuickBooks automatic numbering.
- Response parsing.
- Posting verification.

Do not enable B14 posting until B13 safeguards are operational.

### B15 — Reconciliation and Logs

- Quantity verification.
- Rate verification.
- Transaction links.
- Amount verification.
- Error classifications.
- Activity logs.

### B16 — Settings and Backup

- Company configuration.
- Connection diagnostics.
- Local backup.
- Controlled restore.
- Post-restore reconciliation safeguards.

### B17 — Desktop Runtime

- Native launcher.
- WebView2.
- Local service orchestration.
- Single-instance behavior.
- Packaging preparation.

### B18 — Build Completion

- Full implementation audit.
- Documentation reconciliation.
- Dependency review.
- Database migration review.
- Development status assessment.
- Build completion report.

Do not skip dependencies.

Do not declare a blocked milestone completed.

If an external dependency prevents a milestone from being verified, continue only with independent, safely implementable work and report the blocker.

---

## 27. Mandatory Continuous Modification Audit

Every modification must be audited.

This requirement applies to:

- PHP files.
- JavaScript files.
- CSS files.
- HTML templates.
- SQL files.
- Database migrations.
- Configuration files.
- Dependency files.
- Desktop launcher files.
- Installer resources.
- Test files.
- Documentation.
- File creation.
- File deletion.
- File renaming.
- File relocation.
- Database changes.
- Environment changes.

Before each modification:

1. Inspect the existing implementation.
2. Identify the affected functionality.
3. Identify dependent files and modules.
4. Identify potential regression risks.
5. Establish why the change is necessary.
6. Verify that the change complies with approved requirements.

After each modification:

1. Review the actual file diff.
2. Verify that the intended change was implemented.
3. Inspect related functionality.
4. Check for unintended changes.
5. Check for regression risks.
6. Run appropriate implementation-level validation.
7. Record the actual result.
8. Update the required documentation.

Do not audit only the files you intended to change.

Audit every file actually changed.

Use Git status, Git diff, Git diff --stat, and appropriate untracked-file inspection.

Do not rely exclusively on Git diff because newly created, untracked files may not appear in ordinary diffs.

Never conceal incidental changes.

Create milestone-specific audit reports:

`docs/audits/B01_BUILD_AUDIT.md`

`docs/audits/B02_BUILD_AUDIT.md`

Continue the same naming convention through B18.

Each report must contain:

- Milestone identifier.
- Date and time.
- Objective.
- Requirements addressed.
- Files inspected.
- Files created.
- Files modified.
- Files deleted.
- Database changes.
- Dependency changes.
- Configuration changes.
- Summary of actual modifications.
- Reason for each modification.
- Affected functionality.
- Potential regression impact.
- Validation commands executed.
- Validation results.
- Known limitations.
- Unresolved issues.
- Final milestone status.

If no database modifications occurred, explicitly state that.

If a validation command could not be executed, state that it was not executed.

Do not report assumed or fabricated test results.

---

## 28. Mandatory README.md Maintenance

README.md must always reflect the actual current implementation.

Create README.md if it does not exist.

Update README.md after every substantive implementation milestone, and whenever changes affect documented functionality, dependencies, setup, configuration, commands, database behavior, limitations, or operating procedures.

Do not wait until the end of the Build phase.

README.md must include:

1. Project overview.
2. Current development phase.
3. Current implementation status.
4. Approved technology stack.
5. System requirements.
6. Dependency requirements.
7. Project directory overview.
8. Development environment setup.
9. PHP configuration.
10. MySQL configuration.
11. Environment configuration.
12. Database migration instructions.
13. QuickBooks SDK setup.
14. QuickBooks authorization requirements.
15. Application startup instructions.
16. Desktop launcher instructions.
17. Implemented functionality.
18. Pending functionality.
19. Synchronization workflow.
20. Invoice creation workflow.
21. Backup and recovery procedures.
22. Security restrictions.
23. Production safeguards.
24. Known limitations.
25. Troubleshooting instructions.
26. Validation instructions.
27. Documentation references.
28. Current milestone.
29. Next authorized milestone.

README.md must not advertise unimplemented features as operational.

Clearly distinguish:

- Implemented.
- Verified.
- Partially implemented.
- Blocked.
- Not implemented.
- Not authorized.

Never include actual secrets or private production credentials.

---

## 29. Mandatory AGENTS.md Maintenance

AGENTS.md is the persistent repository instruction document for all future coding agents.

Create AGENTS.md if it does not exist.

Inspect AGENTS.md before beginning any work.

Update AGENTS.md after every substantive implementation milestone and whenever repository instructions, architecture, development procedures, safety restrictions, or project invariants change.

Do not wait until the end of the project.

AGENTS.md must document:

### Project Identity

- Project name.
- Project objective.
- Approved technology stack.
- Reference workbook.
- QuickBooks target version.

### Development Lifecycle

- Strict PLAN → BUILD → TEST → DEBUG → PRODUCTION sequence.
- Current phase.
- Current milestone.
- Authorized work.
- Prohibited work.
- Phase transition requirements.

### Approved Business Rules

- No login interface.
- Existing QuickBooks Sales Orders only.
- Exact customer identity and source PO preservation.
- FIFO allocation.
- Original source rates.
- Original inventory sites.
- Insufficient quantity blocks posting.
- QuickBooks automatic numbering.
- Local invoice drafts.
- QuickBooks printing.
- Single workstation.
- Manual synchronization.
- Automatic pre-posting refresh.
- Offline draft preparation.

### Architecture Rules

- PHP business logic.
- MySQL database.
- Approved frontend dependencies.
- Desktop architecture.
- QuickBooks integration transport.
- Separation of responsibilities.

### Transaction Safety Rules

- No unlinked invoice fallback.
- No duplicate posting.
- No blind retry.
- Persistent error recovery.
- Company identity verification.
- Pre-posting refresh.
- Immutable posted transactions through this application.
- Strict accounting operation allowlist.

### Database Safety Rules

- Environment isolation.
- No production access during development.
- No hardcoded production USE statements.
- No destructive SQL without authorization.
- Versioned migrations.
- Verified database targets.

### Repository Rules

- Preserve unrelated user modifications.
- Inspect before editing.
- Avoid unnecessary refactoring.
- Do not introduce undocumented dependencies.
- Audit every modification.
- Maintain documentation.
- Record validation evidence.
- Never fabricate completion status.

### Validation Rules

- Required syntax checks.
- Required implementation-level checks.
- Applicable validation commands.
- Formal testing phase restrictions.
- Error and limitation reporting.

### Completion Rules

- Milestone completion requirements.
- Required audit reports.
- README.md update requirements.
- AGENTS.md update requirements.
- Changelog update requirements.
- Phase transition restrictions.

Do not weaken or remove approved safety rules when updating AGENTS.md.

If existing AGENTS.md instructions conflict with the approved plan, document the conflict and reconcile the instructions without silently overriding user requirements or stronger safety controls.

Keep AGENTS.md authoritative, accurate, concise enough to be usable, and consistent with the actual repository.

---

## 30. Mandatory Documentation Maintenance

Maintain the following documents throughout Build:

### docs/SYSTEM_PLAN.md

The finalized approved system plan.

Do not silently revise approved business requirements.

### docs/BUSINESS_RULES.md

The authoritative business rule specification.

Reference the approved BR identifiers.

### docs/DATABASE_DESIGN.md

Database tables, fields, indexes, constraints, relationships, migrations, and data ownership.

### docs/QB_INTEGRATION.md

SDK compatibility, connection handling, qbXML operations, posting restrictions, recovery behavior, and verified limitations.

### docs/ACCEPTANCE_CRITERIA.md

The approved formal test baseline for Phase 3.

Do not mark formal acceptance tests as passed merely because development checks succeeded.

### docs/DEVELOPMENT_STATUS.md

Current phase, milestone progress, completed work, blockers, outstanding work, and phase readiness.

### docs/CHANGELOG.md

Chronological record of substantive changes.

For each entry, include:

- Date.
- Phase.
- Milestone.
- Added.
- Changed.
- Fixed.
- Removed.
- Database changes.
- Dependencies changed.
- Documentation updated.
- Validation status.

### docs/BUILD_REPORT.md

Consolidated Build completion assessment.

Maintain these documents as implementation progresses.

All documentation must remain consistent with the actual codebase.

Do not allow README.md, AGENTS.md, DEVELOPMENT_STATUS.md, and CHANGELOG.md to contradict one another.

---

## 31. Git and Change Management Rules

Before modifying files, inspect Git status.

Preserve unrelated existing modifications.

Do not use:

- git reset --hard
- git clean -fd
- destructive checkout operations
- force push
- history rewriting

Do not automatically commit or push changes unless explicitly authorized.

Do not change repository remotes without authorization.

Do not include secrets, database dumps, customer records, company files, or confidential accounting payloads in Git.

If the repository is not initialized, document that condition and establish a safe change-tracking approach.

Every substantive modification must be traceable to an approved requirement or documented technical necessity.

---

## 32. Implementation-Level Validation

During Build, perform relevant implementation checks.

Examples:

- PHP syntax validation.
- JavaScript syntax validation.
- Configuration validation.
- SQL migration inspection.
- Database constraint validation.
- Decimal calculation checks.
- FIFO unit checks.
- Request construction checks.
- XML parsing checks.
- Mock integration smoke checks.
- Local API validation.
- Frontend rendering checks.
- Desktop launcher smoke checks.
- Security configuration checks.

Use isolated fixtures and approved development environments.

Do not execute destructive tests against production.

Do not report actual QuickBooks integration success based solely on mock responses.

Do not transition into the formal Test phase.

If implementation defects are discovered, correct them within the current Build milestone and record the modifications.

Do not postpone obvious implementation defects merely because the formal Debug phase occurs later.

---

## 33. Milestone Completion Gate

A milestone may only be marked completed when:

- Required functionality has been implemented.
- Changes comply with approved requirements.
- Relevant files have been inspected.
- Actual modifications have been audited.
- Applicable implementation checks have been executed successfully.
- Known limitations have been recorded.
- README.md has been updated.
- AGENTS.md has been updated.
- CHANGELOG.md has been updated.
- DEVELOPMENT_STATUS.md has been updated.
- The milestone audit report has been completed.
- No unresolved critical defect invalidates the milestone.

If these conditions are not satisfied, use one of the following statuses:

- Not Started
- In Progress
- Implemented — Not Verified
- Partially Implemented
- Blocked
- Completed

Do not mark work Completed simply because source files exist.

---

## 34. Mandatory Post-Milestone Report

After each milestone, provide a concise but complete report using the following structure:

### Milestone

Identifier and title.

### Objective

What the milestone was intended to accomplish.

### Implementation Summary

What was actually implemented.

### Files Created

Exact paths and purposes.

### Files Modified

Exact paths and reasons.

### Files Deleted or Renamed

Exact paths and reasons, if applicable.

### Database Changes

Exact database target, migrations, affected tables, and verification evidence.

### Dependencies and Configuration

Actual changes and justification.

### Modification Audit

Summary of reviewed differences and unintended-change checks.

### Validation Executed

Exact commands and actual results.

### Documentation Updated

Explicitly report the status of:

- README.md
- AGENTS.md
- CHANGELOG.md
- DEVELOPMENT_STATUS.md
- Applicable technical documentation
- Milestone audit report

### Risks and Limitations

Known issues, unavailable dependencies, unverified behavior, and blockers.

### Milestone Status

Provide an evidence-based status.

### Next Milestone

Identify the next dependency-appropriate Build milestone.

Remain within Phase 2.

---

## 35. Final Phase 2 Build Completion Report

After all Build milestones have been addressed, create or update:

`docs/BUILD_REPORT.md`

Also create:

`docs/audits/FINAL_BUILD_AUDIT.md`

Perform a comprehensive repository-wide audit.

The final report must contain:

1. Executive summary.
2. Approved scope.
3. Requirements traceability matrix.
4. Completed milestones.
5. Partially completed milestones.
6. Blocked milestones.
7. Implemented application modules.
8. Missing functionality.
9. All files created.
10. All files modified.
11. All files deleted or renamed.
12. Database schemas and migrations.
13. Database execution history.
14. Dependency inventory.
15. Configuration changes.
16. QuickBooks compatibility results.
17. Actual QuickBooks connection verification status.
18. Mock integration verification status.
19. FIFO implementation assessment.
20. Sales Order linking implementation assessment.
21. Invoice numbering implementation assessment.
22. Duplicate prevention assessment.
23. Error recovery assessment.
24. Reconciliation assessment.
25. Desktop launcher assessment.
26. Security assessment.
27. Validation commands and actual results.
28. Known defects.
29. Known limitations.
30. Unresolved dependencies.
31. Documentation completeness.
32. Production safety assessment.
33. Recommendations for Phase 3.
34. Final Build readiness declaration.

The requirements traceability matrix must map each approved business rule to its implementation files, validation evidence, and current status.

Do not claim production readiness during Build.

---

## 36. Final Readiness Declaration

At the end of Phase 2, explicitly report:

- PLAN STATUS
- BUILD STATUS
- FORMAL TEST STATUS
- DEBUG STATUS
- PRODUCTION STATUS
- QUICKBOOKS CONNECTION STATUS
- LINKED INVOICE CREATION STATUS
- DUPLICATE PREVENTION STATUS
- TRANSACTION RECOVERY STATUS
- DATABASE MIGRATION STATUS
- DESKTOP APPLICATION STATUS
- DOCUMENTATION STATUS
- PRODUCTION POSTING STATUS

Use accurate descriptions such as:

- Completed.
- Implemented but not verified.
- Verified in mock environment only.
- Verified in isolated development environment.
- Blocked.
- Not started.
- Not authorized.
- Not ready.

Production posting must remain disabled.

Do not use a successful syntax check as evidence that accounting transactions are correct.

Do not use successful mock integration as evidence that live QuickBooks integration works.

Do not declare Build complete if critical required functionality remains unimplemented or unverified to the required Build standard.

---

## 37. Prohibited Development Behavior

Strictly prohibit:

- Scope creep.
- Unnecessary frameworks.
- Unnecessary redesign.
- Login functionality.
- Unauthorized database modifications.
- Live production invoice creation.
- Direct QBW modification.
- Destructive SQL without authorization.
- Silent business rule changes.
- Hardcoded financial assumptions.
- Hardcoded production credentials.
- Unlinked invoice fallback.
- Blind transaction retries.
- Fabricated test results.
- Fabricated SDK compatibility.
- Concealed errors.
- Undocumented dependencies.
- Undocumented file modifications.
- Incomplete audit reports.
- Outdated README.md.
- Outdated AGENTS.md.
- Premature completion declarations.
- Automatic progression to another development phase.

---

## 38. Official Documentation References

Use authoritative documentation when implementing or verifying technical behavior:

QuickBooks Desktop SDK:

https://developer.intuit.com/app/developer/qbdesktop/docs/get-started/

QuickBooks InvoiceAdd:

https://developer.intuit.com/app/developer/qbdesktop/docs/api-reference/qbdesktop/invoiceadd

QuickBooks SalesOrderQuery:

https://developer.intuit.com/app/developer/qbdesktop/docs/api-reference/qbdesktop/salesorderquery

PHP COM:

https://www.php.net/manual/en/book.com.php

PHP PDO:

https://www.php.net/manual/en/book.pdo.php

MySQL:

https://dev.mysql.com/doc/refman/8.4/en/

Bootstrap:

https://getbootstrap.com/

Bootstrap Table:

https://bootstrap-table.com/

Bootstrap Icons:

https://icons.getbootstrap.com/

SweetAlert2:

https://sweetalert2.github.io/

Microsoft WebView2:

https://learn.microsoft.com/en-us/microsoft-edge/webview2/

Do not rely on undocumented integration behavior when financial transaction correctness depends on it.

---

## 39. Final Execution Instruction

Begin Phase 2 — BUILD professionally and systematically.

Start with B01 — Project Foundation and Mandatory Initial Audit.

Before implementation, inspect the working directory, repository, available reference workbook, existing documentation, and development environment.

Establish README.md and AGENTS.md as mandatory continuously maintained repository documents.

Proceed through the approved Build milestones sequentially and in dependency order.

Audit every actual modification.

Keep implementation simple and functional.

Preserve all approved business requirements.

Maintain complete documentation throughout development.

Perform only authorized implementation-level validation.

Do not interact with production databases or create live production QuickBooks invoices.

If a critical safety condition cannot be verified, stop the affected operation and report the blocker.

Once Phase 2 is complete or no further safe implementation progress is possible, provide the complete Build report, final modification audit, documentation status, and evidence-based readiness assessment.

Strictly stop at the end of Phase 2.

Wait for explicit authorization before beginning Phase 3 — TEST.
