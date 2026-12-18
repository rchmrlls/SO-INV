using System;
using System.Diagnostics;
using System.Drawing;
using System.IO;
using System.Net;
using System.Security.Cryptography;
using System.Threading;
using System.Windows.Forms;
using Microsoft.Web.WebView2.Core;
using Microsoft.Web.WebView2.WinForms;

internal static class Launcher {
    const string Origin = "http://127.0.0.1:18763";
    const string Php = @"C:\xampp\php\php.exe";
    const string Httpd = @"C:\xampp\apache\bin\httpd.exe";
    static readonly string Root = Path.GetFullPath(Path.Combine(AppDomain.CurrentDomain.BaseDirectory, @"..\..\.."));
    static readonly string Runtime = Path.Combine(Environment.GetFolderPath(Environment.SpecialFolder.LocalApplicationData),"MET-SO-Invoice-Dev");
    static string secret;
    static Process apache, worker;
    static FileStream lease;
    static bool smoke, cacheSmoke;
    static int stage = 10;

    static async System.Threading.Tasks.Task CheckPages(CoreWebView2 view, Form form) {
        if(cacheSmoke) {
            stage=30;
            await view.ExecuteScriptAsync(File.ReadAllText(Path.Combine(Root,@"tests\integration\cache-desktop.js")));
            for(int j=0;j<300;j++) {
                await System.Threading.Tasks.Task.Delay(150);
                int code;
                if(int.TryParse(await view.ExecuteScriptAsync("window.cacheCheck"),out code)) {
                    stage=code;
                    if(code==0 || code>=60) break;
                }
            }
            form.Close();
            return;
        }
        string[] pages = {"dashboard","sales-orders","register","master-data","drafts","settings","activity-logs"};
        for(int i=0;i<pages.Length;i++) {
            stage=20+i;
            var page=pages[i];
            if(i!=0) await view.ExecuteScriptAsync("document.querySelector('nav [data-page="+page+"]').click()");
            string selector=i==0?"#metrics .card":page=="settings"?"#diagnostics tbody tr":"#"+page+" .bootstrap-table tbody tr";
            bool ok=false;
            for(int j=0;j<50;j++) {
                await System.Threading.Tasks.Task.Delay(100);
                var result=await view.ExecuteScriptAsync("!!(document.querySelector('section#"+page+":not([hidden])') && document.querySelector('"+selector+"') && !document.querySelector('.swal2-container') && document.querySelector('#create').disabled)");
                if(result=="true"){ok=true;break;}
            }
            if(!ok){form.Close();return;}
        }
        stage=0;
        form.Close();
    }

    static Process Start(string file, string args) {
        var info = new ProcessStartInfo(file,args) { WorkingDirectory=Root,UseShellExecute=false,CreateNoWindow=true };
        info.EnvironmentVariables["MET_ROOT"]=Root.Replace('\\','/');
        info.EnvironmentVariables["MET_RUNTIME"]=Runtime.Replace('\\','/');
        info.EnvironmentVariables["PATH"]=@"C:\xampp\php;"+info.EnvironmentVariables["PATH"];
        if(file==Httpd) info.EnvironmentVariables["MET_LAUNCH"]=secret;
        return Process.Start(info);
    }

    static void Check(string file,string args) {
        using(var p=Start(file,args)) {
            if(!p.WaitForExit(15000) || p.ExitCode!=0) throw new InvalidOperationException();
        }
    }

    static bool Allowed(string url) {
        Uri u;
        if(!Uri.TryCreate(url,UriKind.Absolute,out u) || u.GetLeftPart(UriPartial.Authority)!=Origin) return false;
        return u.AbsolutePath=="/index.php" || u.AbsolutePath=="/api/index.php" ||
            u.AbsolutePath.StartsWith("/assets/",StringComparison.Ordinal);
    }

    static void Ready() {
        for(int i=0;i<60;i++) {
            Thread.Sleep(150);
            if(apache.HasExited || worker.HasExited) break;
            try {
                string nonce=Guid.NewGuid().ToString("N");
                var r=(HttpWebRequest)WebRequest.Create(Origin+"/api/health.php?n="+nonce);
                r.Proxy=null; r.AllowAutoRedirect=false; r.Timeout=500;
                using(var res=(HttpWebResponse)r.GetResponse())
                using(var h=new HMACSHA256(System.Text.Encoding.ASCII.GetBytes(secret)))
                using(var reader=new StreamReader(res.GetResponseStream())) {
                    var expected=Convert.ToBase64String(h.ComputeHash(System.Text.Encoding.ASCII.GetBytes("ready:"+nonce)));
                    if(res.StatusCode==HttpStatusCode.OK && !apache.HasExited && reader.ReadToEnd()==expected) return;
                }
            } catch(WebException) {}
        }
        throw new InvalidOperationException();
    }

    static void Window() {
        using(var form=new Form {Text="MET SO-INVOICE",Size=new Size(1280,800),MinimumSize=new Size(820,580),
                StartPosition=FormStartPosition.CenterScreen})
        using(var browser=new WebView2 {Dock=DockStyle.Fill})
        using(var monitor=new System.Windows.Forms.Timer { Interval=2000 }) {
            if(smoke){form.Opacity=0;form.ShowInTaskbar=false;}
            form.Controls.Add(browser);
            monitor.Tick+=(s,e)=>{
                if(!worker.HasExited && !apache.HasExited)return;
                monitor.Stop();
                if(!smoke) MessageBox.Show("Local process stopped. Reopen MET and check unresolved operations before proceeding.");
                form.Close();
            };
            form.Shown+=async (s,e)=>{
                try {
                    var env=await CoreWebView2Environment.CreateAsync(null,Path.Combine(Runtime,"WebView"));
                    await browser.EnsureCoreWebView2Async(env);
                    var view=browser.CoreWebView2;
                    view.Settings.AreDevToolsEnabled=false;
                    view.Settings.AreDefaultContextMenusEnabled=false;
                    view.Settings.IsWebMessageEnabled=false;
                    view.Settings.AreHostObjectsAllowed=false;
                    view.Settings.AreBrowserAcceleratorKeysEnabled=false;
                    view.NewWindowRequested+=(o,a)=>a.Handled=true;
                    view.NavigationStarting+=(o,a)=>a.Cancel=a.Uri!=Origin+"/index.php";
                    view.DownloadStarting+=(o,a)=>a.Cancel=true;
                    view.PermissionRequested+=(o,a)=>a.State=CoreWebView2PermissionState.Deny;
                    view.AddWebResourceRequestedFilter("*",CoreWebView2WebResourceContext.All);
                    view.WebResourceRequested+=(o,a)=>{
                        if(!Allowed(a.Request.Uri) || apache.HasExited) {
                            a.Response=env.CreateWebResourceResponse(null,403,"Forbidden",""); return;
                        }
                        a.Request.Headers.SetHeader("X-MET-Launch",secret);
                    };
                    if(smoke) {
                        stage=19;
                        view.NavigationCompleted+=async(o,a)=>{
                            try { if(a.IsSuccess)await CheckPages(view,form);else form.Close(); }
                            catch {form.Close();}
                        };
                    }
                    monitor.Start();
                    view.Navigate(Origin+"/index.php");
                } catch {
                    if(!smoke) MessageBox.Show("Cannot initialize the local WebView2 runtime.");
                    form.Close();
                }
            };
            Application.Run(form);
        }
    }

    [STAThread]
    static int Main(string[] args) {
        if(args.Length==1 && args[0]=="--self-check") {
            return File.Exists(Path.Combine(Root,@"public\index.php")) && Allowed(Origin+"/api/index.php")
                && !Allowed("http://127.0.0.1.invalid:18763/index.php") && !Allowed("https://example.org/")
                && !Allowed(Origin+"/app/bootstrap.php") ? 0 : 1;
        }
        smoke=args.Length==1 && args[0]=="--offline-smoke";
        if(smoke && (Environment.GetEnvironmentVariable("QB_ENABLE_READS")!="0" ||
            Environment.GetEnvironmentVariable("QB_IDENTITY_SHA256")!="c39209ebc2961f2189cb585fca09c7385f69725f224b07818f68db40b5617622"))return 9;
        cacheSmoke=args.Length==1 && args[0]=="--cache-smoke";
        if(cacheSmoke) {
            if(Environment.GetEnvironmentVariable("MET_MODE")!="sdk" ||
                Environment.GetEnvironmentVariable("QB_ENABLE_READS")!="0") return 9;
            smoke=true;
        }
        bool created;
        using(var mutex=new Mutex(true,@"Local\MET-SO-Invoice-Dev",out created)) {
            if(!created) { if(!smoke) MessageBox.Show("MET SO-INVOICE is already running."); return 1; }
            try {
                Application.EnableVisualStyles();
                Directory.CreateDirectory(Runtime);
                byte[] bytes=new byte[32];
                using(var rng=RandomNumberGenerator.Create()) rng.GetBytes(bytes);
                secret=BitConverter.ToString(bytes).Replace("-","").ToLowerInvariant();
                Check(Php,@"desktop\launcher\preflight.php");
                string conf="-f \""+Path.Combine(Root,@"desktop\launcher\httpd.conf")+"\"";
                stage=11;
                Check(Httpd,"-t "+conf);
                string file=Path.Combine(Runtime,Guid.NewGuid().ToString("N")+".run");
                lease=new FileStream(file,FileMode.CreateNew,FileAccess.ReadWrite,FileShare.ReadWrite|FileShare.Delete,
                    1,FileOptions.DeleteOnClose);
                apache=Start(Httpd,"-X "+conf);
                worker=Start(Php,(Environment.GetEnvironmentVariable("QB_ENABLE_READS")=="0" && Environment.GetEnvironmentVariable("MET_MODE")=="sdk" && !(Environment.GetEnvironmentVariable("DB_CHANGE_RECORD")??"").StartsWith("MVP-Workflow-") ? "" : "-d extension=com_dotnet ")+"workers\\quickbooks_worker.php \""+file+"\"");
                stage=12;
                Ready();
                stage=13;
                Environment.SetEnvironmentVariable("DB_PASSWORD",null);
                Environment.SetEnvironmentVariable("BACKUP_KEY_HEX",null);
                Window();
                return smoke?stage:0;
            } catch {
                if(!smoke) MessageBox.Show("Startup blocked. Check company scope, dedicated development database, PHP, local port and private logs.");
                return smoke?stage:2;
            } finally {
                if(lease!=null)lease.Dispose();
                if(worker!=null)worker.WaitForExit(3000);
                if(apache!=null && !apache.HasExited)apache.Kill();
                mutex.ReleaseMutex();
            }
        }
    }
}
