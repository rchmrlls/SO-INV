# MET SO-INVOICE 0.2-dev • manual MySQL installation

**On this workstation, skip both imports.** On 15 December 2026 the approved MySQL Community 8.4.13 process was running at `127.0.0.1:3307`. Its `met_so_invoice_dev` already had all 21 tables, migration 001, five desktop mock orders and two simulated invoices. Keep this history. Use the verification instructions below or open the existing Mock Mode desktop. Do not reinitialize the server.

XAMPP runs a separate MariaDB 10.4.32 service on 3306. The single configured phpMyAdmin server uses 127.0.0.1 without a port override, so it defaults to 3306. An empty sidebar there says nothing about 3307. No service or phpMyAdmin change is needed to use the private MySQL client.

## Pick the correct route

| Situation | Action |
| --- | --- |
| Current installation or valid migration 001 | Run [read-only verification](verify_installation.sql) only. Preserve the ledger. |
| New approved empty development target on a separate workstation | Create the database if absent, select it, import [schema](met_so_invoice_schema.sql) once and verify. Optionally import [synthetic data](met_so_invoice_mock_data.sql) once before startup and verify again. |
| Any tables, views or a partial migration already present | Stop installation. Inventory and back up the target privately. Compare definitions and history with [the canonical schema](../schema.sql). Never rerun 001, fill in a missing checksum by hand or seed over existing work. |

There is no defaults file. The only mandatory initial row is the migration record, written last by the schema. The app requires no app_settings rows. The mock worker creates its marked company at startup if absent. Manual **Synchronization → Sync Data** can populate the same five orders without a SQL seed. An empty installation is valid.

## Before any write

1. Close MET and other writers. Use a fresh, dedicated connection with autocommit enabled. Verify development authorization, environment, target UUID, host, port, actual database, grants and backup requirement. Record the decision, operator, timestamp, file hashes and outcome in a private change record. Never use a production or test schema. A DBA must independently confirm the server and the absence of other objects, including routines and events. A restricted user's object visibility may be incomplete.
2. In the connected client check the vendor first. Stop on MariaDB, port 3306 or an unexpected host. Only MySQL Community Server 8.4.x bound to 127.0.0.1 on 3307 is approved for these files.

```sql
SELECT VERSION(), @@version_comment, @@hostname, @@port, DATABASE(), CURRENT_USER();
```

3. On the approved MySQL connection compare the UUID privately with the independently verified instance configuration. Require strict mode, enabled checks and no active roles. Confirm the correct installation account before import.

```sql
SELECT @@server_uuid, @@bind_address, @@session.sql_mode, @@session.autocommit,
       @@session.foreign_key_checks, @@session.unique_checks, CURRENT_ROLE();
SHOW GRANTS;
SELECT SCHEMA_NAME FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = 'met_so_invoice_dev';
```

4. Only a separately authorized DBA on a target where the database is confirmed absent should execute this single creation statement. If already created and certified empty, skip creation.

```sql
CREATE DATABASE `met_so_invoice_dev`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin;
```

5. Select `met_so_invoice_dev` explicitly in the client. Check the selection before **every** file. Before the schema import the second query must return no rows.

```sql
SELECT DATABASE(), @@port, @@character_set_database, @@collation_database;
SHOW FULL TABLES;
```

6. Use a separate installation account. The existing PHP installer expects exactly SELECT, INSERT, CREATE, INDEX and REFERENCES on this schema. The runtime account needs exactly SELECT, INSERT, UPDATE and DELETE. Use direct local grants with literal underscores escaped as `met\_so\_invoice\_dev`, no roles, no grant option, no globals beyond USAGE. Account provisioning and credentials stay with the authorized DBA. Database creation is separate from the application runtime.
7. Preserve the complete statement order and one session per file. Enable stop-on-error. Never continue after a warning about a mismatched target or failed statement. The schema guard checks the selected development name, vendor, version, port, binding, strict mode, integrity settings, default collation and absence of tables/views. An unsuitable target causes the preflight [single-row assignment](https://dev.mysql.com/doc/refman/8.4/en/select-into.html) to raise 1172. A client that ignores errors can still run subsequent DDL. This guard cannot validate independent UUID approval. [MySQL DDL commits implicitly](https://dev.mysql.com/doc/refman/8.4/en/implicit-commit.html). A partial installation needs investigation.

## Method A • phpMyAdmin

1. If the existing XAMPP Apache is available, open [local phpMyAdmin](http://127.0.0.1/phpmyadmin/). On **SQL**, run the vendor query above. With this workstation's current configuration expect MariaDB on 3306. Stop there. Method C reaches MySQL directly without editing XAMPP.
2. For a separately approved phpMyAdmin setup, have the administrator preserve `C:\xampp\phpMyAdmin\config.inc.php` privately and add a **second** server inside its PHP block after the current server definitions. Keep the original server and default unchanged. Use a protected local-only interface and a properly configured private cookie secret. Never place a database password in the file. See [phpMyAdmin server configuration](https://docs.phpmyadmin.net/en/latest/config.html#cfg_Servers_host).

```php
$i++;
$cfg['Servers'][$i]['verbose'] = 'MET development MySQL 8.4 on 3307';
$cfg['Servers'][$i]['host'] = '127.0.0.1';
$cfg['Servers'][$i]['port'] = '3307';
$cfg['Servers'][$i]['auth_type'] = 'cookie';
$cfg['Servers'][$i]['AllowNoPassword'] = false;
```

3. Reload, select the 3307 server from the server selector and authenticate with the appropriate scoped account. Confirm both identity queries. For the current installation select the existing database and run the verifier from **SQL** only.
4. On a new target follow the creation and account steps above. Select the database at left, confirm the name on the page, then run the selection and empty-table checks. Select **[Import](https://docs.phpmyadmin.net/en/latest/import_export.html)** in that database. Choose `C:\xampp\htdocs\SO-Inv\database\install\met_so_invoice_schema.sql`, format SQL, UTF-8, normal MySQL compatibility, foreign key checks enabled and partial import disabled. If stop-on-error or single-session execution cannot be ensured, use Method C. Click **Import** or **Go** once.
5. Confirm no server errors. Refresh the database, paste the verifier into **SQL** and compare all results below. No defaults step. If a new, unused database should start with examples, repeat Import for the mock file only and verify again. Continue to desktop configuration.

## Method B • MySQL Workbench

1. In an available Workbench installation create or choose a **Standard TCP/IP** connection to `127.0.0.1`, port `3307`. Use the correct authorized account. Do not reuse a MariaDB profile. Check the identity queries in a new SQL tab.
2. For an absent database have the authorized DBA execute the separate creation statement. Connect with the installer account. Refresh **Schemas**, double-click `met_so_invoice_dev` to make it the default and check the selection. For the existing database open only the verifier.
3. For an empty installation use **File → Open SQL Script**. Choose the schema, ensure the same connection and default schema, autocommit on and [stop on failed statements](https://dev.mysql.com/doc/workbench/en/wb-sql-editor-toolbar.html) enabled. Execute the entire script with no partial selection. Read **Action Output**. Stop on errors.
4. Open and run the verifier in the same selected database. Optionally open and run the mock script on a pristine installation, then verify again. No defaults script or data dump wizard is needed. Continue below.

## Method C • verified Windows MySQL client

Use **Command Prompt (cmd.exe)**. The input redirection here is for cmd.exe. Enter the approved account name at the prompt. The client prompts separately for the password. Do not put it in a command, script or shell history. Use an authorized read-capable account for verification. The existing desktop helper can use its protected runtime credentials without exposing them.

```bat
cd /d C:\xampp\htdocs\SO-Inv\database\install
set "MYSQL84=%LOCALAPPDATA%\MET-SO-MySQL84\server\bin\mysql.exe"
"%MYSQL84%" --no-defaults --version
set /p "MET_SQL_USER=Approved local MySQL account: "
"%MYSQL84%" --no-defaults --no-login-paths --protocol=TCP --host=127.0.0.1 --port=3307 --user="%MET_SQL_USER%" --password
```

At the mysql prompt run the identity and grant queries. For a fresh, absent target only, the DBA can issue the creation SQL above. Select the development database with `USE met_so_invoice_dev;` **interactively** and verify the selection. Type `exit` to return to cmd.exe. Repeat the account prompt and identity checks if switching accounts.

**Existing installation or verification after each import** — run only this command to inspect an existing development database.

```bat
"%MYSQL84%" --no-defaults --no-login-paths --protocol=TCP -h 127.0.0.1 -P 3307 -u "%MET_SQL_USER%" -p --default-character-set=utf8mb4 --database=met_so_invoice_dev < verify_installation.sql
```

**New and confirmed empty only** — execute once as the schema installer. Run the verifier immediately after success.

```bat
"%MYSQL84%" --no-defaults --no-login-paths --protocol=TCP -h 127.0.0.1 -P 3307 -u "%MET_SQL_USER%" -p --default-character-set=utf8mb4 --database=met_so_invoice_dev < met_so_invoice_schema.sql
```

**Optional only before first startup** — after successful verification, to preload fictional data in a pristine development schema, run the following separately. Run the verifier again.

```bat
"%MYSQL84%" --no-defaults --no-login-paths --protocol=TCP -h 127.0.0.1 -P 3307 -u "%MET_SQL_USER%" -p --default-character-set=utf8mb4 --database=met_so_invoice_dev < met_so_invoice_mock_data.sql
```

Check `echo %ERRORLEVEL%` immediately after each batch command. Require zero and inspect the results. Never use [batch mode with --force](https://dev.mysql.com/doc/refman/8.4/en/batch-mode.html).

## Expected verification

| Result | Fresh installation |
| --- | --- |
| Identity | MySQL Community 8.4.x, 127.0.0.1 binding, 3307, met_so_invoice_dev, expected hostname and UUID |
| Inventory | 21 OK, 21 base tables, 21 InnoDB utf8mb4_0900_bin, 167 columns, no extras |
| Constraints | 21 primary, 38 foreign, eight unique and three enforced checks. 38 grouped FK relationships |
| Job protection | Unique operation, message identifier, company/draft/version, company/operation and one_active_post with a CASE expression |
| Migration | One row, version 1, migration_ok = 1, installation timestamp. Schema import reports migration_rows_written_expect_1 = 1 |
| Settings | Zero required. Zero at installation |
| No seed, before launch | All mock counts zero, no example lines |
| After optional seed | One desktop mock company, two customers, two items, one tax code, two sites, five orders, five lines, zero invoices |
| Fresh example | SO-A has 7.5 cases at 45, SO-B has 24 at 48. Demo Market / PO `001` / Rice / 10 cases allocates 7.5 then 2.5 for PHP 457.50 |

Existing simulations change balances and invoice counts. The verifier restricts example queries to the reserved desktop identity and matching marker. No customer exports or request logs are needed. Keep server identity results private. The migration digest is SHA-256 of LF-normalized `database/schema.sql`, never the wrapper file.

```text
42ecd2c718573aade2471b8975ccc12ae4b8fd0f397c20d3d9c72ac5c09b46cc
```

## Configure the desktop

**Existing workstation** — no configuration change is indicated. Under the Windows profile that owns the private installation, double-click `C:\xampp\htdocs\SO-Inv\desktop\Start-Mock.cmd`. It verifies machine, server files, UUID, PID, listener and schema, can start the existing private server if stopped and then opens the installed launcher. Confirm **Mock Mode Active** and **Real posting disabled**. If the desktop ledger is empty, run **Synchronization → Sync Data**. Do not reset prior simulations. No QuickBooks login or SDK session belongs in this workflow.

**Separately provisioned workstation** — a SQL import supplies tables only. The private startup file, Windows credentials, server installation, PHP, WebView2 and compiled launcher are separate prerequisites. Use [the sanitized template](../../desktop/Start-Mock.cmd.example) to provision a private `desktop\Start-Mock.cmd` only on a new authorized workstation. Never overwrite an existing helper. Replace its host, UUID, INI and binary hashes with independently approved pins, both runtime-account placeholders with the scoped user and the key-container placeholder with its protected file stem. Review the local change record, paths and PID setup. Never weaken a failed identity check.

[Database.php](../../app/Config/Database.php) and [Integration.php](../../app/Config/Integration.php) read process variables. [The example environment](../../.env.example) is a reference only and defaults to SDK mode. No dotenv loader runs. The helper supplies the following values to child processes. Angle brackets denote private local values.

```text
APP_ENV=development
DB_HOST=127.0.0.1
DB_PORT=3307
DB_NAME=met_so_invoice_dev
DB_SERVER_NAME=<approved server hostname matching this workstation>
DB_UUID=<approved lowercase server UUID>
DB_CHANGE_RECORD=<private authorization and backup review reference>
DB_USER=<scoped non-root runtime account>
DB_PASSWORD=<from Windows protected storage at launch>
MET_MODE=mock
MET_MOCK_SET=desktop
QB_ENABLE_READS=0
QB_DEV_PATH=
QB_APPROVED_PATH_SHA256=
QB_IDENTITY_SHA256=
BACKUP_DIR=<existing protected absolute directory outside htdocs>
BACKUP_KEY_HEX=<separately protected 64 hexadecimal characters>
```

The helper reads Windows user-protected SecureString files named for the runtime account and backup key container under `%LOCALAPPDATA%\MET-SO-MySQL84`. Provision these privately under the launching profile and retain the original backup key for existing archives. Do not put values into Git or a web-accessible file. The server INI and executable hashes are machine-specific. The account must match the lowercase letters, digits and underscore rule in Database.php. Keep the server in UTC. PHP CLI needs pdo_mysql, BCMath, DOM, SimpleXML, OpenSSL and mbstring. The helper runs `C:\xampp\php\php.exe database\verify.php` from the project root in its configured environment. The launcher then runs its own preflight. Do not open the shared XAMPP project URL.

## Troubleshooting and upgrades

- **Wrong server, unknown collation or functional-index error** — verify port and version. Never substitute MariaDB, downgrade collation or remove the job index. The bundled phpMyAdmin parser warns on existing CHECK syntax. Review actual server output. Prefer Method C when the UI rejects the file.
- **1172 at preflight, table already exists or migration count differs** — stop, preserve the error and inspect the environment, selection, checks, autocommit and existing objects. Do not resume a partial script or force a migration stamp.
- **Access denied or schema mismatch** — verify the account, exact grants, UUID, checksums and server pins. The PHP installer `database/migrations/001.php` and the consolidated file are alternative fresh-install routes. Never run both. No later migration exists. For an existing older or divergent schema, arrange a reviewed, versioned forward migration with backup and authorization before writes.
- **Optional import failed** — stop at the first error. In the same dedicated session roll back any still-open seed transaction. Preserve evidence and check actual counts before further action. If the mock company already exists use manual synchronization. Never seed or edit the ledger to repair a failed posting.
- **Startup blocked** — check the Windows profile, protected files, exact grants, existing private server binaries and installed desktop dependencies. Avoid another Windows account, port 3306 or changes to QuickBooks. See the [import audit](../../docs/audits/DATABASE_IMPORT_PREPARATION_AUDIT.md) for verification limits.
