# Replacement company verification • 17 December 2026

## 17 December 2026 • BC06 attended verification passed

**Current decision.** BC06 passed for the sole newly designated file. One authorized live CLI invocation from 09:48:02 to 09:48:43 Manila time, exit 0. No retry. This entry supersedes the preparation status below. Earlier failures and incomplete BC07 evidence belong to prior scopes.

The operator confirmed the company Administrator session, exact F2 path, both expected names and absence of a prior client entry. The open company was confirmed without forcing access to the locked file. PowerShell and PHP independently matched the approved lowercase path SHA-256 and expected identity digest. PHP checked realpath, readability, reserved scope exclusion and SDK configuration before COM. The private inputs and hashes were confined to process memory. No persistent configuration change.

The dedicated MySQL 8.4.13 server was unexpectedly listening before preflight. The operator separately authorized graceful shutdown without SQL. Verified executable, configuration, PID file, monitor relationship and loopback listener. The initial monitor guard stopped before signaling because the argument quoting differed. Rechecked the same configuration after quote normalization. Sent one [Windows shutdown event](https://github.com/mysql/mysql-server/blob/8.4/sql/mysqld.cc#L8162-L8168). Server and monitor exited by 09:47:49. Numeric server exit codes were unavailable. No dedicated process or port 3307 listener before COM or at 09:49:13. No SQL or forced termination.

Ran `php -d extension=com_dotnet tests/development/connection.php` using the XAMPP executable. The table distinguishes required code paths inferred from successful execution from direct CLI output and administrator confirmation.

| Stage | Live evidence |
| --- | --- |
| 1–3. PHP COM, QBXMLRP2.RequestProcessor, OpenConnection2 | Passed in sequence. Each is required to reach the ticket checks. Application MET SO-INVOICE Development. |
| 4. Authorization request | Read-only true, unattended Optional (2), protected personal data NotNeeded (3) set before BeginSession. |
| 5. BeginSession | Passed. A nonempty ticket was required for all subsequent checks. |
| 6. Effective grant | CLI returned `{"obeyed":true,"readOnly":true,"unattended":2,"personal":3}`. Administrator separately confirmed company-open-only consent, automatic login and protected personal data off. |
| 7. Canonical path | Ticket filename resolved to the approved real path. |
| 8–9. Versions | Returned 1.0, 1.1, 2.0, 2.1, 3.0, 4.0, 4.1, 5.0, 6.0, 7.0, 8.0, 9.0, 10.0, 11.0, 12.0, 13.0, 14.0, 15.0, 16.0, 17.0, 18.0. Required 13.0 present. |
| 10. CompanyQuery | Single qbXML 13.0 CompanyQuery passed with exactly one CompanyRet. |
| 11–13. Display name, legal name, actual fingerprint | CLI reported “Path and both names matched.” Both fields were nonempty. Desktop recomputed the combined SHA-256 from the returned path and names and required hash_equals against the independent expectation. No raw values printed. |
| 14–15. EndSession and CloseConnection | Both returned without exception. CLI printed “Session and connection closed” and exited 0. |

No synthetic results used. No Excel entry changes, launcher, sync, accounting writes or additional queries. Authorization consumed. Keep MySQL stopped. A separately approved BC07 must first address prior publication uncertainty and verify scope isolation, server identity, grants and backup. No ordinary-user or posting result.

[Preparation and inventory](QB_CLEAN_RESTART_PREPARATION.md) • BC06 blocked • zero SDK attempts

## D. Executed filesystem checks

Only the exact private D-drive designation was inspected. Literal lookup found a regular .qbw file. No reparse attribute observed on the file or inspected subdirectories. PHP realpath matched the entire supplied path including spaces and periods. is_file and is_readable returned true. PHP and .NET independently agreed on lowercase-path SHA-256. An initial inline PHP syntax error was corrected before collecting these results. The fingerprint identifies the path only. Keep the actual path and digest outside Git.

A read-only File.Open with read/write/delete sharing failed because another process was using the file. No content read or lock intervention. The owner and open company are unverified. No listener observed on port 3307. No database connection or startup.

## G–H. Authorization review and proposal

No persistent change. Keep mock settings and reads disabled outside a separately authorized child process. The diagnostic loads bootstrap and Desktop without a database. It supports two scopes. Only read-only is proposed. The pre-verification allowlist permits CompanyQuery alone. Authorization requests read-only true, unattended Optional (2) and personal data NotNeeded (3). Require obeyed and readOnly true and returned values 2 and 3. Confirm attended access separately. No posting, other queries, background sync or retry.

## I. Private process configuration for a future approved attempt

From the repository root with the reviewed XAMPP PHP CLI, after all gates only, run once.

```powershell
php -d extension=com_dotnet tests/development/connection.php
```

If PHP is absent from PATH use this equivalent **instead**, never both.

```powershell
& 'C:\xampp\php\php.exe' -d extension=com_dotnet tests/development/connection.php
```

Set APP_ENV=development, MET_MODE=sdk, QB_ENABLE_READS=1 and QB_SDK_ACCESS=read-only for that child only. Unset MET_MOCK_SET. Supply no database credentials. Suppress raw error display and logging and exclude exception arguments in the private CLI configuration. Discard child settings at exit.

- QB_DEV_PATH is the exact privately confirmed absolute path. Recheck realpath against the approved literal before COM.
- QB_APPROVED_PATH_SHA256 is the independently calculated lowercase hex SHA-256 of the lowercased approved path. Compare with the separately resolved path. Never derive trust from the active session.
- QB_IDENTITY_SHA256 is lowercase hex SHA-256 over UTF-8 bytes of lowercased canonical path, one LF, exact CompanyName, one LF, exact LegalCompanyName. No trailing LF, trimming or case changes to names. Both must be nonempty and verified privately before launch. Never use the response to bootstrap the expected digest.

## J. Administrator procedure

1. Resolve the sharing conflict without forcing handles closed or changing attributes. Identify the holder and verify the intended open file independently. Stop if access or file identity is uncertain.
2. In QuickBooks Enterprise Solutions 24.0 the company administrator should verify the full path in Product Information and privately confirm both names in Company Information. Review Preferences → Integrated Applications → Company Preferences for the exact development client. Record any inherited grant privately. Stop for an ambiguous or excessive grant. Do not remove entries or change Excel permissions.
3. After explicit one-attempt approval only, keep the designated company open as administrator. If prompted for **MET SO-INVOICE Development**, allow only while this company is open. Decline automatic login and protected personal data. Cancel on any conflicting identity or scope. If no prompt appears, independently confirm the existing grant and attended selection. See [Intuit session guidance](https://static.developer.intuit.com/output_html/qbdesktop/docs/develop/connections-sessions-and-authorizations.html).
4. Retain only sanitized stage results. On refusal, mismatch, failure or uncertain cleanup stop and preserve evidence. No retry or automatic next step.

## K–L. Outstanding evidence and authority

All fourteen live checks remain unexecuted for this designation. Require PHP COM initialization, QBXMLRP2.RequestProcessor creation, OpenConnection2, preference setup, BeginSession ticket, canonical ticket filename match, effective grant, supported versions list, US qbXML 13.0, successful single CompanyQuery, exact display name, exact legal name, EndSession and CloseConnection. The CLI reports the combined identity check, versions and permissions before cleanup. Require the final closure message and zero exit as well. A missing ticket precludes EndSession. Do not infer cleanup success from earlier output.

Obtain explicit permission for one attended read-only diagnostic on the confirmed file after preflight. No approval is carried over. Stop after BC06 even on success. Ordinary-user access, earlier BC07 publication, register proof, B18 and Phase 3 remain unresolved.
