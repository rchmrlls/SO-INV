# BC06 and BC07 actual integration audit

16 December 2026 • Phase 2 BUILD • Development only

## Decision

The original isolated company's administrator connection passed the BC06 session gate. The company was subsequently withdrawn from use. That grant and any cached data belong only to the earlier company. BC07 publication is unverified. The user directed that the dedicated MySQL server remain stopped. There was no attempt to start it or use a substitute. The replacement company requires separate verification. Ordinary-user access remains unverified. B18 remains blocked. No BC08 or phase transition.

## Authorization and runtime

The earlier read-only proposal was superseded by explicit approval for attended read/write on the original test file. Read-only covers queries and would require a scope change and renewed administrator approval for linked creation. A broader grant increases the authority available to the process. Production posting stays disabled. The application permits only a single allowlisted query per exchange, checks the ticket and restricts pre-verification traffic to CompanyQuery. No Excel entry, signing material, file attribute or security control was changed by the operator script.

Reviewed [Intuit authorization guidance](https://static.developer.intuit.com/output_html/qbdesktop/docs/develop/connections-sessions-and-authorizations.html) and the [SDK guide](https://static.developer.intuit.com/resources/QBSDK_ProGuide.pdf#page=38). No edition flags were overridden. In the interactive Windows session, confirmed one responsive enabled QuickBooks window, checked canonical file and parents for redirection and independently pinned the absolute path and both expected names. PHP CLI COM created QBXMLRP2.RequestProcessor. OpenConnection2('', 'MET SO-INVOICE Development', 1) succeeded. AuthPreferences received PutIsReadOnly(false), PutUnattendedModePref(2) and PutPersonalDataPref(3) before BeginSession(pinned file, 2). No credentials or acceptance were automated.

| Local time UTC+8 | Actual result |
| --- | --- |
| 10:16:10–31 | BeginSession raised com_exception 80020009. SDK 80042587, “Access denied by user.” No ticket. User reported accidental dismissal. |
| 10:17:03–10:18:00 | Same stage, HRESULT, SDK code and description. User could not enter YES. |
| 10:19:05–19 | Same failure. Warning details unavailable. No assumption about a disabled control. |
| 10:20:25–47 | Administrator manually approved. Session ticket issued. No remaining prompt to inspect. |

Each repeat was individually requested. Earlier 8004051F and 80042580 results remain in the [connection history](QB_CONNECTION_VERIFICATION.md). Four new encrypted CurrentUser diagnostic records were checked outside Git. No ticket or raw response is reproduced here.

GetCurrentCompanyFileName matched the pinned canonical path. QBXMLVersionsForSession returned 1.0, 1.1, 2.0, 2.1, 3.0, 4.0, 4.1, 5.0, 6.0, 7.0, 8.0, 9.0, 10.0, 11.0, 12.0, 13.0, 14.0, 15.0, 16.0, 17.0 and 18.0. WasAuthPreferencesObeyed was true, GetIsReadOnly false, unattended mode 2 (Optional), personal data 3 (NotNeeded). The user separately confirmed the exact application's listing, attended only, automatic login off. CompanyQueryRq 13.0 parsed one company. CompanyName and LegalCompanyName matched the expected digest. EndSession and CloseConnection returned. The later sample and full read opened subsequent sessions. This does not establish another user's rights.

## BC07 and interrupted evidence

The existing MySQL Community 8.4.13 runtime was verified on 127.0.0.1 port 3307, met_so_invoice_dev, using the runtime process, listener, host, UUID, development configuration, exact schema-only SELECT/INSERT/UPDATE/DELETE, migration 001 checksum and 21 InnoDB tables. No install, schema change, restore or reseed. A private operation record preceded writes. The SDK company had no cache or checkpoints. The worker lock serialized the job. An encrypted desktop mock backup was verified before publication work. There were 31 other company scopes. Historical posting states elsewhere (12 uncertain and 8 confirmed) were left alone. No recovery routine was invoked.

A separate read sampled all seven query types with successful status, including 676 order lines and 285 invoice lines on the first 200 headers of each type and 70 deletion events. Those observations must not be added to the full pass. Preflight stopped once on an overbroad cross-company state guard. Truncated PHP stdin attempts failed before import. A private linted script replaced the long pipe. Its first backup check stopped on a temporary mock setting left in SDK mode. The corrected wrapper restored previously unset variables too. Five private BC07 operation records and two private PHP diagnostics were present at resumption. The last script SHA-256 was 652A302D3E86BA270300508233D6D7E720D3140309A878FAAF99C022B2BD3CE3. Do not re-execute it on the replacement company.

The full job started at 10:30:04. It passed the lock, backup, path, grant and company checks. The wrapper inserted the new company marker, enqueued and claimed a full read, recorded company verification and called Services/Sync. Cache upserts, child replacement, link maintenance and checkpoints run in a single transaction. Job, company, activity and separate progress writes may persist independently. No QuickBooks transaction request was issued.

| Dataset | Observed full read | Pages | Seconds | Publication |
| --- | ---: | ---: | ---: | --- |
| Company | 1 | 1 | 2.395 including connection | New marker used, durability unchecked |
| Customers | 867 | 5 | 3.178 | Unverified |
| Items | 157 | 1 | 0.558 | Unverified |
| Tax codes | 2 | 1 | 0.299 | Unverified |
| Inventory sites | 8 | 1 | 0.183 | Unverified |
| Sales Orders | 2,851 | 15 | 106.989 | Unverified |
| Sales Order lines | Sample only, full count unavailable | Included | Included | Unverified |
| Invoices | At least 22,000 of 23,660 indicated | At least 110 | About 817 to last progress | Unverified |
| Invoice lines | Sample only, full count unavailable | Included | Included | Unverified |
| Invoice to order links | Full count unavailable | Included | Included | Unverified |
| Deleted transactions | Sample only, full pass unknown | Unknown | Unknown | Unverified |

The last record at 10:45:35 reported 1,660 remaining. No terminal duration, exception, commit, rollback, session cleanup or post-run fingerprints were logged. At resumption no PHP worker or port 3307 listener remained. The prior file path no longer resolved. Cause unknown. The count is progress before publication. For all datasets the durable inserted, updated, unchanged, skipped, rejected, missing-field and parse-failure counts are unknown. No final error count may be inferred from the lack of a terminal entry. All seven checkpoints, repeat idempotence, actual source-to-cache equality, final isolation comparison and real register display remain outstanding.

The parser checks page progress and IDs, preserves exact PO strings, customer and item references, TxnID, TxnLineID, dates, rates, units, sites, tax references and quantities where supplied. Order closure combines the two source closure flags. Line closure comes from the source. Remaining quantity is ordered less invoiced with null propagation. Missing optional numbers are not treated as zero. Official invoice totals stay unknown. Links are header-level. Groups and special lines can mark records incompatible. These are implementation observations. Actual coverage and source omissions require reconciliation.

When the user separately permits database access, verify the existing server again, inspect the lock, company marker, job, runs, seven checkpoints and cache as read-only evidence first. Preserve any interruption and inspect backups before any authorized repair. Do not infer rollback or retry. Never associate the previous scope with a new file. Check the new path and both names, administrator grant and runtime first. After a separately authorized successful sync compare repeated reads, every dataset, other-scope hashes, dashboard, choices, exact customer POs, order and invoice details and master data. Keep BC08 deferred.

## Replacement company • controlling result

The user confirmed a different isolated file, both expected names and authority for **one attended read-only check**. Its canonical D-drive path and parent chain passed the independent filesystem check. Names matching an earlier company do not authorize access. The old grant does not prove permission here. The administrator was reported ready by the user. The active QuickBooks role was not independently established.

At 15:02:19–22 local time the existing PHP client created COM and returned from OpenConnection2. Requested PutIsReadOnly(true), PutUnattendedModePref(2), PutPersonalDataPref(3). BeginSession failed with com_exception HRESULT 80020009. The SDK log reported 80042580. The application had never accessed this file and only the QuickBooks Administrator can grant initial access. The log confirmed connection closure. No ticket, EndSession, runtime version discovery, actual grant, CompanyQuery, parsing, connected identity or synchronization on this file. One additional DPAPI record was written and read back successfully. The attempted scope does not imply a grant. BC06 **blocked** for the current target. BC07 **on hold**. No retries.

For a separately authorized attempt, have the QuickBooks company Admin verify the exact file in F2, close dialogs, and review the application manually. Use the existing Settings → Verify QuickBooks connection only when the required development services are authorized, or the database-independent CLI after controlled per-process configuration. Choose attended only and leave personal data off. A read-only grant cannot support subsequent invoice creation. Never change the workbook's permissions. Check the application's own Integrated Applications entry independently. Do not turn on automatic login. No ordinary-user switch until the user releases the synchronization hold and the required checks pass.

## Implementation and validation

- Reviewed the system plan, BR-001 through BR-013, governance, status, SDK, database, previous diagnostics and downstream job and UI paths. No Excel comparison repeated. The scope guard addresses the lack of explicit preference settings and prevents enabling reads with an unspecified scope. PHP checks effective access and rejects broader-than-requested rights. The new example setting is empty. Existing identity, path restrictions, schema, FIFO, draft, recovery, launcher and write controls remain in place.
- Actual denial codes required actionable sanitized messages. The previous UI inferred missing authorization from disabled reads. It now distinguishes disabled reads, pending work and completed verification after cleanup. Real WebView2 159.0.4402.55 ran the reviewed body of `tests/integration/webview-messages.ps1` in STA PowerShell with local assets and injected outcomes. Disconnected, pending, required consent, decline, dialog failure, wrong file and success passed text, layout and state checks as applicable. No live desktop-to-worker result or real register rendering was demonstrated. The successful and failed SDK results came from CLI. No wrong-company session was deliberately attempted.
- Commands included `Get-Process`, `Get-Item -LiteralPath`, `Get-FileHash`, `netstat.exe -ano -p TCP`, sanitized SDK and private progress log reads, and `C:\xampp\php\php.exe -d extension=com_dotnet -d zend.exception_ignore_args=1 -d log_errors=0 -d display_errors=0` with in-memory PHP calling Desktop and closing it in finally. The corresponding diagnostic entry point is `php -d extension=com_dotnet tests/development/connection.php`. Private path pins and credentials omitted. Earlier `php database/verify.php` and the private guarded full script with `-d memory_limit=512M` used development settings. No SQL access after resumption. The only observed server listener on the two candidate ports was 3306, excluded.
- Ran `php -l` over 72 PHP files and `node --check` over five scripts. Ran `php -d error_reporting=-1` separately on tests/unit/{authorization,backup,compare,fifo,safety,schema,sdk_error,states,sync}.php and tests/integration/{render,xml}.php. All passed again with mock settings, no live SDK reads. Linked, refresh and recovery flows excluded. No acceptance testing or package verification.
- Generated evidence outside the project includes protected diagnostics, encrypted backup output, private command and progress records and temporary WebView2 profile data. Prior CLI truncation and preflight failures did not authorize a retry of a live accounting request. No new package, service installation, accounting writes, deletion, rename, stage, commit or push. No independent inspection of QuickBooks-managed internal files.

## Modification inventory

The original working inventory had 173 files outside Git with earlier edits already present. New implementation files are Authorization.php and tests/unit/authorization.php. SdkError.php, sdk_error.php and webview-messages.ps1 were already untracked and were edited. The other code paths below are edits. The eleven documentation updates include both operating guides, status, design, change and evidence records. This audit is the third new file. Original code-opening hashes were unavailable after the session interruption. The column below uses the resumed 175-file cutoff, after code changes, to avoid attributing preexisting edits to this work.

Before interruption the portable Git status and scoped diff were inspected. At resumption the portable executable was missing. A read-only Node comparison checked SHA-1 of loose objects and the v2 index, HEAD tree versus indexed blobs and working file contents. Main HEAD 1e7842a722ce0ac99a63b170795073e2b91090bc, annotated v0.2-dev object 279d42e2ee882dff389bfb0276b05fcbed9cc02c, target bf3581a8ee504956c0c59594b20934120ccc541b. No staged content differences. Preserve all preexisting unrelated paths including .gitignore, workers/check_review.php, installation files and historical audits. No baseline replacement.

| Path | Resumed SHA-256 | Final SHA-256 |
| --- | --- | --- |
| `.env.example` | 98A2126494A0F7F00E9DF2B0BEE5B61232BF89918BC74EF0AE69924BE749ACB4 | Same |
| `app/Config/Integration.php` | D537FCCB22D3E7DA22BBC62E78312B6385B7170ACAED6FA300C9AE432BB55DD0 | Same |
| `app/Controllers/Api.php` | 69DBC0A68AC93921C0351F6ED1F77AE6B17D617AB75264F6F994346D9F7D0DBB | Same |
| `app/QuickBooks/Authorization.php` | 479498AD14DD3866E6D2F7E8EE3B710BF782031BF73F431788AEDABAA99561CF | Same |
| `app/QuickBooks/Desktop.php` | A4A8C36952D8B67400B4153807A87C8C69ADF2E21D1490743663B0BF3B2D4AA8 | Same |
| `app/QuickBooks/SdkError.php` | F33E065DE9CFABB196910B71C0FF075031C151B66D694FA5F0F46990DC7088DA | Same |
| `app/Services/Jobs.php` | 61092512206D57BF3B6EC9C30518EE74D5CB6F6E48B7A39E4B827B162E144A3C | Same |
| `public/assets/js/app.js` | 169B6CE8924CB83F91070D97B42B7143F8013B66B8CFCE25370188C9907325A0 | Same |
| `tests/development/connection.php` | D6E6B79AAEB596CB4FA675423545677EE9304734BEA3C845DC4A6AD4622EAD63 | Same |
| `tests/integration/webview-messages.ps1` | 8DA6BF9CE617E4B36425E255C2E2713F2F77EDB9B10388272C561E2111DAD7BB | Same |
| `tests/unit/authorization.php` | 89FFAA56D06AE354EDEE86E8D99BE206D72AA1244E721EF858510316C57133C8 | Same |
| `tests/unit/sdk_error.php` | 24FCC3848F8A53F94027E989AC6AD01155FE57220C361A6A5771271E32CD745C | Same |
| `views/layouts/main.php` | 9C4AF035C5D3AB31E8306B314F9AA044CE20B598443F72B782694CF9EEC5ED9A | Same |
| `views/synchronization/index.php` | A1083DBCE52402820596F7326ADE52A529D758970046B124FF448FC081E63AB9 | Same |
| `README.md` | 98E1024E907B19AC33C0BC01A0FF550B4C1846FD8E205C41EB916798BD8ED5F5 | A0D6DA491CD10540705B25AA10F75FDC6A500C677B9C128262E2F3C793C743C4 |
| `AGENTS.md` | 00CCCB3798160F6E230D8C340B750D5FF44E9D15FDB9CA4F5AE30E6D6185AC74 | 2D73C507EE939601C61BD71BE53CD0DAA41DFF3B3176748A136BB303C3E0BFEE |
| `docs/QB_INTEGRATION.md` | 141038EEFE4C55FE5606F6B9D418F5B3BEA238979B92AC34A41A2CC70D79935B | 78ECA769F51CE66E3EE664B42E44D678C0BE0A623CABFE481B0ACBD7BB7EE167 |
| `docs/QB_DEFERRED_INTEGRATION.md` | 1A01D82197D064E769F1F4D7F534F8350BA67583750963BF4B4D55EBCD219307 | 1D6B609F47A4720AA53E1E2ED31014A695C5BD9E3D2944FD57426EA8739DBC92 |
| `docs/DEVELOPMENT_STATUS.md` | CA2CBEFEC16AF4933FBD55C77FB76993824B11F0DDBD67A332DA964A0296A519 | C3FDAE71DC28F4700181413CD7E6562C4CFC0EBB8174A1FA3D6CED827F640230 |
| `docs/BUILD_REPORT.md` | 6FE711D5260B528F772D1998BC138835C6A04EA95179FACC80422A563A55B857 | 3B955AD0C709E658B305D99FC4BA4F154CB3BD525EE4F4441831F0F7266AD5A3 |
| `docs/CHANGELOG.md` | 044E1F1424060B18DCC4A24AD31B54FD3649F26E0DD49914C8930C6446C0145E | F9C5934C0F62052925359A365A12B6E808EB8147271229AA4D0D2EA263E61B67 |
| `docs/DATABASE_DESIGN.md` | 1D6090ECB6C0D4BDF34D249C174E895A9ED26C4260AF5E21DEC3828539168D53 | 89ABA3EE2CCC857587FB28FBA1101D999E5C3C3D52918C101F422E555F4CFD4B |
| `docs/audits/QB_CONNECTION_VERIFICATION.md` | 22CB0EC60F16AEBECCC431B47E76E6EB1E2ADD97DDFDE553BB3921919D4BE9C6 | 3C120FFC12A872032D2E7B855E1DCAA5DA5236540AA7C7F81948B954A92E4E9D |
| `docs/audits/QB_SYNCHRONIZATION_COMPLETION_AUDIT.md` | 412234294BF181B464F993606C9DDABF088F1E61173516142FB2DF89359118DB | 248021F181CFD88ABE2F7EE7941BE9B0E71D88CFCACE2763B4B81EB58E7B0FA0 |
| `docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md` | 19CCF7CA895D045FDA867B042352B1F0479D839A8FEB6308B065D26D02419F1F | FC8CC9E4597F8BCA9EF8B5D0DAB252444292A1B85D3DD8CE1FB80BFACAFF23EC |
