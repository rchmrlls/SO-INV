# BC01 • repository integrity

**Current association • 15 December 2026.** Use Git directly from the project with no environment overrides. The [opening record](REPOSITORY_PRESERVATION_BASELINE.md) and [preservation audit](REPOSITORY_PRESERVATION_AUDIT.md) supersede the TEMP procedure below. Never run historical commands against the frozen copy. The former proposal and commit wording are retained solely as history.

No inline Git repository. Git 2.56.1.windows.2 exists under %TEMP%\MET-MinGit\cmd. Explicit work tree C:\xampp\htdocs\SO-Inv. Absolute metadata and common directory resolve to %TEMP%\MET-SO-Inv-Build.git. Local config has only core settings, bare=false, no persistent core.worktree, no remote. The prior report attributes the move to Windows sandbox startup failure after .git creation. This is consistent with observed metadata, no independent OS event log reviewed. No change attempted.

HEAD symbolic refs/heads/main is unborn. rev-parse --verify HEAD and log -1 report no revision. fsck reports no default references. No commits, index, tracked files, tracked modifications or staged changes. 112 untracked and 9 ignored including the workbook, desktop bin and log/PID. worktree list shows only the metadata path and zero HEAD. The association relies on session variables. No other linked worktrees seen. No Git content protects the actual source. Temporary cleanup could erase metadata and the portable client. Working files and published digests provide a separate reference.

## Commands

```powershell
$env:GIT_OPTIONAL_LOCKS='0'; $git="$env:TEMP\MET-MinGit\cmd\git.exe"; $env:GIT_CONFIG_COUNT=1;$env:GIT_CONFIG_KEY_0='safe.directory';$env:GIT_CONFIG_VALUE_0='C:/xampp/htdocs/SO-Inv'; $env:GIT_DIR="$env:TEMP\MET-SO-Inv-Build.git";$env:GIT_WORK_TREE="$PWD"; 
& $git --version; & $git rev-parse --show-toplevel --absolute-git-dir --git-common-dir; & $git symbolic-ref HEAD; & $git rev-parse --verify HEAD; & $git log -1; & $git worktree list --porcelain; & $git config --local --list; & $git remote; & $git diff; & $git diff --cached; & $git ls-files | Measure-Object | Select-Object Count; & $git status --porcelain=v1 --untracked-files=all --ignored | Group-Object { $_.Substring(0,2) } | Select-Object Name,Count; & $git fsck --full; Get-ChildItem -LiteralPath $env:GIT_DIR -Force -Name; Get-Date -Format o
```

## Preservation procedure pending explicit authorization

Freeze editing. Save the complete metadata and an independent work tree snapshot with separately protected confidential and ignored content on durable access-controlled storage outside htdocs. Keep original paths untouched. Verify each copy with SHA-256 inventory, Git fsck, HEAD, index, remote and status comparisons. Confirm the same untracked and ignored sets before considering a permanent explicit GIT_DIR and GIT_WORK_TREE association. Obtain approval for that change and any later initial commit separately. Do not stage the workbook, logs, secrets, binaries or private exports. Nothing relocated or committed during BC01.

### Rechecked 14:31 Manila

Same resolved root, external common directory, six local core options and one unborn main worktree. Log and HEAD verification fail as expected before the first commit. No remote, index, tracked files or tracked/staged differences. 118 untracked, nine ignored. fsck reported only the unborn branch and no default references. No metadata modifications.

## BC16

Before the final audit file was added, 141 untracked and nine ignored. Rechecked with the same read-only commands. No tracked, staged, committed or remote contents. HEAD and log still fail on unborn main as expected. Metadata remains in TEMP. The final inventory includes the audit file itself. No preservation action beyond the documented procedure and digests.


## 15 December 2026 • BC16 offline check

The previous external metadata and MinGit remained available. The initial read-only command sequence found 142 untracked and nine ignored, unborn main and no index or remote. There was no source history or automatic protection. All 151 hashes agreed with the last cutoff. See [offline comparison](OFFLINE_BUILD_CONTINUATION_AUDIT.md) for the closing inventory. The earlier preservation procedure still requires authorization.


## Finalization • 15 December 2026

The original command block above was repeated with optional locks off. Git 2.56.1.windows.2 resolved the worktree to C:\xampp\htdocs\SO-Inv and metadata to %TEMP%\MET-SO-Inv-Build.git. The common directory printed the same path via the short username alias. The directory is hidden and readable with Get-Item -Force. No .git in the worktree, no persistent core.worktree. Without the explicit environment the source is not associated automatically. The single worktree-list entry uses the metadata path and all-zero HEAD. Symbolic HEAD is refs/heads/main. HEAD verification and log fail as expected before the first commit. No ref history, loose or packed objects, index, remotes, staged or tracked changes. Blank diffs cannot show changes to this source.

Only six local core values appeared. repositoryformatversion=0, filemode=false, bare=false, logallrefupdates=true, symlinks=false, ignorecase=true. No persistent Git configuration changed. The portable MinGit client and hidden metadata both depend on TEMP retention. Cleanup could remove both. No Git object contains a copy of this project. The source remains outside TEMP but unprotected against accidental loss. No automatic relocation, replacement, staging, commit or push was performed.

The opening 149 untracked and nine ignored files became 150 untracked and nine ignored with the final audit. The [freeze inventory](OFFLINE_BUILD_FINALIZATION_AUDIT.md) records all paths. Added .gitignore rules after checking negative examples. Sensitive XML, plain dumps, accounting exchange files, DPAPI files, incomplete archives, key containers and machine INI files now stay out of ordinary staging. Verify future SQL migrations and XML fixtures individually. An ignore rule cannot inspect content, prevent forced staging or protect files on disk.

### Exact preservation procedure • proposal only

1. Obtain explicit authority for an encrypted private safety copy, including the ignored workbook, binaries and logs, and an approved destination and custodian. A separate authorization is required to use the copied metadata as the active repository, to commit or to send anything externally. No such action was executed. Close MET and the IDE, pause other writers and compare the frozen inventory to the current tree. Investigate differences before copying.
2. In a fresh PowerShell session use a private, durable, access-controlled encrypted volume outside TEMP, all web roots, synced folders and either source path. Verify the resolved destination and its parents have no links or junctions. Verify available space and the destination ACL first. This private copy includes **all** files including ignored material and empty directories. Never publish it or store it in the repository. The following commands are for that future approval only. No mirroring, deletion, replacement or initialization.

```powershell
$ErrorActionPreference = 'Stop'
$source = 'C:\xampp\htdocs\SO-Inv'
$meta = Join-Path $env:TEMP 'MET-SO-Inv-Build.git'
$git = Join-Path $env:TEMP 'MET-MinGit\cmd\git.exe'
$parent = Read-Host 'Approved empty-snapshot parent on restricted durable storage'
$parent = (Resolve-Path -LiteralPath $parent).Path
$dest = Join-Path $parent 'MET-SO-Inv-0.2-dev-20261215'
if (Test-Path -LiteralPath $dest) { throw 'Use a new destination' }
foreach ($path in @($env:TEMP,'C:\xampp\htdocs',$source,$meta)) {
    $excluded = (Resolve-Path -LiteralPath $path).Path.TrimEnd('\')+'\'
    if ($dest.StartsWith($excluded,[StringComparison]::OrdinalIgnoreCase)) { throw 'Unsafe destination' }
}
function Get-MetInventory([string]$root) {
    $root = (Resolve-Path -LiteralPath $root).Path.TrimEnd('\')
    Get-ChildItem -LiteralPath $root -Force -Recurse | Sort-Object FullName | ForEach-Object {
        if ($_.Attributes -band [IO.FileAttributes]::ReparsePoint) { throw 'Review reparse point' }
        $relative = $_.FullName.Substring($root.Length+1)
        if ($_.PSIsContainer) { "DIR  $relative" }
        else { (Get-FileHash -LiteralPath $_.FullName -Algorithm SHA256).Hash+'  '+$relative }
    }
}
$beforeTree = @(Get-MetInventory $source)
$beforeMeta = @(Get-MetInventory $meta)
$treeCopy = Join-Path $dest 'worktree'
$metaCopy = Join-Path $dest 'metadata.git'
New-Item -ItemType Directory -Path $dest | Out-Null
foreach ($pair in @(@($source,$treeCopy),@($meta,$metaCopy))) {
    robocopy.exe $pair[0] $pair[1] /E /COPY:DAT /DCOPY:DAT /XJ /R:1 /W:1 /NFL /NDL
    if ($LASTEXITCODE -ge 8) { throw 'Copy failed. Preserve evidence and inspect.' }
}
foreach ($root in @($source,$treeCopy)) {
    if (Compare-Object $beforeTree @(Get-MetInventory $root)) { throw 'Worktree mismatch' }
}
foreach ($root in @($meta,$metaCopy)) {
    if (Compare-Object $beforeMeta @(Get-MetInventory $root)) { throw 'Metadata mismatch' }
}
$beforeTree | Set-Content -LiteralPath (Join-Path $dest 'tree.sha256') -Encoding UTF8
$beforeMeta | Set-Content -LiteralPath (Join-Path $dest 'metadata.sha256') -Encoding UTF8
$env:GIT_OPTIONAL_LOCKS = '0'
& $git "--git-dir=$metaCopy" "--work-tree=$treeCopy" fsck --full
& $git "--git-dir=$metaCopy" "--work-tree=$treeCopy" symbolic-ref HEAD
& $git "--git-dir=$metaCopy" "--work-tree=$treeCopy" status --porcelain=v1 --untracked-files=all --ignored
& $git "--git-dir=$metaCopy" "--work-tree=$treeCopy" ls-files --stage
& $git "--git-dir=$metaCopy" "--work-tree=$treeCopy" remote
```

3. Check all native exit codes and compare the copied tree's complete relative status list, local config, branch, refs, tracked set and remotes with the original in step 1. Expect no default references on this unborn branch. Keep manifests and the final audit digest on independent protected storage. Check both copies by reading them back. Retain originals until an independently approved decision. No commit is needed to verify the safety copy. The database, DPAPI profile and QuickBooks files outside this tree have separate custody and recovery procedures. Do not copy running database files or put keys into the source archive.
4. If later authorized to change the active association, use a **separate** verified duplicate of the metadata on durable storage and the existing worktree with process-local GIT_DIR and GIT_WORK_TREE. Keep the verified backup immutable. Recheck rev-parse, fsck, config, status and hashes using the durable Git client. Never initialize a replacement or point changes at the backup.
5. For a separately approved first commit, create a private list of reviewed paths from the final inventory, one relative path per line. Include PHP, SQL schema and migration, both configuration examples, .htaccess, .gitignore, project instructions, docs, tests and synthetic fixture, local CSS, JavaScript, fonts and licenses, launcher source, CMD helper, Apache configuration, build script and installer recipe. Inspect workstation identifiers in the helper and audit records for suitability for the intended private repository. Exclude actual settings, credentials, keys, raw payloads, exports, dumps, recovery evidence, logs, PIDs, workbook, company or backup files, generated binaries and build outputs. Review every file for secrets and private information, including content of allowed types. Keep generated artifacts in the private safety copy.
6. Only after explicit initial-commit approval, in the authorized working association use `git --literal-pathspecs add --dry-run --pathspec-from-file=<reviewed-list>`, compare every candidate to the reviewed list, then repeat without `--dry-run`. Review `git diff --cached --name-status`, `git diff --cached --check` and the full staged diff. Confirm no ignored files staged, review line endings and independently compare binary hashes. Stop on any discrepancy. Commit only the approved contents with `git commit -m "Preserve MET SO-INVOICE 0.2-dev offline Build"`. Confirm HEAD, status and fsck. No remote or push is implied.
