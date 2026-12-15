param([string]$Sdk="$env:TEMP\MET-WebView2-1.0.3537.50")
$ErrorActionPreference='Stop'
$bin=Join-Path $PSScriptRoot 'bin'
New-Item -ItemType Directory -Force -Path $bin | Out-Null
$loader=Join-Path $Sdk 'runtimes\win-x64\native\WebView2Loader.dll'
$sig=Get-AuthenticodeSignature -LiteralPath $loader
if($sig.Status -ne 'Valid' -or $sig.SignerCertificate.Subject -notmatch 'Microsoft Corporation'){throw 'Check WebView2 loader signature'}
foreach($dll in 'Core','WinForms'){
    Copy-Item -LiteralPath "$Sdk\lib\net462\Microsoft.Web.WebView2.$dll.dll" -Destination $bin
}
foreach($path in $loader,"$Sdk\LICENSE.txt","$Sdk\NOTICE.txt"){Copy-Item -LiteralPath $path -Destination $bin}
& "$env:WINDIR\Microsoft.NET\Framework64\v4.0.30319\csc.exe" /nologo /target:winexe /platform:x64 "/out:$bin\MET.exe" /reference:System.Windows.Forms.dll /reference:System.Drawing.dll "/reference:$bin\Microsoft.Web.WebView2.Core.dll" "/reference:$bin\Microsoft.Web.WebView2.WinForms.dll" "$PSScriptRoot\Launcher.cs"
if ($LASTEXITCODE) {throw 'Compilation failed'}
$proc=Start-Process -FilePath "$bin\MET.exe" -ArgumentList '--self-check' -WindowStyle Hidden -PassThru -Wait
if ($proc.ExitCode -ne 0) {throw 'Launcher path check failed'}
Write-Output 'Launcher compiled and offline path checks passed'
