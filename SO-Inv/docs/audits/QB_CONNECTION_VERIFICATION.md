# BC06 • Connection verification

## 16 December 2026 • BC06 and BC07 status

The earlier isolated company passed BC06 following manual administrator approval. Verified attended read/write, personal data excluded, path and both names, runtime 13.0 support, CompanyQuery parsing and cleanup. Ordinary-user access remains unverified. A replacement file requires fresh identity and grant checks. Previous failures below are historical. [Actual integration audit](BC06_BC07_ACTUAL_INTEGRATION_AUDIT.md).

The replacement was independently pinned for a single attended read-only attempt with PutIsReadOnly(true), unattended Optional and personal data NotNeeded. BeginSession failed at 15:02 with HRESULT 80020009 and SDK 80042580. QuickBooks requires first-time administrator approval. It closed the connection without issuing a ticket. No identity response, effective grant or further request.

## BC06 • Authorization and WebView2 preflight • 16 December 2026

The previously approved isolated D-drive file exists at the supplied canonical path with no reparse point observed. Local resolution cannot confirm the open company or returned names. The [scope review](BC06_AUTHORIZATION_SCOPE_AUDIT.md) records the Intuit guidance and the two offline message checks in WebView2 159.0.4402.55. Both used the real page and scripts with injected job responses. Neither establishes a session or a grant.

## 16 December 2026 • newly selected development file • Blocked

The user supplied the F2 location, confirmed isolation, authorized reads and confirmed the same expected value for both company names. The reported grant for the exact PHP application was absent from the supplied five-entry list. The second attempt below established the current requirement directly. The file differs from the earlier target. No fallback or file switch.

Windows metadata and PHP realpath matched the supplied absolute D-drive path. The file had Archive set, with no read-only or reparse flag. Parent directories showed no reparse points. The process checked for one responsive QuickBooks window in the interactive session. Independent SHA-256 pins were calculated from the supplied path and names. These are preflight checks only. They do not establish which company the SDK would return.

| Local time (UTC+8) | Request processor evidence | Result |
| --- | --- | --- |
| 09:49:05–09:49:16 | COM created, OpenConnection2 returned, BeginSession attempted | PHP com_exception `0x80020009`. SDK log `8004051F` reported a blocking modal window. No ticket. CloseConnection confirmed in the SDK log. |
| 09:52:26–09:52:28 | User confirmed dialogs closed and approved one more check. Same identity, file and arguments. | PHP com_exception `0x80020009`. SDK log `80042580` said the client needed first-time administrator permission on this file. No ticket. CloseConnection confirmed in the SDK log. |

Both used the existing PHP CLI [Desktop adapter](../../app/QuickBooks/Desktop.php) with `QBXMLRP2.RequestProcessor`, `OpenConnection2('', 'MET SO-INVOICE Development', 1)` and `BeginSession($approvedPath, 2)`. The SDK logged no Authenticode signature for the caller. Neither result attributes failure to that observation. No EndSession was appropriate without a ticket. The outer diagnostic wrapper only marks a fully constructed client as opened and its own finalizer as closed. The processor log independently confirms the connection lifecycle on constructor failure.

Neither attempt reached GetCurrentCompanyFileName, QBXMLVersionsForSession, CompanyQueryRq or response parsing. Company identity and session versions remain unverified. No business queries, SQL, sync or transactions. Each full PHP exception and message, call parameters, expected digest and times were protected with Windows CurrentUser DPAPI in a separate file under the private local application profile. Decryption round trips passed. Processor error codes above came from the corresponding SDK log entries. See [the complete review](EXISTING_QB_AUTHORIZATION_ANALYSIS.md).

**Next step.** The QuickBooks company administrator must review first-time approval for this client. A future controlled check needs explicit resumption. Keep the workbook entries intact and posting off.

## Earlier attempt • 14 December 2026

The authorized path-pinned CLI attempt created QBXMLRP2.RequestProcessor and returned from OpenConnection2 in interactive session 3. BeginSession raised COM dispatch exception 80020009. No ticket, no version enumeration, no CompanyQuery and no company data. Constructor catch invoked CloseConnection. No EndSession required without a ticket. No raw exception payload published. The generic HRESULT does not establish a specific cause.

Authorization covers one test file and read-only SDK verification and sync only. Never switch companies, modify attributes or assume the UI is on the target. Redacted diagnostics avoid reporting unrelated private data.
