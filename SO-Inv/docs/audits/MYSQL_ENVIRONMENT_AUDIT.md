# BC02 • isolated MySQL 8.4 development

## Inspection • 14 December 2026

Get-Service, registry service ImagePath, Get-Process, netstat -ano -p TCP and recursive mysqld.exe and my.ini checks in Program Files, ProgramData, XAMPP and Downloads found XAMPP MariaDB 10.4.32 only. mysql service PID 6520 listened on 0.0.0.0 port 3306. C:\xampp\mysql\bin\my.ini selects existing C:\xampp\mysql\data. Other ini copies in XAMPP backup and data directories are out of scope. No MySQL84_MET_DEV service, no listener on 3307, 33060 or 18763 then. Recheck immediately before use. PHP 8.2.35 x64 has PDO MySQL. No DB_* or QB_* variables in the inspecting process. No SQL was issued. No permission to change XAMPP or install a service inferred.

## Isolated procedure

Follow Oracle [Windows installation](https://dev.mysql.com/doc/refman/8.4/en/windows-installation.html), [multiple instances](https://dev.mysql.com/doc/refman/8.4/en/multiple-servers.html), [Windows-specific guidance](https://dev.mysql.com/doc/refman/8.4/en/multiple-windows-servers.html) and [service naming](https://dev.mysql.com/doc/refman/8.4/en/multiple-windows-services.html).

1. With explicit authorization use the [Oracle x64 ZIP](https://dev.mysql.com/downloads/mysql/8.4.html?os=3) for 8.4 LTS. Verify the vendor signature and checksum. Verify x64 VC++ runtime prerequisites. Installation of missing system prerequisites requires admin approval. Extract into a new protected %LOCALAPPDATA%\MET-SO-MySQL84\server directory for the non-service option. Create separate private data and log directories under that new root. Keep root secrets out of the workspace. Stop on any existing data or occupied port.
2. Save database/mysql84-dev.ini.example as my.ini outside the tree under the new root. Substitute the absolute path with forward slashes for @ROOT@. Inspect it. Verify no other listener with netstat.exe -ano -p TCP and no matching service. In that new root run the following individually, only once for initialization. Do not use initialize-insecure.

```powershell
$root = Join-Path $env:LOCALAPPDATA 'MET-SO-MySQL84'
& "$root\server\bin\mysqld.exe" "--defaults-file=$root\my.ini" --validate-config
& "$root\server\bin\mysqld.exe" "--defaults-file=$root\my.ini" --initialize
Start-Process -WindowStyle Hidden -FilePath "$root\server\bin\mysqld.exe" -ArgumentList "--defaults-file=`"$root\my.ini`"" -PassThru
```

3. Confirm executable, PID, local listener only, datadir and UUID from the new data/auto.cnf before any SQL. Secure the generated temporary administrator credential locally, rotate it on the new process only with a protected interactive administrative session. Never use it as the app account. Verify actual server with the read-only query below and compare independently with those OS observations. No production or shared schemas permitted.

```sql
SELECT VERSION(), @@version_comment, @@hostname, @@server_uuid, @@port, @@bind_address, @@datadir, DATABASE(), CURRENT_USER(), CURRENT_ROLE();
SHOW GRANTS;
SHOW DATABASES;
```

4. Record authorization, empty-target backup assessment and identity before any creation. Provision only met_so_invoice_dev with utf8mb4_0900_bin. Use three separate local accounts for administration, installer and runtime. Grant only SELECT, INSERT, CREATE, INDEX, REFERENCES to installer and SELECT, INSERT, UPDATE, DELETE to runtime on the literal escaped schema pattern `met\_so\_invoice\_dev`.*. No roles or other application DB access. Reverify session targets and grants before migration. Use README instructions and the migration execution audit. Protect the private data and error logs with owner-only Windows ACLs.
5. A Windows service is optional and requires separate administrator approval. Reserve MySQL84_MET_DEV. If explicitly approved, have the administrator use a protected service-owned location with a dedicated restricted service identity, its own directory, data, credentials and absolute option file. Use Oracle's service instructions with --install-manual MySQL84_MET_DEV followed by --defaults-file and the approved path. Never register a privileged service pointing into a user-writable folder. Do not change system PATH, firewall, port 3306 or existing services.

## Authorization and change record MET-BC02-20261214

At 14:34 Manila PID 20616 and parent 21236 both resolved to the private server binary. One loopback listener on 3307, no other client or setup process detected. Version 8.4.13 Community x64. Expected data/auto.cnf server UUID [development UUID withheld]. Only system data directories. User expressly authorizes this fresh dedicated development instance and scoped migration, admin credential protection and synthetic checks if uncontested. Existing XAMPP service 6520 port 3306 excluded. No system installation or service registration.

Before creation verify process and port, private datadir, credentials and server variables, no application schemas, custom users or competing sessions. Allow only rotation of the bootstrap administrator on the proven new instance if the server requires a password change before any other SQL. Then verify SQL identity and grants before proceeding. The only authorized schema is met_so_invoice_dev. Plan empty initialization, escaped schema grants for installer and runtime, no destructive DDL. No prior application data to back up on an empty target. Stop on any discrepancy. Credentials stored outside the repository with Windows user protection. No changes to other services.

### Execution result

Verified [private host], UUID above, 8.4.13 MySQL Community Server - GPL, port 3307 TCP only on 127.0.0.1, exact private data directory, no initial database selected, [local administrator] with admin grants and no roles. Partial revokes and general log off. Server required rotation (1820). Used ALTER USER CURRENT_USER() on this instance only. The first count check stopped before schema creation for the internal event scheduler. Confirmed the four standard accounts and four system schemas only. Rechecked immediately before creation excluding just that daemon. No other setup client. Protected admin, [installer account], [runtime account] and archive_key with DPAPI CurrentUser, round-tripped each without printing values. Windows profile recovery and independent key custody still needed.

Executed CREATE DATABASE met_so_invoice_dev CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin, CREATE USER for [installer account] and [runtime account] at 127.0.0.1, then the two escaped schema-only GRANTs in step 4. Verified each account with SHOW GRANTS and SHOW DATABASES. Only information_schema, performance_schema and met_so_invoice_dev visible. No global privileges beyond USAGE. No existing business data, backup not required for blank provisioning. No existing database modified.
