[Setup]
AppName=MET SO-INVOICE Development
AppVersion=0.2
DefaultDirName={localappdata}\MET-SO-Invoice-Build
PrivilegesRequired=lowest
ArchitecturesAllowed=x64compatible
Uninstallable=no
OutputBaseFilename=MET-Development
[Files]
Source: "..\launcher\bin\*"; DestDir: "{app}\desktop\launcher\bin"
Source: "..\launcher\httpd.conf"; DestDir: "{app}\desktop\launcher"
Source: "..\launcher\preflight.php"; DestDir: "{app}\desktop\launcher"
Source: "..\..\public\*"; DestDir: "{app}\public"; Flags: recursesubdirs
Source: "..\..\app\*"; DestDir: "{app}\app"; Flags: recursesubdirs
Source: "..\..\views\*"; DestDir: "{app}\views"; Flags: recursesubdirs
Source: "..\..\workers\quickbooks_worker.php"; DestDir: "{app}\workers"
Source: "..\..\database\schema.sql"; DestDir: "{app}\database"
[Icons]
Name: "{userprograms}\MET SO-INVOICE Development"; Filename: "{app}\desktop\launcher\bin\MET.exe"
