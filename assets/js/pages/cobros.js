/* Khee Pay · frontend · página: cobros (miembros de Pages) */
'use strict';

Object.assign(Pages, {
  /* ---------------- Transacciones ---------------- */
  charges() {
    const form = $('#filters');
    let page = 1;
    const params = () => {
      const p = Object.fromEntries(new FormData(form));
      Object.keys(p).forEach(k => { if (!p[k]) delete p[k]; });
      return p;
    };
    const urlStatus = new URLSearchParams(location.search).get('status');
    if (urlStatus) form.status.value = urlStatus;

    const load = async () => {
      $('#rows').innerHTML = stateRow(8, 'loading', 'Cargando…');
      let d;
      try { d = await api('/api/charges', { params: { ...params(), page, page_size: 15 } }); }
      catch (e) { $('#rows').innerHTML = stateRow(8, 'error', esc(e.message), { retry: true }); $$('#rows [data-retry]').forEach(b => b.onclick = load); return; }
      $('#s-total').textContent = d.total;
      $('#s-amount').textContent = money(d.sum_amount);
      $('#s-paid').textContent = money(d.sum_paid);
      $('#rows').innerHTML = d.items.length ? d.items.map(c => `
        <tr class="clickable" onclick="location.href='cobro.php?id=${c.public_id}'">
          <td><b>${esc(c.folio)}</b><small class="sub">${c.reference ? `<span class="chip">${esc(c.reference)}</span> ` : ''}${c.source === 'api' ? '<span class="chip chip-qr">API</span>' : ''}<span class="mono">${esc(c.pey_qr_id || c.pey_codi_id || '')}</span></small></td>
          <td>${esc(c.concept)}${c.customer_name ? `<small class="sub">${esc(c.customer_name)}</small>` : ''}</td>
          <td>${channel(c.channel)}</td>
          <td>${badge(c.status)}</td>
          <td>${fmtShort(c.created_at)}<small class="sub">${esc(c.created_by || '')}${c.branch ? ' · ' + esc(c.branch) : ''}</small></td>
          <td>${c.paid_at ? fmtShort(c.paid_at) : (c.expires_at ? fmtShort(c.expires_at) : 'Sin vencimiento')}</td>
          <td class="num">${Number(c.amount) ? money(c.amount) : '<span class="muted">Abierto</span>'}</td>
          <td class="num ${Number(c.paid_amount) ? 'pos' : 'muted'}">${money(c.paid_amount)}</td>
        </tr>`).join('')
        : stateRow(8, 'empty', 'No hay cobros con esos filtros.');

      const pg = $('#pager');
      pg.innerHTML = d.pages > 1 ? `
        <button class="btn btn-ghost btn-sm" ${page <= 1 ? 'disabled' : ''} data-p="${page - 1}">← Anterior</button>
        <span>Página ${d.page} de ${d.pages}</span>
        <button class="btn btn-ghost btn-sm" ${page >= d.pages ? 'disabled' : ''} data-p="${page + 1}">Siguiente →</button>` : '';
      $$('button[data-p]', pg).forEach(b => b.onclick = () => { page = +b.dataset.p; load(); });
    };

    form.addEventListener('submit', e => { e.preventDefault(); page = 1; load(); });
    $$('select, input[type=date]', form).forEach(el => el.addEventListener('change', () => { page = 1; load(); }));
    $('#export').onclick = () => { location.href = apiUrl('/api/charges/export.csv', params()); };
    load();
  },

  /* ---------------- Pagos recibidos ---------------- */
  received() {
    const form = $('#filters');
    let page = 1;
    const load = async () => {
      const p = Object.fromEntries(new FormData(form)); Object.keys(p).forEach(k => { if (!p[k]) delete p[k]; });
      $('#rows').innerHTML = stateRow(7, 'loading', 'Cargando…');
      let d;
      try { d = await api('/api/payments', { params: { ...p, page, page_size: 15 } }); }
      catch (e) { $('#rows').innerHTML = stateRow(7, 'error', esc(e.message), { retry: true }); $$('#rows [data-retry]').forEach(b => b.onclick = load); return; }
      $('#s-total').textContent = d.total; $('#s-amount').textContent = money(d.sum_amount);
      $('#rows').innerHTML = d.items.length ? d.items.map(x => `
        <tr ${x.charge ? `class="clickable" onclick="location.href='cobro.php?id=${x.charge.public_id}'"` : ''}>
          <td>${fmtShort(x.paid_at)}</td>
          <td>${x.charge ? `<b>${esc(x.charge.folio)}</b><small class="sub">${x.charge.reference ? esc(x.charge.reference) + ' · ' : ''}${STATUS[x.charge.status]?.[0] || ''}</small>` : '<span class="muted">Sin cobro asociado</span>'}</td>
          <td class="mono">${esc(x.tracking_key || '—')}</td><td class="mono">${maskClabe(x.payer_clabe)}</td>
          <td>${bank(x.payer_bank_code)}</td><td class="mono small">${esc(x.transaction_id)}</td>
          <td class="num pos">${money(x.amount)}</td></tr>`).join('')
        : stateRow(7, 'empty', 'Aún no hay pagos recibidos.');
      const pg = $('#pager');
      pg.innerHTML = d.pages > 1 ? `<button class="btn btn-ghost btn-sm" ${page <= 1 ? 'disabled' : ''} data-p="${page - 1}">← Anterior</button>
        <span>Página ${d.page} de ${d.pages}</span><button class="btn btn-ghost btn-sm" ${page >= d.pages ? 'disabled' : ''} data-p="${page + 1}">Siguiente →</button>` : '';
      $$('button[data-p]', pg).forEach(b => b.onclick = () => { page = +b.dataset.p; load(); });
    };
    form.addEventListener('submit', e => { e.preventDefault(); page = 1; load(); });
    $$('input[type=date]', form).forEach(el => el.addEventListener('change', () => { page = 1; load(); }));
    load();
  },
});
