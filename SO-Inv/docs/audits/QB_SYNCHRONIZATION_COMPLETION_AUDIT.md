# BC07 • import review

All seven cache datasets and checkpoints publish atomically. A separate connection reports progress. Missing, duplicate and inconsistent page identities block the import. MySQL fixture checks covered initial and incremental import, updates, links, rollback and deletion. Real MySQL and synthetic XML only. The interruption check injects an invalid continuation after changed master and order pages. The prior customer and all checkpoints remain. Per-page progress may survive rollback with an interruption marker. Full master refreshes preserve inactive records. Transaction incrementals overlap by five minutes. Full cache scans mark missing headers without deleting historical transactions. Never infer remaining quantity from invoice history. See ../QB_INTEGRATION.md for field ownership.

No real SDK synchronization. One transaction per run increases lock and undo space use. Confirm timestamp and deletion behavior on the authorized company.
