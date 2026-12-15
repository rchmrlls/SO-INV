$ErrorActionPreference='Stop'
$php='C:\xampp\php\php.exe'
$files=Get-ChildItem app,public,database,workers,views,tests,desktop -Recurse -Filter '*.php'
foreach($file in $files){
    & $php -l $file.FullName | Out-Null
    if($LASTEXITCODE){throw "Syntax error in $file"}
}
Write-Output "$($files.Count) PHP files linted"
$javascript=Get-ChildItem public/assets -Recurse -Filter '*.js'
foreach($file in $javascript){
    node --check $file.FullName
    if($LASTEXITCODE){throw "JavaScript error in $file"}
}
Write-Output "$($javascript.Count) JavaScript files checked"
foreach($file in (Get-ChildItem tests/unit,tests/integration -Filter '*.php')){
    Write-Output $file.Name
    & $php -d error_reporting=-1 $file.FullName
    if($LASTEXITCODE){throw "Failed $file"}
}
$env:MET_ROOT=(Get-Location).Path.Replace('\','/')
$env:MET_RUNTIME=$env:MET_ROOT+'/storage/logs'
C:\xampp\apache\bin\httpd.exe -t -f "$env:MET_ROOT/desktop/launcher/httpd.conf"
if($LASTEXITCODE){throw 'Apache syntax failed'}
$proc=Start-Process -FilePath 'desktop/launcher/bin/MET.exe' -ArgumentList '--self-check' -WindowStyle Hidden -Wait -PassThru
if($proc.ExitCode){throw 'Launcher checks failed'}
Write-Output 'Offline launcher path checks passed'
