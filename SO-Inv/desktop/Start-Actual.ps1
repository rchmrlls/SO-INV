param([switch]$Smoke)
Set-Location -LiteralPath (Split-Path $PSScriptRoot)
$ErrorActionPreference='Stop'
$root=Join-Path $env:LOCALAPPDATA 'MET-SO-MySQL84'
$server=Join-Path $root 'server\bin\mysqld.exe'
$ini=Join-Path $root 'my.ini'
$pin=Get-Content -Raw -LiteralPath "$PSScriptRoot\actual.local.json" | ConvertFrom-Json
$uuid=$pin.uuid
if((Get-FileHash $ini).Hash -ne $pin.ini -or (Get-FileHash $server).Hash -ne $pin.server -or
    $pin.hostName -ne $env:COMPUTERNAME -or !$uuid -or !(Select-String -LiteralPath "$root\data\auto.cnf" -SimpleMatch -Pattern "server-uuid=$uuid")){throw 'Unexpected MySQL installation'}
$cfg=(Get-Content $ini -Raw).Replace('/','\')
if(!$cfg.Contains("datadir=""$root\data""") -or $cfg -notmatch '(?m)^port=3307\s*$' -or $cfg -notmatch '(?m)^bind-address=127\.0\.0\.1\s*$' -or (Get-Item $server).VersionInfo.ProductVersion -ne '8.4.13.1' -or !(Test-Path "$root\data\met_so_invoice_dev") -or (Get-CimInstance Win32_Service | Where-Object PathName -like "*$root*")){throw 'Installation mismatch'}

$listener=[int](Get-Content "$root\mysql84-dev.pid")
if(!(netstat.exe -ano -p TCP | Select-String "127\.0\.0\.1:3307\s+\S+\s+LISTENING\s+$listener\s*$") -or (Get-Process -Id $listener).Path -ne $server){throw 'Listener mismatch'}
$env:DB_UUID=$uuid
$env:APP_ENV='development'
$env:DB_HOST='127.0.0.1'
$env:DB_PORT='3307'
$env:DB_SERVER_NAME=$env:COMPUTERNAME
$env:DB_CHANGE_RECORD='MVP-DESKTOP-READONLY'
$env:DB_NAME='met_so_invoice_dev'
$env:DB_USER='met_runtime'
$env:MET_MODE='sdk'
$env:QB_ENABLE_READS='0'
$env:QB_DEV_PATH=$pin.path
$env:QB_APPROVED_PATH_SHA256=$pin.pathHash
$env:QB_IDENTITY_SHA256=$pin.identity
foreach($name in 'QB_SDK_ACCESS','MET_MOCK_SET','MET_APPROVED_INVOICE_SHA256','BACKUP_KEY_HEX','BACKUP_DIR','MET_LAUNCH','MET_RUNTIME','WEBVIEW2_ADDITIONAL_BROWSER_ARGUMENTS'){
    [Environment]::SetEnvironmentVariable($name,$null,'Process')
}
$env:DB_CHANGE_RECORD='MVP-Workflow-'+[Guid]::NewGuid().ToString('N')
$env:BACKUP_DIR=Join-Path $root 'MVP-Desktop-Workflow'
$env:BACKUP_KEY_HEX=[Net.NetworkCredential]::new('met',(ConvertTo-SecureString ([IO.File]::ReadAllText("$root\archive_key.dpapi")))).Password
$env:DB_PASSWORD=[Net.NetworkCredential]::new('met',(ConvertTo-SecureString ([IO.File]::ReadAllText("$root\met_runtime.dpapi")))).Password
try {
    $exe=(Resolve-Path -LiteralPath 'desktop\launcher\bin\MET.exe').Path
    if($Smoke){
        $proc=Start-Process -FilePath $exe -ArgumentList '--cache-smoke' -WindowStyle Hidden -PassThru -Wait
        Write-Output "Cache desktop check exit $($proc.ExitCode)"
        exit $proc.ExitCode
    }
    Start-Process -FilePath $exe -WindowStyle Normal
} finally {
    $env:DB_PASSWORD=$null
    $env:BACKUP_KEY_HEX=$null
}
