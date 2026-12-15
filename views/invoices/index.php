<div class="card p-3 mb-3">
    <div class="d-flex justify-content-between"><strong id="draftLabel">New draft</strong>
        <button class="btn btn-sm btn-outline-secondary" id="clear">Clear form</button>
    </div>
    <div class="row g-2">
        <label class="col-lg-5">Customer<input class="form-control form-control-sm" id="customerQuery" placeholder="Search customers">
            <select class="form-select form-select-sm" id="customer" aria-label="Customer"></select></label>
        <label class="col-lg-4">Customer PO<select class="form-select form-select-sm" id="po"></select></label>
        <label class="col-lg-3">Invoice date<input class="form-control form-control-sm" id="date" type="date"></label>
    </div>
</div>
<form class="row align-items-end g-2 mb-3" id="itemForm">
    <label class="col-lg-7">Product<input id="itemQuery" class="form-control form-control-sm" placeholder="Search products">
        <select class="form-select form-select-sm" id="item" aria-label="Product"></select></label>
    <label class="col-lg-3">Quantity<input required class="form-control form-control-sm" inputmode="decimal" id="qty"></label>
    <div class="col-lg-2"><button class="btn btn-sm btn-outline-primary">Add item</button></div>
</form>
<div class="small text-secondary">Changing customer or PO keeps the current lines. Check each product before saving.</div>
<div id="requested"></div>
<button class="btn btn-primary" id="save">Save draft</button>
<button class="btn btn-outline-danger" id="cancel">Cancel draft</button>
<button id="allocate" class="btn btn-outline-primary">Save &amp; allocate FIFO</button>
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
<button id="create" class="btn btn-success" <?= $mockMode ? 'hidden' : '' ?> disabled>Create Invoice</button>
<div id="review" class="mt-3"></div>
