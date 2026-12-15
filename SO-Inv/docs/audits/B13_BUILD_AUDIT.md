# B13 — Persistent Job and Recovery Foundation

2026-12-14T13:53:59.7528127+08:00 • Phase 2 • Partially Implemented

## Objective and requirements

- Posting operation identifiers.
- Integration queue.
- Worker locking.
- Persistent request recovery.
- Duplicate prevention.
- Uncertain outcome handling.

## Implementation, purpose and affected functionality

Implemented serialized manual read worker, job queue, progress, startup classification and status-only recovery envelope.

## Modification audit

Inspected the applicable SYSTEM_PLAN.md requirements, preceding milestone state, dependencies and the following paths for changes. Supporting documents track status, constraints, checks and history.

- Created app/Services/Jobs.php, workers/quickbooks_worker.php, views/synchronization/index.php, tests/integration/recovery.php, docs/audits/B13_BUILD_AUDIT.md
- Modified app/Controllers/Api.php, public/assets/js/app.js, docs/QB_INTEGRATION.md, README.md, AGENTS.md, docs/CHANGELOG.md, docs/DEVELOPMENT_STATUS.md
- Deleted or renamed no project files.
- Database changes none. No target connected or SQL run. MySQL 8.4 development verification outstanding.
- Dependencies and configuration — None
- Documentation updated in the paths above including this report.

## Validation

PowerShell, exit 0

    Get-ChildItem app,public,workers,views,tests,database -Recurse -Filter *.php | ForEach-Object {C:\xampp\php\php.exe -l $_.FullName}; Get-ChildItem public/assets/js -Filter *.js | ForEach-Object {node --check $_.FullName}; C:\xampp\php\php.exe tests/integration/recovery.php

No syntax errors detected in C:\xampp\htdocs\SO-Inv\app\bootstrap.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\app\Config\Database.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\app\Controllers\Api.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\app\Helpers\Decimal.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\app\Helpers\Guard.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\app\Models\Cache.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\app\Models\Register.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\app\QuickBooks\Desktop.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\app\QuickBooks\Mock.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\app\QuickBooks\Records.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\app\QuickBooks\Transport.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\app\QuickBooks\Xml.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\app\Services\Drafts.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\app\Services\Fifo.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\app\Services\Jobs.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\app\Services\Refresh.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\app\Services\Review.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\app\Services\Sync.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\public\index.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\public\api\index.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\workers\quickbooks_worker.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\views\dashboard\index.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\views\drafts\index.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\views\invoices\index.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\views\layouts\main.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\views\master-data\index.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\views\register\index.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\views\sales-orders\index.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\views\synchronization\index.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\tests\integration\recovery.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\tests\integration\refresh.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\tests\integration\render.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\tests\integration\xml.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\tests\unit\fifo.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\tests\unit\schema.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\tests\unit\states.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\tests\unit\sync.php
No syntax errors detected in C:\xampp\htdocs\SO-Inv\database\migrations\001.php
Read request schemas and mock reply checked
Status-only probe schema and crash decisions checked

Git status --short --untracked-files=all, git diff and git diff --stat plus untracked content comparison. No staged baseline. See final inventory for cross-check.

## Regression risks, limitations and unresolved work

No DB-backed crash checks, live status lookup or clearing. Unresolved writes remain frozen. Worker assumes interactive launch. No real accounting, DB, acceptance or deployment checks run.

Next • B14 within Build, independent portions only.
