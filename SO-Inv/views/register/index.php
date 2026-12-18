<?php if ($mockMode): ?>
    <p>SIM- references and totals are simulated. No official invoice numbers are assigned.</p>
<?php else: ?>
    <p class="small text-secondary">Amounts marked — are unavailable. Verify final totals in QuickBooks. Verification describes the saved invoice. Historical invoices are view-only.</p>
<?php endif ?>
<label class="mb-2">Verification<select class="form-select" id="verificationFilter"><option value="">All invoices</option><option>Verified</option><option>Unverified</option><?php if ($mockMode): ?><option>Simulated</option><?php endif ?></select></label>
<table id="invoices-table"></table>