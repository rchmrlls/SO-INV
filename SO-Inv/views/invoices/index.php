<div class="card p-3 mb-3">
    <div class="d-flex justify-content-between"><strong id="draftLabel">New draft</strong>
        <button class="btn btn-sm btn-outline-secondary" id="clear">Clear form</button>
    </div>
    <div class="row g-2">
        <label class="<?= $workflow ? 'col-lg-9' : 'col-lg-5' ?>">Customer<input class="form-control form-control-sm" id="customerQuery" placeholder="Search customers">
            <select class="form-select form-select-sm" id="customer" aria-label="Customer"></select></label>
        <?php if (!$workflow): ?>
        <label class="col-lg-4">Customer PO<input class="form-control form-control-sm" id="poQuery" placeholder="Search PO including leading zeros">
            <select class="form-select form-select-sm" id="po" aria-label="Exact customer PO"></select></label>
        <?php endif ?>
        <label class="col-lg-3">Invoice date<input class="form-control form-control-sm" id="date" type="date"></label>
    </div>
</div>
<?php if ($workflow): ?>
    <div class="d-flex align-items-center gap-3 mb-3">
        <button class="btn btn-outline-primary" id="getOrders">Get Sales Orders</button>
        <span>Refresh this customer’s open orders from QuickBooks. Products load from the cache when you select a customer.</span>
    </div>
    <div id="orderResults" aria-live="polite"></div>
<?php endif ?>
<form class="row align-items-end g-2 mb-3" id="itemForm">
    <label class="col-lg-7">Product<input id="itemQuery" class="form-control form-control-sm" placeholder="Search products">
        <select class="form-select form-select-sm" id="item" aria-label="Product"></select></label>
    <label class="col-lg-3">Quantity<input required class="form-control form-control-sm" inputmode="decimal" id="qty"></label>
    <div class="col-lg-2"><button class="btn btn-sm btn-outline-primary">Add item</button></div>
</form>
<div id="availability" class="mt-2" aria-live="polite"></div>
<div class="small text-secondary"><?= $workflow ? 'Changing customer clears requested lines. Save the allocation before reviewing. Printing stays in QuickBooks.' : ($cached ? 'Changing customer or PO clears the preview and requested lines. Draft saving and posting are disabled.' : 'Changing customer or PO keeps the current lines. Check each product before saving.') ?></div>
<div id="requested"></div>
<button class="btn btn-primary" id="save">Save draft</button>
<button class="btn btn-outline-danger" id="cancel">Cancel draft</button>
<button id="allocate" class="btn btn-outline-primary"><?= $cached ? 'Preview FIFO allocation' : 'Save &amp; allocate FIFO' ?></button>
<button id="approve" class="btn btn-outline-primary" disabled>Approve review</button>
<?php if ($mockMode): ?>
    <div class="mt-3 d-flex align-items-center gap-2">
        <label for="scenario">Mock outcome</label>
        <select class="form-select w-auto" id="scenario">
            <option value="success">Success</option>
            <option value="reject">Rejected</option>
            <option value="uncertain">Lost reply · recovery required</option>
        </select>
        <button id="simulate" class="btn btn-success" disabled>Simulate invoice</button>
        <span class="small text-secondary" id="simulationStatus" role="status"></span>
    </div>
<?php endif ?>
<?php if ($workflow): ?>
<button id="reviewInvoice" class="btn btn-outline-primary" disabled>Review Invoice</button>
<button id="verifyInvoice" class="btn btn-outline-warning" hidden>Verify existing invoice</button>
<div id="finalReview" class="mt-2"></div>
<?php endif ?>
<button id="create" class="btn btn-success" <?= $mockMode ? 'hidden' : '' ?> disabled>Create Invoice</button>
<div id="review" class="mt-3"></div>
