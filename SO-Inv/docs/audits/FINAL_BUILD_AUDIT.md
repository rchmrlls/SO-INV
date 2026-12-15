# Final modification audit • Phase 2 review, 14 December 2026

**Disposition — Build remains open.** See [Build report](../BUILD_REPORT.md) for readiness, requirements, defects and remaining work. All paths relative to C:\xampp\htdocs\SO-Inv. This is an inventory of newly created files across all milestones, including generated and ignored outputs. Checksums cover source, validation, local dependencies and native output. Living reports and logs are listed without hashes to avoid a self-reference. No original project file modified, removed or renamed. No commits, remote configuration, staged work, production access, database execution or workbook writes.

## Audit trail

Initially empty, no repository. The user reference appeared during read-only discovery and was excluded. The final SHA-256 remained 52C69D5873BCDE71949EC70E13011FFCC354B5CC24E9F0723DC15B0A531F9125. No customer data or workbook source extracted to project files. The workspace root denies HTTP access from XAMPP. The controlled Apache configuration uses public only, on 127.0.0.1. A temporary dedicated process ran for the HTTP probe with invalid environment and an empty DB password. Its own log and stale PID are ignored. No existing service was changed or stopped.

Portable Git initialized main without history. The sandbox failed to launch processes after .git was created. Only that newly created empty Git metadata was relocated to %TEMP%\MET-SO-Inv-Build.git. The work tree has no inline .git directory. TEMP is transient and this inventory is the durable baseline. No global safe.directory change. Run from the root in the same user context with the portable files available.

```powershell
$git="$env:TEMP\MET-MinGit\cmd\git.exe"; $env:GIT_CONFIG_COUNT=1;$env:GIT_CONFIG_KEY_0='safe.directory';$env:GIT_CONFIG_VALUE_0='C:/xampp/htdocs/SO-Inv'; $env:GIT_DIR="$env:TEMP\MET-SO-Inv-Build.git";$env:GIT_WORK_TREE="$PWD"; 
& $git status --short --branch --ignored --untracked-files=all
& $git diff
& $git diff --stat
Get-ChildItem -Recurse -Force -File
Get-FileHash -LiteralPath MET_QuickBooks_Invoice_AddOn.xlsm
```

Tracked diffs empty because the baseline had no tracked files. Compared actual untracked text with intended contents after each batch, checked third-party assets against TEMP staging and inspected inventory including ignored files. Concurrent whitespace-only edits were retained. See B06, B08 and B11 for PHP, JavaScript, CSS and template paths. Four vendor files changed in whitespace after the original byte-for-byte copy — public/assets/bootstrap/bootstrap.min.css, public/assets/bootstrap-icons/bootstrap-icons.min.css, public/assets/bootstrap-table/bootstrap-table.min.js and public/assets/jquery/jquery.min.js. Removing whitespace for comparison yielded matching text. Browser equivalence has not been established.

The last comparison caught additional external whitespace-only edits in tests/integration/{xml,refresh,recovery,linked}.php, tests/unit/{fifo,compare,backup,safety}.php and workers/quickbooks_worker.php. Preserved these and repeated the full tests/build.ps1 command sequence successfully (exit 0). Updated the final inventory for the XML fixture hash after the second scan.

The SHA-256 inventory is a point-in-time snapshot at the end of the review (14 December 2026, approximately 14:16 Manila). Additional formatting saves observed on views/activity-logs/index.php, views/dashboard/index.php, desktop/launcher/preflight.php and database/restore.php. Preserved them. PHP lint across all source directories and the rendering check passed again. No change to runtime authorization.

### Files revised after creation

- .gitignore
- AGENTS.md
- README.md
- app/Config/Database.php
- app/Controllers/Api.php
- app/Models/Cache.php
- app/Models/Register.php
- app/QuickBooks/Records.php
- app/QuickBooks/Xml.php
- app/Services/Drafts.php
- app/Services/Jobs.php
- app/Services/Refresh.php
- app/Services/Sync.php
- docs/BUILD_REPORT.md
- docs/CHANGELOG.md
- docs/DATABASE_DESIGN.md
- docs/DEVELOPMENT_STATUS.md
- docs/QB_INTEGRATION.md
- public/assets/bootstrap-icons/bootstrap-icons.min.css
- public/assets/bootstrap-table/bootstrap-table.min.js
- public/assets/bootstrap/bootstrap.min.css
- public/assets/jquery/jquery.min.js
- public/assets/js/app.js
- tests/integration/recovery.php
- tests/integration/xml.php
- tests/unit/fifo.php
- tests/unit/sync.php
- views/invoices/index.php
- workers/quickbooks_worker.php

Also see the formatting-only records above and individual milestone reports for validation reruns, regenerated desktop binaries and temporary log updates. No deletion or relocation of application files. The only relocation was the newly initialized Git metadata directory. There were no existing implementation changes to revert.

## Dependencies and environment

- PHP 8.2.35 x64, built-in PDO/BCMath/DOM/SimpleXML/mbstring and OpenSSL. COM enabled only on worker command line. Apache 2.4.58 and local paths detailed in README. Node 24.22.1 for syntax. Existing MariaDB 10.4.32 left unused. MySQL 8.4 required. Microsoft .NET Framework64 compiler and installed WebView2 runtime 158.0.4370.61 detected. No system software installation.
- Approved temporary downloads include MinGit 2.56.1.2 in MET-MinGit, Microsoft.Web.WebView2 1.0.3537.50 SDK in MET-WebView2-1.0.3537.50 and corresponding ZIPs. CLI archive hash in initial audit, NuGet hash in README. Microsoft loader signature valid. Staged compiler dependencies, notices, executable and installer preparation are inventoried below. No Inno build.
- TEMP/MET-SO-assets npm staging, package manifest, lock, node_modules and normal package manager cache. npm install with --ignore-scripts --no-audit --no-fund --save-exact for bootstrap@5.3.8 bootstrap-icons@1.13.1 bootstrap-table@1.24.2 jquery@3.7.1 sweetalert2@11.26.3. Bootstrap bundle includes Popper. No npm runtime or remote CDN. No unrelated source dependencies.
- Project-only .env.example, .gitignore, .htaccess, Apache conf and installer recipe. CLI environment variables were process-scoped. No credentials saved. No modifications to XAMPP configs or QB files. Versioned DDL, backup and restore were inspected but never run against any DB.
- Full validation transcript in [B18](B18_BUILD_AUDIT.md) and native and HTTP checks in [B17](B17_BUILD_AUDIT.md). Checkpoints and recovery still need isolated execution. No Phase 3 transition.

## All 120 created files

Includes desktop/launcher/bin and storage/logs runtime outputs. The reference workbook is excluded because it was supplied independently. Empty directories follow §25. views/register holds the invoice register separately from invoice entry to keep route names unambiguous. No production packaging or business data.

| Path | SHA-256 where applicable |
|---|---|
| .env.example | — |
| .gitignore | — |
| .htaccess | — |
| AGENTS.md | — |
| README.md | — |
| app/Config/Database.php | E5867D272B309298FE32EE26D716DBEA9158DF4C6BD5914F76422A37E80425DB |
| app/Controllers/Api.php | 5D4E46563197118CD9E9AA8DE441645A46A3304214054A51EB7ADB3775CCCF4C |
| app/Helpers/Decimal.php | 1469B8022FBBFF815005ED36BAA1A618CB0061A2CB38C1F60EDF7E8C476851D4 |
| app/Helpers/Guard.php | EAF775DBEE28DCA04C12B06A2C0AC43C4E45749903055B405319B1574EBE95A4 |
| app/Models/Cache.php | AE72A7196465DD421A1B21EAC37E680E8FD63DB2C54CCF7D218B4134CC82D584 |
| app/Models/Register.php | 7F47A35B2E5A4716D81C88724E7855DEF5CFD8839CF914247B2B2E141DE5FCC2 |
| app/QuickBooks/Desktop.php | 2EDE3ED40A5A691E0C0D2D5DE02AD12DF86EFA14C50E0C83EB2BAA7CFF9FE656 |
| app/QuickBooks/LinkedInvoice.php | CDC841760D8AA97C5D0564A6700ADA754FE490ADE92BA62D2A252563F7757B94 |
| app/QuickBooks/Mock.php | 5C9481D8114A39141F0DCA1B867872C73FB59DDB641707682233B5C07EF9655D |
| app/QuickBooks/Records.php | 747BA494A9953BF32F65094F3E4898DA492B0D0EA52FB2F3DEB3D6FC2223C00E |
| app/QuickBooks/Transport.php | 3D4C4F645601630154989A5631BCD6BB0230C22CB720F6ED4E0AEC14E0001E3E |
| app/QuickBooks/Xml.php | 303CD3652C2433768CB81E1F731A8B79AA07416A1ECD87B397C83A9AC657BFB9 |
| app/Services/Backup.php | 271191038B54A273BF8A711C181649D37470ED5A9D490DE3EB138ED3E73D14E8 |
| app/Services/Drafts.php | C5B2B14EF9DFF48D56C172082909A3E744813FBA476E2899807F676570E9FA93 |
| app/Services/Fifo.php | 22D80097FBBAD0657D774054712228905618E416F617FBE95CE4DC75DEB02E91 |
| app/Services/Jobs.php | 4BA44EF4316F6D5B4C857534DA31395EFB95392C57FA1260D7F68AC084CC8A58 |
| app/Services/Reconcile.php | 1893588742649CDB60C07EDA69C65D4EBFD1DBA8749BDCD35E8B8A3B8133CDFD |
| app/Services/Refresh.php | 7CED2B04C4B072875373ADA7810D119DD01E6732799840D5B198C6F8E39FE569 |
| app/Services/Review.php | DA0D5F2CA334D05A5BDB6E9B32F0296BDA81D714D431254C8621704893B00CA2 |
| app/Services/Simulation.php | FB5BEDE3CE9BF37DAE36212BA1F500621BF1262D389EF389C369039D1F6634E4 |
| app/Services/Sync.php | D4E1BFB72D6F19762A5904A22A5AA10B77FEE589F611C773DF6444E700DEBC74 |
| app/bootstrap.php | 7C4FFB0C98B703B2C408AE7661301963A5E5F0D4A1AD2EC3F7B67E5660B75E3C |
| database/migrations/001.php | 0A4D449A83C8FD5AFAA6DB0670477143999CF38A8E3BC7E941BA1337B82BCF74 |
| database/restore.php | D87ECEBF3EAAC757CE9646F1638B6BD1FBBE99C2DC2D841FD9AC473D37898CCD |
| database/schema.sql | 95FA47E0746E2AB48E28C803750C5BABD0CF9A7B373AB81D7A93AC70B9A7607B |
| desktop/installer/MET.iss | D2ABC0CE71CAFB91DE4AA0EE8037B8788381D38655ED785737908A62FE066AB1 |
| desktop/launcher/Launcher.cs | 24E08BB7D867B3417D8946BC56F6D38C50CE1B066DE0D73FB9ED39B837FD5E26 |
| desktop/launcher/bin/LICENSE.txt | 0AF8F1B807512AAE39C2AC1AA4D0CAE65CABECB6FD554B8439A5162A0D6ECA55 |
| desktop/launcher/bin/MET.exe | 1DCC6DD96BF1574C6927B6A27F8A59529B2EDC0364ECEADDA66D38F91C2C1FFF |
| desktop/launcher/bin/Microsoft.Web.WebView2.Core.dll | E6C517412C245C0F0D65FC494D4F7BF883EBA3CFD7023C3F66CC1FE774EC0A22 |
| desktop/launcher/bin/Microsoft.Web.WebView2.WinForms.dll | 362EDE7ADC427FF631CD313418D6D331C01EB1F7874A5CA54911130739792145 |
| desktop/launcher/bin/NOTICE.txt | 106423785C5B7EBA0A8E61D1837F2132E9C828E20AD530F565D981C1DF60DD90 |
| desktop/launcher/bin/WebView2Loader.dll | 2F965E10AED3B356A408978A0E6D74EB86E3E722DD008FA9AD39F68884479E85 |
| desktop/launcher/build.ps1 | 7E170BC9EF1265A36EFE979370D8687BBDC4B62D2AA1B25EB15CE2CEDFB46C49 |
| desktop/launcher/httpd.conf | 208ACB0AFD47BC9FCE3E5E87BAE105DB2440E2305DA205807C9F45A2BE651174 |
| desktop/launcher/preflight.php | 05011D0D0750BF0F5CD312CF126CC0E712D083EC8169C6E206630951887FB215 |
| docs/ACCEPTANCE_CRITERIA.md | — |
| docs/BUILD_REPORT.md | — |
| docs/BUSINESS_RULES.md | — |
| docs/CHANGELOG.md | — |
| docs/DATABASE_DESIGN.md | — |
| docs/DEVELOPMENT_STATUS.md | — |
| docs/QB_INTEGRATION.md | — |
| docs/SYSTEM_PLAN.md | — |
| docs/audits/B01_BUILD_AUDIT.md | — |
| docs/audits/B02_BUILD_AUDIT.md | — |
| docs/audits/B03_BUILD_AUDIT.md | — |
| docs/audits/B04_BUILD_AUDIT.md | — |
| docs/audits/B05_BUILD_AUDIT.md | — |
| docs/audits/B06_BUILD_AUDIT.md | — |
| docs/audits/B07_BUILD_AUDIT.md | — |
| docs/audits/B08_BUILD_AUDIT.md | — |
| docs/audits/B09_BUILD_AUDIT.md | — |
| docs/audits/B10_BUILD_AUDIT.md | — |
| docs/audits/B11_BUILD_AUDIT.md | — |
| docs/audits/B12_BUILD_AUDIT.md | — |
| docs/audits/B13_BUILD_AUDIT.md | — |
| docs/audits/B14_BUILD_AUDIT.md | — |
| docs/audits/B15_BUILD_AUDIT.md | — |
| docs/audits/B16_BUILD_AUDIT.md | — |
| docs/audits/B17_BUILD_AUDIT.md | — |
| docs/audits/B18_BUILD_AUDIT.md | — |
| docs/audits/EXCEL_REFERENCE_AUDIT.md | — |
| docs/audits/FINAL_BUILD_AUDIT.md | — |
| docs/audits/INITIAL_REPOSITORY_AUDIT.md | — |
| docs/audits/QUICKBOOKS_COMPATIBILITY_AUDIT.md | — |
| public/api/health.php | 99BC52ABDEAD53C0B89B35844134A20435CF32299758BEEF4096CC946BBC7DF5 |
| public/api/index.php | B658F6A8BCDBCAEC210FFA92506DD6BBCA53ED2DC457B4B088E6E35DEABB253E |
| public/assets/bootstrap-icons/LICENSE | 0FB3E11BD57E896C5A512AFD64864D28A37DE45D19835016C87CA1AD19EAD969 |
| public/assets/bootstrap-icons/bootstrap-icons.min.css | CB6FF176C31C590FA91F9B9870DB1E50A16D8BD1B9BF278F53CB4719B5FDC714 |
| public/assets/bootstrap-icons/fonts/bootstrap-icons.woff | F55513B7B591CB84A3B87FF0E34EA24D4831D6FEDC22E54B911CA64B5B544A15 |
| public/assets/bootstrap-icons/fonts/bootstrap-icons.woff2 | 6C75710364A1CA5604267716F6D28997B26319FDB078CF11E0B42AB66FF2EA61 |
| public/assets/bootstrap-table/LICENSE | FB50E42CB539382385F8D66572FEF8EC08A34DD7DC00BA7A5CE0668D225DC35B |
| public/assets/bootstrap-table/bootstrap-table.min.css | EFA4D5F9891F62251320D67A85DA87DA958B1F3D61F78B9BFC9C862DE79385B6 |
| public/assets/bootstrap-table/bootstrap-table.min.js | B7876C838DC2FFD5839EB4C4C72C5CF61A616652B0F79E70FB5B87A80069D290 |
| public/assets/bootstrap/LICENSE | 4620C84AD5CE8602FF65640ED6B7C8B78EBB9E036584F0EBC1CCC88206A4BB51 |
| public/assets/bootstrap/bootstrap.bundle.min.js | E4FD49181388C48EC5040BD3FE66F57C29C8E67FCD8502B3354B96EC7AB47CC7 |
| public/assets/bootstrap/bootstrap.min.css | 32C9BE4DFDC37CF3F34BB96355F62BCBA77A5E04D236EE254C3051F6A6AE142D |
| public/assets/css/app.css | 37E6A1E4752BDE85B18394CF97ADAA0A0404C09A9D13CD870E611DD0FD273945 |
| public/assets/jquery/LICENSE.txt | D4DB9EBE6F29F5168EAC45AD713F055623AC5D0DCD5BA92DA23D650AE012020D |
| public/assets/jquery/jquery.min.js | 0ADD48A12B6EB4F8764D296E52D4A0A4A14328E79581DBE0346A887B3C7E46AB |
| public/assets/js/app.js | 0AD2C38811F67121C5B425597EA13026BF8EA189F887E3A87C9551BA75364610 |
| public/assets/sweetalert2/LICENSE | 879AA33FEBA35B3428C6485FC17CDDD8C820D7A8780281AA945E60582A28C4B4 |
| public/assets/sweetalert2/sweetalert2.min.css | 56A05A8123DA870CE3930F3F134280636DC098566E601C57E9FEAE543818D6B8 |
| public/assets/sweetalert2/sweetalert2.min.js | 8C455D695EB2B19C576120D54D31E81E567946216602D04CA2FB33F96C20847A |
| public/index.php | 14058C4397A257871BF313C0631D513DB84ED89762DE00B555E9FECE76915A95 |
| storage/logs/apache-error.log | — |
| storage/logs/httpd.pid | — |
| tests/build.ps1 | 550A2B9CB883B441CED517154510D61C96D19F6685540090059291CBCCE52A1E |
| tests/fixtures/order.xml | 9CB9B3D279FCFBB25A24B6C9A6B0C1A7DA80E32ABC6C19FD44FF0119C796A5C9 |
| tests/integration/linked.php | C8634C51918E036145DCED56F7033E9B391E6DFDE690FE416CE79C12603FC8BF |
| tests/integration/loopback.ps1 | A32D81FD4E6A16758320A7AB6DF87FA3F461BB4DA427CB573A5381C8E674EE34 |
| tests/integration/recovery.php | C2B08AB6C923619692E597C22F38658A6752C8604F198844BF67D82D1BA1CB65 |
| tests/integration/refresh.php | 30E4B059C33253C39B3D398AE31B2CEC8823199ACEE60FD5702CD516F63B336D |
| tests/integration/render.php | 70D823C4713C7427EE2F53A1595FD46CBE3413697F23F13B9758793B47438BEF |
| tests/integration/xml.php | 35AD0C269CF1952E9308A4163803064DE4090169A3BFED9840EC73D60280C1A3 |
| tests/unit/backup.php | 086267E51122C3D2AA88DC5C96A43BCD1A38CDFE5825F778C24105BB4487CD15 |
| tests/unit/compare.php | CF978E5A8EBD59668D1B529D74B215A87EA6117C8488EBDA22D7B4939E850CB4 |
| tests/unit/fifo.php | 2B2122A8A7E4BEF093DD8F265FC3701954D9FF54399AD230801948CB667B7B78 |
| tests/unit/safety.php | 482ADB7474038674CF7426FFBD158D38FF633829EFB0EA6F24F8460D60E86F57 |
| tests/unit/schema.php | 05008D99C0C81561E1D712A400CF986DEEC4C0C4CBD069119A13746A923CE52D |
| tests/unit/states.php | 6B1248EA013A9789691D6B69790DF723068B850D2C47576AD93CD4625DD48155 |
| tests/unit/sync.php | 43B22D4D4FBCC17A718EA8E0DF1A44ADBD3CA332D3A5257EEE468FB8F30FCA15 |
| views/activity-logs/index.php | 2FB5E2EE6213D5979AC8A07EFC3D97D5A5B11596324A9D0E8036B894CA5AB0DA |
| views/dashboard/index.php | 039B0BDC51197F47720CE1AE70FDBE0FDF7190E24F315621465B0DECDD6B0E01 |
| views/drafts/index.php | EB928E3752BCA03B6CB20E82CECBFC33A0F93FDC2D2C84AFCE5A79613A81D84E |
| views/invoices/index.php | C1777B0EC0B856C19A26B3B8782DA449BC6243F1F1743DAC82DCD1E70E544B59 |
| views/layouts/main.php | C71661290DCC2F2DAF09669F30E9CD1918451250F245B903276E9B5D1BBA9BC5 |
| views/master-data/index.php | 90508D279C2A1510DC2E0EC77703A33EBCAEE4616A538F2944A2E09EC35A37AC |
| views/reconciliation/index.php | 2E161E7C8F1729293FF26A9D765E1FCEA9C401C8B03DB6016337C7E9EA49B615 |
| views/register/index.php | 4FBAB3E53F665B864A09A3D12DDAA30B27F290A97E50B98BCEF727A0ACEF1C10 |
| views/sales-orders/index.php | 04CE162FEBF124E548AE95C09A272A94BFD43B3667D7A781420E7D5605D782C9 |
| views/settings/index.php | A881EB24A923FEEC4E0517AF1E4E8F3945DF0D3E4EC8E2C7628FBAE4DB3238AD |
| views/synchronization/index.php | 3458E72709C976B1FC1372A4913E89750FB8085CF5E0834F5F09022481BA18B1 |
| workers/quickbooks_worker.php | 456ADBDDD797E672B469F345B603106E9BBC217E2BFDD88B7D314709D2C15B2E |

Concurrent source formatting continued through the audit cutoff. The final sweep included app/Controllers/Api.php, app/Helpers/Decimal.php, app/Models/Cache.php and the following checksum refreshes — app/Models/Cache.php, app/Models/Register.php, app/QuickBooks/LinkedInvoice.php. App-wide PHP lint passed. This inventory records the cutoff, not future edits.

## Continuation • 14 December 2026

The preceding evidence remains the original cutoff. See [BC01–BC17 comparison](FINAL_BUILD_CONTINUATION_AUDIT.md), [BC01 inventory](BUILD_CONTINUATION_BASELINE_AUDIT.md) and [change history](BUILD_CONTINUATION_MODIFICATION_LOG.md). External TEMP metadata unchanged. Migration, synthetic desktop, recovery and restore evidence supersede earlier environment limitations only to the extent recorded. The SDK session remains blocked.
