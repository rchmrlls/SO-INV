# B17 — Desktop Runtime

2026-12-14T14:10:19.1652090+08:00 • Phase 2 • Partially Implemented

## Objective and requirements

- Native launcher.
- WebView2.
- Local service orchestration.
- Single-instance behavior.
- Packaging preparation.

## Implementation, purpose and affected functionality

Built native x64 launcher, scoped startup checks, WebView restrictions, Apache challenge, CLI lease, and Inno recipe. Corrected read-only HOME variable collision in the loopback fixture and worker stat cache. Ignored build outputs and transient Apache log and PID are included in this inventory.

## Modification audit

Inspected the applicable SYSTEM_PLAN.md requirements, preceding milestone state, dependencies and the following paths for changes. Supporting documents track status, constraints, checks and history.

- Created desktop/launcher/httpd.conf, desktop/launcher/preflight.php, desktop/launcher/Launcher.cs, desktop/launcher/build.ps1, desktop/installer/MET.iss, public/api/health.php, tests/integration/loopback.ps1, desktop/launcher/bin/LICENSE.txt, desktop/launcher/bin/NOTICE.txt, desktop/launcher/bin/MET.exe, desktop/launcher/bin/Microsoft.Web.WebView2.Core.dll, desktop/launcher/bin/Microsoft.Web.WebView2.WinForms.dll, desktop/launcher/bin/WebView2Loader.dll, storage/logs/apache-error.log, storage/logs/httpd.pid, docs/audits/B17_BUILD_AUDIT.md
- Modified workers/quickbooks_worker.php, README.md, AGENTS.md, docs/CHANGELOG.md, docs/DEVELOPMENT_STATUS.md
- Deleted or renamed no project files.
- Database changes none. No target connected or SQL run. MySQL 8.4 development verification outstanding.
- Dependencies and configuration — Official NuGet WebView2 1.0.3537.50 in TEMP with signed loader, Framework compiler, private loopback server
- Documentation updated in the paths above including this report.

## Validation

PowerShell, exit 0

    $env:MET_ROOT='C:/xampp/htdocs/SO-Inv';$env:MET_RUNTIME='C:/xampp/htdocs/SO-Inv/storage/logs'; C:\xampp\apache\bin\httpd.exe -t -f C:/xampp/htdocs/SO-Inv/desktop/launcher/httpd.conf; if($LASTEXITCODE){exit 1}; [string]$Sdk="$env:TEMP\MET-WebView2-1.0.3537.50"
$launcherDir=(Resolve-Path 'desktop/launcher').Path
$ErrorActionPreference='Stop'
$bin=Join-Path $launcherDir 'bin'
New-Item -ItemType Directory -Force -Path $bin | Out-Null
$loader=Join-Path $Sdk 'runtimes\win-x64\native\WebView2Loader.dll'
$sig=Get-AuthenticodeSignature -LiteralPath $loader
if($sig.Status -ne 'Valid' -or $sig.SignerCertificate.Subject -notmatch 'Microsoft Corporation'){throw 'Check WebView2 loader signature'}
foreach($dll in 'Core','WinForms'){
    Copy-Item -LiteralPath "$Sdk\lib\net462\Microsoft.Web.WebView2.$dll.dll" -Destination $bin
}
foreach($path in $loader,"$Sdk\LICENSE.txt","$Sdk\NOTICE.txt"){Copy-Item -LiteralPath $path -Destination $bin}
& "$env:WINDIR\Microsoft.NET\Framework64\v4.0.30319\csc.exe" /nologo /target:winexe /platform:x64 "/out:$bin\MET.exe" /reference:System.Windows.Forms.dll /reference:System.Drawing.dll "/reference:$bin\Microsoft.Web.WebView2.Core.dll" "/reference:$bin\Microsoft.Web.WebView2.WinForms.dll" "$launcherDir\Launcher.cs"
if ($LASTEXITCODE) {throw 'Compilation failed'}
$proc=Start-Process -FilePath "$bin\MET.exe" -ArgumentList '--self-check' -WindowStyle Hidden -PassThru -Wait
if ($proc.ExitCode -ne 0) {throw 'Launcher path check failed'}
Write-Output 'Launcher compiled and offline path checks passed'
$ErrorActionPreference='Stop'
$env:MET_ROOT=(Get-Location).Path.Replace('\','/')
$env:MET_RUNTIME=$env:MET_ROOT+'/storage/logs'
$env:MET_LAUNCH=[guid]::NewGuid().ToString('N')+[guid]::NewGuid().ToString('N')
$env:APP_ENV='invalid'
$env:DB_PASSWORD=''
$env:QB_ENABLE_READS='0'
$env:PATH='C:\xampp\php;'+$env:PATH
$origin='http://127.0.0.1:18763'
$conf=$env:MET_ROOT+'/desktop/launcher/httpd.conf'
$child=Start-Process -FilePath 'C:\xampp\apache\bin\httpd.exe' -ArgumentList "-X -f ""$conf""" -WindowStyle Hidden -PassThru
try {
    Start-Sleep -Seconds 2
    if($child.HasExited){throw 'Dedicated Apache unavailable'}
    $nonce=[guid]::NewGuid().ToString('N')
    $h=New-Object System.Security.Cryptography.HMACSHA256
    $h.Key=[Text.Encoding]::ASCII.GetBytes($env:MET_LAUNCH)
    $expected=[Convert]::ToBase64String($h.ComputeHash([Text.Encoding]::ASCII.GetBytes('ready:'+$nonce)))
    $response=curl.exe --noproxy '*' -sS --max-time 5 "$origin/api/health.php?n=$nonce"
    if($response -cne $expected){throw 'Invalid launch challenge'}
    $blocked=curl.exe --noproxy '*' -sS -o NUL -w '%{http_code}' "$origin/index.php"
    if($blocked -ne '403'){throw 'Missing token accepted'}
    [Net.WebRequest]::DefaultWebProxy=$null
    $headers=@{'X-MET-Launch'=$env:MET_LAUNCH}
    $dashboardPage=Invoke-WebRequest -UseBasicParsing -Uri "$origin/index.php" -Headers $headers
    if($dashboardPage.StatusCode -ne 200 -or $dashboardPage.Content -notmatch 'id="dashboard"'){throw 'Dashboard unavailable'}
    try {
        Invoke-WebRequest -UseBasicParsing -Method POST -Uri "$origin/api/index.php" -Headers $headers -Body '{}' -ContentType 'application/json'
        throw 'Missing origin or CSRF accepted'
    } catch [System.Net.WebException] {
        if([int]$_.Exception.Response.StatusCode -ne 403){throw}
    }
    Write-Output 'Loopback challenge, missing token rejection, Dashboard GET and API protection passed'
} finally {
    if(!$child.HasExited){$child.Kill(); $child.WaitForExit()}
}

Syntax OK
Launcher compiled and offline path checks passed
Loopback challenge, missing token rejection, Dashboard GET and API protection passed

Git status --short --untracked-files=all, git diff and git diff --stat plus untracked content comparison. No staged baseline. See final inventory for cross-check.

## Regression risks, limitations and unresolved work

Execution policy blocked direct script loading. Ran the commands individually without policy changes. No configured GUI startup, shutdown transaction, package or installer checks. No real accounting, DB, acceptance or deployment checks run.

Next • B18 within Build, independent portions only.
