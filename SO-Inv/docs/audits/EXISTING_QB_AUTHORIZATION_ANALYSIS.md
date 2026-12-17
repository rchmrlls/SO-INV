# Existing QuickBooks authorization analysis • BC06

16 December 2026 • Phase 2 BUILD • BR-001, BR-011, BR-013 and plan §§13–15

**Decision.** The selected isolated company requires first-time QuickBooks administrator consent for **MET SO-INVOICE Development**. The second controlled attempt returned that specific reason. The existing processor works through OpenConnection2. Retain it, direct PHP COM and qbXML. No supported procedure was found to assign either workbook permission to the replacement. Do not change the application name to gain access.

## What the five reported entries establish

The user reported application access enabled globally and five allowed rows on the open file. The supplied attachment was text. No screenshot details beyond that account, administrator settings or certificate properties were inspected. The user later reported that the PHP client had permission. The [processor evidence](QB_CONNECTION_VERIFICATION.md) supersedes that assumption for this caller and target.

| Reported label | Rows | Certificate status | What can be attributed |
| --- | ---: | --- | --- |
| MET QuickBooks Invoice Add-on | 2 | Both Valid | Same display name as the four ordinary VBA call sites. Neither row can be assigned to the current workbook. |
| C3 Diagnostic | 1 | Valid | Also a label in testQB. A matching label alone cannot identify the caller. |
| C3 QuickBooks Bridge | 1 | None | No matching application name at the inspected VBA or PHP connection sites. |
| QBSI | 1 | None | No matching application name at those sites. |
| MET SO-INVOICE Development | 0 listed | Unknown from the list | Both PHP attempts logged an unsigned caller and the correct name. The second required first access approval. |

Two rows establish two displayed entries. They do not identify distinct executables, signers, certificates, versions, creation events, workbook copies or grants beyond the reported access flags. Four VBA callers use the same constant value. That count cannot explain the two rows. If provenance is later needed, the administrator can compare visible publisher, certificate validity, permission scope and automatic-login options in [Integrated Applications → Company Preferences → Properties](https://quickbooks.intuit.com/learn-support/en-us/help-article/security-access/block-applications-accessing-quickbooks-company/L7JM4Ms8o_US_en_US) against contemporaneous release records without editing anything or exporting identifiers. Neither Excel entry needs to be removed.

## Source comparison

Re-read the project workbook as a ZIP in memory and decoded the VBA compound streams with Node. All 36 module entries matched. The workbook SHA-256 stayed `52C69D5873BCDE71949EC70E13011FFCC354B5CC24E9F0723DC15B0A531F9125`. No macros, Excel automation or workbook writes. The [earlier review](QB_AUTHORIZATION_REVIEW.md) lists exact call and cleanup line numbers including module attributes.

| VBA caller | Create / open / begin lines | Request and cleanup |
| --- | --- | --- |
| modQBConnection.QB_TestConnection | 33 / 36 / 43 | Connection only. End 68, close 73. |
| modQBRequest.QB_SendRequest | 37 / 40 / 47 | ProcessRequest 53. End 73, close 77. |
| modQBAllSalesOrders.QB_GetAllSalesOrders | 89 / 91 / 97 | ProcessRequest 126. End 241, close 245. |
| modQBAllInvoices.QB_GetAllInvoices | 195 / 197 / 203 | ProcessRequest 245. Shares ticket with modQBDeletedInvoices.QB_ProcessDeletedInvoices at its line 50. End 392, close 396. |
| testQB.TEST_SO_2590_DIRECT_QB | 10 / 12 / 16 | Separate diagnostic identity. ProcessRequest 30, end 34, close 35. |

| Aspect | Excel | PHP |
| --- | --- | --- |
| Binding | Late-bound qbRP As Object via CreateObject, string qbTicket | CLI COM object, local server argument null, code page 65001, nullable string ticket |
| Interface | QBXMLRP2.RequestProcessor automation via IDispatch | Same. Installed CLSID matches RequestProcessor3Class. Interop metadata lists IRequestProcessor3 through 6. OpenConnection2 appears on IRequestProcessor4 and later. Neither client explicitly selects a numbered interface or uses QBFC. |
| Names and AppID | MET QuickBooks Invoice Add-on, except C3 Diagnostic. Empty AppID. | MET SO-INVOICE Development. Empty AppID. |
| Signing | No VBA signature part seen in ZIP. Excel has PE certificate data. A Valid row does not identify a workbook signature. | php.exe lacks embedded PE certificate data. The SDK reported no Authenticode signature during these calls. No certificate substitution or validation of Excel's trust chain. |
| Connection | No plain OpenConnection. OpenConnection2 with empty ID, name and localQBD (1). | Same parameters except own name. Both opens returned. |
| File mode | BeginSession with empty filename and qbFileOpenDoNotCare (2) uses the current file. | Same mode with explicit canonical filename after independent SHA-256 pin check. Either single-user or multi-user mode is acceptable. |
| Permissions | No explicit AuthPreferences or flags. | Same. Application enforces one allowlisted query per exchange. It does not request a QuickBooks read-only grant. |
| Requests | qbXML 13.0 in modQBRequest 108, bulk builders 306 and 476, testQB 20. ProcessRequest takes ticket and request XML. | Xml::envelope emits 13.0. After checking the session filename, Desktop requires 13.0 in QBXMLVersionsForSession before CompanyQuery. Validates both returned names with the path digest before business reads. |
| Context | Excel 16 x64 interactive host. Prior user's elevation and account unknown. | PHP 8.2.35 x64 CLI with com_dotnet. Direct check in the interactive session with one responsive Enterprise 24.0 R22 window. Normal worker is a launcher child, separate from Apache. Both COM registry views resolve to the processor. |
| Errors and cleanup | Main routines branch to cleanup with error suppression there. QB_SendRequest saves and raises the error again. Diagnostic cleanup is straight-line. | Constructor closes on session failure. EndSession needs a ticket. CloseConnection runs in finally. Worker and CLI now provide sanitized SDK explanations. |

## Migration and error analysis

Intuit [identifies applications by name and checks signatures](https://static.developer.intuit.com/resources/QBSDK_ProGuide.pdf#page=558). [Application revisions](https://static.developer.intuit.com/resources/QBSDK_ProGuide.pdf#page=487) can appear as multiple entries after a rename. A recognized update with unchanged privileges may retain ongoing consent. Neither that possibility nor the shared processor and connection constants establish a grant for this different application. [First consent and privilege changes](https://static.developer.intuit.com/output_html/qbdesktop/docs/develop/connections-sessions-and-authorizations.html) require a QuickBooks administrator on the intended company. An ongoing attended grant can permit later ordinary use subject to user rights. No SDK reinstall or external registration mechanism is indicated here.

- **Earlier file, 14 December.** [Microsoft identifies 80020009 as DISP_E_EXCEPTION](https://learn.microsoft.com/en-us/openspecs/windows_protocols/ms-erref/705fb797-2175-4a90-b5a3-3918024b10b8). No matching historical log window remained. Different identity or permission, an [already open different file](https://static.developer.intuit.com/resources/QBSDK_ProGuide.pdf#page=486), a modal dialog, file restrictions, locking or Windows execution context are possible. Mode 2 is shared. XML parsing and version negotiation had not begun. No retrospective diagnosis.
- **New file, 16 December.** Same outer exception twice, different underlying failures. The [timeline](QB_CONNECTION_VERIFICATION.md) records actual local SDK codes 8004051F and 80042580. These came from time-correlated processor logs, not translation of the outer HRESULT. Intuit's [error reference](https://static.developer.intuit.com/resources/QBSDK_ProGuide.pdf#page=516) also documents analogous modal and first-access failures under other codes. The second attempt followed explicit user confirmation that dialogs were closed and authorization for exactly one further check. No attempts followed the access error.
- **Next BC06 dependency.** Arrange a separately authorized administrator review with the exact company open. Keep the permission request limited to attended reads without personal data. Standard consent can include modification rights. Review explicit read-only preferences and effective privilege checks before seeking consent. Leave existing entries and security settings intact. Do not change the path to empty. Do not authorize a broader prompt. No automatic retry.
- **BC07 did not run.** No session ticket, returned path, names, runtime versions or company response. No customers, items, sites, tax codes, orders, invoices, lines, links or deletions retrieved. No live separation or synchronization claim. The reserved mock keys and distinct company digest remain in place. Require successful BC06 and fresh database identity, exact grant, backup and operation-record checks before any local import. No posting or Phase 3 authorization.

## Actual modifications and checks

Reviewed the plan, business rules, README, AGENTS, integration and deferred guides, status, Build report, changelog, continuation log and audits for Excel, company selection, compatibility, earlier authorization, connection and synchronization. Inspected the workbook, local registration, interop metadata, PHP modules and SDK diagnostic windows. Reviewed app/bootstrap.php, Config/Integration and Database, QuickBooks/Desktop and Xml, Services/Jobs and Sync, Controllers/Api, both workers, launcher source, public API and JS, schema column limits, install guidance, development connection and sync scripts, tests/build.ps1 and the offline fixtures. Preserved the existing formatting change in workers/check_review.php. The development sync test uses fixtures and was not run.

- Created this audit, app/QuickBooks/SdkError.php and tests/unit/sdk_error.php. Changed tests/development/connection.php and app/Services/Jobs.php to return fixed explanations with available numeric codes. Updated public/assets/js/app.js to show the actual job outcome or pending guidance, polling the same operation without repeating the SDK request. No changes to the transport, application identity, authentication preferences or mock job execution.
- Added operator and agent guidance, technical status, deferral instructions, Build assessment, changelog, modification log and connection evidence in the nine documents below. Removing each new block in memory reproduced the opening hash. No deletion, rename, dependency, schema, permanent configuration, service or company settings change.
- Used two short-lived Windows PowerShell processes running PHP CLI with `-d extension=com_dotnet -d zend.exception_ignore_args=1 -d log_errors=0 -d display_errors=0` and an in-memory wrapper around Desktop. Only these authorized processes received development SDK mode, enabled reads, private target and pins. Two new CurrentUser DPAPI records under the local application profile were verified by decryption. QuickBooks maintained its own SDK logs, including rotation. No raw diagnostic, private path, name, payload, credential or ticket in the project. No SQL or accounting requests. The normal mock helper was untouched.
- Reviewed offline checks equivalent to the applicable subset of tests/build.ps1. `C:\xampp\php\php.exe -l <file>` passed 70 PHP files and `node --check <file>` passed five asset scripts. `php -d error_reporting=-1 <file>` passed eight tests/unit and five tests/integration scripts including 13 SDK error cases, US 13.0 XSD, mock and render checks. Running `php tests/development/connection.php` with reads disabled returned expected exit 2 before COM. A Node VM with stubbed DOM and Fetch passed SDK verification failure, pending sync, full success and mock success, one queue request each. No real WebView run.
- Checked both actual diagnostic descriptions in memory with and without their embedded SDK numbers. All four outputs identified the proper cause and fit 255 characters. The application does not fetch local logs. A generic exception without detail remains inconclusive. Initial inspection issues were corrected locally (inline quoting, PHP stdin syntax, missing DOM Option stub and reading both rotated logs). None generated a further SDK attempt.
- Opening main had 168 working files excluding .git, ten tracked edits, six untracked files and ten ignored files. Index unchanged. Used portable Git with optional locks off. Checked status including untracked paths, ignored inventory, diffs, whitespace, staged changes, SHA-256 and tag/HEAD IDs. HEAD `1e7842a722ce0ac99a63b170795073e2b91090bc`, annotated v0.2-dev object `279d42e2ee882dff389bfb0276b05fcbed9cc02c`, tagged commit `bf3581a8ee504956c0c59594b20934120ccc541b`. No staging, commits, tags, pushes or reassociation.

### SHA-256 comparison

Of the 168 starting files, 156 retained their bytes. Twelve files changed and three were added, including this audit. The table omits the audit's own digest to avoid a circular reference.

| Path | Opening | Closing |
| --- | --- | --- |
| `AGENTS.md` | `F48F2A5803487B34CBD369C3D9658B4AD7A54C40670E76D236FCB82DB7EADDB0` | `86C302A133B439CF03FE74216D8F5120B099BB5290BE9708AAE9E2DCAE774D40` |
| `README.md` | `2796B22C203187688B1DDED0329EACFF2CF38C14B16F259D9C26485602F3E79B` | `EE678AA4C45E832CBDF025D66C5599E3BB5D503475E97FC26EE8B425A35AB72C` |
| `app/QuickBooks/SdkError.php` | New | `2E1AA67FA37399EE92CD1CC2129E6085EA69C7F68BA1F4BF212560FB88EFE04B` |
| `app/Services/Jobs.php` | `68193567B49ED4531E32C736FA9448D0008577E4187F107F843136F0384921EA` | `4F8880D8C2AB8C8A41C88B9ABC838581F726351F70C9C9EE3ED76725C25AE305` |
| `docs/BUILD_REPORT.md` | `81941C537E32C465A69950F1D1BCFD6BAE5AFB25EA980F46B4C34251D10AD6B9` | `005718038FABFE9BF134B07493ACD4A818D195667438CFB5E94EF0F1E7837590` |
| `docs/CHANGELOG.md` | `4E788511DA43165BFC4C9352B97C92991495D1274A8361F7BAC895A20F8E0461` | `F1A6AEAE5A081682F448E6EE72B987DD385B3CA5BA5C3BA93AF186313A768A14` |
| `docs/DEVELOPMENT_STATUS.md` | `A176748C8B3438B8F9487332D994B0482C99C625F6F8638281A87482F1E53DD4` | `58DE0230B241C69F6076A8D3760532D6FA85653567498AE5098CC8D357AC054B` |
| `docs/QB_DEFERRED_INTEGRATION.md` | `89C05564CD205DFB57E202D7C432A5B9D66AF230ECD09A1A445E17FF8DAD1B40` | `160000C1FEC3AC0229ED29472A86195050B8A55E54FB8445525A54E094800783` |
| `docs/QB_INTEGRATION.md` | `7A14536087A92AB4ECCD348EBE82DAF9457151EDBD35E2E13D0CA530DB03F74B` | `8413F5B9D380E4EAB197358836DAFCFADBA26FBEB8169B81E8780013BCE4ECB2` |
| `docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md` | `A631C40B7F44A1700FC542232D865C48790864529C686B258E23EF47D40FE37A` | `4F0A1DBAE67015F3CC1F3BABD3934D5EE1962C9B9308FDF99A6499CCF8FE7A3A` |
| `docs/audits/QB_CONNECTION_VERIFICATION.md` | `9B5A22D270F9786D6F3E18B8891FBC47C95AD8AC71D941FDB428FD21D601746B` | `BAB331E4123AAE9C3C784141524FAD855AD8A7DBA35DB57C74D183F37D4D63D2` |
| `public/assets/js/app.js` | `29219CA058DD52D3FB492728C5BC3A2587E13F1B48A180BFEEBB0898091C42D5` | `3CB2616DA07FD4F0FE3A4FED4849A0AB3F4A08CAF11F0B4EB26C13CEA6F09498` |
| `tests/development/connection.php` | `FA78FC7A378352B8D5F4FB5D0D31D821EC0D038F9B3EC76FFA3BAA583A3A2BE4` | `69B80A3707BFFE25D64C64BC0C89E25F43B39588396186ED5155E3C9A9A752FB` |
| `tests/unit/sdk_error.php` | New | `E29B02B51AE0CDE357C04684EA75FE59B8D0133CFDA24D9ECEF4C88C1A7058DE` |
