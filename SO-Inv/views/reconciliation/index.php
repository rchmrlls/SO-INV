<?php if ($mockMode): ?>
    <p>These checks compare local simulated invoices, their source allocations and cumulative mock fulfillment. Resolve a lost reply in Synchronization. Retained findings may reflect earlier scans.</p>
<?php else: ?>
    <p>Review findings in QuickBooks. Retained findings may reflect earlier scans. Never resubmit an uncertain invoice.</p>
    <p>Local estimates exclude tax. Compare them with the QuickBooks subtotal. Tax is shown separately. A missing official total or site limits verification. Order links and fulfillment cannot prove individual invoice line links.</p>
<?php endif ?>
<button class="btn btn-primary" id="scan">Check cached records</button>
<table id="issue-table"></table>