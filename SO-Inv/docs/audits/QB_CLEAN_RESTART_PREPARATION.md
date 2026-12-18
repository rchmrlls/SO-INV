# Clean restart preparation • 17 December 2026

## A. Decision

Phase 2 BUILD, BC06 blocked before COM. The operator withdrew earlier selections and reported deletion. Do not search for or validate those files. The new designation authorizes preparation only. [Verification and operator procedure](BC06_REPLACEMENT_COMPANY_VERIFICATION.md) covers D and G–L.

## C. Repository at opening

Local main at `1e7842a722ce0ac99a63b170795073e2b91090bc`, core.autocrlf false, no Git environment override or configured remote. The supplied GitHub address was not contacted or associated. Git CLI unavailable. Read the local HEAD tree and verified loose object hashes and v2 index checksum using Node. All 152 indexed paths and blob IDs matched HEAD. No missing indexed files. Content comparison excludes mode-only changes and is independent of Git status.

- 22 pre-existing modified paths — `.env.example`, `.gitignore`, `AGENTS.md`, `README.md`, `app/Config/Integration.php`, `app/Controllers/Api.php`, `app/QuickBooks/Desktop.php`, `app/Services/Jobs.php`, `docs/BUILD_REPORT.md`, `docs/CHANGELOG.md`, `docs/DATABASE_DESIGN.md`, `docs/DEVELOPMENT_STATUS.md`, `docs/QB_DEFERRED_INTEGRATION.md`, `docs/QB_INTEGRATION.md`, `docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md`, `docs/audits/QB_CONNECTION_VERIFICATION.md`, `docs/audits/QB_SYNCHRONIZATION_COMPLETION_AUDIT.md`, `public/assets/js/app.js`, `tests/development/connection.php`, `views/layouts/main.php`, `views/synchronization/index.php`, `workers/check_review.php`.
- Outside index, apparently unignored — `app/QuickBooks/Authorization.php`, `app/QuickBooks/SdkError.php`, `database/install/README.md`, `database/install/met_so_invoice_mock_data.sql`, `database/install/met_so_invoice_schema.sql`, `database/install/verify_installation.sql`, `docs/audits/BC06_AUTHORIZATION_SCOPE_AUDIT.md`, `docs/audits/BC06_BC07_ACTUAL_INTEGRATION_AUDIT.md`, `docs/audits/DATABASE_IMPORT_PREPARATION_AUDIT.md`, `docs/audits/EXISTING_QB_AUTHORIZATION_ANALYSIS.md`, `docs/audits/QB_AUTHORIZATION_REVIEW.md`, `tests/integration/webview-messages.ps1`, `tests/unit/authorization.php`, `tests/unit/sdk_error.php`.
- Ten ignored files by rule review — workbook, private mock helper, six launcher outputs, storage log and PID. Included in the 176-file opening SHA-256 comparison outside .git. No macros, staging, commit, tag or publication.

## E. Previous dependencies

| Evidence | Treatment |
| --- | --- |
| Earlier paths, path digests and company markers | Retire as inputs. Keep prior records private. No active QB or MET settings found in process, user or machine environment. No root .env. The example disables reads and leaves pins blank. The private helper selects mock. A test path is synthetic. |
| Administrator grants | The original attended read/write success belongs to that file. A later read-only attempt stopped at BeginSession with SDK 80042580. Neither outcome describes today's target. Preserve Excel and all existing entries. |
| Seven checkpoints, master caches, orders, invoices, lines, links and deletions | Treat publication as unknown. Sync imports inside one atomic transaction. Progress uses another connection. The last 1,660 remaining count proves neither commit nor rollback. |
| Company registration, jobs, sync runs, activity and worker lock | May have independent durable state. Preserve the claimed operation. Never resume or clear it. The shared worker lock serializes work across companies and cannot prove identity. |
| Draft versions, allocations, reconciliation, submission evidence and recovery | Retain under original keys, including uncertain outcomes. Never migrate or retry them. Keep mock ledgers and SIM references separate. |
| Diagnostics and backups | Preserve encrypted records, private logs, historical reports and restore locks in place. No access to database contents, grants in QuickBooks or other processes' private settings during this review. |

## F. Isolation decision

Integration rejects reserved mock keys in SDK mode. Desktop checks the pinned real path, ticket path and identity before permitting other queries. Jobs and Sync use company-scoped operations and checkpoints. A different canonical path changes the identity digest even if internal IDs are copied. A replacement with identical path and names reproduces the key. Names can also change. These checks cannot establish file lineage or prove an empty scope.

Before any separately authorized BC07, verify server identity, grants, migration, backup and operation record for MySQL Community 8.4.13 on 127.0.0.1 port 3307, met_so_invoice_dev only. Inspect prior evidence and candidate scope read-only first. Block on any overlap or uncertain provenance pending a separately reviewed isolation plan. A full sync can update existing rows. Never use it to clear a ledger. No restore, migration, server startup or MariaDB fallback.

## Checks and changes

Read the plan and rules first, then recursively processed all project Markdown, including untracked reports and install instructions. Reviewed bootstrap, Integration, Desktop, Authorization, connection CLI, Jobs and Sync. PHP lint passed on 72 files and Node syntax on five scripts. Offline authorization, sdk_error, XML and render fixtures passed. No desktop, acceptance, installation, SDK or SQL test. Only the two reports and eight notices listed in the [modification log](BUILD_CONTINUATION_MODIFICATION_LOG.md) are in scope. No deletions or renames. Earlier baselines remain historical. Section 33 stays open.

## B. Complete opening documentation inventory

All 60 project documents before these two reports. Counts refer to lines matching BC06, BC07, BeginSession, CompanyQuery, pinned path, hold or blocked, as a navigation aid. Third-party license and generated notice files excluded.

| Path | Matching lines | Opening SHA-256 |
| --- | ---: | --- |
| `AGENTS.md` | 11 | 2d73c507ee939601c61bd71be53cd0daa41dff3b3176748a136bb303c3e0bfee |
| `README.md` | 16 | a0d6da491cd10540705b25aa10f75fdc6a500c677b9c128262e2f3c793c743c4 |
| `database/install/README.md` | 2 | 4b4fb1c2b7ac4a860c5716faeee34392f0876ed2c4f65b1a8a962cc46e4474fb |
| `docs/ACCEPTANCE_CRITERIA.md` | 0 | 6bfc8831576641beb1fb5a1a1e28cbcd2028d85d6f8f2a66d1146ff76c3b5357 |
| `docs/BUILD_REPORT.md` | 35 | 3b955ad0c709e658b305d99fc4ba4f154cb3bd525ee4f4441831f0f7266ad5a3 |
| `docs/BUSINESS_RULES.md` | 0 | a47792091a72ada4f52d74a9cccf43115502a14523c08c77984cf0113fbd6d4b |
| `docs/CHANGELOG.md` | 19 | f9c5934c0f62052925359a365a12b6e808eb8147271229aa4d0d2ea263e61b67 |
| `docs/DATABASE_DESIGN.md` | 5 | 89aba3ee2ccc857587fb28fba1101d999e5c3c3d52918c101f422e555f4cfd4b |
| `docs/DEVELOPMENT_STATUS.md` | 22 | c3fdae71dc28f4700181413cd7e6562c4cfc0ebb8174a1fa3d6ced827f640230 |
| `docs/QB_DEFERRED_INTEGRATION.md` | 17 | 1d6b609f47a4720aa53e1e2ed31014a695c5bd9e3d2944fd57426ea8739dbc92 |
| `docs/QB_INTEGRATION.md` | 12 | 78eca769f51ce66e3ee664b42e44d678c0be0a623cabfe481b0acbd7bb7ee167 |
| `docs/SYSTEM_PLAN.md` | 6 | c90613a3bbe94c81e5b24739ca77974bcb8cc42fa22d6569e2e16c34c19d473e |
| `docs/audits/B01_BUILD_AUDIT.md` | 1 | 1b3306c4a291569f5c5798a6373768ec4abd6ba406950056cfb3878f721d2328 |
| `docs/audits/B02_BUILD_AUDIT.md` | 0 | d1c9f638a317f3fec7f0e245c9e918fc42bf3a6dd2db8c1ceea16cef37a3875b |
| `docs/audits/B03_BUILD_AUDIT.md` | 0 | 5895b8fb8e2006cfa4030348ac0f865055e26f9bbeaf2e49095d428d919eab06 |
| `docs/audits/B04_BUILD_AUDIT.md` | 0 | 7fa66b8c7b3c0161343229aeed8d96769794bb7f4b456e29f356d320da793a90 |
| `docs/audits/B05_BUILD_AUDIT.md` | 0 | ba1809a619fb68cdee00618006fb1f43635201414968dac1b85bbbe2a3535213 |
| `docs/audits/B06_BUILD_AUDIT.md` | 0 | 2b400cc2494f3046a2a34cecba2636ead8650707163893b2c114721eebcbcd20 |
| `docs/audits/B07_BUILD_AUDIT.md` | 0 | 2525ea1dc5bafb81c7f56d86c1562e1c895b8874eb168d0285f15abdb974f8d4 |
| `docs/audits/B08_BUILD_AUDIT.md` | 0 | 069c0e22320b66519efe3b03b02bcba6d759e10b82a7d3e4b8a5fc6ade113871 |
| `docs/audits/B09_BUILD_AUDIT.md` | 0 | f18b4ec12a5b72c78fd9516ab08512197ed8bed7cd9c7554437c4076e07d9fbd |
| `docs/audits/B10_BUILD_AUDIT.md` | 0 | 57cd40041f61a484a2f61c46ed17e6c11a5f237241f72646985fcd1e8912eb19 |
| `docs/audits/B11_BUILD_AUDIT.md` | 0 | a7a7f360f4c97612c66e829e315db273977a58d4a1f20ece919bb2455c23845c |
| `docs/audits/B12_BUILD_AUDIT.md` | 0 | 101b4b3129ae1de9c93d845df36132fa73c7116caa04294b712d899b803c21da |
| `docs/audits/B13_BUILD_AUDIT.md` | 0 | 9b0f8f9befa50d15baa0e6460bc4f9c282da2b9b2a4b0714ede4f123fc9d3d2f |
| `docs/audits/B14_BUILD_AUDIT.md` | 1 | 3ae5bfd064f06633fbe99a45013d814e990bbbbfe89c257e6c16010c00704407 |
| `docs/audits/B15_BUILD_AUDIT.md` | 0 | 5faf9709905252c10b417fc435a70ea5ac3eb79851981f175a839f72053e46e0 |
| `docs/audits/B16_BUILD_AUDIT.md` | 0 | 375ef49feeebeb680f41c1d4721946cf70757e4006899145d2ac782752e00c4f |
| `docs/audits/B17_BUILD_AUDIT.md` | 3 | 985a0d5a14cab3bb00eae6342480c27bd605288dc0d46b85e35c424877eda27c |
| `docs/audits/B18_BUILD_AUDIT.md` | 4 | 365c0a46d40d4de4f8450451435d905efc681b193309659067a862b0cd829d24 |
| `docs/audits/BACKUP_RESTORE_COMPLETION_AUDIT.md` | 1 | a63274858b26b0d4291a938c65cb95ca0e8518e3eca56889865567952323e0bc |
| `docs/audits/BC06_AUTHORIZATION_SCOPE_AUDIT.md` | 7 | 0a671a399b365d20b0b21b0ccf284b7c00b7eff76e1970cbdae9c2feabb3839d |
| `docs/audits/BC06_BC07_ACTUAL_INTEGRATION_AUDIT.md` | 10 | 19a4b9e1cd1fa2aa47450bd9782cd0241528c0844abef255a000fd9cf5504e55 |
| `docs/audits/BUILD_CONTINUATION_BASELINE_AUDIT.md` | 1 | 4a9a0e51e659acaaf96a565b4bc4a537f56b29d5017f002278828e52897beb7a |
| `docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md` | 25 | fc8cc9e4597f8bca9ef8b5d0dab252444292a1b85d3dd8ce1fb80bfacaff23ec |
| `docs/audits/DATABASE_IMPORT_PREPARATION_AUDIT.md` | 1 | 35365775a1eb49f5f28c7056c3f16df42bb4ef25a4f52a8f2a2766c202c9d61c |
| `docs/audits/DATABASE_MIGRATION_EXECUTION_AUDIT.md` | 1 | 7a0337939c7b566629fc47352e0b80eca70318322b127abd403fdf0d91f39359 |
| `docs/audits/DESKTOP_STARTUP_AUDIT.md` | 0 | 7f71b1c525812a03304b96bb6149302a438032f2ad8925e447cca18789d25405 |
| `docs/audits/DUPLICATE_PREVENTION_AUDIT.md` | 0 | 29165082e6d6a9df2551078abff517910fe9662a959ea2682073cd5d432c29ee |
| `docs/audits/EXCEL_REFERENCE_AUDIT.md` | 3 | e33690540ce598aa8cc766e04a5f0d33afc94b66681bc7d66af728fc5206a842 |
| `docs/audits/EXISTING_QB_AUTHORIZATION_ANALYSIS.md` | 5 | 3e99916ddc522f48f0760a1c5323c8c5b887fc3005ac0ab87ef12dc65c0887dc |
| `docs/audits/FIFO_IMPLEMENTATION_REAUDIT.md` | 2 | dc90645f81d98162a5dd8c630d6e395dc25cd7aa9bd31d5a231f97e9c64ef2f2 |
| `docs/audits/FINAL_BUILD_AUDIT.md` | 2 | 9007c2b2f034fe15b56477648394de0bb1bc6dd8779f96c3d525fa8f69fa4505 |
| `docs/audits/FINAL_BUILD_CONTINUATION_AUDIT.md` | 10 | cd8b9560bb20d7dda650072ab857a23e72c8654a40efc21a5fbe2ea1c21a7146 |
| `docs/audits/INITIAL_REPOSITORY_AUDIT.md` | 0 | debf99fa5c6ce70760cf327610c5a8ad8918b54f4a285265bfb415877eec0b8d |
| `docs/audits/LINKED_INVOICE_INTEGRATION_AUDIT.md` | 1 | 8850c622e0ea5c32404a8c58b6c932c0154b4daae6b36d85d4ce722925c6f902 |
| `docs/audits/LINK_TO_TXN_ERROR_ANALYSIS.md` | 1 | c9527bf9d9f7b249e9f723fa5b27c64902a3dd3bf385634a8a91ebedba97c98d |
| `docs/audits/MYSQL_ENVIRONMENT_AUDIT.md` | 0 | 7e8228fea131debeb953f804698d098831167dc6b8bb8cf90f641b84ed9730cd |
| `docs/audits/OFFLINE_BUILD_CONTINUATION_AUDIT.md` | 3 | af57136a1f37cbb9af80839f0a831743c86350581f76c94ec61ef8ff46e0825c |
| `docs/audits/OFFLINE_BUILD_FINALIZATION_AUDIT.md` | 9 | 4cf344973a90bd15e29a16c4608af5bcc0446f9ea389feec4dee436158dd9fa7 |
| `docs/audits/QB_AUTHORIZATION_REVIEW.md` | 8 | 0e3a95e156ebe4d12928f4a191ab082555461b4f11e9387be7c5fb34979954db |
| `docs/audits/QB_CONNECTION_VERIFICATION.md` | 11 | 3c120ffc12a872032d2e7b855e1dcaa5da5236540aa7c7f81948b954a92e4e9d |
| `docs/audits/QB_DEVELOPMENT_COMPANY_AUDIT.md` | 0 | 886187cedff793340d7b5c051184a6382bdfeacd9e9693a3cf462f792085b3c8 |
| `docs/audits/QB_SYNCHRONIZATION_COMPLETION_AUDIT.md` | 4 | 248021f181cfd88abe2f7ee7941be9b0e71d88cfcace2763b4b81eb58e7b0fa0 |
| `docs/audits/QUICKBOOKS_COMPATIBILITY_AUDIT.md` | 1 | c90a4b97b2d37a735061441d7adb94e9086bdffb5a8fc3456188674079ef275a |
| `docs/audits/RECONCILIATION_COMPLETION_AUDIT.md` | 1 | 58b6913515ea1365642ec40e704513d8dae7a2eaa087965451c02c326fd88655 |
| `docs/audits/REPOSITORY_INTEGRITY_AUDIT.md` | 0 | cd84c19a8bffcaa2c63593be351a48b9b68e94e0414054aa15afaaf3470d64e4 |
| `docs/audits/REPOSITORY_PRESERVATION_AUDIT.md` | 1 | 21fe4694c9a97e9d68faf5d2db763a37323aab8548a97647b52ce48c3f3e56b4 |
| `docs/audits/REPOSITORY_PRESERVATION_BASELINE.md` | 0 | 648555320ae1b42b18f39342cb9c1d789385f245be4e0bd22f8ca7a03c55029f |
| `docs/audits/SDK_ERROR_RECOVERY_AUDIT.md` | 0 | 5cc468f3d9db3fb2541b25c2793ec2a7061f39cb531f3035c7c0ea8e47a28faa |
