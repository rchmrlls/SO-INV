// Executed only by MET.exe --cache-smoke. No accounting data leaves the WebView.
(async () => {
    window.cacheCheck = 31;
    const wait = async test => {
        for (let i = 0; i < 80; i++) {
            if (test()) return;
            await new Promise(resolve => setTimeout(resolve, 100));
        }
        throw Error('Screen timeout');
    };
    const check = ok => { if (!ok) throw Error('Unexpected desktop state'); };
    const search = async (id, term) => {
        await wait(() => el(id).querySelector('tbody tr td'));
        await wait(() => window.jQuery(el(id)).bootstrapTable('getData').length > 0);
        window.jQuery(el(id)).bootstrapTable('resetSearch', term);
        await wait(() => Array.from(el(id).querySelectorAll('tbody td')).some(td => td.textContent.includes(term)));
    };
    try {
        await wait(() => document.querySelector('#metrics .card'));
        check(cached && !mockMode && el('create').disabled && el('sync').disabled && el('save').disabled === !workflow);
        const dash = await api('dashboard');
        check(dash['Available sales orders'] > 0 && el('metrics').innerText.includes(dash.Company));
        window.cacheCheck = 32;
        const posted = (await api('list', { dataset: 'register', verification: 'Verified' })).rows
            .find(r => r.verification === 'Verified' && r.source === 'MET' && r.orders);
        check(posted && !posted.ref.startsWith('SIM-'));
        await navigate('register');
        await search('invoices-table', posted.ref);
        const inv = await api('details', { dataset: 'register', id: posted.txn });
        check(inv.links.length && inv.lines.length && inv.header.ref === posted.ref);
        const product = inv.lines[0].product;
        el('invoices-table').querySelector('tbody button').click();
        await wait(() => Swal.getHtmlContainer()?.innerText.includes(product));
        check(Swal.getHtmlContainer().innerText.includes(posted.txn));
        Swal.close();
        window.cacheCheck = 33;
        await navigate('master-data');
        await search('masters-table', posted.customer);
        window.cacheCheck = 38;
        el('master').value = 'items';
        el('master').onchange();
        await search('masters-table', product);
        window.cacheCheck = 34;
        el('orderFilters').elements.po.value = posted.po;
        el('orderFilters').elements.ref.value = inv.links[0].ref;
        await navigate('sales-orders');
        await wait(() => el('orders-table').innerText.includes('Available'));
        check(el('orders-table').innerText.includes(posted.customer));
        el('orders-table').querySelector('tbody button').click();
        await wait(() => Swal.getHtmlContainer()?.innerText.includes('remaining'));
        const so = await api('details', { dataset: 'sales-orders', id: inv.links[0].so });
        const line = so.lines.find(l => l.product === product);
        check(line && ['qty','invoiced','remaining'].every(key =>
            Array.from(Swal.getHtmlContainer().querySelectorAll('td')).some(td => td.textContent === displayValue(key, line[key]))));
        Swal.close();
        window.cacheCheck = 35;
        await navigate('invoices');
        el('customerQuery').value = posted.customer;
        await findCustomers();
        el('customer').selectedIndex = 1;
        if (workflow) {
            check(!el('po') && !el('poQuery'));
            await el('customer').onchange();
        } else {
            await findPO();
            el('poQuery').value = posted.po;
            filterPO();
            el('po').value = posted.po;
            await findProducts();
        }
        el('item').value = String(products.findIndex(p => p.name === product));
        el('item').onchange();
        check(line.unit && el('availability').innerText.includes(inv.links[0].ref));
        el('qty').value = '1';
        el('itemForm').requestSubmit();
        await el('allocate').onclick();
        check(current.review?.allocated.length && !current.review.shortages.length &&
            current.review.allocated[0].txn === inv.links[0].so && current.review.allocated[0].available === displayValue('remaining', line.remaining) && el('review').innerText.includes(line.warehouse));
        window.cacheCheck = 36;
        await navigate('drafts');
        await wait(() => el('draft-table').innerText.includes('Posted'));
        if (workflow) {
            window.cacheCheck = 39;
            check(el('getOrders') && !el('save').hidden && el('create').disabled);
            const row = Array.from(el('draft-table').querySelectorAll('tbody tr')).find(r => r.innerText.includes('Allocated'));
            if (row) {
                resetDraft();
                row.querySelector('button').click();
                await wait(() => current.state === 'Allocated' && !el('reviewInvoice').disabled);
                check(el('create').disabled && current.review.allocated.length && el('requested').querySelector('input'));
                const dialog = confirmInvoice({ summary: { po: current.po, subtotal: current.review.estimate },
                    rows: current.review.allocated.map(a => ({ order: a.ref, rate: a.rate, quantity: a.qty })) });
                await wait(() => Swal.getHtmlContainer()?.innerText.includes(current.po));
                Swal.clickCancel();
                check(!(await dialog).isConfirmed && el('create').disabled);
                const input = el('requested').querySelector('input');
                input.dispatchEvent(new Event('input'));
                check(el('reviewInvoice').disabled && el('create').disabled);
            }
            let denied = false;
            try { await api('workflow', {task:'post', attended:true, confirm:false}); }
            catch(e) { denied = e.message.includes('Explicit confirmation'); }
            check(denied);
            // Prove that the worker handles this launch's messages without accepting a stale edit.
            if (row) {
                const before = current.version;
                let stale = false;
                try { await command('save', { draft:current.draft, version:-1, lines:[] }); }
                catch(e) { stale = e.message.includes('Draft changed'); }
                check(stale && (await api('open',draftKey())).version === before);
            }
        }
        await navigate('synchronization');
        check(el('progressRows').innerText.includes('done') && el('progressRows').innerText.includes(posted.ref));
        await navigate('settings');
        check(el('diagnostics').innerText.includes('QuickBooks not connected'));
        window.cacheCheck = 37;
        for (const action of ['save','queue','simulate','approve','create','scan']) {
            let blocked = false;
            try { await api(action); } catch (e) { blocked = e.message.includes('posting are disabled'); }
            check(blocked);
        }
        window.cacheCheck = 0;
    } catch {
        window.cacheCheck += 30;
    }
})();
