'use strict';
const mockMode=document.body.dataset.mode==='mock';
const el = id => document.getElementById(id);
const escapeText = value => String(value ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const warn = error => Swal.fire({ icon: 'error', text: error.message || 'Operation unavailable.' });
const confirmAction = async text => (await Swal.fire({ icon: 'warning', text, showCancelButton: true, focusCancel: true })).isConfirmed;
async function api(action, args = {}) {
    const response = await fetch('/api/index.php', {
        method: 'POST', headers: {
            'Content-Type': 'application/json',
            'X-CSRF': document.querySelector('meta[name=csrf]').content
        }, body: JSON.stringify({ ...args, action })
    });
    const data = await response.json();
    if (!response.ok) throw new Error(data.error);
    return data;
}
const pages = {
    async dashboard() {
        const values = await api('dashboard');
        el('metrics').innerHTML = Object.entries(values).map(([label, n]) =>
            '<div class="col-sm-6 col-xl-4"><div class="card p-3 h-100"><span class="text-secondary">' +
            escapeText(label) + '</span><strong class="fs-5">' + escapeText(n) + '</strong></div></div>').join('');
    }
};
async function navigate(key) {
    document.querySelectorAll('main section').forEach(s => s.hidden = s.id !== key);
    document.querySelectorAll('nav button').forEach(b => b.classList.toggle('active', b.dataset.page === key));
    await pages[key]?.();
}
document.querySelectorAll('[data-page]').forEach(b => b.onclick = () => navigate(b.dataset.page).catch(warn));
window.addEventListener('DOMContentLoaded', () => navigate('dashboard').catch(warn));

function grid(rows) {
    if (!rows?.length) return '<p>No records</p>';
    const keys=Object.keys(rows[0]);
    return '<div class="table-responsive"><table class="table table-sm"><thead><tr>'+
        keys.map(k=>'<th>'+escapeText(k.replaceAll('_',' '))+'</th>').join('')+'</tr></thead><tbody>'+
        rows.map(r=>'<tr>'+keys.map(k=>'<td>'+escapeText(r[k]??'—')+'</td>').join('')+'</tr>').join('')+'</tbody></table></div>';
}
async function detail(dataset,id) {
    const res=await api('details',{dataset,id});
    await Swal.fire({titleText:'Transaction details',html:grid(res.lines)+(res.links.length?'<h5>Linked Sales Orders</h5>'+grid(res.links):''),width:'90%'});
}
function register(id,dataset,fields,handler) {
    const table=window.jQuery(el(id));
    const columns=fields.split(' ').map(field=>({field,title:field.replaceAll('_',' '),sortable:true,
        formatter:value=>escapeText(value??'—')}));
    if(handler) columns.unshift({title:'Action',formatter:()=>'<button class="btn btn-outline-primary btn-sm">Open</button>',
        events:{'click button':(event,value,row)=>handler(row).catch(warn)}});
    table.bootstrapTable('destroy').bootstrapTable({columns,pagination:true,sidePagination:'server',
        pageSize:25,pageList:[10,25,50,100],search:true,classes:'table table-sm table-hover',
        ajax:req=>api('list',{...req.data,dataset}).then(req.success).catch(err=>{req.error(err);warn(err);})});
}
pages['sales-orders']=()=>register('orders-table','sales-orders','ref txn_date customer po amount currency fulfillment deleted compatible',r=>detail('sales-orders',r.txn));
pages.register=()=>register('invoices-table','register','ref txn_date customer po orders subtotal tax amount currency source verification deleted',r=>detail('register',r.txn));
pages['master-data']=()=>register('masters-table',el('master').value,'name description active');
el('master').onchange=pages['master-data'];

let current={}, lines=[], products=[], busy=false;
const draftKey=()=>current.draft?{draft:current.draft,version:Number(current.version)}:{};
function options(id,values) {
    el(id).replaceChildren(new Option('Select…',''),...values.map(([key,label])=>new Option(label,key)));
}
function renderDraft(){
    showReview();
    if(mockMode)el('simulationStatus').textContent='';
    el('draftLabel').textContent=current.draft?'Draft '+current.draft+' · '+current.state:'New draft';
    const frozen=['Cancelled','Processing','Posted','Verification Required'].includes(current.state);
    for(const id of ['save','allocate','customer','po','qty','item','date','customerQuery','itemQuery'])el(id).disabled=frozen;
    el('cancel').disabled=frozen||!current.draft;
    el('itemForm').querySelector('button').disabled=frozen;
    el('requested').innerHTML=grid(lines.map(l=>({product:l.name,description:l.description,unit:l.unit,quantity:l.qty})));
    el('requested').querySelectorAll('tbody tr').forEach((tr,i)=>{
        const b=document.createElement('button');
        b.className='btn btn-sm btn-outline-danger'; b.textContent='Remove';
        b.disabled=frozen;
        b.onclick=()=>{lines.splice(i,1); invalidate();renderDraft();};
        tr.insertCell().append(b);
    });
}
function invalidate(){if(mockMode)el('simulate').disabled=true;current.review=null;el('approve').disabled=true;el('review').replaceChildren();}
async function findCustomers(){
    const search=el('customerQuery').value;
    const rows=await api('choices',{search});
    if(search===el('customerQuery').value && !el('customer').value) options('customer',rows.map(r=>[r.list_id,r.name]));
}
async function findPO(){
    const customer=el('customer').value;
    const rows=await api('choices',{customer});
    if(customer===el('customer').value) options('po',rows.map(r=>[r.po,r.po]));
}
async function findProducts(){
    const customer=el('customer').value,po=el('po').value,search=el('itemQuery').value;
    const rows=await api('choices',{customer,po,search});
    if(customer!==el('customer').value||po!==el('po').value||search!==el('itemQuery').value)return;
    products=rows; options('item',rows.map((r,i)=>[i,r.name+' · '+r.unit+' '+r.description]));
}
function resetScope(){
    products=[];options('item',[]);invalidate();renderDraft();
}
function resetDraft(){
    current={}; lines=[]; resetScope();
    ['customerQuery','itemQuery','qty'].forEach(k=>el(k).value='');
    options('po',[]); options('customer',[]);
    el('date').value=new Intl.DateTimeFormat('sv-SE',{timeZone:'Asia/Manila'}).format(new Date());
}
resetDraft();
pages.invoices=async()=>{if(!el('customer').value)await findCustomers();};
pages.drafts=()=>register('draft-table','drafts','draft created txn_date customer po state updated',async row=>{
    if(lines.length && !await confirmAction('Replace the current form with the selected saved draft?'))return;
    const data=await api('open',{draft:row.draft});
    resetDraft();current=data;lines=data.lines;
    options('customer',[[data.customer,row.customer]]);el('customer').value=data.customer;
    await findPO();
    if(!Array.from(el('po').options).some(o=>o.value===data.po))el('po').add(new Option(data.po,data.po));
    el('po').value=data.po;el('date').value=data.txn_date;
    await navigate('invoices');renderDraft();await findProducts();
});
el('customerQuery').oninput=()=>{resetScope();options('customer',[]);options('po',[]);findCustomers().catch(warn);};
el('customer').onchange=()=>{resetScope();options('po',[]);findPO().catch(warn);};
el('po').onchange=()=>{resetScope();findProducts().catch(warn);};
el('itemQuery').oninput=()=>findProducts().catch(warn);
el('date').oninput=invalidate;
el('itemForm').onsubmit=e=>{
    e.preventDefault();
    const p=products[el('item').value];
    if(!p)return warn(new Error('Select a product.'));
    lines.push({item:p.list_id,name:p.name,description:p.description,unit:p.unit,qty:el('qty').value});
    invalidate(); renderDraft();el('qty').value='';el('item').focus();
};
async function locked(fn){
    if(busy)return;
    busy=true;
    document.body.inert=true;
    try{await fn();}catch(e){warn(e);}finally{busy=false;document.body.inert=false;}
}
function saveDraft(){
    return api('save',{...draftKey(),customer:el('customer').value,po:el('po').value,txn_date:el('date').value,
        lines:lines.map(({item,qty,unit})=>({item,qty,unit}))});
}
el('save').onclick=()=>locked(async()=>{
    current=await saveDraft();invalidate();renderDraft();Swal.fire({icon:'success',text:'Draft saved.'});
});
el('clear').onclick=async()=>{if(await confirmAction('Clear this form? Saved drafts will remain.')){resetDraft();findCustomers().catch(warn);}};
el('cancel').onclick=async()=>{if(await confirmAction('Cancel this saved draft?'))locked(async()=>{
    await api('cancel',draftKey());resetDraft();await navigate('drafts');
});};

function showReview(){
    const r=current.review;
    if(mockMode)el('simulate').disabled=!(r && !r.shortages.length && current.state==='Ready');
    el('approve').disabled=!(r && !r.shortages.length && current.state==='Allocated');
    el('review').innerHTML=r?'<h5>Provisional allocation</h5>'+grid(r.allocated.map(a=>({
        row:a.pos,order:a.ref,product:lines[a.pos-1]?.name,available:a.available,qty:a.qty,unit:a.unit,
        rate:a.rate,warehouse:a.site,tax:a.tax_code,estimate:a.estimate})))+
        '<strong>Estimated extensions before adjustments · '+escapeText(r.estimate)+' '+escapeText(r.currency)+'</strong>'+
        (r.shortages.length?'<h5 class="text-danger mt-3">Shortage · posting blocked</h5>'+grid(r.shortages):'')+
        (r.previous?'<h5>Previous review · source data changed</h5>'+grid(r.previous):''):'';
}
el('allocate').onclick=()=>locked(async()=>{
    current=await saveDraft();invalidate();renderDraft();
    current=await api('allocate',draftKey());renderDraft();
});
el('approve').onclick=async()=>{
    if(await confirmAction('Approve the displayed provisional allocation? No invoice will be submitted.'))
        locked(async()=>{current=await api('approve',draftKey());renderDraft();});
};

async function waitForJob(operation, readOnly=false) {
    for(let i=0;i<80;i++){
        const job=await api('operation',{operation});
        if(!['queued','running','sending'].includes(job.state) && job.result!=='Mock recovery requested')return job;
        await new Promise(resolve=>setTimeout(resolve,250));
    }
    if(readOnly)throw new Error('The QuickBooks check is still pending. Refresh Synchronization to see the result. Do not queue it again.');
    throw new Error('Still waiting. Check Synchronization and reopen the draft. Do not resubmit.');
}
function showJob(job){
    return Swal.fire({icon:job.state==='done'?'success':'warning',text:job.result||job.state});
}
if(mockMode) el('simulate').onclick=async()=>{
    if(busy || el('simulate').disabled || !await confirmAction('Refresh source orders and simulate this invoice locally? QuickBooks will remain disconnected.'))return;
    locked(async()=>{
        const key=draftKey();
        el('simulate').disabled=true;
        el('simulationStatus').textContent='Checking source orders…';
        try {
            const queued=await api('simulate',{...key,scenario:el('scenario').value});
            const result=await waitForJob(queued.operation);
            current=await api('open',{draft:key.draft}); lines=current.lines;renderDraft();
            el('simulationStatus').textContent=result.result;
            showJob(result);
        } catch(error) {
            el('simulationStatus').textContent='Check Synchronization and reopen the saved draft.';
            throw error;
        }
    });
};
async function progress(){
    const data=await api('progress');
    if(mockMode){
        el('recoveries').replaceChildren();
        for(const job of data.jobs.filter(j=>['uncertain','confirmed'].includes(j.state))){
            const button=document.createElement('button');
            button.className='btn btn-warning';
            button.textContent='Recover simulated result · '+job.operation;
            button.onclick=async()=>{
                if(!await confirmAction('Check the saved mock response without resubmitting?'))return;
                locked(async()=>{
                    await api('recover-mock',{operation:job.operation});
                    const result=await waitForJob(job.operation);
                    if(current.draft===result.draft){
                        current=await api('open',{draft:result.draft});lines=current.lines;renderDraft();
                    }
                    await progress();showJob(result);
                });
            };
            el('recoveries').append(button);
        }
    } else if(data.jobs.some(j=>['uncertain','confirmed'].includes(j.state)))
        Swal.fire({icon:'warning',text:'An invoice requires verification. Do not resubmit. Review QuickBooks and reconciliation.'});
    el('progressRows').innerHTML='<h5>Integration jobs</h5>'+grid(data.jobs)+'<h5>Dataset progress</h5>'+grid(data.runs)+
        '<h5>Checkpoints · UTC</h5>'+grid(data.checkpoints);
}
pages.synchronization=progress;
el('progress').onclick=()=>progress().catch(warn);
async function queueRead(kind) {
    const job=await api('queue',{kind});await navigate('synchronization');
    const status=el('readStatus');
    if(!mockMode)status.textContent='QuickBooks operation pending. Please wait. Do not submit again.';
    try {
        const result=await waitForJob(job.operation, !mockMode);
        await progress();
        showJob(result);
    } finally {
        status.textContent='';
    }
}
el('sync').onclick=()=>locked(()=>queueRead('sync'));
el('full').onclick=async()=>{if(await confirmAction('Rescan all supported datasets?'))locked(()=>queueRead('full'));};

pages['activity-logs']=()=>register('log-table','activity','created workstation operation related result category detail');
pages.reconciliation=()=>register('issue-table','issues','detected severity related detail resolved');
el('scan').onclick=()=>locked(async()=>{
    const result=await api('scan');pages.reconciliation();
    Swal.fire({icon:result.findings?'warning':'info',text:result.findings+(mockMode?' current mock findings.':' current findings. Verify in QuickBooks.')});
});

pages.settings=async()=>{
    const data=await api('settings');
    el('diagnostics').innerHTML=grid(Object.entries(data).map(([setting,value])=>({setting,value})));
};
el('verify').onclick=()=>locked(()=>queueRead('verify'));
el('backup').onclick=async()=>{
    if(await confirmAction('Write an encrypted backup of this company to the configured folder?'))locked(async()=>{
        const result=await api('backup');Swal.fire({icon:'success',text:'Backup written · '+result.file});
    });
};
