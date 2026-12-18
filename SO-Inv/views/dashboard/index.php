<?php if ($mockMode): ?>
    <p class="alert alert-warning">Use Sync Data to load the fictional orders. Try Demo Market, PO 001 and 10 cases of Rice to split the first allocation across two warehouses. All SIM- references are local simulations.</p>
<?php endif ?>
<div id="metrics" class="row g-3 mb-4" aria-live="polite"></div>
<button class="btn btn-primary" data-page="invoices"><i class="bi bi-plus-lg"></i> <?= $cached ? 'Prepare invoice' : 'Create Invoice' ?></button>
<button class="btn btn-outline-primary" data-page="synchronization"><?= $cached ? 'Sync history' : 'Sync Data' ?></button>
<button class="btn btn-outline-secondary" data-page="drafts"><?= $cached ? 'View drafts' : 'Resume draft' ?></button>