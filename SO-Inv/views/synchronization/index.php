<?php if ($mockMode): ?>
<p class="alert alert-warning">Synthetic records only. Synchronizing preserves completed simulations. Recover a lost reply using the saved operation, without submitting it again.</p>
<div id="recoveries" class="mb-2"></div>
<?php endif ?>
<p>Manual only. First sync loads all available records. Later syncs use transaction checkpoints.</p>
<button class="btn btn-primary" id="sync" <?= $mockMode || $readsEnabled ? '' : 'disabled' ?>>Sync Data</button>
<button class="btn btn-outline-secondary" id="full" <?= $mockMode || $readsEnabled ? '' : 'disabled' ?>>Full resynchronization</button>
<button class="btn btn-outline-secondary" id="progress">Refresh progress</button>
<div id="readStatus" role="status" class="mt-2"></div>
<div class="mt-3" id="progressRows"></div>
