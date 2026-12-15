# Local repository preservation • MET SO-INVOICE 0.2-dev

15 December 2026, Manila (UTC+08). Authorization limited to local Phase 2 BUILD preservation. This record supersedes earlier proposals. The [opening record](REPOSITORY_PRESERVATION_BASELINE.md) documents the pre-edit state. All relative project paths start at `C:\xampp\htdocs\SO-Inv`. All private paths below start at `%LOCALAPPDATA%\MET-SO-Inv-Preservation\20261215-111623`. Private evidence stays outside Git and all web roots.

## Preservation operations

- 11:13–11:16 • Read-only baseline and configuration checks. No pre-existing project .git, no durable Git history. Available C drive space measured 14,416,388,096 bytes. Checked destination parents, hidden entries and reparse points. The working tree and external metadata are disjoint from the new backup.
- 11:16–11:19 • Used PowerShell Get-ChildItem -Force with a directory queue, rejected reparse points and unexpected streams, Get-FileHash SHA256 and ConvertTo-Json -Compress. The first pre-copy inventory guard stopped before writing because the TEMP short name differed between processes. Compared all entries and used the full profile path. At 11:18:57 created the new private parent and dated folder using Directory.CreateDirectory with protected ACLs for the current Windows user and SYSTEM. Built a ZipArchive in memory with worktree/ and metadata/ entries, encrypted it with ProtectedData.Protect using CurrentUser, wrote opening.zip.dpapi and manifest.json with FileMode.CreateNew. The manifest contains private names and hashes in ACL-protected plaintext. No skipped files. The ciphertext is 6,692,726 bytes.
- 11:19:20 • An initial verification guard received an empty expected digest due to line splitting. Corrected the comparison input without changing either file. A new process verified ACL, both whole-file hashes, ProtectedData.Unprotect in memory, all 177 file hashes, lengths, paths, 58 directory entries and a fresh source inventory. No original differences. No normalization occurred before success.
- 11:19:44–45 • After absence and digest checks, Directory.CreateDirectory created hidden .git. File.Copy with overwrite disabled copied each of the 18 original files from %TEMP%\MET-SO-Inv-Build.git and created the eight subdirectories. Set directory timestamps. Both inventories including attributes, times and hashes matched. No init, pointer, relocation of originals or replacement. Git -C with no overrides discovered the expected root, common directory and Git directory, single unborn main, same six settings, no index or refs, same 150 untracked and nine ignored paths. Full fsck gave only the empty-repository notice. All opening bytes remained intact.
- 11:20:30 • Executed only the syntax loops from tests/build.ps1. All 68 PHP files passed php -l and all five JavaScript files passed node --check. No new functional runs, launcher builds, SQL, QuickBooks, acceptance, production or posting activity. Mock operation is prior Build evidence.
- 11:20:57 • git config --local core.autocrlf false in .git/config overrode the inherited true to preserve file bytes. Original config SHA-256 05BECDB83BB897F6103C8D91439E2E9092144EDF5B3955A746FCE4975C12BFDC. New SHA-256 8AAA67C70CA2329F13FA10D0191A861F5E5D9B26215676B9892F0DF0B2C3E9B8. No core.worktree, global setting or remote added. The portable Git executable used here is %TEMP%\MET-MinGit\cmd\git.exe. The new repository has no dependency on that client path. Use another approved Git client if TEMP is cleaned.

### Private backup SHA-256

| File | Digest |
| --- | --- |
| opening.zip.dpapi | `7889D0882604848A9B0A192A12FC15F87B00212AA3A3A0557366D06DB33522D2` |
| manifest.json | `FB3ACEAAE417A876641D16EED63AB6878C81321B556C9CE544AFABA77962E0BB` |

For recovery, compare both hashes first. Under the original Windows profile use System.Security.Cryptography.ProtectedData.Unprotect on the ciphertext bytes with null entropy and CurrentUser. Open the returned byte array as a MemoryStream and System.IO.Compression.ZipArchive in Read mode. Compare every entry with manifest.json, reject duplicates, rooted paths, traversal, unexpected links or mismatches. Restore only to a fresh restricted folder outside web roots using create-new files. Recheck SHA-256, restore attributes and write times from the manifest and keep metadata separate. The original metadata was unborn. Recover the versioned source from the tag using the README procedure. Do not launch restored binaries, replay runtime files or initialize databases. The private backup is profile-bound and on the same disk. Loss of the Windows profile or disk can defeat recovery. Obtain separate authority for independent encrypted custody. Neither Git nor this copy protects the database, external credentials or a QuickBooks company.

## Apache review

At 11:16:14 and 11:20:57, before and after placement, reviewed shared XAMPP via httpd -t -D DUMP_INCLUDES, httpd -S, included configuration and project .htaccess. Shared ports 80 and 443 use htdocs with AllowOverride All. Project root Require all denied applies through the tree. Used curl.exe -q -k -sS -I -o NUL --noproxy '*' on both loopback origins under /SO-Inv/ for .git/HEAD, .git/config, .env.example, README.md, docs/, storage/logs/, database/schema.sql, desktop/launcher/httpd.conf, app/Config/ and public/assets/css/app.css. All 20 returned 403 each round. The sandbox TLS check initially lacked Schannel credentials. Retried under the user profile. No response bodies, application execution or server edits. Requests may enter shared access logs.

Dedicated desktop/launcher/httpd.conf serves only public/ on 127.0.0.1:18763 with default denial, no overrides, no indexes and an IP restriction. Reviewed statically. Private records, logs and .git remain outside that root. Shared XAMPP listeners are broader. Binding locally alone would not protect files. Recheck access before any hosting, alias or override change.

## Reviewed scope and comparison rules

The exact baseline allowlist is the 150 opening untracked paths less desktop/Start-Mock.cmd plus these three new paths.

- docs/audits/REPOSITORY_PRESERVATION_BASELINE.md
- docs/audits/REPOSITORY_PRESERVATION_AUDIT.md
- desktop/Start-Mock.cmd.example

The local helper contains workstation-specific pins and protected account names. The non-executable example retains the checks with inert placeholders. Keep the real helper and all nine originally ignored paths in the verified private snapshot and on disk. Reproduce the compiled launcher and SDK resources from the pinned source and approved packages when authorized. No builds during preservation. Track the shipped browser assets with their five license files. Reviewed the blank credential fields in .env.example, example INI, schema, migration, source, build and installer inputs, tests, fabricated SalesOrderRet fixture, mock data and technical material. Historical checksums describe their original cutoffs. No real workbook rows or actual accounting exchanges belong in this snapshot.

PowerShell inventory and apply_patch were used for these existing files only. Added ignore rules for local startup, accounting, database, credential, temporary and archive material. README covers startup and recovery. AGENTS carries forward all development restrictions. Status, report, log and repository history distinguish prior cutoffs. The following exact files changed from the opening inventory. A dagger marks targeted substitutions of private host, account, UUID or operator path details. Unredacted history remains in the encrypted opening copy.

- .gitignore
- AGENTS.md
- README.md
- docs/BUILD_REPORT.md
- docs/CHANGELOG.md
- docs/DATABASE_DESIGN.md †
- docs/DEVELOPMENT_STATUS.md
- docs/audits/BACKUP_RESTORE_COMPLETION_AUDIT.md †
- docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md †
- docs/audits/DATABASE_MIGRATION_EXECUTION_AUDIT.md †
- docs/audits/EXCEL_REFERENCE_AUDIT.md †
- docs/audits/MYSQL_ENVIRONMENT_AUDIT.md †
- docs/audits/OFFLINE_BUILD_CONTINUATION_AUDIT.md †
- docs/audits/OFFLINE_BUILD_FINALIZATION_AUDIT.md †
- docs/audits/REPOSITORY_INTEGRITY_AUDIT.md †

## Execution and verification

- 11:23:02–10 • Applied the exact additions and edits above. Compared pre/post Get-FileHash inventories and read back every patched file. No omitted files, unplanned edits, deletions or renames. All 144 other opening files retained their hashes, including the actual startup helper, PHP, JavaScript, schema, migration, launcher, workbook, licenses, dependencies and logs.
- 11:23:23–11:24:12 • git status --porcelain=v1 --untracked-files=all --ignored returned the exact 152 proposed files and ten exclusions. git check-ignore --no-index matched 18 representative private names and left the approved XML fixture, env example, SQL schema and helper example eligible. git check-attr -a --stdin showed no active attributes for the candidates. Inspected names, credential assignments, private paths and identifiers, accounting and XML indicators, synthetic values, licenses and generated output. The initial pattern scan flagged empty environment fields followed by a new line, the protected-value reader and a literal Fixture company in tests/integration/xml.php. Verified each before refining the pattern. The test identity in the finalization report matches the fixture in tests/development/fixture.php. No real credentials, company files, workbook contents or operational exchanges identified in the reviewed files. Scanning cannot guarantee absence of every sensitive string. This is a private local baseline only.
- 11:24:37–43 • Wrote private reviewed-paths.txt (exact 152 paths) and reviewed.sha256 (first 152 tracked candidates in the same order, then ten excluded files). SHA-256 of reviewed.sha256 is `6C2A23A8E7E325BA121D2F2A807A9DA13BE0A753C4DE19F5A8290CF7FF92C057`. Used git --literal-pathspecs add --dry-run --pathspec-from-file=<private reviewed-paths.txt>, checked the exact set and repeated without --dry-run. No forced or recursive add. The index contained 152 ordinary 100644 additions, no other entries. Compared git ls-files --stage against git hash-object --no-filters --stdin-paths for every path including both binary icon fonts. Inspected git diff --cached --name-status, --numstat, --shortstat and scanned the entire --no-ext-diff --no-textconv --no-renames --full-index diff in memory. 152 files, 33,116 insertions, ten ignored. No unexplained staged content.
- 11:24:51 • git diff --cached --check returned 2. Opening content already had trailing spaces in docs/SYSTEM_PLAN.md lines 432–435 and 440–444, docs/audits/FINAL_BUILD_AUDIT.md line 12, docs/audits/FINAL_BUILD_CONTINUATION_AUDIT.md line 28 and docs/audits/REPOSITORY_INTEGRITY_AUDIT.md (now line 12). The unchanged public/assets/sweetalert2/LICENSE has a blank line at EOF. Preserved all 13 findings. No new whitespace defects identified.
- 11:25:10–12 • Rechecked root, branch, review digest, index hashes, no prior refs and no unstaged changes. Used git commit --quiet -m "chore: establish verified offline build baseline v0.2-dev" with the supplied identity in process-only author and committer variables. Initial commit `bf3581a8ee504956c0c59594b20934120ccc541b`, tree `6d18dc7a63db7af5d55cfc2c46ccf58b3d33b3a5`. Verified sole revision, message, identity, branch tip, recursive ls-tree path equality, clean status and git fsck --full --strict.
- 11:25:32 • Confirmed tag absent. Used git tag -a v0.2-dev bf3581a8ee504956c0c59594b20934120ccc541b -m "Verified offline Build baseline 0.2-dev. Mock integration operational. Actual QuickBooks integration deferred pending administrator authorization. Production posting disabled." Verified git cat-file -t refs/tags/v0.2-dev returned tag. Tag object `279d42e2ee882dff389bfb0276b05fcbed9cc02c` peels to the initial commit. Strict fsck passed. No push. Git created .git/index, COMMIT_EDITMSG, logs/HEAD, logs/refs/heads/main, refs/heads/main, refs/tags/v0.2-dev and objects under .git/objects (198 loose objects through tagging). The supplied identity exists in local history including the tag. No permanent author configuration.
- 11:26:23–25 • Reverified the encrypted snapshot, original TEMP metadata and all 162 project files. git archive --format=zip --output=<private v0.2-dev.zip> refs/tags/v0.2-dev produced SHA-256 `059AFE370C8ACC1317192CEAB38090CDD3292C8988CE509D522D42685EEC83EB`. Checked safe paths and exact list. ZipFile.ExtractToDirectory into fresh private verify-v0.2-dev/ reconstructed all 152 files. Every SHA-256 matched reviewed.sha256. The verification ZIP and directory contain only reviewed tagged source under the private ACL. No reconstructed application execution or database activity. Clean status and strict fsck passed again.
- 11:26:45 • Get-Acl showed inherited local Users read/execute and Authenticated Users modify access on the XAMPP project and .git. HTTP denial does not prevent local filesystem access. The private evidence directory has separate restricted ACLs. Use only the trusted workstation, review NTFS rights with the owner before any multi-user access and keep the shared web deny rule. No original project or server ACLs changed.

## Documentation-only closure

The follow-up `docs: record verification of the local v0.2-dev baseline` records the verification result in README.md, docs/audits/BUILD_CONTINUATION_MODIFICATION_LOG.md and this report. It leaves the tagged tree unchanged. Verify using git diff --name-only v0.2-dev..main, git log -2 --format=fuller, git status --porcelain=v1 --ignored --untracked-files=all and git fsck --full --strict. The private closing receipt records the actual final commit, time, Git checks, commands and inventories without embedding a commit's own hash in its tree.

All permissions for new development, live SDK access, formal TEST, DEBUG, deployment and real posting remain withheld. The next application activity requires separately resumed Build work and QuickBooks administrator authorization. Do not infer any live result from the offline baseline.
