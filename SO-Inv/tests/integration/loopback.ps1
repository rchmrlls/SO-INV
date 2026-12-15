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
