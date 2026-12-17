# Run in a fresh 64-bit Windows PowerShell -STA process from the project root.
# No server, database, SDK connection or activation of disabled desktop buttons.
$ErrorActionPreference='Stop'
if (![Environment]::Is64BitProcess -or [Threading.Thread]::CurrentThread.ApartmentState -ne 'STA') {
    throw 'Use a fresh 64-bit Windows PowerShell -STA process.'
}
$bin=(Resolve-Path 'desktop/launcher/bin').Path
$previousPath=$env:PATH
$env:PATH=$bin+';'+$previousPath
Add-Type -AssemblyName System.Windows.Forms,System.Drawing
foreach($name in 'Core','WinForms'){[void][Reflection.Assembly]::LoadFrom((Join-Path $bin "Microsoft.Web.WebView2.$name.dll"))}
$render=@'
<?php
putenv('MET_MODE=');
putenv('MET_MOCK_SET=');
putenv('QB_ENABLE_READS=0');
require 'app/bootstrap.php';
$csrf='offline';
ob_start();
require 'views/layouts/main.php';
$html=ob_get_clean();
$cases=['done'=>'QuickBooks connected and company verified. Read complete. Session closed.'];
foreach (['authorization'=>'80042580','declined'=>'80042587','failure'=>'8004051F','wrong'=>'8004040A'] as $key=>$code) {
    $cases[$key]=QuickBooks\SdkError::describe(new RuntimeException($code,0x80020009),'BeginSession');
}
$setup=<<<'SCRIPT'
<script>
window.messages=RESULTS;
window.queued=0;
window.fetch=async (url,args)=>{
    const q=JSON.parse(args.body);
    if(q.action==='queue') queued++;
    return {ok:true,json:async()=>({
        dashboard:{},settings:{},
        queue:{operation:'fixture'},
        operation:{state:window.testState==='pending'?'running':(window.testState==='done'?'done':'failed'),result:messages[window.testState]},
        progress:{jobs:[],runs:[],checkpoints:[]}
    }[q.action])};
};
</script>
SCRIPT;
$setup=str_replace('RESULTS',json_encode($cases, JSON_THROW_ON_ERROR),$setup);
$html=str_replace('</head>',$setup.'</head>',$html);
$html=preg_replace_callback('~<link rel="stylesheet" href="(/assets/[^"]+)">~',fn($m)=>'<style>'.file_get_contents('public'.$m[1]).'</style>',$html);
$html=preg_replace_callback('~<script src="(/assets/[^"]+)"></script>~',fn($m)=>'<script src="data:text/javascript;base64,'.base64_encode(file_get_contents('public'.$m[1])).'"></script>',$html);
echo base64_encode($html);
'@
$payload=$render | & 'C:\xampp\php\php.exe' -d log_errors=0
if($LASTEXITCODE){throw 'Failed rendering HTML'}
$html=[Text.Encoding]::UTF8.GetString([Convert]::FromBase64String($payload))
function Wait-ViewResult($task){
 $watch=[Diagnostics.Stopwatch]::StartNew()
 while(!$task.IsCompleted){[Windows.Forms.Application]::DoEvents(); Start-Sleep -Milliseconds 15; if($watch.Elapsed.TotalSeconds -gt 30){throw 'WebView timeout'}}
 $task.GetAwaiter().GetResult()
}
function Wait-ViewDelay([int]$milliseconds){
 $watch=[Diagnostics.Stopwatch]::StartNew()
 while($watch.ElapsedMilliseconds -lt $milliseconds){[Windows.Forms.Application]::DoEvents(); Start-Sleep -Milliseconds 15}
}
function Wait-ViewCondition([string]$expression, [string]$failure){
 $watch=[Diagnostics.Stopwatch]::StartNew()
 do {
    if((Wait-ViewResult ($core.ExecuteScriptAsync($expression))) -eq 'true'){return}
    Wait-ViewDelay 100
 }while($watch.Elapsed.TotalSeconds -lt 15)
 throw $failure
}
$form=[Windows.Forms.Form]::new()
$form.ShowInTaskbar=$false;$form.Opacity=0;$form.ClientSize=[Drawing.Size]::new(1280,800)
$view=[Microsoft.Web.WebView2.WinForms.WebView2]::new()
$view.Dock='Fill';$form.Controls.Add($view)
try {
 $form.Show()
 $options=[Microsoft.Web.WebView2.Core.CoreWebView2EnvironmentOptions]::new()
 $options.AdditionalBrowserArguments='--disable-background-networking'
 $profile=Join-Path $env:TEMP ('MET-BC06-WebView-'+[guid]::NewGuid().ToString('N'))
 $webEnv=Wait-ViewResult ([Microsoft.Web.WebView2.Core.CoreWebView2Environment]::CreateAsync($null,$profile,$options))
 [void](Wait-ViewResult ($view.EnsureCoreWebView2Async($webEnv)))
 $core=$view.CoreWebView2
 $core.Settings.AreHostObjectsAllowed=$false
 $core.Settings.IsWebMessageEnabled=$false
 $core.NavigateToString($html)
 Wait-ViewCondition "document.readyState==='complete' && !!document.getElementById('verify')?.onclick && window.queued===0" 'Desktop view did not initialize'
 "WebView2 "+$webEnv.BrowserVersionString
 $n=0
 Wait-ViewCondition "document.querySelector('header').innerText.includes('QuickBooks disconnected') && document.getElementById('verify').disabled" 'Disconnected status missing'
 Write-Output 'Disconnected state and disabled verification checked'
 foreach($state in 'authorization','declined','failure','wrong','done'){
    $n++
    $icon=if($state -eq 'done'){'success'}else{'warning'}
    $expected="window.messages['$state']"
    [void](Wait-ViewResult ($core.ExecuteScriptAsync("window.testState='pending';document.getElementById('verify').onclick();void 0")))
    Wait-ViewCondition "document.getElementById('readStatus').innerText.includes('operation pending') && document.getElementById('readStatus').offsetWidth && !Swal.isVisible()" 'Pending state missing'
    [void](Wait-ViewResult ($core.ExecuteScriptAsync("window.testState='$state';void 0")))
    Wait-ViewCondition "(()=>{const p=Swal.getPopup(),t=Swal.getHtmlContainer();return !!(Swal.isVisible()&&p.getBoundingClientRect().width>0&&t.innerText===$expected&&Swal.getIcon().classList.contains('swal2-$icon')&&Swal.getConfirmButton().offsetWidth&&!document.body.inert&&window.queued===$n&&document.getElementById('create').disabled)})()" "Message check failed for $icon"
    Write-Output "$state pending, text, icon, dimensions, button and single queue verified"
    [void](Wait-ViewResult ($core.ExecuteScriptAsync("Swal.clickConfirm()")))
    Wait-ViewCondition "!document.querySelector('.swal2-container')" 'Message did not close'
 }
} finally {$view.Dispose();$form.Close();$form.Dispose();$env:PATH=$previousPath}
