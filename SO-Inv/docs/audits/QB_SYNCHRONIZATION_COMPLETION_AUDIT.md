# BC07 • import review

## 17 December 2026 • BC07 preflight

The earlier full job remains running in storage with no lock holder, six persisted progress rows, no cache and no checkpoints. Invoice progress reached 22,400. No terminal outcome inferred. Current BC06 passed and the new candidate remains empty. [Preflight](BC07_PREFLIGHT_VERIFICATION.md) · [Plan](BC07_SYNCHRONIZATION_EXECUTION_PLAN.md)

## 16 December 2026 • BC06 and BC07 status

Actual SDK reading reached 2,851 orders and at least 22,000 invoices. No terminal record proves publication or rollback. Keep MySQL stopped. No repeat, register or final cross-company comparison was verified. The earlier fixture results below cannot close BC07. [Actual integration audit](BC06_BC07_ACTUAL_INTEGRATION_AUDIT.md).

The replacement's single read-only attempt failed at BeginSession (80042580). BC06 is blocked on first-time administrator permission. BC07 remains on hold.

All seven cache datasets and checkpoints publish atomically. A separate connection reports progress. Missing, duplicate and inconsistent page identities block the import. MySQL fixture checks covered initial and incremental import, updates, links, rollback and deletion. Real MySQL and synthetic XML only. The interruption check injects an invalid continuation after changed master and order pages. The prior customer and all checkpoints remain. Per-page progress may survive rollback with an interruption marker. Full master refreshes preserve inactive records. Transaction incrementals overlap by five minutes. Full cache scans mark missing headers without deleting historical transactions. Never infer remaining quantity from invoice history. See ../QB_INTEGRATION.md for field ownership.

No real SDK synchronization. One transaction per run increases lock and undo space use. Confirm timestamp and deletion behavior on the authorized company.
