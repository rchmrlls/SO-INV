# Integration modes

## Actual cache configuration • 18 December 2026

Run `desktop\Start-Actual.cmd`. Its PowerShell child checks the host, MySQL 8.4.13 installation, configuration, server UUID, data directory, process and listener. It reads the existing user DPAPI credential and ignored `desktop/actual.local.json` containing the approved path, display and legal names, path and identity SHA-256 pins and MySQL pins. Keep this file private. The selected development file is Test-SO-Inv.qbw on D. The desktop checks its recorded identity against the verified company row and completed import. Opening cached records does not attest to the currently open QBW.

Process settings use APP_ENV=development, MET_MODE=sdk, QB_ENABLE_READS=0, QB_DEV_PATH, QB_APPROVED_PATH_SHA256 and QB_IDENTITY_SHA256. The helper clears MET_MOCK_SET, QB_SDK_ACCESS and MET_APPROVED_INVOICE_SHA256. MySQL uses met_so_invoice_dev at 127.0.0.1 port 3307. MET.exe sets MET_RUNTIME, supplies the private launch token to loopback Apache and starts the serialized CLI worker with the COM extension available. No COM session starts at launch. HTTP connections stay read-only. The launch-specific DB_CHANGE_RECORD separates encrypted commands between sessions. BACKUP_DIR and BACKUP_KEY_HEX come from the private workstation profile and DPAPI. Keep the initial backup, consumed review evidence and recovery journals in place.

Only the exclusive worker handles explicit commands from the current launch. Saving uses no SDK. Retrieval, review, posting and recovery require the open, approved development company and verified grant. Reviews expire after ten minutes or a restart. An accepted confirmation is consumed even if revalidation fails. Review again only after checking the saved job status. Never replay an uncertain operation. Close normally after the worker returns.

Use `desktop\Start-Mock.cmd` separately. It explicitly selects MET_MODE=mock and MET_MOCK_SET=desktop. Never copy its company marker into actual configuration. No automatic fallback. The actual launcher does not start MySQL, sync on launch or resume abandoned commands. See the [workflow](../README.md).

## 18 December 2026 • First linked development invoice verified

The single attended write authorization is consumed. Preserve the verified request, allocation and recovery evidence. Never replay it. General posting remains disabled. See the [MVP report](audits/MVP_COMPLETION_REPORT.md).

## 17 December 2026 • Actual initial synchronization

One attended read-only session passed the pinned identity and permission gates, retrieved all seven datasets and closed successfully. No additional SDK session is authorized. Investigate the stored exceptions before relying on the cache. [Import report](audits/BC07_ACTUAL_INITIAL_SYNCHRONIZATION_REPORT.md) · [Reconciliation](audits/BC07_ACTUAL_SOURCE_CACHE_RECONCILIATION.md)

## 17 December 2026 • BC07 actual MySQL transaction validation

Only the database side received actual transaction validation. QuickBooks remained disconnected. Retain BC06 controls and require fresh permission for one attended read-only full import with separate approval for scoped local writes. [Actual MySQL validation](audits/BC07_ACTUAL_MYSQL_TRANSACTION_VALIDATION.md)

## 17 December 2026 • BC07 synchronization reliability

Full and incremental reads enforce read-only scope and retain the original path, name, version and preference checks. Supply private BACKUP_DIR and BACKUP_KEY_HEX. Stop on unverified publication or cleanup. No SDK session authorized here. [Implementation and validation](audits/BC07_SYNCHRONIZATION_RELIABILITY_IMPLEMENTATION.md)

## 17 December 2026 • BC07 preflight

The BC06 key is absent from all 20 scoped tables. Verify again under lock. Preserve the previous running job and its six progress rows. Do not treat an interrupted commit as a confirmed rollback. No session authorized. [Preflight](audits/BC07_PREFLIGHT_VERIFICATION.md) · [Plan](audits/BC07_SYNCHRONIZATION_EXECUTION_PLAN.md)

## 17 December 2026 • BC06 attended verification passed

The current administrator verified the open company and no existing client entry. One live read-only CompanyQuery passed. Ticket preferences matched and attended-only consent was confirmed separately. The authorization to execute is consumed. Keep mock defaults and obtain fresh approval for future sessions. [Stage evidence](audits/BC06_REPLACEMENT_COMPANY_VERIFICATION.md).

## 17 December 2026 • BC06 clean restart preparation

Only the latest privately designated file is eligible. Prepare a single attended read-only CompanyQuery with independently sourced names and a pinned path. No execution authorized. An inherited grant requires administrator review even if no prompt appears. Optional unattended mode cannot attest to the login setting. [Preparation](audits/QB_CLEAN_RESTART_PREPARATION.md) · [Verification](audits/BC06_REPLACEMENT_COMPANY_VERIFICATION.md)

## 16 December 2026 • BC06 and BC07 status

The original file's approved attended read/write request superseded the earlier proposal below. `QB_SDK_ACCESS` must explicitly be `read-only` or `read-write` in the authorized process. Leave it empty with reads disabled by default. The worker applies preferences after OpenConnection2 and checks ticket grants, runtime and both company names before allowing other queries. Optional unattended mode requires independent confirmation that automatic login is off. Never transfer settings to the replacement. Hold all reads and keep MySQL stopped. [Actual integration audit](audits/BC06_BC07_ACTUAL_INTEGRATION_AUDIT.md).

The replacement was independently pinned for a single attended read-only attempt with PutIsReadOnly(true), unattended Optional and personal data NotNeeded. BeginSession failed at 15:02 with HRESULT 80020009 and SDK 80042580. QuickBooks requires first-time administrator approval. It closed the connection without issuing a ticket. No identity response, effective grant or further request.

## BC06 authorization scope

Use **MET SO-INVOICE Development** only on the approved isolated company. The proposed BC06–07 scope is read-only, attended while the company is open, with no access to the SDK's special personal-data fields. It still permits access to confidential business records. Keep all credentials, paths, identifiers and diagnostic records private.

| Preference | Meaning and evidence to verify |
| --- | --- |
| `PutIsReadOnly(true)` | QuickBooks should enforce read-only access in addition to the existing PHP query allowlist. Require `GetIsReadOnly(ticket)` and `WasAuthPreferencesObeyed(ticket)` to be true. |
| `PutPersonalDataPref(pdpNotNeeded)` | Exclude protected fields such as SSNs and card numbers. Check `GetPersonalDataPref(ticket)` for `pdpNotNeeded` (3). |
| `PutUnattendedModePref(umpOptional)` | No requirement for automatic login. The administrator must grant access only while this company is open. Check `GetUnattendedModePref(ticket)` and confirm the selection separately. Optional (2) alone cannot establish the checkbox state. |

Intuit documents the [pre-session settings](https://static.developer.intuit.com/resources/QBSDK_ProGuide.pdf#page=38) and returned [personal-data](https://static.developer.intuit.com/resources/QBSDK_ProGuide.pdf#page=549) and [unattended-mode](https://static.developer.intuit.com/resources/QBSDK_ProGuide.pdf#page=550) preferences. The installed interop also defines umpNotNeeded (3), but the [setter reference](https://static.developer.intuit.com/resources/QBSDK_ProGuide.pdf#page=555) documents only Optional and Required. Do not treat an enum alone as proof of attended-only consent.

A [read-only grant blocks writes](https://static.developer.intuit.com/resources/QBSDK_ProGuide.pdf#page=460), including a linked invoice. Read/write access would permit a broader range of operations under the user's QuickBooks rights. Any future change requires separate project approval and [administrator reauthorization](https://static.developer.intuit.com/output_html/qbdesktop/docs/develop/connections-sessions-and-authorizations.html). A grant by itself never activates posting.

For a supervised session, verify the approved file under F2 and dismiss all dialogs. Have the administrator sign in on that company and inspect the prompt. Confirm the exact application, read-only wording, attended selection and no sensitive data. Decline any mismatch. Leave existing entries intact. Verify the returned filename, version list, effective preferences and a single CompanyQuery response with both expected names before business reads. Stop on failure, preserve evidence and never retry automatically.

## BC06 • current status on 16 December 2026

The [resumed checks](audits/QB_CONNECTION_VERIFICATION.md) on a newly confirmed test file stopped before a ticket. The local SDK recorded a blocking dialog (`8004051F`), then first-time approval required (`80042580`) after the user closed dialogs and authorized another check. The identical outer COM exception `80020009` cannot distinguish those conditions. This resolves the current approval question. It does not establish the cause on the older file. [Source, identity and upgrade analysis](audits/EXISTING_QB_AUTHORIZATION_ANALYSIS.md).

The CLI and SDK worker use [SdkError](../app/QuickBooks/SdkError.php) for fixed, stage-specific messages. Numeric codes are included when supplied. Plain message matching can suggest a cause without claiming a code. The UI checks the same job up to 80 times at 250 ms intervals plus request time. A pending result calls for checking Synchronization. There is no second SDK submission. No automatic log scraping or exception export in the application. Keep SDK access suspended until administrator review and explicit resumption.

## Workbook replacement

**16 December 2026 • Phase 2 BUILD.** Reuse the installed local SDK components. Keep the desktop client's own name and plan for QuickBooks company administrator approval on the pinned development file unless a matching grant for this client already exists. The [source and authorization audit](audits/QB_AUTHORIZATION_REVIEW.md) records the evidence and limits. No live verification or implementation change.

| Setting | Excel VBA | PHP CLI worker |
| --- | --- | --- |
| ProgID | `QBXMLRP2.RequestProcessor` | Same, local COM with UTF-8 conversion |
| Connection | `OpenConnection2("", "MET QuickBooks Invoice Add-on", 1)` in four paths. A separate test uses `C3 Diagnostic`. | `OpenConnection2('', 'MET SO-INVOICE Development', 1)` |
| Session | `BeginSession("", 2)` uses the open file. | `BeginSession($path, 2)` requires a pinned canonical path. The worker then checks the returned filename, qbXML support and company identity. |
| Authorization | No explicit preferences or flags. | No explicit preferences or flags. The local query allowlist blocks writes. |

Neither uses plain `OpenConnection`. Both specify local QuickBooks (1) and accept either single-user or multi-user file mode (2). Neither value grants permissions. Intuit [uses the application name for identification](https://static.developer.intuit.com/resources/QBSDK_ProGuide.pdf#page=558) and [warns that renaming can create another entry](https://static.developer.intuit.com/resources/QBSDK_ProGuide.pdf#page=487). Neither the empty AppID nor common COM registration conveys consent. No supported grant transfer was found for this replacement.

**Before any future consent request**, review a separately authorized change to request and verify QuickBooks read-only access, attended only, without personal data. The [standard attended choice](https://quickbooks.intuit.com/learn-support/en-us/help-article/security-access/block-applications-accessing-quickbooks-company/L7JM4Ms8o_US_en_US) can grant modification rights. Stop if the prompt or effective rights exceed the approved scope. [Ongoing authorization](https://static.developer.intuit.com/output_html/qbdesktop/docs/develop/connections-sessions-and-authorizations.html) can avoid repeated administrator logins while the file is open. Changes to privileges can require renewed consent. Preserve the [deferral](QB_DEFERRED_INTEGRATION.md), company pins and disabled posting.

## Runtime modes

15 December 2026 • Authorization deferred. Follow [the deferred register](QB_DEFERRED_INTEGRATION.md). No BeginSession until the user resumes integration. Keep production posting disabled.

- MET_MODE=mock selects a synthetic company derived from MET_MOCK_SET. The stable desktop scope and random check scopes use reserved keys and separate path markers. Configuration rejects SDK path, identity, pin or enabled reads. The worker cannot instantiate Desktop in this mode. The UI never supplies company identity, connection mode, XML, rates, sites or transaction numbers.
- MET_MODE=sdk with no mock set is required for real reads. Keep QB_ENABLE_READS=0 while deferred. Explicitly pinned configuration and administrator approval are required later. Unspecified mode preserves legacy offline checks with SDK reads disabled. A disabled connection does not switch to synthetic data.
- Both modes share Sync, Cache, Drafts, Review, Fifo and Refresh. The mock worker uses the linked builder on the original request ID and stores evidence before the simulated exchange. Only completed jobs affect synthetic balances. A full sync rebuilds from those jobs. Synthetic queries can return a full snapshot for incremental requests. Scripted fixtures still exercise paging, modified and deleted records.
- Only mock operations can enter the simulated completion path. It checks the exact original request, matching SIM- identity, details, links and fulfillment and commits the draft, evidence references, cache and completion together. A lost reply uses the separate simulated processor reply and an empty status probe. No resend. A completely missing response stays blocked. No Desktop recovery or clearing. Synthetic documents use exempt cases, whole-number source rates and PHP currency. No inference about real tax behavior.

## Desktop SDK reference

[SDK guide](https://static.developer.intuit.com/qbSDK-current/doc/pdf/QBSDK_ProGuide.pdf) chapters on linking (p.251) and error recovery (pp.406–410), [InvoiceAdd](https://developer.intuit.com/app/developer/qbdesktop/docs/api-reference/qbdesktop/invoiceadd), [SalesOrderQuery](https://developer.intuit.com/app/developer/qbdesktop/docs/api-reference/qbdesktop/salesorderquery), [PHP COM](https://www.php.net/manual/en/book.com.php). Intuit dynamic pages returned a loading shell. Use installed Intuit US XSD to check syntax and require independent company verification before activation. See audits/QUICKBOOKS_COMPATIBILITY_AUDIT.md.

Phase 2 has no authorized live target. Permit only allowlisted reads after explicit isolated configuration. InvoiceAdd is restricted to offline simulation. No other accounting writes or unlinked fallback.

The [Request Processor API](https://static.developer.intuit.com/resources/QBSDK_ProGuide.pdf#page=547) supplies the current filename and QBXMLVersionsForSession. Require exact US 13.0 support. Set QB_DEV_PATH outside the web tree and pin QB_IDENTITY_SHA256 from independent approved evidence as SHA-256 of PHP strtolower(realpath(path)), CompanyName and LegalCompanyName separated by LF, no final newline. Require nonempty names. This cannot distinguish a replaced file with identical metadata. Verify file custody separately. Database company key is this digest. COM session opens only from the CLI worker. No raw XML endpoint. The installed Intuit qbxmlops130.xsd checks development requests in tests/integration/xml.php. Mock transport is CLI only.

Manual reads run company, all master lists, orders, invoices with lines and transaction links, then deletions. Full scans mark absent rows after last page. Incremental transaction reads overlap five minutes from the previous scope start in UTC. Restart interrupted scopes from their prior checkpoint. All seven datasets and their checkpoints now publish in one transaction. A second connection writes progress without exposing uncommitted availability. An interruption rolls back the current import. Missing master references stop the page. No scheduled synchronization. In US qbxml130.xsd InvoiceRet lacks TotalAmount. Display returned subtotal and SalesTaxTotal separately and leave amount unknown pending supported company-specific verification. No inferred source line IDs. Group and special transaction handling remains incomplete.

A dedicated CLI worker holds a connection-scoped MySQL advisory lock. Polling consumes user requests only. A post job can only be simulated from CLI. The SDK guide chapter 31 describes a new 24-character message ID, equal old/new IDs for a status check, and old ID alone for clearing state. Generate only a status probe, never resend a write. Missing recovery evidence including status 9002 requires investigation. Live probe and clearing are disabled pending authorized verification. No automatic resolution. Preserve request and response records after interruption. A rollback cannot undo a QuickBooks transaction.

Simulation emits InvoiceLineAdd with Quantity before LinkToTxn (TxnID and TxnLineID). No ItemRef, RefNumber, rate, site, tax or unit override. XSD structure alone cannot verify inherited values, duplicate source lines, multiple sites, discounts, tax preferences or auto numbering. Never enable this path as a live adapter. Only explicit error 3000 with no InvoiceRet and successful message-set status is classified as rejected. Unknowns and incomplete local confirmations stay locked. Confirmed mock response including official-style number stays in the response log for reconciliation. No actual invoice has been created.

## BC05 identity preflight

Require QB_APPROVED_PATH_SHA256 as an independently provisioned SHA-256 of the lowercased canonical Windows file path before COM creation. Reject a noncanonical path. After BeginSession compare the actual filename and company identity hash before any dataset query. Never use an empty or merely active filename. The allowlist also rejects recovery attributes on normal query envelopes. See [Intuit connections and authorizations](https://static.developer.intuit.com/output_html/qbdesktop/docs/develop/connections-sessions-and-authorizations.html) and [BeginSession](https://static.developer.intuit.com/resources/QBSDK_ProGuide.pdf#page=543).

Use the SDK Invoiced and Quantity fields, order and line IsManuallyClosed and IsFullyInvoiced flags. Local remaining quantity is Quantity minus Invoiced. A missing fulfillment value never supplies availability. Review availability remains provisional until the entire targeted scope passes independent live checks.

BC10 • With an authorized read configuration, `php workers/check_review.php <draft> <version>` checks an idle queue and a Ready version under the worker lock. It reads the customer scope and may update local review evidence. No send capability or cached clearance. Automatic live refresh remains unverified.

BC11–12 • The worker verifies persisted send evidence at startup under the connection lock. See [duplicate controls](audits/DUPLICATE_PREVENTION_AUDIT.md) and [recovery boundaries](audits/SDK_ERROR_RECOVERY_AUDIT.md). No live recovery request, retry or clearing is enabled.
