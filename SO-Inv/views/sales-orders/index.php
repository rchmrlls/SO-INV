
<form id="orderFilters" class="row g-2 mb-2 align-items-end">
    <label class="col">Order number<input name="ref" class="form-control" placeholder="Exact reference"></label>
    <label class="col">Customer PO<input name="po" class="form-control" placeholder="Exact PO"></label>
    <label class="col">Date<input name="txn_date" class="form-control" type="date"></label>
    <label class="col">Status<select name="status" class="form-select"><option value="">All</option><option value="open">Open</option><option value="closed">Closed</option></select></label>
    <label class="col">Eligibility<select name="eligibility" class="form-select"><option value="">All</option><option>Available</option><option>Restricted</option><option>Unavailable</option></select></label>
    <div class="col-auto"><button class="btn btn-primary">Filter</button> <button type="reset" class="btn btn-outline-secondary">Reset</button></div>
</form>
<p class="small">Open an order for ordered, invoiced and remaining quantities by line. Restricted orders require source verification.</p>
<table id="orders-table"></table>
