
<?php if ($cached): ?><p class="alert alert-info">Showing saved synchronization history. Full synchronization is disabled. Use Get Sales Orders in Prepare Invoice for an attended refresh of the selected customer’s orders.</p><?php endif ?>
<?php if ($mockMode): ?>
    <p class="alert alert-warning">Synthetic records only. Synchronizing preserves completed simulations. Recover a lost reply using the saved operation, without submitting it again.</p>
    <div id="recoveries" class="mb-2"></div>
<?php endif ?>
<p>Manual only. First sync loads all available records. Later syncs use transaction checkpoints.</p>
<p class="small text-muted">Retrieved counts cover this run. Verified counts cover the committed company cache, or matched deletions. If an outcome is unverified, preserve the evidence and do not resubmit.</p>
<button class="btn btn-primary" id="sync" <?= $mockMode || $readsEnabled ? '' : 'disabled' ?>>Sync Data</button>
<button class="btn btn-outline-secondary" id="full" <?= $mockMode || $readsEnabled ? '' : 'disabled' ?>>Full resynchronization</button>
<button class="btn btn-outline-secondary" id="progress">Refresh progress</button>
<div id="readStatus" role="status" class="mt-2"></div>
<div class="mt-3" id="progressRows"></div>
