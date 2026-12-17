# BC06 • Authorization scope and WebView2 evidence

16 December 2026 • Phase 2 BUILD • BR-001, BR-011, BR-012, BR-013 • BC07 gated

## Decision before administrator consent

The user requires scope approval before any preference change. The proposed scope is read-only while the isolated company is open, without special personal-data access. See the [technical procedure and Intuit references](../QB_INTEGRATION.md#bc06-authorization-scope). A read-only grant covers the requested synchronization and blocks future linked invoicing. Broader rights would require a separately approved change and renewed administrator consent. Never authorize by borrowing an existing entry.

The existing adapter contains no explicit authorization preferences. Its independent path and identity pins and query allowlist remain intact. The last [live report](QB_CONNECTION_VERIFICATION.md) recorded first-time permission required. Those earlier results are historical. At this preflight cutoff the approval and administrator availability questions are pending. No consent prompt or new QuickBooks connection was initiated. BC06 remains blocked and BC07 has not begun.

## Checks and actual evidence

- Read the plan, rules, README, AGENTS, SDK and deferred guides, latest verification, status, reports and logs. Reviewed Desktop, SdkError, Integration, database guards, CLI check, worker job flow, launcher, layouts, message handling, sync, cache, transaction mapping, backup requirements, tests and installed SDK declarations. No Excel source re-analysis.
- PowerShell Get-Item on the approved private target, parent attribute checks and PHP CLI realpath matched the supplied D-drive path. File attribute Archive, no path redirection observed. Get-Process found responsive QuickBooks in the same interactive session. This does not establish which file is open, either returned company name or the identity of the signed-in QuickBooks user. Reconfirm custody and expected values with the administrator. Keep names and paths private.
- ReflectionOnlyLoadFrom on the installed Enterprise interop confirmed IAuthPreferences setters, session-ticket getters, WasAuthPreferencesObeyed and enum definitions. This checks metadata without creating a processor. No new evidence for COM initialization, OpenConnection2, BeginSession, filename retrieval, runtime versions, effective permissions, CompanyQuery, parsing or cleanup. No SDK or SQL requests, changes to entries, accounting writes or production access.
- Ran the appropriate offline subset of tests/build.ps1 using development mock settings and disabled reads. Ran `C:\xampp\php\php.exe -l <file>` over app, public, database, workers, views, tests and desktop (70 PHP files), and `node --check <file>` on five public asset scripts. Ran `C:\xampp\php\php.exe -d error_reporting=-1 <file>` for all eight tests/unit PHP scripts plus tests/integration/render.php and xml.php. All passed, including local US 13.0 XSD, mock XML, guard and asset checks. No linked invoice, refresh or recovery workflow was run.
- Tested the actual bundled WinForms WebView2 control with PHP-rendered layout, local styles, SweetAlert2 and app.js. The hidden 1280 × 800 host used an isolated temporary browser profile. Its Fetch fixture supplied an authorization failure and a success to the existing Verify handler. Verified nonzero popup size, expected text, icons, confirmation buttons, one queued fixture per case and disabled creation. Both passed in WebView2 159.0.4402.55. No production browser profile, launcher, server or persistent job was used. This is a rendering check with injected results. A live post-authorization display check is still outstanding.
- Saved [the reproducible check](../../tests/integration/webview-messages.ps1). Direct `powershell.exe -NoProfile -STA -NonInteractive -File tests\integration\webview-messages.ps1` stopped at the workstation's execution policy. Get-ExecutionPolicy -List and PowerShell Parser::ParseFile confirmed the policy context and no syntax errors. Ran the reviewed script commands inline in a fresh PowerShell process with the policy unchanged. Both messages and dismissal checks passed. The initial inline run and final repeat each used a separate MET-BC06-WebView-* profile under TEMP. No existing profile was replaced.
- BC07 requires successful BC06, verified MySQL Community 8.4 identity, database and grants, backup review, private change record, worker lock and a separate company digest. Do not run a fixture against the SDK company. No progression beyond BC07.

## Preservation and changes

The opening inventory of 171 files outside .git matched the previous closing inventory byte for byte. It included 13 tracked edits, nine untracked files and ten ignored files. Reviewed the working status on main, with core.autocrlf false. HEAD `1e7842a722ce0ac99a63b170795073e2b91090bc`, annotated v0.2-dev object `279d42e2ee882dff389bfb0276b05fcbed9cc02c`, tagged commit `bf3581a8ee504956c0c59594b20934120ccc541b`. Used portable Git with optional locks off, `git status --short --branch --untracked-files=all`, `git diff --check`, `git diff --cached --name-only`, `git ls-files --others --ignored --exclude-standard` and `git rev-parse`. No staging, commits, tag changes, pushes, renames or removals.

Added this audit and the WebView2 check. Updated nine documents for operator guidance, scope control, deferral, verification and reporting. Removing the inserted text in memory reproduced all nine opening hashes. No changes to the transport, preference configuration, application code, database, workbook, credentials, launcher or dependencies. Compared all working files with Get-FileHash SHA-256. The table omits this audit itself.

| File | Opening SHA-256 | Closing SHA-256 |
| --- | --- | --- |
| `AGENTS.md` | `86C302A133B439CF03FE74216D8F5120B099BB5290BE9708AAE9E2DCAE774D40` | `00CCCB3798160F6E230D8C340B750D5FF44E9D15FDB9CA4F5AE30E6D6185AC74` |
| `README.md` | `EE678AA4C45E832CBDF025D66C5599E3BB5D503475E97FC26EE8B425A35AB72C` | `98E1024E907B19AC33C0BC01A0FF550B4C1846FD8E205C41EB916798BD8ED5F5` |
| `docs/BUILD_REPORT.md` | `005718038FABFE9BF134B07493ACD4A818D195667438CFB5E94EF0F1E7837590` | `6FE711D5260B528F772D1998BC138835C6A04EA95179FACC80422A563A55B857` |
| `docs/CHANGELOG.md` | `F1A6AEAE5A081682F448E6EE72B987DD385B3CA5BA5C3BA93AF186313A768A14` | `044E1F1424060B18DCC4A24AD31B54FD3649F26E0DD49914C8930C6446C0145E` |
| `docs/DEVELOPMENT_STATUS.md` | `58DE0230B241C69F6076A8D3760532D6FA85653567498AE5098CC8D357AC054B` | `CA2CBEFEC16AF4933FBD55C77FB76993824B11F0DDBD67A332DA964A0296A519` |
| `docs/QB_DEFERRED_INTEGRATION.md` | `160000C1FEC3AC0229ED29472A86195050B8A55E54FB8445525A54E094800783` | `1A01D82197D064E769F1F4D7F534F8350BA67583750963BF4B4D55EBCD219307` |
| `docs/QB_INTEGRATION.md` | `8413F5B9D380E4EAB197358836DAFCFADBA26FBEB8169B81E8780013BCE4ECB2` | `141038EEFE4C55FE5606F6B9D418F5B3BEA238979B92AC34A41A2CC70D79935B` |
| `docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md` | `4F0A1DBAE67015F3CC1F3BABD3934D5EE1962C9B9308FDF99A6499CCF8FE7A3A` | `19CCF7CA895D045FDA867B042352B1F0479D839A8FEB6308B065D26D02419F1F` |
| `docs/audits/QB_CONNECTION_VERIFICATION.md` | `BAB331E4123AAE9C3C784141524FAD855AD8A7DBA35DB57C74D183F37D4D63D2` | `22CB0EC60F16AEBECCC431B47E76E6EB1E2ADD97DDFDE553BB3921919D4BE9C6` |
| `tests/integration/webview-messages.ps1` | New | `D479C401636425EB97D808302D62E782462EE6D78588B971E2F60E032D9DCE0F` |
