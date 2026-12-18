# Phase 2 continuation changes

## 18 December 2026 • Customer-only selection

Actual desktop invoice preparation now selects by customer across eligible POs. [Verification](MVP_COMPLETION_REPORT.md).

Source SHA-256 values

- `app/Models/Register.php` `a46dd43f918fb40ddf409ab782456984cf3c2d436d354615d93124a597b0fcde`
- `app/QuickBooks/LinkedInvoice.php` `81268e53993d21bdc6904a3c8573597a07d6916e3d1324d4363f8e01e3ec59a6`
- `app/Services/DesktopWorkflow.php` `3c6c47a4123655c3c56bebaa6e14c1670e9957bb1c1f77d9eeae6448d3ddf515`
- `app/Services/Drafts.php` `da570e97eff6baed27aac8d3c0f610f98dbb4c9680206c798a96a77f56728258`
- `app/Services/Fifo.php` `934e0c93c799d368e387e0c0d78516a24ef50c351cc116c77d44c753e40738cc`
- `app/Services/InvoicePlan.php` `8034fac045077b597e04a4f468698e19caa49a94c19a6c154c8673a556df5def`
- `app/Services/LiveInvoice.php` `bf3d19e58c5e55afd5b99372cb3f1b567711f4211f3e3da38753a38cf4349252`
- `app/Services/OrderScope.php` `2cda8e8d99bf64440789ed8cfaedb5214ff57cc153122aa6f7fad2099a8908cb`
- `app/Services/Review.php` `69a59d57953dad95dd9a53202ba8e4ee7684353150f8a55e05f93f475e74d8fd`
- `public/assets/js/app.js` `8dc72c8679d66edabcda1598ee993a7286dd457ff9061c9b79faffe3e281ce62`
- `tests/integration/cache-desktop.js` `ab5e0642a95f73e27d0abd96527a61ebe187d82e51176e57c6ae21f05365acfe`
- `tests/integration/desktop_invoice.php` `ab9db318b9e81986eaae996a3eb82763d15d92ab5c96563bd4e64683eca3c7bf`
- `views/invoices/index.php` `f10dea03f79b2c6bb1b0bd83242b32b78a56c70e230135931d125f44224ad8d1`
- `views/synchronization/index.php` `090da18dde54fd55b0b94de2326a160d3d17c16ad0f939905a2c54b66dab0fc8`

## 18 December 2026 • User-operated workflow

[Scope and evidence](MVP_COMPLETION_REPORT.md). The workstation launcher was rebuilt with its preceding binary retained in ignored bin. Private backups, operation files and identifiers remain outside the repository. Source and focused test SHA-256 values follow.

- `app/Config/Database.php` `efc1359710bc20401cd331fbb52e022b191a037f140f46b0b71a370e1ef2c8f0`
- `app/Config/Integration.php` `284ad87026a2e858a7436b254cbecb4f95c39358966d01982ee911280f4495ab`
- `app/Controllers/Api.php` `f5a46ca91c1adce65f7780e1c85be187f81dcfc9aa4c023e28cb15e5a4367fd7`
- `app/Services/DesktopWorkflow.php` `621b4d59a60373ff38413ab53d0562b0f222f9496093039f3e4b2a2e94d41351`
- `app/Services/Drafts.php` `fe68a12ef8913da8b0e37016fd961aa299489dfe13769ef247b359efa13e315a`
- `app/Services/InvoicePlan.php` `13597289d450c4be8ef3854da2516cb521fc7ac3648b2477a7edb63fec1e8e8b`
- `app/Services/LiveInvoice.php` `b828f4df0af42d504cd4e964edf517089f621d6dc577b36f5e6ed56643d5d255`
- `app/Services/OrderScope.php` `3c3fccaabf15c9e48b973d15ed33d74ed8b08db03591aed23876e14e74cbaaa9`
- `app/Services/Refresh.php` `b16eb9b76680a89d34f7a5ff62bdb9b53018a3aed7752513723b609050e4d558`
- `app/Services/Review.php` `3cb33df0a618c1ad53184244776f377b0f4dec2f5097616398862b0ab39ede61`
- `desktop/launcher/Launcher.cs` `debce302a5cef5c1104ace34bf731cb740b9b02d47db7a6a91e2229a78a1e923`
- `desktop/Start-Actual.ps1` `b04847d1f2729a61a33f7fa9350403c98e8f3cc4d35ae0a1b12383e03a165f78`
- `public/assets/js/app.js` `48775341deeeca7bf0ec086a8cd2651e0f4b4fef22488178af8df3c442f5947a`
- `tests/integration/cache-desktop.js` `3ba92df3a73121d60943d93135d6b3f85e6fedc2cce943c62dee38d2b20c800f`
- `tests/integration/desktop_invoice.php` `e87b34529424ac9a10284e66c671d4c8ae6a6486d99d2f5c23db9c2de140ea4e`
- `tests/integration/live_invoice.php` `ba1ad5a9800f94625d0ab1a328642f69b45f3c898b9452317b1f26fd4219aa41`
- `views/invoices/index.php` `5bdb8455219ee33293b4d488f9fe32ee7514c84f7a1c3295382487bd6d7df98b`
- `views/layouts/main.php` `96641e99f3f94229ced596bf347c33bcd4161bd17a9182380a608bc96bebfd22`
- `views/synchronization/index.php` `815d2ebb7daaabdfce6610f1f5c0762698e3539701a4a28f642ba5984944f54b`
- `workers/quickbooks_worker.php` `c537c808f6c5862b09254a6658dacf4d2b135eb3c0735be7f1bb9d2054f4f820`

## 18 December 2026 • Desktop actual-data integration

[Results](MVP_COMPLETION_REPORT.md). Preserved the earlier executable in ignored bin, rebuilt MET.exe against existing assemblies and created ignored local pins. No Git operation. SHA-256 for changed application, launcher and test sources follows.

- `app/Config/Database.php` `2963a44b129a6b80ec261f14e9d0ba03a06bbf22bc1588d0596917b1fc9d70a5`
- `app/Config/Integration.php` `62a8941210f7eb3372d62facdc258cb5e600725d0b1a57b1aac1a914a7c17a38`
- `app/Controllers/Api.php` `7bc6608f03851f38e0687809aa05eedafef20b380d7fe906265ffbedebbc3aeb`
- `app/Models/Register.php` `8ca2b775fe2e57a3903bb226fa842009887ebeaedf1c07f411c4efb0f9319b59`
- `app/Services/Drafts.php` `beaaa1f7fb5ede5b1b19b99988b227776b917f0f953190e54d1605b7cce2eb22`
- `app/Services/Review.php` `a63e6119dc7e6f887fd6ba8737556a95841b3a18fe5b6400b9a77cc3b080474e`
- `desktop/launcher/Launcher.cs` `335a6875a05cce6b4b52a364afef9d279fa0a97777e6cdfb2380b7b176944e13`
- `desktop/Start-Actual.cmd` `fc05169f4f029f35febc497e54cb5c121e21d06a32305ce50e4dadd02053cf1a`
- `desktop/Start-Actual.ps1` `97d0d28ffbd6f4ecde49783e7e2f48acc479f953def2dd7bc2c48179d9907d22`
- `public/assets/js/app.js` `023f909763cad56664e9d7b9dc765b0fec6d4a33882f486fd99e0636c841cffe`
- `tests/integration/cache-desktop.js` `556d4fc803599588a0df5e5c7ec0c5111b378d995f55c5417962ada2aeeb715c`
- `views/dashboard/index.php` `0408499c5c66f1adf32e88ad2abf7f471b270949a82aea3a03481d40ba0f751b`
- `views/invoices/index.php` `a32924c58b77a84c13b74b0d03d9e7846687240c9eeee86880a886769bf8ca48`
- `views/layouts/main.php` `3a64a3ffe259493174c64a13fd7b1a883267e7a15dffe33d7eb831f857925bc2`
- `views/register/index.php` `376822b2a99bb5add33d88b7b647148336f1004091a06b547269ef4127b26594`
- `views/sales-orders/index.php` `d0df886df1dca116fc8c8d0228c50248cfc77ceaf75e24efafb93042bf2903a9`
- `views/synchronization/index.php` `aa1397a1deed489ab465988a29673c7ffb4baf1451358ebebc8f5bafa7d26dc3`
- `workers/quickbooks_worker.php` `dc20f61c32371a49634fc194bd8fc672203b94a0d226e924d998b0a830c8e0c9`

## 18 December 2026 • First linked development invoice verified

The single attended write authorization is consumed. Preserve the verified request, allocation and recovery evidence. Never replay it. General posting remains disabled. See the [MVP report](MVP_COMPLETION_REPORT.md).

The submission work covered Cache, Desktop, LinkedInvoice, InvoiceCheck, Jobs, LiveInvoice and the isolated live invoice test. Concurrent workspace changes included Records, Drafts, Refresh, JavaScript, SweetAlert2 and views. They were preserved. These SHA-256 values describe the PHP and test files at verification, including concurrent edits.

- `app/Models/Cache.php` `26cc21daeb10a7b18160d9c889f8ea1c20f208a2a79f47d01125ee9e68631497`
- `app/QuickBooks/Desktop.php` `f6a6a3010e8b68bdd09e7f040011fc15b5e31d39c0d9687932f617f2d18a45c6`
- `app/QuickBooks/LinkedInvoice.php` `89a6a4aebddf770cce834b1119e86d389da4a38e36d38f09d7b995c2802fafae`
- `app/QuickBooks/Records.php` `930e952e92bbbf03db0d787bf2710f4ebab719dd6bcbaa573a6d854a8f639fe1`
- `app/Services/Drafts.php` `ebec9500f26742bd3890f8cac83bfa4963cf23ee0eb0aa57e22572fe4cb1b780`
- `app/Services/InvoiceCheck.php` `ab4279cad8e3ca1be25d757b0773c0d62043d8c7bc85a766759d8194b573d7c3`
- `app/Services/Jobs.php` `62d42251a86fbdc11d7ea5b153e9fbb85f3e5fff039b5845e6c211f0b17ebf27`
- `app/Services/LiveInvoice.php` `bacf6733bf9a55f340c7773c5fa6d84a77d2703e1b0df1b0e994f9085a528a07`
- `app/Services/Refresh.php` `06b629aab3559fe0579560a806342aa6896ea4721a7094c07daca5b0916728f1`
- `tests/integration/live_invoice.php` `7128e9d7cf87236d2a25c6951e188e08044b51b95c8e46d1e746a4d48bb72575`

## 18 December 2026 • First invoice preparation

[Eligibility and preview evidence](MVP_COMPLETION_REPORT.md). One scoped local eligibility change verified. No QuickBooks writes. No application edits. Report SHA-256 f6003b7c1940414fcadbe2fe2875d13b72cb4417c093820304483e1f15004f28 → a3c2cf2d0d56cd1971cef1830be743befe5784aa00d0040e5068667e2ba67387. Opening log 25b705b282f82b28623fe6903309a9ad1afd4525d6a1623d463ef5b5214dcc89. Closing self-hash excluded.

## 18 December 2026 • Attended recovery and SO unit set verification

[Single session, validation and remaining gates](MVP_COMPLETION_REPORT.md). 199 files at both cutoffs outside Git. Log opening SHA-256 75fbc424fa6e982bf5420f079e24d9d6930c81352be3f8293faad1c08807637a. Closing self-hash omitted. No staging or commit.

| File | Opening SHA-256 | Closing SHA-256 |
| --- | --- | --- |
| `AGENTS.md` | 4fe159bd6b40bb80358938c09ada4aac60b4726e8dbe87f549c505154d13e646 | c10f515ce5dcfe2be991a2fe246566ec389dfd3566dd5bb885559a8db64702b9 |
| `app/Models/Cache.php` | d61b975c830609fec38e8900f43e07d868b1c275ab13cf858da5d99c58be33e8 | f3ebae5b3574e41e11df4a869ed49aa7cf4ea2c3fd1f7367c9e61b280afcde48 |
| `app/QuickBooks/Records.php` | 4d7016d228cc87cae721df07ce8896b4f6d2e1be91610525beaa0c1c93b8bc23 | 74bc75c49b6a26c78254b328e56ba215a50c1c65b65b71b266b6987d8e661996 |
| `app/QuickBooks/SdkError.php` | 6e35e47605f8a160360c56b5cab8308d93fee1dad1b5743618b7948334c4498f | 423f16283001ecbfa929e0e8d71462df3e2ff0cb4dcfec789db95de77d87d676 |
| `app/Services/Refresh.php` | 34333f9d032927f1802d6e284e04ae0ffbca586a9d1da5d70a4f5e8622422103 | 0124c3acd46db4e6722c08e7a83a96b924b1fd99cb8a688fec00ffb676467468 |
| `app/Services/Sync.php` | ebf365949bba9c156e3020049fb42f4aa5f48ad2671ee89db3f2bfee41b930c4 | a0c6069d87b1fe59ab3a0960e8421d20b180419a20c7a3813a1e0613e5264ebb |
| `docs/audits/MVP_COMPLETION_REPORT.md` | 813d625cbe321e8d1181401d82935131fc87a299f98a23691d8a9d41f3db923a | f6003b7c1940414fcadbe2fe2875d13b72cb4417c093820304483e1f15004f28 |
| `docs/CHANGELOG.md` | f9d1ae3d0f56374854cc695a14da1c7867cbea7e453a551c49cd255c8ad8611c | c3f689c388860f29168cb6c0862210413f37d30af3b97fc89478a83b315d0a03 |
| `docs/DEVELOPMENT_STATUS.md` | 71601fc986934723cf5b18cf7117a434517fbed2c1f3b09754ef3322ff6554ef | 3f671d102935a00687336891f7e95e7194a822e0f629b104269eac1c43fa1443 |
| `README.md` | 0edd7761651bf1af55265b84a30a3de91b3c69049543bca066846bcc562a1fe5 | 6e8e6e181e37921e8f45f866e9a70a3874a7c337925131de4eb27486bdf8ef5d |
| `tests/integration/compatibility.php` | cc4976413f2cec6403d5e3a6372e35ca70a5df73892f494f32baf155f1f83b2a | f338704af54c4cad8801f03da7c089c353e217eaecc3652101425e9dffbe5a41 |
| `tests/integration/refresh.php` | 53ca4488600c73a33ef3c03ef6d3e4a2c040a70826e6e6b2e759f748792faee4 | e0bb57096517cbe115dd6f43276b9f772eaea72d5306291ddb7e1ca0df54dfff |
| `tests/unit/sdk_error.php` | 24fcc3848f8a53f94027e989ac6ad01155fe57220c361a6a5771271e32cd745c | 048470b7b7f1b84089a49d0072d5af35c4c555c492065043bb73b48c0398c212 |

## 18 December 2026 • Accelerated MVP

[Results and remaining gates](MVP_COMPLETION_REPORT.md). 197 opening files and 199 closing outside Git. Log opening SHA-256 8d189a7bc22128b30a02fae4ab081ad23a8c537c22b6d1ccdeb3f92764adc61a, closing self-hash omitted. Two external changes are identified below.

| Path | Opening SHA-256 | Closing SHA-256 |
| --- | --- | --- |
| `AGENTS.md` | de49431d9a075a62c018c98a60b3ebd8c995927717f1d40f60c95bba0ef5287a | 4fe159bd6b40bb80358938c09ada4aac60b4726e8dbe87f549c505154d13e646 |
| `app/QuickBooks/LinkedInvoice.php` | 4188d228ff308685736999c26be1d54af2377cc2551f6d43fecd2bc6be4706f0 | ba4aaabc6d435bd6d790cea8f6fd9a68fb9f517bad571101e0b68fba1aea86b6 |
| `app/QuickBooks/Records.php` | 12a709fb48e0db684b18861d78e751db37f76aaec49c9601f1332747b476b621 | 4d7016d228cc87cae721df07ce8896b4f6d2e1be91610525beaa0c1c93b8bc23 |
| `app/QuickBooks/Xml.php` | 91e84c8020bc28900eea9228d88ff5b904837bb86094a4e6d99a8f2218ab9d4a | 283a272e22c85fcc84ce2c713bff7eee557bd5c0ebfba11ef751dcc4fc98b533 |
| `app/Services/Drafts.php` | c78a3251af58eaf7f1f4b11f6d0e394bb769961cfc38b7c013aa9ebd6cc81794 | dc9388210efa666ec089406ba5ac94de3b91d4acc55c2fb5cab6f9cafaa86c55 |
| `docs/CHANGELOG.md` | 0cde7c054242fdec1a90ae8a9f16be5064410069aaf88b59147f4ff74e8dbdca | f9d1ae3d0f56374854cc695a14da1c7867cbea7e453a551c49cd255c8ad8611c |
| `docs/DEVELOPMENT_STATUS.md` | 87d5f1117bb41bfa4bf4da96d077ba3ade4708d8c97c42ab9a716f9853856fb0 | 71601fc986934723cf5b18cf7117a434517fbed2c1f3b09754ef3322ff6554ef |
| External change `public/assets/bootstrap/bootstrap.bundle.min.js` | e4fd49181388c48ec5040bd3fe66f57c29c8e67fcd8502b3354b96ec7ab47cc7 | 0f888c7f5810351852a3b92f07c711392179808457b32bc5959153ff11f856d2 |
| External change `public/assets/bootstrap-table/bootstrap-table.min.css` | efa4d5f9891f62251320d67a85da87da958b1f3d61f78b9bfc9c862de79385b6 | 5258950eb3596999f3439dd8d7b17389c1334c7339a3d71e95d3945421d22409 |
| `public/assets/js/app.js` | 1d3b5e6502d076d39839a155733c42f5505774a69b1cacf910620947abfeef6a | 74d4ad323db1c858636d4b2d6ecc5f24d2cffb7cca0a7e20a701a99d83ca3a0f |
| `README.md` | 28e154084eb83c485ba13e17be19588d577b8b19e8ddc8e608458bea05c48bbf | 0edd7761651bf1af55265b84a30a3de91b3c69049543bca066846bcc562a1fe5 |
| `tests/development/offline.php` | 5beaf2a1bf4a8cf5def351b95d0a32a9a544c4e0541fb53a251675960ea9d664 | 6b03ea2e4051d74533330ebde41104951b9d9a744316c81c2d58866fb4507dbc |
| `tests/integration/linked.php` | c8634c51918e036145dced56f7033e9b391e6dfde690fe416ce79c12603fc8bf | c005a75414aea8a63fc0fbb956a97b6dc42c79e4cce8c5f046933e7caf621f62 |
| `tests/integration/refresh.php` | 30e4b059c33253c39b3d398ae31b2cec8823199acee60fd5702cd516f63b336d | 53ca4488600c73a33ef3c03ef6d3e4a2c040a70826e6e6b2e759f748792faee4 |
| `tests/unit/fifo.php` | 2475db6dd925503ca095cab80fd08ebcc2490fba1747d74b27aa68f6945b0456 | cb611df1ca8019aa58fa2727fca2ea3d407fd3ff8cfcb3055ae230a43212f3a0 |
| `views/invoices/index.php` | b835f89ceaafd8076c8eba3e056745c7e67fba139878bb92df63785d6b4e929b | a036698b9e95ff15ca57db002e760e4c3a54b3b4344bf2375da6bd39271abd03 |
| `docs/audits/MVP_COMPLETION_REPORT.md` | new | 813d625cbe321e8d1181401d82935131fc87a299f98a23691d8a9d41f3db923a |
| `tests/integration/compatibility.php` | new | cc4976413f2cec6403d5e3a6372e35ca70a5df73892f494f32baf155f1f83b2a |

## 18 December 2026 • Excel reference investigation

191 opening files outside Git, 197 closing. Six reports and four documentation pointers below, plus this log. Opening log SHA-256 51d4ff7aaf1355201c3e18600d22091203de86fed023b6b88697735eef57ce32. Closing self-hash omitted. All 35 previously changed paths matched the recorded import closing values. No executable edits, staging or publication. Local report links resolved. The [report](BC07_EXCEL_REFERENCE_REANALYSIS.md) covers the authorized 3307 restart and preservation checks. The [comparison](BC07_EXCEL_SO_INV_BEHAVIORAL_COMPARISON.md) documents the pre-existing offline helper syntax error, source limitations and isolated checks. BC07 remains open.

| Document | Opening SHA-256 | Closing SHA-256 |
| --- | --- | --- |
| `AGENTS.md` | 4dbec12252640988d0b7d2668f8fbe7d2da2ac39ad78d7fe914cca464a688c25 | de49431d9a075a62c018c98a60b3ebd8c995927717f1d40f60c95bba0ef5287a |
| `docs/audits/BC07_EXCEL_BASED_REMEDIATION_PROPOSAL.md` | new | 6308ea7a4222d9390c67b73557d2635e279c53d5ddca016a388e71f3866dcf8d |
| `docs/audits/BC07_EXCEL_QBXML_FIELD_MAPPING_COMPARISON.md` | new | 9706213eb6c24315e18cd4fdc7591b5ee4df681b75f59b7fff1eabdd0a6b72e2 |
| `docs/audits/BC07_EXCEL_REFERENCE_REANALYSIS.md` | new | cad2c751e23eca2ef52369328b3d583e7f021c6cdf64ea25eee4048ca3e20d56 |
| `docs/audits/BC07_EXCEL_SALES_ORDER_PROCESSING_ANALYSIS.md` | new | 1bef318f2e0d8cdefb170feabed1fff324b4e7415367b1ec0faed35ca20cd504 |
| `docs/audits/BC07_EXCEL_SALES_ORDER_RETRIEVAL_ANALYSIS.md` | new | 778a970394167f38d16ae1e5c577a48f8b629ad9c559a069ce3c8296578bbf2a |
| `docs/audits/BC07_EXCEL_SO_INV_BEHAVIORAL_COMPARISON.md` | new | 9080d46dbf259644708f744994b0c11417eff38cfcff760d2b816824e9668584 |
| `docs/CHANGELOG.md` | 446200aa2f1ff39fd2c388e3e753f61bf42b36b13fafcbac8c35bba59bb26ba9 | 0cde7c054242fdec1a90ae8a9f16be5064410069aaf88b59147f4ff74e8dbdca |
| `docs/DEVELOPMENT_STATUS.md` | 3440984114c63cfce80faa0af310845354ed639849d0d4e4089607af04b09372 | 87d5f1117bb41bfa4bf4da96d077ba3ade4708d8c97c42ab9a716f9853856fb0 |
| `README.md` | 5b5faf8046bd2d8d25c85ef10e32ff5e9f72fcea7335eadebad76041d1fe4747 | 28e154084eb83c485ba13e17be19588d577b8b19e8ddc8e608458bea05c48bbf |

## 17 December 2026 • Actual initial synchronization

189 opening files outside Git, 191 closing files. New links resolved. Both report copies in the requested D-drive folder matched SHA-256. External report copies refer to the project for the execution plan and this log. Opening log digest `2264993bd49a12258fee7f5f064c89bbb575e5affdd85e16c3e55996c567b799`. Closing log hash excluded for self-reference. The first comparison below is the operator documentation inventory. The second records observed concurrent edits separately. No attribution or rollback. Local modification times ranged from 15:48:27 to 15:52:22 Manila, after the 15:40:57 invocation. No repeat test suite or re-execution. Review changed sources before a future run.

| Document | Opening SHA-256 | Closing SHA-256 |
| --- | --- | --- |
| `AGENTS.md` | 85a3fe73f30d0fc1ef56da703e8fdc934c20fdf9166dd19dcade36bcc639e4cb | 4dbec12252640988d0b7d2668f8fbe7d2da2ac39ad78d7fe914cca464a688c25 |
| `README.md` | 107dbaa9cbf22420a70d83c17b7ac4e61f05a9d67de8496bbf71e7aeba465dc5 | 5b5faf8046bd2d8d25c85ef10e32ff5e9f72fcea7335eadebad76041d1fe4747 |
| `docs/BUILD_REPORT.md` | a87ef522ded99f2fed90cce18870aa811bb7760b271bafb1276955d1063c2b72 | 4f3168dead01eaed47fe195541e8a24e9e653d5cfe6bb2c2bff2d2f776e657b2 |
| `docs/CHANGELOG.md` | 34814ad3a77ca1e7ed45b837c3d27069a0f21bdbbc3185370e4eb9a841cf6c87 | 446200aa2f1ff39fd2c388e3e753f61bf42b36b13fafcbac8c35bba59bb26ba9 |
| `docs/DATABASE_DESIGN.md` | 6c0d3cb844112a3bb4929e236d83bc5c470fe3806cf814807ea8448ba4764cb8 | 4807126388f4ae27b55b18f43c8fe49a4fe9a5d8df81b5ef4e76aaeffe027b78 |
| `docs/DEVELOPMENT_STATUS.md` | 772bf872365d88f4b9e1a17b69b994a4b8c1e2165736a151d7b2a2eaa9df1df4 | 3440984114c63cfce80faa0af310845354ed639849d0d4e4089607af04b09372 |
| `docs/QB_DEFERRED_INTEGRATION.md` | 12632c6ea3d5953c6173318c4401f171b19abdc19fd77d9e7f3b836b6facbb84 | fd788999e4e1cd6eb09dd19ac59b2283fe0b57e3b4597d204f85075078ea09ba |
| `docs/QB_INTEGRATION.md` | 255ec2823ccdd3cbadd4b0e8bd86cf90559d44cd229b19f9f6886de2ec5475f2 | 7e0884b70ff17ff4b85c850fc49c971289c028d4b9a4c76e5fcf832b35600266 |
| `docs/audits/BC07_ACTUAL_INITIAL_SYNCHRONIZATION_REPORT.md` | New | 6a3f5ee2569f7e8127f0ea5063db84762a4d40a86ba4886b73debfe87424437a |
| `docs/audits/BC07_ACTUAL_SOURCE_CACHE_RECONCILIATION.md` | New | e565fc8a53b2faaa94c4e31706d1c871ea2790086b0c41351f801ef048f82d50 |
| `docs/audits/BC07_SYNCHRONIZATION_EXECUTION_PLAN.md` | cdc14992884cace5be479693fcd88f322bf7ef46e63b6cbdd4649fb7d8d21dd8 | c885bbca77513a26286503b4e64b9810f6a3613a6470af4846196b4e995eec51 |

| Concurrent change outside import work | Opening SHA-256 | Closing SHA-256 |
| --- | --- | --- |
| `app/Config/Database.php` | 2b77d0539bde47b8cce4c53465c61ebde8ad6e6cb27f5d55302c7a26d200d0f5 | c32a587f1cef5cf936c67feca0b4c5c663d4a12c48aa0b7b81387bd1408debc3 |
| `app/Config/Integration.php` | d537fccb22d3e7da22bbc62e78312b6385b7170acaed6fa300c9ae432bb55dd0 | dac07f9670b37908914c9f821727e7bd84e009eafa5e028b3011ba02a3c807a4 |
| `app/Controllers/Api.php` | 69dbc0a68ac93921c0351f6ed1f77ae6b17d617ab75264f6f994346d9f7d0dbb | 59fcf873aaece5718f97833b1ae5731e4500360d788108ea9fc64f134b7d621a |
| `app/Models/Cache.php` | 2def17570f8ee9da3708f27a7333e63bbc245cfb587dc0fd9a12683889b90056 | d61b975c830609fec38e8900f43e07d868b1c275ab13cf858da5d99c58be33e8 |
| `app/Models/MockLedger.php` | 29b3fd911b6c34f4fb45d783b0438fa6826e94e96b3e523c1c0c1b782ebf23e9 | fa53f80f7555fb9b29474c6dd1c7b36493ce103596bdc64db929272b5ed5391e |
| `app/QuickBooks/Desktop.php` | 84ed094f689f6ee1bc81ea0f9f0df9693b47a25a159051e41ecddba70106128f | 7c15be12819a627bb57c6109b809cb98133555ff385eee414ff36430dbcec3c8 |
| `app/QuickBooks/MockCompany.php` | 7f56c6acc9dbd34ad786b46e20998f915fd4bcabc610859474649d13d56fefd2 | 99656a9f7e09582cb57d54016fe73cac029755d93ef4f803a262022261b923fc |
| `app/QuickBooks/Records.php` | e9f410cb438cd8e8d7bb42491438d36f41946e3f9f3f67fd27471d6acf8704f7 | 12a709fb48e0db684b18861d78e751db37f76aaec49c9601f1332747b476b621 |
| `app/QuickBooks/SdkError.php` | f33e065de9cfabb196910b71c0ff075031c151b66d694fa5f0f46990dc7088da | 6e35e47605f8a160360c56b5cab8308d93fee1dad1b5743618b7948334c4498f |
| `app/Services/Backup.php` | 976491d5bd531fda92c1bcdf3e9e15d567aad2b83b4211523f67d7d5ecd1741f | b21e51f5f8d6772c18d52b6d939789d30d603b4474fa949dcfc6fbcc9f9751df |
| `app/Services/Drafts.php` | a03ba51fb79e048df89ff888445ce146c0f796fbb489129afa8d352ed21dfd6b | c78a3251af58eaf7f1f4b11f6d0e394bb769961cfc38b7c013aa9ebd6cc81794 |
| `app/Services/Fifo.php` | 7b7100d4d13095d623cefd8b10192b6ce79c4cfe08d322f5a65d9439ada1d19b | 0d4fed85d3dd9224e29dc82147e14c90a8d6641cbe5da5f54dc0c7c9a95c3c28 |
| `app/Services/Jobs.php` | 519cf300fbda4a2f58705fc8aee14b73802bf66f9ad1942f25befe0bec0caa58 | 28136188379c1207dc1b5a1eab1b50465bf2a31b679d1358bf5f2ce3f8f392bb |
| `app/Services/Reconcile.php` | 4e7f691aa9270777f9637f5b32a245a18c256d87a164aba331cb404f17d61e6e | 736ae8663344b4b106f6054e22ca7428fcda63ab414bb27be69aa24dc482b0bc |
| `app/Services/Refresh.php` | e64fddafb9664603798d4a2eacbfe07b9e13662f7769215689c4b03c7154addf | 34333f9d032927f1802d6e284e04ae0ffbca586a9d1da5d70a4f5e8622422103 |
| `app/Services/Simulation.php` | be6303c3f087658c5c155059876052b1ba7251bb139be398bb4a169370492787 | 01ef2b56a7a7d4cc29483a5e1464e734fdc96b1d29679720b89d1aef417b1724 |
| `app/Services/Sync.php` | fb9fcf7db4c0f7d59303e8fc33fc138a7339abefcc37e33bb9d542cf959c31f2 | ebf365949bba9c156e3020049fb42f4aa5f48ad2671ee89db3f2bfee41b930c4 |
| `app/Services/SyncProof.php` | e0e71c915524c2ad14344d2122f2805658165c5c40b99925a6c5808a6526a4fa | 3bae52897fa871ae075f93744b6b7dc5739accc28c967b5c4af1ef1beece1e55 |
| `app/Services/SyncRun.php` | 36ffb5641ab835baa81aaa13c2368bb70b3db11ec8092ccffe8ceccc0e25faf1 | b61a230a2a8b535313dabb8a89567642e681a6195210b40d42f713b42e36d53d |
| `public/api/health.php` | 99bc52abdead53c0b89b35844134a20435cf32299758beef4096cc946bbc7df5 | 58bd4b2cdf9a438ff80f3079d39fa0d20cd959f9ac462d2ce81d9b070b38a374 |
| `tests/development/backup.php` | 6eb5d1ea7447edd1019aef502bd8cd733071da6569d8e4b2a9b14b1f5822f59a | 4a749f39b45822d7b550976375ca4d709cdbb0c3828498095e5a5a583e4e21b1 |
| `tests/development/connection.php` | d6e6b79aaeb596cb4fa675423545677ee9304734bea3c845dc4a6ad4622ead63 | ce64c047a1efb7a3f6efb8ae9fcf77fc971cfd3bb03834b7b2fb46a7607b3355 |
| `tests/development/drafts.php` | 6f2854af7abcebdb8410b2d71188d371996121390b515d7ddf1a5b080151b4aa | a4caa4a3795c6c7222ab579f63a24457525f54f0d1a360ac46892087fd2e76cc |
| `tests/development/duplicates.php` | bbf26eac4dc7c42cec2b2147a7214348fae0ed3dd7e31141448b515ba61e58c6 | 211fdb0d32106d67ab795bcc8affe1ad612908f4d0f9b84bd97a818db5e80962 |
| `tests/development/fixture.php` | 2a737795f48b15dba726776e9ddb01cbd81e69f37e76d91c0a2c0d8a86d29287 | bcf49e926d23e076f6adf51d5c08b70ae3139d8c05435c4fc7ea4f8615550354 |
| `tests/development/offline.php` | 6b03ea2e4051d74533330ebde41104951b9d9a744316c81c2d58866fb4507dbc | 5beaf2a1bf4a8cf5def351b95d0a32a9a544c4e0541fb53a251675960ea9d664 |
| `tests/development/reconcile.php` | 2b434c7bb1bb893dcf05c9186b8a52c5bc6f392a0493db752f98b5279dc0ca7b | 77e13bbfbf3cc486ac2d1f47a445a23ff2941a6c1fe23f15c7c64274f8fdd829 |
| `tests/development/recovery.php` | 6813e407dd5e01996906c45c8ce518a6fef972640f2c0a56c9b985efb4e43663 | 76d76d25bbc21621c916885178e540942da7daa830cf7a7b23444888d4933486 |
| `tests/development/refresh.php` | 044e035ce48c8ca2cf2b9e2ddadcc400a52ae0f4cb85ff3dcb510adb411c2621 | 596e2b130910d8e164769b4e10ee27cafb77945ea9a2804ec191cd4d8686595e |
| `tests/development/startup.php` | ec4d9ac427de0b6881c9ba1867ef7bb6ce11ea5319a8f5ce3f00bebf342e6927 | 30d8bc1d8b8db930040aa55976d0638cce9159cc85d0e3dc9787eeabc8f9a022 |
| `tests/development/sync.php` | 2905a8f7b7f79fe5865960114d6c3a2b820ab70b17f7193552a962826d72ecc2 | 9435593c6296b0fa2a44abbec661603b0c2c69e54a1f6bc06901705bfb103d19 |
| `views/dashboard/index.php` | 406a03fb9fc32f9a968210e53884fe5429982ebeebd25df05107217f47b14a5c | 2bb1e37d217944dd024978c883420d136c98c7a5e002773568dde18d662f98bc |
| `views/invoices/index.php` | 8e3e90cda0be1995ea3fd87d127d45e62f92d370dd1cc357720283d6ff3c5b14 | b835f89ceaafd8076c8eba3e056745c7e67fba139878bb92df63785d6b4e929b |
| `views/settings/index.php` | 3a7a0e8fbe41f7a49a18d4fefb40e10939b49fc9fb375b435818987d995cc3d4 | f6eca87923d1f04d2fabf49fbc1ac27d8e624947b03700e7df38c72a35939bcd |
| `views/synchronization/index.php` | 8c908e285e684d74ae69d01e30deb7b1b57f87b0df0aff6f08578bb4696f9d24 | bf22197d953e2b95224fd0b5ad1bd218b750ee98b77a5026852b34620ad4aa95 |

One authorized full job executed using the recorded command. The preflight backup, prior scopes and separate validation environment matched afterward. Added two reports and ten dated notices including this entry. Private operation record and encrypted diagnostic stream outside the repository. No application edits by the operator, staging, commit or push. [Import report](BC07_ACTUAL_INITIAL_SYNCHRONIZATION_REPORT.md) · [Reconciliation](BC07_ACTUAL_SOURCE_CACHE_RECONCILIATION.md)

## 17 December 2026 • BC07 actual MySQL transaction validation

189 closing files outside Git. Twelve insertions reproduced the original hashes when removed in memory. New links resolved after using an ASCII match in the verification script. No deletions, renames or staged blob differences. Opening log SHA-256 `52e96d7890c26093198770cdc564a259010567d79d951e0b16fd5765ed5148d6`. Closing log digest excluded for self-reference.

| Path | Opening SHA-256 | Closing SHA-256 |
| --- | --- | --- |
| `AGENTS.md` | 880535c28bfd60fc91185eb416aab534b83a6512efdc2d8dfa980814b288fc3f | 85a3fe73f30d0fc1ef56da703e8fdc934c20fdf9166dd19dcade36bcc639e4cb |
| `README.md` | d4163bc51855faffe7f2208d8d65ebca1be94aa52dca5ab763810ab4b92dd8e7 | 107dbaa9cbf22420a70d83c17b7ac4e61f05a9d67de8496bbf71e7aeba465dc5 |
| `docs/BUILD_REPORT.md` | dde0f7037d1984f9f112234db6af9b3af4766a1fbc4992a90e063495af31ea63 | a87ef522ded99f2fed90cce18870aa811bb7760b271bafb1276955d1063c2b72 |
| `docs/CHANGELOG.md` | dd02d8673831b8022e8ee8c1e0aa43aa7b9f841688495b5c51f51146f5590851 | 34814ad3a77ca1e7ed45b837c3d27069a0f21bdbbc3185370e4eb9a841cf6c87 |
| `docs/DATABASE_DESIGN.md` | acaf4d8132534d70b47c3d22bd7e9415f6ded757a0d59cb48ee897058c2b418a | 6c0d3cb844112a3bb4929e236d83bc5c470fe3806cf814807ea8448ba4764cb8 |
| `docs/DEVELOPMENT_STATUS.md` | 2c3867973d3344c85a39f17dc67a1ed258e5e2de4a0a4ab0388723444cb76b09 | 772bf872365d88f4b9e1a17b69b994a4b8c1e2165736a151d7b2a2eaa9df1df4 |
| `docs/QB_DEFERRED_INTEGRATION.md` | e5845e6a683f3377887714f9f3ffe2481d1361ed50fe6a1599db1f7658510d83 | 12632c6ea3d5953c6173318c4401f171b19abdc19fd77d9e7f3b836b6facbb84 |
| `docs/QB_INTEGRATION.md` | fbe4e343d191848bc3cb3e69aa73a6c2801fd1aec20a666fc13eede739a9b7b5 | 255ec2823ccdd3cbadd4b0e8bd86cf90559d44cd229b19f9f6886de2ec5475f2 |
| `docs/audits/BC07_ACTUAL_MYSQL_TRANSACTION_VALIDATION.md` | New | 0bcae69701e62c5c3cda41f701e1283f520086dd0757f0f3de0bf9be6c9fa3ec |
| `docs/audits/BC07_COMMIT_OUTCOME_VERIFICATION.md` | 027016a808abc61f0cb8c07bc19d17e0e2c4fb69596ede43cc07bd0737f665ae | f82cb4cb95a475e143df1889dc646a9196daedab4179612b6f2d14d1ace1bd7c |
| `docs/audits/BC07_LARGE_VOLUME_VALIDATION.md` | 494411c9d1ed50c93ec6e32160a4cceb865238a383ab6532a301108c0549f8f5 | 838ec192aead95da5fdba0a9d0b6139407fbb813eed5f72262f430544ee3d8da |
| `docs/audits/BC07_SYNCHRONIZATION_EXECUTION_PLAN.md` | 624b8169dac7f952df6466f5f8b335e779b5e46e6b6cc1e0a982b13a2aeca815 | cdc14992884cace5be479693fcd88f322bf7ef46e63b6cbdd4649fb7d8d21dd8 |

Opening inventory matched 188 files outside Git. Created one validation audit and added twelve dated documentation notices including this entry. No application source, shared settings, schema file, credential or fixture changes in the repository. Private operations comprised one isolated schema and account, test bindings, temporary synthetic diagnostics and actual InnoDB validation. See the audit for retained evidence and limitations. [Actual MySQL validation](BC07_ACTUAL_MYSQL_TRANSACTION_VALIDATION.md)

## 17 December 2026 • BC07 synchronization reliability

Closing inventory 188 files outside Git. Six additions and nineteen edits, no deletion or rename. No staged content differences. No private configuration, backup, cache, workbook, prior integration record or schema edits. Test diagnostics used randomly named TEMP folders with ephemeral keys. Log opening SHA-256 `1a7f06d7327617301bd389c6f71764b5c15cf51adc4c82e2de1553efe1762bef`. Self-referential closing log hash excluded.

| Path | Opening SHA-256 | Closing SHA-256 |
| --- | --- | --- |
| `AGENTS.md` | 6dd0459eee77665bdabdc67a0937f401f4c3b22284be0847f060569be958663e | 880535c28bfd60fc91185eb416aab534b83a6512efdc2d8dfa980814b288fc3f |
| `README.md` | ec09cc59d8b0cfc0575cee2918fcaa30cfe6e6468fb3276aa76c3b904be648c7 | d4163bc51855faffe7f2208d8d65ebca1be94aa52dca5ab763810ab4b92dd8e7 |
| `app/Config/Database.php` | 294b28de73562fc74b2900f549676174d38268af22d670da26baacc20f8e9030 | 2b77d0539bde47b8cce4c53465c61ebde8ad6e6cb27f5d55302c7a26d200d0f5 |
| `app/Models/Cache.php` | 66087ba51badcf06d85c0cd79ac2910078d25d017338a5fe895469e13372c3a3 | 2def17570f8ee9da3708f27a7333e63bbc245cfb587dc0fd9a12683889b90056 |
| `app/QuickBooks/Desktop.php` | a4a8c36952d8b67400b4153807a87c8c69adf2e21d1490743663b0bf3b2d4aa8 | 84ed094f689f6ee1bc81ea0f9f0df9693b47a25a159051e41ecddba70106128f |
| `app/Services/Jobs.php` | 61092512206d57bf3b6ec9c30518ee74d5cb6f6e48b7a39e4b827b162e144a3c | 519cf300fbda4a2f58705fc8aee14b73802bf66f9ad1942f25befe0bec0caa58 |
| `app/Services/Sync.php` | 236186d2af8cd615416fbd3a1a00568cb34d990662dbb7eb735279e23071c0d4 | fb9fcf7db4c0f7d59303e8fc33fc138a7339abefcc37e33bb9d542cf959c31f2 |
| `app/Services/SyncProof.php` | New | e0e71c915524c2ad14344d2122f2805658165c5c40b99925a6c5808a6526a4fa |
| `app/Services/SyncRun.php` | New | 36ffb5641ab835baa81aaa13c2368bb70b3db11ec8092ccffe8ceccc0e25faf1 |
| `docs/BUILD_REPORT.md` | fac7667ccfe0edee8dc0972e37a11589c079bd56a18e126ed9deef4cd5543173 | dde0f7037d1984f9f112234db6af9b3af4766a1fbc4992a90e063495af31ea63 |
| `docs/CHANGELOG.md` | 7e386f7f6332d51e3afeb1458ad255347be7a8c49a7c9faae9b95f8703f8abdf | dd02d8673831b8022e8ee8c1e0aa43aa7b9f841688495b5c51f51146f5590851 |
| `docs/DATABASE_DESIGN.md` | 64da64f38f9bb132f2505ddfd90e8778a5eaa5fd912ced38eeb14ab3043f41e2 | acaf4d8132534d70b47c3d22bd7e9415f6ded757a0d59cb48ee897058c2b418a |
| `docs/DEVELOPMENT_STATUS.md` | 0e25dde373a06e99506c52ce908578193a902f4a32030e66ee836ed11fb36e05 | 2c3867973d3344c85a39f17dc67a1ed258e5e2de4a0a4ab0388723444cb76b09 |
| `docs/QB_DEFERRED_INTEGRATION.md` | cd1c56b63d2fa167eb2aa784d14292856f56e351de2c67f92b46ff6e7cdd6b47 | e5845e6a683f3377887714f9f3ffe2481d1361ed50fe6a1599db1f7658510d83 |
| `docs/QB_INTEGRATION.md` | 454f18ed6b72e7c032fbfe8a15fac82249d47cb196832e439ab614a296cc7d1e | fbe4e343d191848bc3cb3e69aa73a6c2801fd1aec20a666fc13eede739a9b7b5 |
| `docs/audits/BC07_COMMIT_OUTCOME_VERIFICATION.md` | New | 027016a808abc61f0cb8c07bc19d17e0e2c4fb69596ede43cc07bd0737f665ae |
| `docs/audits/BC07_LARGE_VOLUME_VALIDATION.md` | New | 494411c9d1ed50c93ec6e32160a4cceb865238a383ab6532a301108c0549f8f5 |
| `docs/audits/BC07_SYNCHRONIZATION_EXECUTION_PLAN.md` | 5c5982e02ca10215b6d8a89c21dfef45760d6fc58f62ebf769480bde910d8670 | 624b8169dac7f952df6466f5f8b335e779b5e46e6b6cc1e0a982b13a2aeca815 |
| `docs/audits/BC07_SYNCHRONIZATION_RELIABILITY_IMPLEMENTATION.md` | New | d3bac14f2da18bb676cb77534bb439b22c020960840340d03234a1967c0fdcae |
| `public/assets/js/app.js` | 169b6ce8924cb83f91070d97b42b7143f8013b66b8cfce25370188c9907325a0 | 1d3b5e6502d076d39839a155733c42f5505774a69b1cacf910620947abfeef6a |
| `tests/development/sync.php` | 97ae70a0d55363268cad8a7b6b62a0137a0c883d6c93ba558abc55d5f4fa8b38 | 2905a8f7b7f79fe5865960114d6c3a2b820ab70b17f7193552a962826d72ecc2 |
| `tests/unit/sync.php` | 43b22d4d4fbcc17a718ea8e0df1a44adbd3ca332d3a5257eee468fb8f30fca15 | ae97abf24c267eeb3664f7b901a2f57e8c7acc9a7e64c610b1fec03606581cdc |
| `tests/unit/sync_reliability.php` | New | 51b83fff6582d26c0f21679639068f2a72068d7734bb531336e6c2c00b174ce2 |
| `views/synchronization/index.php` | a1083dbce52402820596f7326ade52a529d758970046b124ff448fc081e63ab9 | 8c908e285e684d74ae69d01e30deb7b1b57f87b0df0aff6f08578bb4696f9d24 |

Compared the previous 182-file inventory before changes. Read-only database and archive comparisons matched before and after. No accounting operations. Implementation includes worker, cache, transaction, SDK stage, diagnostics, proof, synchronization UI, fixtures, three new audits, revised execution plan and nine dated documentation notices including this log. [Implementation and validation](BC07_SYNCHRONIZATION_RELIABILITY_IMPLEMENTATION.md)

## 17 December 2026 • BC07 preflight

Compared 178 opening files with 182 closing files outside Git. The ten notices were reversible in memory to the original bytes. New links resolved. PowerShell parsing and PHP lint passed on the proposed invocation without execution. Dedicated loopback listener still present at 10:04 Manila. Opening log SHA-256 `e6924877da79dc804febf54f12e75d255a9d90dc9ec4c5365d430eba3f0e017e`. Closing digest excluded for self-reference.

| Document | Opening SHA-256 | Closing SHA-256 |
| --- | --- | --- |
| `docs/audits/BC07_PREFLIGHT_VERIFICATION.md` | New | 33d00ec1763032f5c4e2be7be5829f2b0e034baaaad2429f2f7a0f8243ae03c8 |
| `docs/audits/BC07_PREVIOUS_SYNCHRONIZATION_ASSESSMENT.md` | New | c06bb9c2856a8db07ec851324578498d21943e48654de4745c20f9246f2d07bc |
| `docs/audits/BC07_COMPANY_SCOPE_VERIFICATION.md` | New | 1e50944c99dbd3c5db06d8820275ac4967f272349d4404136d282e6c926269fe |
| `docs/audits/BC07_SYNCHRONIZATION_EXECUTION_PLAN.md` | New | 5c5982e02ca10215b6d8a89c21dfef45760d6fc58f62ebf769480bde910d8670 |
| `README.md` | a5b1a765c1f335196d2b1b17f49d8f50f927c0b06a66c1b0d7500b8097417b09 | ec09cc59d8b0cfc0575cee2918fcaa30cfe6e6468fb3276aa76c3b904be648c7 |
| `AGENTS.md` | 8d2b14702c3ada0b9822bebfb9921ff26895ec219d0bbe0d8b95f0164561e0c6 | 6dd0459eee77665bdabdc67a0937f401f4c3b22284be0847f060569be958663e |
| `docs/BUILD_REPORT.md` | 4e6b6280bde71c20300fb8bcfb8ab1fe1479be7ef6843add6b7d9f0cd1894268 | fac7667ccfe0edee8dc0972e37a11589c079bd56a18e126ed9deef4cd5543173 |
| `docs/DEVELOPMENT_STATUS.md` | 79ad357cf2e63b72672996101023ce8d5dc984292fdfb478029857c875dbc596 | 0e25dde373a06e99506c52ce908578193a902f4a32030e66ee836ed11fb36e05 |
| `docs/CHANGELOG.md` | c8617920b29a82906381f04f189052df17fdf589484222a392a4fa2e642bf73b | 7e386f7f6332d51e3afeb1458ad255347be7a8c49a7c9faae9b95f8703f8abdf |
| `docs/QB_INTEGRATION.md` | c22cd06dbadb4f5b58172fb1e7c79817a2f35605f57721ace65ebc0dfe5fa1d9 | 454f18ed6b72e7c032fbfe8a15fac82249d47cb196832e439ab614a296cc7d1e |
| `docs/QB_DEFERRED_INTEGRATION.md` | a9811003e50ff1de4596913f453c2c6be03f8019eb82f64d2ef0c3582eee6f3a | cd1c56b63d2fa167eb2aa784d14292856f56e351de2c67f92b46ff6e7cdd6b47 |
| `docs/DATABASE_DESIGN.md` | 89aba3ee2ccc857587fb28fba1101d999e5c3c3d52918c101f422e555f4cfd4b | 64da64f38f9bb132f2505ddfd90e8778a5eaa5fd912ced38eeb14ab3043f41e2 |
| `docs/audits/QB_SYNCHRONIZATION_COMPLETION_AUDIT.md` | 248021f181cfd88abe2f7ee7941be9b0e71d88cfcace2763b4b81eb58e7b0fa0 | 59bfcf6888c192a6acd3dc45b21347e5ace6e91fe6469716d06a11f4977e1783 |

Reviewed the unchanged BC06 inventory. Two pre-start guard errors preceded one pinned server startup. Performed read-only schema, scope, job, worker and protected backup checks. Created four BC07 reports. Dated notices only in README, AGENTS, build, status, change, database and both integration guides, historical sync audit and this log. No other repository edits, SDK, SQL mutation, restore or version-control operation changing history. [Preflight](BC07_PREFLIGHT_VERIFICATION.md) · [Plan](BC07_SYNCHRONIZATION_EXECUTION_PLAN.md)

## 17 December 2026 • BC06 attended verification passed

Opening and closing inventories each contained 178 files outside Git. All nine edits were dated insertions. Removing each insertion in memory reproduced the opening bytes. Independent offline checks passed for 72 PHP files, five JavaScript files and authorization, SDK error, XML and dashboard render fixtures. No live evidence inferred from fixtures. Log opening SHA-256 `df0dab8450743d78a6b45a554986be426b8ff3a16e871636e6a9a136d252cb9b`. Closing log hash excluded to avoid self-reference.

| Path | Opening SHA-256 | Closing SHA-256 |
| --- | --- | --- |
| `AGENTS.md` | 89092bf50b7c6d13a1d7bbdd91781905a884d38d8d8734567a7573638dbf3f5d | 8d2b14702c3ada0b9822bebfb9921ff26895ec219d0bbe0d8b95f0164561e0c6 |
| `README.md` | 5448e9ba7f18b4ac19a7b187ee9d3d5c012863f4d93cabd3482eb969ff1ec479 | a5b1a765c1f335196d2b1b17f49d8f50f927c0b06a66c1b0d7500b8097417b09 |
| `docs/BUILD_REPORT.md` | 99240b44ac332645da3062929df6b8b07b08a769bca32e06fd96910e6c8a02e0 | 4e6b6280bde71c20300fb8bcfb8ab1fe1479be7ef6843add6b7d9f0cd1894268 |
| `docs/CHANGELOG.md` | 1388ebce5755b4b2d303f9a9b44283dbc211eaf14ebc1ade0bcd3a5942e7e6bc | c8617920b29a82906381f04f189052df17fdf589484222a392a4fa2e642bf73b |
| `docs/DEVELOPMENT_STATUS.md` | 1529ec9ad2d7bf292066e7ea8a9fca8011e3059795b319b45679247352565ce8 | 79ad357cf2e63b72672996101023ce8d5dc984292fdfb478029857c875dbc596 |
| `docs/QB_DEFERRED_INTEGRATION.md` | c72f45c4906573bd812b6c6800524638a25b053669e33d51be041d3c9d3d33e8 | a9811003e50ff1de4596913f453c2c6be03f8019eb82f64d2ef0c3582eee6f3a |
| `docs/QB_INTEGRATION.md` | fb271ab256604603a77c74b11c76cafe1889c0ecb94d4c605866166d8c93af84 | c22cd06dbadb4f5b58172fb1e7c79817a2f35605f57721ace65ebc0dfe5fa1d9 |
| `docs/audits/BC06_REPLACEMENT_COMPANY_VERIFICATION.md` | e4706830dc682a0158c60e4e9273419066d56cb4e37af3356997f311afae536c | 29a67c723c04e14306ec8935a7cb808ac394275a1a3f0bb2997ef099f1c9fbe8 |

Reviewed the preparation report and unchanged transport. Revalidated private inputs offline. Detected an unexpected dedicated listener, paused and obtained separate shutdown approval. Verified the server and monitor, gracefully stopped only that instance, then ran one authorized CLI attempt. [Sanitized evidence](BC06_REPLACEMENT_COMPANY_VERIFICATION.md) records all stages and cleanup. Updated the verification report, development status, build report, integration and deferral guides, README, AGENTS, changelog and this log. Documentation only. No SQL, sync, retry, commit or push.

## 17 December 2026 • BC06 clean restart preparation

Compared 176 opening files with 178 final files. Only eight dated insertions and two new reports. Removing the notices in memory reproduced all eight original hashes. New notice links resolved. Final SHA-256 values below exclude this self-referential log.

| Path | SHA-256 |
| --- | --- |
| `AGENTS.md` | 89092bf50b7c6d13a1d7bbdd91781905a884d38d8d8734567a7573638dbf3f5d |
| `README.md` | 5448e9ba7f18b4ac19a7b187ee9d3d5c012863f4d93cabd3482eb969ff1ec479 |
| `docs/DEVELOPMENT_STATUS.md` | 1529ec9ad2d7bf292066e7ea8a9fca8011e3059795b319b45679247352565ce8 |
| `docs/BUILD_REPORT.md` | 99240b44ac332645da3062929df6b8b07b08a769bca32e06fd96910e6c8a02e0 |
| `docs/CHANGELOG.md` | 1388ebce5755b4b2d303f9a9b44283dbc211eaf14ebc1ade0bcd3a5942e7e6bc |
| `docs/QB_INTEGRATION.md` | fb271ab256604603a77c74b11c76cafe1889c0ecb94d4c605866166d8c93af84 |
| `docs/QB_DEFERRED_INTEGRATION.md` | c72f45c4906573bd812b6c6800524638a25b053669e33d51be041d3c9d3d33e8 |
| `docs/audits/QB_CLEAN_RESTART_PREPARATION.md` | 50b57e16c20d4ecebaa15a134e96dc5e05d696dbd94827b9ad4caebe29353d98 |
| `docs/audits/BC06_REPLACEMENT_COMPANY_VERIFICATION.md` | e4706830dc682a0158c60e4e9273419066d56cb4e37af3356997f311afae536c |

Added two BC06 reports and inserted dated notices in AGENTS, README, status, build report, changelog, both integration guides and this log. No implementation, schema, configuration or history edits. Opening document hashes and inventory follow in the linked review. [Preparation](QB_CLEAN_RESTART_PREPARATION.md) · [Verification](BC06_REPLACEMENT_COMPANY_VERIFICATION.md)

## 16 December 2026 • BC06 and BC07 status

Recorded the approved scope implementation, diagnostic and UI changes, manual consent, guarded development job, missing completion evidence, server hold and replacement target. See the linked inventory for paths and controls. No accounting writes or commits. [Actual integration audit](BC06_BC07_ACTUAL_INTEGRATION_AUDIT.md).

The replacement's single read-only attempt failed at BeginSession (80042580). BC06 is blocked on first-time administrator permission. BC07 remains on hold.

The BC identifier refers to the objective and corresponding sections in the supplied continuation directive. Each batch uses the preceding file contents as its comparison baseline. Paths are relative to SO-Inv. No deletions, renames, dependencies or system changes unless noted. Entry checks cover implementation only. The final audit reconciles actual paths including files outside the intended set.

## BC01

2026-12-14T14:26:01.7932146+08:00 • Baseline and Repository Integrity Audit • Completed

- Objective and initial state — Verify original claims without modifying user work. No inline repository and unknown changes.
- Work and rationale — Compared all 121 files, recorded the baseline and documented the exposed TEMP metadata and preservation procedure.
- Inspected — All 97 first-party texts, all prior reports and Git configuration plus affected files below, README.md and AGENTS.md.
- Created — docs/audits/BUILD_CONTINUATION_BASELINE_AUDIT.md, docs/audits/REPOSITORY_INTEGRITY_AUDIT.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Modified — AGENTS.md, README.md, docs/DEVELOPMENT_STATUS.md, docs/CHANGELOG.md, docs/BUILD_REPORT.md
- Documentation — README.md updated. AGENTS.md updated. Changelog, build report, progress and this audit track disposition.
- DB — No database connection or SQL execution. Environment — No persistent environment change.
- Checks — Read-only Git commands listed in REPOSITORY_INTEGRITY_AUDIT.md and tests/build.ps1 commands. 112 untracked, nine ignored, no tracked changes. All offline checks passed.
- Risk, limitations and open conditions — No committed source snapshot. Durable preservation requires separate authorization.

## BC02

2026-12-14T14:27:10.6903040+08:00 • Isolated MySQL Environment Resolution • Blocked

- Objective and initial state — Resolve MariaDB mismatch while preserving existing services.
- Work and rationale — Prepared a separate 8.4 configuration and installation runbook. Corrected BC01 document count to 30.
- Inspected — Service registry, listening ports, MySQL directories, XAMPP my.ini paths, .env.example and PHP modules plus affected files below, README.md and AGENTS.md.
- Created — docs/audits/MYSQL_ENVIRONMENT_AUDIT.md, database/mysql84-dev.ini.example
- Modified — docs/audits/BUILD_CONTINUATION_BASELINE_AUDIT.md, README.md, docs/DEVELOPMENT_STATUS.md, docs/CHANGELOG.md, docs/BUILD_REPORT.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Documentation — README.md updated. AGENTS.md reviewed, existing safeguards still apply. Changelog, build report, progress and this audit track disposition.
- DB — No database connection or SQL execution. Environment — No persistent environment change.
- Checks — Get-Service, netstat.exe -ano -p TCP, Get-Process, mysqld.exe --version and php.exe -m confirmed MariaDB on 3306 and PDO MySQL. No 3307 listener. Template inspected only.
- Risk, limitations and open conditions — No isolated instance established. Authorization pending. Port must be rechecked.

## BC01 recheck • Completed

2026-12-14T14:34:46.3915225+08:00 • Completed

- Objective and initial condition — Reconcile the existing BC01–BC02 reports with this resumption before any edits.
- Implementation and requirements — Read all 127 files or their digests. Preserved the 121-file BC01 baseline, 6 new files and 8 revisions. The database guard, example and two checks already contained changes beyond the existing log. Original temporary Git metadata remains intact.
- Inspected — All specified plans, reports and B01–B18 audits, installer, source and tests plus the listed changes and their dependencies.
- Created — None
- Modified — docs/audits/BUILD_CONTINUATION_BASELINE_AUDIT.md, docs/audits/REPOSITORY_INTEGRITY_AUDIT.md, docs/DEVELOPMENT_STATUS.md, docs/BUILD_REPORT.md, docs/CHANGELOG.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Database — No database connection or SQL.
- Environment — No persistent environment change.
- Checks and results — Replayed the Git commands in REPOSITORY_INTEGRITY_AUDIT.md. No HEAD commit, remotes or tracked content. Replayed tests/build.ps1 commands. 53 PHP and five JS files, twelve isolated checks, Apache syntax and launcher self-check passed. Actual text compared to intended edits and SHA-256 inventory checked for incidental changes.
- Risks and limitations — No commit or lasting Git backup. Source protection still relies on the work tree and audit digests.
- Maintenance — README.md reviewed, operating instructions unchanged. AGENTS.md reviewed, existing phase and safety instructions still apply. Status, report, changelog and audit updated.

## BC02 preflight • In Progress

2026-12-14T14:35:26.0132399+08:00 • In Progress

- Objective and initial condition — Recheck separate server freshness before any authorized setup. BC02 formerly reported only MariaDB.
- Implementation and requirements — Found a new user-local MySQL Community Server 8.4.13 instance at 127.0.0.1 port 3307, distinct from XAMPP. The user authorized setup only if still fresh and uncontested.
- Inspected — Private my.ini paths and PID, data directory names, XAMPP service registry, my.ini, PDO modules and Oracle Windows and multiple-instance guidance plus the listed changes and their dependencies.
- Created — None
- Modified — docs/audits/MYSQL_ENVIRONMENT_AUDIT.md, docs/DEVELOPMENT_STATUS.md, docs/BUILD_REPORT.md, docs/CHANGELOG.md, README.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Database — No database connection or SQL.
- Environment — No persistent environment change.
- Checks and results — Get-Process, Get-CimInstance Win32_Process, netstat.exe -ano -p TCP, Get-Service, mysqld.exe --no-defaults --version, Get-Content data/auto.cnf and the PID file matched only the new server on 3307. No competing setup observed. Actual text compared to intended edits and SHA-256 inventory checked for incidental changes.
- Risks and limitations — Freshness and grants must be rechecked during setup. The user-local instance is not a Windows service.
- Maintenance — README.md updated. AGENTS.md reviewed, existing phase and safety instructions still apply. Status, report, changelog and audit updated.

## BC02 verified • Completed

2026-12-14T14:37:31.6673146+08:00 • Completed

- Objective and initial condition — Secure the newly authorized development server without touching the shared XAMPP service.
- Implementation and requirements — Verified MySQL Community 8.4.13 at 127.0.0.1:3307 and provisioned an empty met_so_invoice_dev with separate installer and runtime accounts on the isolated instance.
- Inspected — DB registration, new private directory, OS process tree, foreground client and account counts, server variables, grants and authorization plus the listed changes and their dependencies.
- Created — None
- Modified — docs/audits/MYSQL_ENVIRONMENT_AUDIT.md, docs/DEVELOPMENT_STATUS.md, docs/BUILD_REPORT.md, docs/CHANGELOG.md, README.md, AGENTS.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Database — MET-BC02-20261214. Rotated only the expired development bootstrap credential. Created one schema, two scoped accounts and two grants as detailed in MYSQL_ENVIRONMENT_AUDIT.md.
- Environment — Created four private Windows DPAPI files in the private MySQL folder. No services installed or reconfigured.
- Checks and results — The identity query and SHOW GRANTS, SHOW DATABASES and table inventory passed. First freshness check stopped for a foreground thread. Read-only inspection identified only thread/sql/event_scheduler. Repeated with this specific daemon excluded. Both application accounts see zero tables before install. Actual text compared to intended edits and SHA-256 inventory checked for incidental changes.
- Risks and limitations — The server is a user process. No automatic restart or service installation. Protected settings require the original Windows user.
- Maintenance — README.md updated. AGENTS.md updated. Status, report, changelog and audit updated.

## BC03 • Completed

2026-12-14T14:39:04.8037950+08:00 • Completed

- Objective and initial condition — Verify and install the first 21-table schema on the approved blank server. An earlier, unlogged guard and verification command were present.
- Implementation and requirements — Reviewed the existing .env.example, app/Config/Database.php, tests/unit/schema.php and database/verify.php changes. Added active-post uniqueness, job metadata check, request digest and recovery evidence columns before the first installation. Updated simulation to persist the digest. Installed and verified migration 001.
- Inspected — All database sources, empty seeds directory, schema dictionary, locked job and simulation paths plus the listed changes and their dependencies.
- Created — docs/audits/DATABASE_MIGRATION_EXECUTION_AUDIT.md
- Modified — database/schema.sql, docs/DATABASE_DESIGN.md, app/Services/Simulation.php, database/verify.php, docs/DEVELOPMENT_STATUS.md, docs/BUILD_REPORT.md, docs/CHANGELOG.md, README.md, AGENTS.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Database — MET-BC03-20261214. Executed 21 CREATE TABLE statements and one version insert. No destructive changes.
- Environment — No persistent environment change.
- Checks and results — php tests/unit/schema.php, php -l database/verify.php and php -l app/Services/Simulation.php passed. Corrected a PowerShell Select-String argument error before any SQL. php database/migrations/001.php --approved-empty-dev and php database/verify.php passed with separate accounts. Migration 001 installed 2026-12-14 06:38:47 UTC. SHA-256 42ecd2c718573aade2471b8975ccc12ae4b8fd0f397c20d3d9c72ac5c09b46cc. Runtime identity [runtime account]@127.0.0.1 confirmed 8.4.13, port 3307, UUID [development UUID withheld], met_so_invoice_dev. 21 tables and PKs, 38 FKs, eight unique constraints, three checks and 51 indexes. All InnoDB utf8mb4_0900_bin. Leading zero, case and trailing space comparisons all distinct. No trigger, seed or additional database. Actual text compared to intended edits and SHA-256 inventory checked for incidental changes.
- Risks and limitations — Immutable installed digest. Further schema changes require a new version. Posting races and SDK behavior require separate checks.
- Maintenance — README.md updated. AGENTS.md updated. Status, report, changelog and audit updated.

## BC04 • Completed

2026-12-14T14:41:05.1208717+08:00 • Completed

- Objective and initial condition — Replace the earlier path-only check with real synthetic startup, BR-001, BR-009, BR-011 and BR-013.
- Implementation and requirements — Added hidden --offline-smoke mode and synthetic fixture checks. Rebuilt MET.exe. Verified MySQL-backed offline Dashboard, order, invoice, master, draft, settings and log rendering in WebView2, plus separate-connection draft reopening and cancellation.
- Inspected — Launcher, preflight, Apache, guards, WebView dependencies, API, registers, worker and draft data services plus the listed changes and their dependencies.
- Created — tests/development/fixture.php, tests/development/startup.php, docs/audits/DESKTOP_STARTUP_AUDIT.md
- Modified — desktop/launcher/Launcher.cs, desktop/launcher/bin/MET.exe, docs/DEVELOPMENT_STATUS.md, docs/BUILD_REPORT.md, docs/CHANGELOG.md, README.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Database — MET-BC03-20261214. Inserted a dedicated synthetic company, three master rows, order and line, saved and cancelled one draft. No QuickBooks connection.
- Environment — Recompiled ignored desktop/launcher/bin/MET.exe and recopied identical SDK files. WebView2 profile and private logs in local app data. Temporary private HTTP and PHP children scoped to the launcher.
- Checks and results — Replayed desktop/launcher/build.ps1 compiler commands with Framework64 and signed WebView2 1.0.3537.50. php tests/development/startup.php passed. MET.exe --offline-smoke returned 0. Concurrent invocation returned 1. Actual text compared to intended edits and SHA-256 inventory checked for incidental changes.
- Risks and limitations — Hidden navigation and controller smoke checks only. No accounting activation or installer validation.
- Maintenance — README.md updated. AGENTS.md reviewed, existing phase and safety instructions still apply. Status, report, changelog and audit updated.

## BC05 • Partially Implemented

2026-12-14T14:41:59.7744337+08:00 • Partially Implemented

- Objective and initial condition — Confirm physical compatibility and distinguish the two development candidates before any session. BR-002, BR-011 and BR-012.
- Implementation and requirements — Verified Enterprise 24.0 R22 x64, both processor registrations, CLI COM, Intuit schemas, runtime and matching interactive session. Added an independent canonical path pin before COM. Only the user-selected D-drive file may be queried.
- Inspected — Desktop adapter, XML generator, SDK guide, compatibility records, selected file metadata plus the listed changes and their dependencies.
- Created — docs/audits/QB_DEVELOPMENT_COMPANY_AUDIT.md
- Modified — app/QuickBooks/Desktop.php, .env.example, docs/QB_INTEGRATION.md, docs/audits/QUICKBOOKS_COMPATIBILITY_AUDIT.md, docs/DEVELOPMENT_STATUS.md, docs/BUILD_REPORT.md, docs/CHANGELOG.md, README.md, AGENTS.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Database — No database connection or SQL.
- Environment — No persistent environment change.
- Checks and results — Get-Item, Get-Process, registry queries, PE inspection, php -d extension=com_dotnet, php -l app/QuickBooks/Desktop.php and php tests/integration/xml.php. Metadata inspected with permission after sandbox denial. No QBW edits. Actual text compared to intended edits and SHA-256 inventory checked for incidental changes.
- Risks and limitations — File has the Windows read-only attribute. Leave it unchanged. Company identity, authorization and runtime versions need an SDK session.
- Maintenance — README.md updated. AGENTS.md updated. Status, report, changelog and audit updated.

## BC06 • Blocked

2026-12-14T14:43:17.9652067+08:00 • Blocked

- Objective and initial condition — Verify real session and identity before reading company data.
- Implementation and requirements — The authorized path-pinned CLI attempt created QBXMLRP2.RequestProcessor and returned from OpenConnection2 in interactive session 3. BeginSession raised COM dispatch exception 80020009. No ticket, no version enumeration, no CompanyQuery and no company data. Constructor catch invoked CloseConnection. No EndSession required without a ticket. No raw exception payload published. The generic HRESULT does not establish a specific cause.
- Inspected — Intuit session and authorization docs, Desktop.php, user-selected file metadata and COM class plus the listed changes and their dependencies.
- Created — tests/development/connection.php, docs/audits/QB_CONNECTION_VERIFICATION.md
- Modified — app/QuickBooks/Desktop.php, docs/audits/QUICKBOOKS_COMPATIBILITY_AUDIT.md, docs/DEVELOPMENT_STATUS.md, docs/BUILD_REPORT.md, docs/CHANGELOG.md, README.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Database — No database connection or SQL.
- Environment — No persistent environment change.
- Checks and results — php -l tests/development/connection.php and Desktop.php passed. php -d extension=com_dotnet tests/development/connection.php stopped at BeginSession. Added redacted cause classification for a subsequent authorized attempt. Actual text compared to intended edits and SHA-256 inventory checked for incidental changes.
- Risks and limitations — Needs the exact approved file open under its administrator and integrated application consent. No silent fallback.
- Maintenance — README.md updated. AGENTS.md reviewed, existing phase and safety instructions still apply. Status, report, changelog and audit updated.

## BC07 • Partially Implemented

2026-12-14T14:44:40.2599910+08:00 • Partially Implemented

- Objective and initial condition — Avoid partial cache publication and checkpoint loss after an SDK interruption. BR-002 and BR-012.
- Implementation and requirements — All seven cache datasets and checkpoints publish atomically. A separate connection reports progress. Missing, duplicate and inconsistent page identities block the import. MySQL fixture checks covered initial and incremental import, updates, links, rollback and deletion.
- Inspected — Cache, Records, Xml, worker, progress and full scan logic plus the listed changes and their dependencies.
- Created — tests/development/sync.php, docs/audits/QB_SYNCHRONIZATION_COMPLETION_AUDIT.md
- Modified — app/Services/Sync.php, docs/QB_INTEGRATION.md, docs/DEVELOPMENT_STATUS.md, docs/BUILD_REPORT.md, docs/CHANGELOG.md, README.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Database — MET-BC03-20261214. Synthetic full and overlapping incremental import, one deliberate interrupted run, one invoice tombstone. No live data.
- Environment — No persistent environment change.
- Checks and results — php tests/unit/sync.php, php tests/integration/refresh.php and php tests/development/sync.php passed. Real MySQL and mock responses only. Actual text compared to intended edits and SHA-256 inventory checked for incidental changes.
- Risks and limitations — No real SDK synchronization. One transaction per run increases lock and undo space use. Confirm timestamp and deletion behavior on the authorized company.
- Maintenance — README.md updated. AGENTS.md reviewed, existing phase and safety instructions still apply. Status, report, changelog and audit updated.

## BC08 • Completed

2026-12-14T14:45:53.9611423+08:00 • Completed

- Objective and initial condition — Confirm BR-003–006, BR-008 and BR-009 at implementation level. Prior fixtures did not exercise DB draft state.
- Implementation and requirements — Verified deterministic FIFO in PHP and draft persistence against isolated MySQL. Added rejection of repeated eligible source identities, invalid dates and timestamp offsets. Source edits, shortage holds, optimistic versions and cancellation checked.
- Inspected — FIFO, record mapper, draft transactions, Review and schema constraints plus the listed changes and their dependencies.
- Created — tests/development/drafts.php, docs/audits/FIFO_IMPLEMENTATION_REAUDIT.md
- Modified — app/QuickBooks/Records.php, app/Services/Fifo.php, tests/unit/fifo.php, docs/DEVELOPMENT_STATUS.md, docs/BUILD_REPORT.md, docs/CHANGELOG.md, README.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Database — MET-BC03-20261214. Saved, edited, allocated, approved and cancelled a synthetic draft only.
- Environment — No persistent environment change.
- Checks and results — php tests/unit/fifo.php, php tests/integration/refresh.php and php tests/development/drafts.php passed. Actual text compared to intended edits and SHA-256 inventory checked for incidental changes.
- Risks and limitations — Synthetic data only. No live inheritance evidence.
- Maintenance — README.md updated. AGENTS.md reviewed, existing phase and safety instructions still apply. Status, report, changelog and audit updated.

## BC09 • Partially Implemented

2026-12-14T14:47:11.6300744+08:00 • Partially Implemented

- Objective and initial condition — Determine whether the retained error 3000 identifies a mapping fault without replaying data. BR-002–005.
- Implementation and requirements — Inspected saved request and response, cached relationships and actual decompressed VBA in memory. All 23 links have exact cached pairs. PO, rate and XSD discrepancies found. Cause unresolved.
- Inspected — modQBAllSalesOrders, modQBFIFO, modQBInvoice, modQBInvoiceWorkflow, sheets 3, 6, 7 and 8 and new Records, Refresh and LinkedInvoice plus the listed changes and their dependencies.
- Created — docs/audits/LINK_TO_TXN_ERROR_ANALYSIS.md
- Modified — docs/audits/EXCEL_REFERENCE_AUDIT.md, docs/DEVELOPMENT_STATUS.md, docs/BUILD_REPORT.md, docs/CHANGELOG.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Database — No database connection or SQL.
- Environment — No persistent environment change.
- Checks and results — Read-only ZIP, VBA compound-stream decompression, PHP CLI -d extension=zip with SimpleXML, BCMath and DOM schemaValidate, Get-FileHash *.xlsm. Workbook digest unchanged. Actual text compared to intended edits and SHA-256 inventory checked for incidental changes.
- Risks and limitations — The snapshot cannot establish source state or company at send time. No historical ID sent to the SDK.
- Maintenance — README.md reviewed, operating instructions unchanged. AGENTS.md reviewed, existing phase and safety instructions still apply. Status, report, changelog and audit updated.

## BC10 • Partially Implemented

2026-12-14T14:52:14.3328929+08:00 • Partially Implemented

- Objective and initial condition — Move scope recalculation beyond isolated in-memory checks while invoice creation remains disabled.
- Implementation and requirements — Added an explicit locked CLI check of a Ready version through the pinned Desktop transport. Rechecks masters and customer-wide order pages, filters exact PO, compares the full allocation, persists material changes with prior sources and requires a new review.
- Inspected — Review, Sync, Fifo, Drafts, Desktop, Records and XML fixtures plus the listed changes and their dependencies.
- Created — workers/check_review.php, tests/development/refresh.php
- Modified — app/Services/Refresh.php, docs/QB_INTEGRATION.md, docs/DEVELOPMENT_STATUS.md, docs/BUILD_REPORT.md, docs/CHANGELOG.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Database — BC03 private MySQL synthetic reviews only, mock XML.
- Environment — No persistent environment change.
- Checks and results — php tests/integration/refresh.php and php tests/development/refresh.php passed. Disconnection preserved Ready, identical data remained unchanged and a newly eligible older order returned the draft to Allocated. Actual text compared to intended edits and SHA-256 inventory checked for incidental changes.
- Risks and limitations — SDK session blocked. No verified automatic pre-submit run against QuickBooks. A prior CLI result never authorizes posting.
- Maintenance — README.md reviewed, operating instructions unchanged. AGENTS.md reviewed, existing phase and safety instructions still apply. Status, report, changelog and audit updated.

## BC11 • Completed

2026-12-14T14:53:19.2768402+08:00 • Completed

- Objective and initial condition — Close PHP and worker gaps around a disabled browser action and the BC03 database constraints.
- Implementation and requirements — Enforced connection-owned worker lock for post simulation, dequeue, restart and completion. Locked and validated prior job, draft and result transitions. Verified local duplicate controls at Build level.
- Inspected — Drafts::open/transition, schema, Api, browser submission handler, worker, Simulation, MySQL job history plus the listed changes and their dependencies.
- Created — tests/development/duplicates.php, docs/audits/DUPLICATE_PREVENTION_AUDIT.md
- Modified — app/Services/Jobs.php, docs/DEVELOPMENT_STATUS.md, docs/BUILD_REPORT.md, docs/CHANGELOG.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Database — BC03 synthetic review and queued operation, failed before send. Duplicate attempt rolled back.
- Environment — No persistent environment change.
- Checks and results — php tests/development/duplicates.php passed two independent connections, lock denial, blocked web-equivalent call, stale/repeated inputs, forbidden states, MySQL 1062 on one_active_post and two recoveries with no send. Actual text compared to intended edits and SHA-256 inventory checked for incidental changes.
- Risks and limitations — Limited to local MySQL and mock-only admission. No assurance of SDK-side processing or real invoice delivery.
- Maintenance — README.md reviewed, operating instructions unchanged. AGENTS.md reviewed, existing phase and safety instructions still apply. Status, report, changelog and audit updated.

## BC12 • Partially Implemented

2026-12-14T14:55:56.3852607+08:00 • Partially Implemented

- Objective and initial condition — Use persisted request and response evidence at restart instead of relying only on job state.
- Implementation and requirements — Startup now checks the request digest, original message ID and response before classifying interrupted sends. Preserves status-only mock replies separately. Rejects contradictory success details. Mock dispatch releases its lock and blocks lost responses.
- Inspected — Intuit recovery reference, Xml, worker startup, Drafts and qb_request_logs plus the listed changes and their dependencies.
- Created — tests/development/recovery.php, docs/audits/SDK_ERROR_RECOVERY_AUDIT.md
- Modified — app/Services/Jobs.php, app/Services/Simulation.php, app/QuickBooks/LinkedInvoice.php, tests/development/fixture.php, docs/QB_INTEGRATION.md, docs/DEVELOPMENT_STATUS.md, docs/BUILD_REPORT.md, docs/CHANGELOG.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Database — BC03 synthetic fixture scopes with durable request logs, replies, verification holds and failed jobs retained. No real transaction records.
- Environment — No persistent environment change.
- Checks and results — php tests/integration/recovery.php, linked.php (offline), php tests/development/duplicates.php and recovery.php passed. Six synthetic restart cases across reopened connections. No real SDK recovery or creation. Actual text compared to intended edits and SHA-256 inventory checked for incidental changes.
- Risks and limitations — Real SDK recovery retrieval, reconciliation after an actual creation and clearing remain unverified and disabled. No resubmission or unlock on ambiguity.
- Maintenance — README.md reviewed, operating instructions unchanged. AGENTS.md reviewed, existing phase and safety instructions still apply. Status, report, changelog and audit updated.

## BC13 • Blocked

2026-12-14T14:56:15.6848827+08:00 • Blocked

- Objective and initial condition — Assess prerequisites only for controlled linked invoice verification.
- Implementation and requirements — Kept the real transport read-only and the posting entry points disabled.
- Inspected — Desktop, Jobs, BC06–12 reports, Phase 2 §19 plus the listed changes and their dependencies.
- Created — docs/audits/LINKED_INVOICE_INTEGRATION_AUDIT.md
- Modified — docs/DEVELOPMENT_STATUS.md, docs/BUILD_REPORT.md, docs/CHANGELOG.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Database — No database connection or SQL.
- Environment — No persistent environment change.
- Checks and results — Reviewed the admission and transport restrictions and the BC06–12 evidence. Did not start BC13 transaction checks. Actual text compared to intended edits and SHA-256 inventory checked for incidental changes.
- Risks and limitations — No verified SDK session, read sync, live refresh or SDK recovery evidence. Authorization covers reads only. No invoice created or inspected in QuickBooks.
- Maintenance — README.md reviewed, operating instructions unchanged. AGENTS.md reviewed, existing phase and safety instructions still apply. Status, report, changelog and audit updated.

## BC14 • Partially Implemented

2026-12-14T14:58:03.5827578+08:00 • Partially Implemented

- Objective and initial condition — Detect missing synchronization, mapping inconsistencies and ambiguous totals beyond the prior line comparison.
- Implementation and requirements — Reconciliation checks checkpoint coverage, restore status, job outcomes, source mappings, customer, PO, date, exact fulfillment, missing sites, unexpected order links and pre-tax versus reported components.
- Inspected — Records, Cache, Sync, Fifo, review storage, reconciliation view plus the listed changes and their dependencies.
- Created — tests/development/reconcile.php, docs/audits/RECONCILIATION_COMPLETION_AUDIT.md
- Modified — app/Services/Reconcile.php, views/reconciliation/index.php, tests/unit/compare.php, docs/DEVELOPMENT_STATUS.md, docs/BUILD_REPORT.md, docs/CHANGELOG.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Database — BC03 isolated synthetic scope with intentionally inconsistent cached record and retained findings.
- Environment — No persistent environment change.
- Checks and results — php tests/unit/compare.php passed component and mismatch checks. php tests/development/reconcile.php found 10 distinct issues in two scans, no invented links. Actual text compared to intended edits and SHA-256 inventory checked for incidental changes.
- Risks and limitations — No actual linked transaction available. SDK line relationship and official total can be unavailable. Retained findings need manual review. Later independent fulfillment can trigger a discrepancy.
- Maintenance — README.md reviewed, operating instructions unchanged. AGENTS.md reviewed, existing phase and safety instructions still apply. Status, report, changelog and audit updated.

## BC15 • Completed

2026-12-14T15:01:14.2470678+08:00 • Completed

- Objective and initial condition — Verify encrypted synthetic backup and controlled restore on an independently authorized empty server. Previously limited to in-memory crypto.
- Implementation and requirements — Added authenticated readback before publishing the archive, locked empty-table checks and restore hold verification. Source and restored digests matched across 69 rows and 20 application tables. Second restore refused. Stopped the disposable process.
- Inspected — Database, restore.php, migration 001, schema order, worker, Settings, private ACL and server processes plus the listed changes and their dependencies.
- Created — tests/development/backup.php, docs/audits/BACKUP_RESTORE_COMPLETION_AUDIT.md
- Modified — app/Services/Backup.php, tests/unit/backup.php, tests/development/fixture.php, docs/audits/DATABASE_MIGRATION_EXECUTION_AUDIT.md, docs/DATABASE_DESIGN.md, docs/DEVELOPMENT_STATUS.md, docs/BUILD_REPORT.md, docs/CHANGELOG.md, README.md, AGENTS.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Database — BC15 3317 only for disposable provisioning, migration and restore. 3307 read only in BC15.
- Environment — Existing binaries. Private backups and restore-check folders, independent options, data, log, scoped DPAPI credentials and synthetic ciphertext. No Windows service. Shutdown verified.
- Checks and results — php tests/unit/backup.php, tests/development/backup.php create, database/migrations/001.php --approved-empty-dev, database/verify.php, database/restore.php --approved-empty-dev <id>, tests/development/backup.php restored <id>, PID and netstat checks passed. Actual text compared to intended edits and SHA-256 inventory checked for incidental changes.
- Risks and limitations — Local synthetic scope only. No QuickBooks file backup, cross-account key recovery or external disaster recovery demonstrated. Protected data directories retained.
- Maintenance — README.md updated. AGENTS.md updated. Status, report, changelog and audit updated.

## BC16 • Completed

2026-12-14T15:03:19.6570840+08:00 • Completed

- Objective and initial condition — Reconcile the pre-continuation baseline, current workspace, ignored files, existing Git metadata and historical documentation.
- Implementation and requirements — Rechecked every path and baseline digest, audited private environment actions, kept prior evidence and identified current status separately. Replayed offline commands and MySQL/desktop synthetic checks.
- Inspected — All paths, timestamped milestone reports, PHP, JS, ignored assets, example config, logs by hash, database and environment records, BC01–15 audit history plus the listed changes and their dependencies.
- Created — docs/audits/FINAL_BUILD_CONTINUATION_AUDIT.md
- Modified — README.md, docs/DEVELOPMENT_STATUS.md, docs/BUILD_REPORT.md, docs/audits/FINAL_BUILD_AUDIT.md, docs/audits/REPOSITORY_INTEGRITY_AUDIT.md, docs/CHANGELOG.md, AGENTS.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Database — BC03 synthetic rerun of startup, sync, drafts, refresh, duplicates, recovery and reconcile after BC15. Retained history. Backup remains the earlier point in time.
- Environment — Temporary hidden launcher and private profile. QB file metadata unchanged, read-only attribute still set. No extra COM attempt.
- Checks and results — Read-only Git sequence in REPOSITORY_INTEGRITY_AUDIT.md. No index, tracked files, commits or remote. Expected HEAD and log failures. tests/build.ps1 equivalent passed 64 PHP, five JS, 12 scripts, Apache and launcher. All seven synthetic scripts and hidden MET.exe passed. No unexplained drift. Actual text compared to intended edits and SHA-256 inventory checked for incidental changes.
- Risks and limitations — No durable Git snapshot. All source untracked. The TEMP preservation procedure needs separate approval. SDK blocker persists.
- Maintenance — README.md updated. AGENTS.md updated. Status, report, changelog and audit updated.

## BC17 • Completed

2026-12-14T15:04:23.3330843+08:00 • Completed

- Objective and initial condition — Evaluate all Phase 2 exit criteria and issue a decision without changing phases.
- Implementation and requirements — Readiness assessment completed. Local MySQL, desktop, drafts, FIFO, duplicate controls and synthetic restore verified. Actual SDK company session failed. Phase 2 remains incomplete.
- Inspected — BC01–BC16, B18, user permissions, plan, business rules, gate, Git, build and database evidence plus the listed changes and their dependencies.
- Created — None
- Modified — docs/BUILD_REPORT.md, docs/DEVELOPMENT_STATUS.md, docs/audits/FINAL_BUILD_CONTINUATION_AUDIT.md, docs/CHANGELOG.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md
- Database — No database connection or SQL.
- Environment — No persistent environment change.
- Checks and results — Applied SYSTEM_PLAN §33 and continuation §§25–30 to all milestone findings. Verified 22 declaration entries and 30 report topics, baseline coverage and modified paths. Final audit includes the subsequent hash comparison. Actual text compared to intended edits and SHA-256 inventory checked for incidental changes.
- Risks and limitations — No actual synchronization, automatic live refresh, verified SDK recovery, linked creation, assigned number, inheritance or linked reconciliation. No permission for Phase 3 or production.
- Maintenance — README.md reviewed, operating instructions unchanged. AGENTS.md reviewed, existing phase and safety instructions still apply. Status, report, changelog and audit updated.


## 15 December 2026 • BC01–17 offline continuation

User deferred integration until administrator access returns. See [offline audit](OFFLINE_BUILD_CONTINUATION_AUDIT.md) for the 151-file starting point, pre-SQL approval and incremental checks. New audit created, this log extended. No change to the original 121-file baseline or prior findings.


### BC04–14 • mock implementation

app/Config/Integration.php, app/Config/Database.php, app/QuickBooks/Desktop.php, .env.example, app/Models/MockLedger.php, app/QuickBooks/MockCompany.php, app/Services/Jobs.php, workers/quickbooks_worker.php, app/Services/Simulation.php, app/Models/Cache.php, app/Controllers/Api.php, app/Models/Register.php, app/Services/Reconcile.php, views/layouts/main.php, views/invoices/index.php, views/dashboard/index.php, views/settings/index.php, views/synchronization/index.php, views/reconciliation/index.php, views/register/index.php, public/assets/js/app.js, tests/development/offline.php, README.md, AGENTS.md and OFFLINE_BUILD_CONTINUATION_AUDIT.md. Implementation, regression risks and initial checks are recorded in the offline audit. No migration or binary changes.


### BC15–17 • final offline comparison

15 December 2026 • 158 paths. New files — app/Config/Integration.php, app/Models/MockLedger.php, app/QuickBooks/MockCompany.php, desktop/Start-Mock.cmd, docs/QB_DEFERRED_INTEGRATION.md, docs/audits/OFFLINE_BUILD_CONTINUATION_AUDIT.md, tests/development/offline.php.

Modified — .env.example, AGENTS.md, README.md, app/Config/Database.php, app/Controllers/Api.php, app/Models/Cache.php, app/Models/Register.php, app/QuickBooks/Desktop.php, app/Services/Drafts.php, app/Services/Jobs.php, app/Services/Reconcile.php, app/Services/Review.php, app/Services/Simulation.php, docs/BUILD_REPORT.md, docs/CHANGELOG.md, docs/DATABASE_DESIGN.md, docs/DEVELOPMENT_STATUS.md, docs/QB_INTEGRATION.md, docs/audits/B18_BUILD_AUDIT.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md, docs/audits/REPOSITORY_INTEGRITY_AUDIT.md, public/assets/js/app.js, views/dashboard/index.php, views/invoices/index.php, views/layouts/main.php, views/reconciliation/index.php, views/register/index.php, views/settings/index.php, views/synchronization/index.php, workers/quickbooks_worker.php.

No deletions, renames, binary changes, schema edits or new dependencies. The original hashes and prior report are intact. See [offline evidence and SHA-256 delta](OFFLINE_BUILD_CONTINUATION_AUDIT.md). MySQL 3307 restarted with existing options. Synthetic scopes only, encrypted archives outside htdocs. The desktop loaded five orders and closed after checks. Two isolated workflow runs and six retained legacy recovery checks passed. No SDK session. Scope complete for offline work. Phase 2 remains open.


## 15 December 2026 • offline finalization

Opening inspection reconciled all 158 files. Read-only Git checks and offline validation only. See [finalization audit](OFFLINE_BUILD_FINALIZATION_AUDIT.md) for the pre-SQL record, evidence and closing comparison. Updated ignore policy after direct negative probes for private material. No staging or history changes.


### Closing comparison • Phase 2 only

Created docs/audits/OFFLINE_BUILD_FINALIZATION_AUDIT.md. Modified .gitignore, README.md, AGENTS.md, docs/BUILD_REPORT.md, docs/CHANGELOG.md, docs/DEVELOPMENT_STATUS.md, docs/QB_DEFERRED_INTEGRATION.md, docs/audits/REPOSITORY_INTEGRITY_AUDIT.md and this log. No application code, workbook, binaries, schema or dependency changes. All files untracked or ignored. The [final audit](OFFLINE_BUILD_FINALIZATION_AUDIT.md) records the reasons, effects, validation commands, retained data and SHA-256 comparison. Reviewed docs/QB_INTEGRATION.md and prior B18 evidence. Their SDK restrictions, previous checks and blocked phase determination still apply.

### 15 December 2026 • authorized repository preservation

Retained the prior audit trail in the verified encrypted opening snapshot. The [operation log](REPOSITORY_PRESERVATION_AUDIT.md) records paths, private identifier substitutions, new files, checksums, Git changes and the comparison with [the opening inventory](REPOSITORY_PRESERVATION_BASELINE.md). Earlier digests refer to the indicated historical revisions. No functional or SQL work. The B18 hold continues.

The annotated tag v0.2-dev identifies initial commit `bf3581a8ee504956c0c59594b20934120ccc541b`. The follow-up titled “docs: record verification of the local v0.2-dev baseline” changes only README.md, this log and REPOSITORY_PRESERVATION_AUDIT.md. The reconstructed tag matched all 152 reviewed files. No change to application or tag.

### 15 December 2026 • manual schema preparation

Added database/install with three SQL files and a guide, three .gitignore exceptions, database documentation and [the preparation audit](DATABASE_IMPORT_PREPARATION_AUDIT.md). Verified 3307 metadata and read-only results. No import or database writes. Existing migration, source, private files and v0.2-dev stay unchanged. The audit identifies the complete working-tree delta and verification scope.

### 16 December 2026 • BC06 authorization investigation

Compared the workbook in memory with the PHP CLI transport, local registrations and Intuit guidance. Updated seven Markdown documents and added [the review and file comparison](QB_AUTHORIZATION_REVIEW.md). Preserved earlier installation work and the frozen tag. No COM instance, SQL, settings, source or Git history change.

### 16 December 2026 • BC06 controlled verification

Two explicitly authorized read checks stopped at BeginSession. The SDK recorded a blocking dialog and then a first-access administrator requirement. Kept two private encrypted diagnostic records outside the project. Added fixed SDK explanations and tests, updated the worker, CLI and desktop job display, and maintained the [connection record](QB_CONNECTION_VERIFICATION.md) and [complete file comparison](EXISTING_QB_AUTHORIZATION_ANALYSIS.md). Preserved unrelated worker formatting and database preparation edits. No SQL, synchronization, company settings change, accounting transaction or automatic retry.

### 16 December 2026 • BC06 authorization scope and WebView2

Reviewed Intuit preferences, installed metadata, the canonical test path and the BC07 prerequisites. Added an isolated WebView2 check and [the comparison and validation record](BC06_AUTHORIZATION_SCOPE_AUDIT.md). Kept the original v0.2-dev tag, earlier work, private helper, workbook, recovery evidence and mock company scope intact.
