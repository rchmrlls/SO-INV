@echo off
setlocal DisableDelayedExpansion
cd /d "%~dp0.." || exit /b 1
"%SystemRoot%\System32\WindowsPowerShell\v1.0\powershell.exe" -NoProfile -NonInteractive -Command ^
  "$ErrorActionPreference='Stop';" ^
  "$root=Join-Path $env:LOCALAPPDATA 'MET-SO-MySQL84';" ^
  "$server=Join-Path $root 'server\bin\mysqld.exe';" ^
  "$ini=Join-Path $root 'my.ini';" ^
  "$uuid='b9726291-f787-11f1-ab86-285471da81dd';" ^
  "if($env:COMPUTERNAME -ne 'MFC-Camille' -or (Get-FileHash -LiteralPath $ini).Hash -ne '6F10E51F6835A0E32649D056F99D2BAC4A80AAD844EB17863C2234EA941C664E'" ^
  "-or (Get-FileHash -LiteralPath $server).Hash -ne 'FA13136EE4C0F48E79C15A71F07038E05C3C7E134487F8B83C93473C5900AEAD'" ^
  "-or !(Select-String -LiteralPath (Join-Path $root 'data\auto.cnf') -SimpleMatch ('server-uuid='+$uuid))){throw 'Unexpected local MySQL installation.'};" ^
  "function Get-MetListener {netstat.exe -ano -p TCP | Select-String '^\s*TCP\s+127\.0\.0\.1:3307\s+\S+\s+LISTENING\s+(\d+)\s*$'};" ^
  "if(!(Get-MetListener)){" ^
  "if((netstat.exe -ano -p TCP | Select-String ':3307\s') -or (Get-Process mysqld -ErrorAction SilentlyContinue | Where-Object Path -eq $server)){throw 'Private server busy.'};" ^
  "Start-Process -FilePath $server -ArgumentList ('--defaults-file='+[char]34+$ini+[char]34) -WindowStyle Hidden;" ^
  "for($n=0;$n -lt 60 -and !(Get-MetListener);$n++){Start-Sleep -Milliseconds 500}};" ^
  "$listener=[int](Get-Content -LiteralPath (Join-Path $root 'mysql84-dev.pid'));" ^
  "if(!(Get-MetListener) -or [int](Get-MetListener).Matches[0].Groups[1].Value -ne $listener -or (Get-Process -Id $listener).Path -ne $server){throw 'Unexpected server process.'};" ^
  "function Read-MetProtectedValue([string]$name){$secret=ConvertTo-SecureString ([IO.File]::ReadAllText((Join-Path $root ($name+'.dpapi'))));return [Net.NetworkCredential]::new('met',$secret).Password};" ^
  "$env:DB_UUID=$uuid;" ^
  "$env:APP_ENV='development';" ^
  "$env:DB_HOST='127.0.0.1';" ^
  "$env:DB_PORT='3307';" ^
  "$env:DB_SERVER_NAME=$env:COMPUTERNAME;" ^
  "$env:DB_CHANGE_RECORD='MET-OFFLINE-20261215';" ^
  "$env:DB_NAME='met_so_invoice_dev';" ^
  "$env:DB_USER='met_runtime';" ^
  "$env:DB_PASSWORD=Read-MetProtectedValue met_runtime;" ^
  "$env:QB_ENABLE_READS='0';" ^
  "$env:QB_DEV_PATH='';" ^
  "$env:QB_APPROVED_PATH_SHA256='';" ^
  "$env:QB_IDENTITY_SHA256='';" ^
  "$env:MET_MODE='mock';" ^
  "$env:MET_MOCK_SET='desktop';" ^
  "$env:BACKUP_KEY_HEX=Read-MetProtectedValue archive_key;" ^
  "$env:BACKUP_DIR=Join-Path $root 'backups';" ^
  "& 'C:\xampp\php\php.exe' database/verify.php | Out-Null; if($LASTEXITCODE){throw 'Development schema unavailable.'};" ^
  "Start-Process -FilePath (Resolve-Path -LiteralPath 'desktop\launcher\bin\MET.exe').Path"
if errorlevel 1 (
    echo Mock startup stopped. Check the private MySQL instance and Windows profile.
    pause
    exit /b 1
)
endlocal
