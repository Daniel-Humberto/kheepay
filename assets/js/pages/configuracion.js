/* Khee Pay · frontend · página: configuracion (miembros de Pages) */
'use strict';

Object.assign(Pages, {
  /* ---------------- Mi negocio ---------------- */
  async business() {
    const bf = $('#biz-form'), kf = $('#bank-form'), hf = $('#hook-form');
    const CODI = { ACTIVE: ['Activa', 'paid'], PENDING: ['Pendiente', 'pending'], PROCESSING: ['En proceso', 'pending'], ERROR: ['Error', 'error'] };
    let b;
    const fill = data => {
      b = data;
      ['trade_name', 'person_type', 'industry', 'city', 'owner_name', 'owner_phone', 'legal_name', 'rfc'].forEach(k => { if (bf[k]) bf[k].value = b[k] || (k === 'person_type' ? 'BUSINESS' : ''); });
      hf.webhook_url.value = b.webhook_url || '';
      $('#secret-hint').textContent = b.webhook_secret_hint || 'se genera al guardar la URL';
      const [cl, cc] = CODI[b.codi_status] || ['Sin registrar', 'cancelled'];
      $('#codi-badge').innerHTML = `<span class="badge badge-${cc}">${cl}</span>`;
      const cur = $('#bank-current');
      if (b.clabe_masked) {
        cur.hidden = false;
        cur.innerHTML = `<div><small>Cuenta registrada</small><b>${esc(b.bank_name)} · ${esc(b.clabe_masked)}</b><span>${esc(b.account_alias || '')} · ${esc(b.account_holder || '')}</span></div>${b.codi_error ? `<p class="err">${esc(b.codi_error)}</p>` : ''}`;
      } else cur.hidden = true;
      const steps = { biz: !!(b.trade_name && b.owner_name), clabe: !!b.clabe_masked, active: b.codi_status === 'ACTIVE', first: !!b._first };
      $$('#onboard li').forEach(li => li.classList.toggle('done', steps[li.dataset.step]));
      const base = location.origin + location.pathname.replace(/[^/]*$/, '');
      $('#curl-example').textContent = `curl -X POST ${location.protocol}//${location.hostname}:8000/v1/charges \\
  -H "Authorization: Bearer sk_live_..." \\
  -H "Content-Type: application/json" \\
  -d '{"amount": 250.00, "ref": "PED-1042", "type": "qr", "expires_in": 600}'

# Respuesta (201):
# { "id": "…", "status": "pending", "pay_url": "${b.public_base_url}/pagar.php?t=…",
#   "qr_string": "{\"TYP\":1,…}", "qr_image": "data:image/png;base64,…" }`;
      $('#widget-example').textContent = `<script src="${base}assets/widget/khee.js"><\/script>
<script>
  // payUrl lo devuelve tu backend al crear el cobro
  KheePay.open(payUrl, {
    onPaid: () => confirmarPedido(),
    onClose: () => console.log('cerrado'),
  });
<\/script>`;
    };
    let firstPaid = false;
    try { firstPaid = (await api('/api/dashboard/summary')).payments_count > 0; } catch { /* opcional */ }
    const fillBase = fill;
    const fill2 = data => { data._first = firstPaid; fillBase(data); };
    try { fill2(await api('/api/business')); } catch (e) { toast(e.message, 'err'); return; }

    /* Logo del negocio: lógica compartida en assets/js/logo-uploader.js (también usada en perfil) */
    LogoUploader.mount({
      preview: document.getElementById('logo-preview'),
      img: document.getElementById('logo-img'),
      file: document.getElementById('logo-file'),
      save: document.getElementById('logo-save'),
      msg: document.getElementById('logo-msg'),
    });

    bf.owner_phone.addEventListener('input', e => { e.target.value = e.target.value.replace(/\D/g, '').slice(0, 10); });
    kf.clabe.addEventListener('input', e => {
      const d = e.target.value.replace(/\D/g, '').slice(0, 18);
      e.target.value = d.replace(/(\d{3})(\d{0,3})(\d{0,11})(\d{0,1})/, (m, a, b2, c, x) => [a, b2, c, x].filter(Boolean).join(' '));
      const info = $('#clabe-info');
      if (d.length === 18) {
        const w = [3, 7, 1]; let s = 0;
        for (let i = 0; i < 17; i++) s += (Number(d[i]) * w[i % 3]) % 10;
        const ok = (10 - s % 10) % 10 === Number(d[17]);
        info.textContent = ok ? '✓ dígito verificador correcto' : '✗ dígito verificador incorrecto';
        info.style.color = ok ? 'var(--green)' : 'var(--red)';
      } else { info.textContent = `${d.length}/18`; info.style.color = ''; }
    });

    const err = (el, m) => { el.textContent = m; el.hidden = !m; };
    bf.addEventListener('submit', async e => {
      e.preventDefault(); err($('#biz-error'), '');
      const body = Object.fromEntries(new FormData(bf)); body.webhook_url = b.webhook_url || null;
      Object.keys(body).forEach(k => { if (body[k] === '') body[k] = null; });
      if (body.rfc) body.rfc = body.rfc.toUpperCase();
      try { fill2(await api('/api/business', { method: 'PUT', body })); toast('Datos guardados'); document.getElementById('biz-dialog').close(); } catch (ex) { err($('#biz-error'), ex.message); }
    });
    kf.addEventListener('submit', async e => {
      e.preventDefault(); err($('#bank-error'), '');
      const btn = kf.querySelector('.btn-primary'); setLoading(btn, true, 'Registrando…');
      try {
        fill2(await api('/api/business/bank-account', { method: 'POST', body: { alias: kf.alias.value, holder: kf.holder.value, clabe: kf.clabe.value } }));
        kf.reset(); $('#clabe-info').textContent = ''; toast('CLABE registrada'); document.getElementById('bank-dialog').close();
      } catch (ex) { err($('#bank-error'), ex.message); }
      setLoading(btn, false);
    });
    $('#bank-refresh').onclick = async () => { try { fill2(await api('/api/business/bank-account/refresh', { method: 'POST', body: {} })); toast('Estado actualizado'); } catch (ex) { toast(ex.message, 'err'); } };
    hf.addEventListener('submit', async e => {
      e.preventDefault();
      const body = {}; ['trade_name', 'person_type', 'industry', 'city', 'owner_name', 'owner_phone', 'legal_name', 'rfc'].forEach(k => { body[k] = b[k] || null; });
      body.trade_name = b.trade_name; body.person_type = b.person_type || 'BUSINESS'; body.webhook_url = hf.webhook_url.value.trim() || null;
      try { fill2(await api('/api/business', { method: 'PUT', body })); toast('Webhook guardado'); document.getElementById('hook-dialog').close(); } catch (ex) { toast(ex.message, 'err'); }
    });
    $('#rotate').onclick = async () => {
      if (!await confirmDialog({ title: '¿Generar un secreto nuevo?', message: 'Tu sistema deberá usar el nuevo para verificar las firmas.', confirmText: 'Generar secreto' })) return;
      try {
        const r = await api('/api/business/webhook-secret', { method: 'POST', body: {} });
        $('#secret-hint').textContent = r.webhook_secret; toast('Copia el secreto ahora; después solo verás el inicio');
      } catch (ex) { toast(ex.message, 'err'); }
    };
    $('#hook-test').onclick = async () => {
      try { const r = await api('/api/business/webhook-test', { method: 'POST', body: {} }); toast(r.ok ? `Tu sistema respondió HTTP ${r.status_code}` : `Falló: ${r.status_code || ''} ${r.body}`, r.ok ? 'ok' : 'err'); }
      catch (ex) { toast(ex.message, 'err'); }
    };

    const loadKeys = async () => {
      const keys = await api('/api/business/api-keys');
      $('#keys').innerHTML = keys.map(k => `<tr><td><b>${esc(k.name)}</b></td><td class="mono">${esc(k.prefix)}…</td><td>${fmtShort(k.created_at)}</td>
        <td>${fmtShort(k.last_used_at)}</td><td>${k.revoked ? '<span class="badge badge-cancelled">Revocada</span>' : '<span class="badge badge-paid">Activa</span>'}</td>
        <td class="num">${k.revoked ? '' : `<button class="btn btn-danger-ghost btn-sm" data-revoke="${k.id}">Revocar</button>`}</td></tr>`).join('')
        || stateRow(6, 'empty', 'Aún no hay llaves.');
      $$('[data-revoke]').forEach(x => x.onclick = async () => {
        if (!await confirmDialog({ title: '¿Revocar esta llave?', message: 'Las integraciones que la usen dejarán de funcionar.', confirmText: 'Revocar llave', danger: true })) return;
        await api(`/api/business/api-keys/${x.dataset.revoke}`, { method: 'DELETE' }); toast('Llave revocada'); loadKeys();
      });
    };
    $('#key-form').addEventListener('submit', async e => {
      e.preventDefault();
      try {
        const k = await api('/api/business/api-keys', { method: 'POST', body: { name: e.target.name.value } });
        const box = $('#new-key'); box.hidden = false;
        box.innerHTML = `<b>Copia tu llave ahora, no se volverá a mostrar:</b><br><code class="mono">${esc(k.key)}</code> <button class="btn btn-ghost btn-sm" id="copy-key">Copiar</button>`;
        $('#copy-key').onclick = () => copy(k.key, 'Llave copiada');
        e.target.reset(); document.getElementById('key-dialog').close(); loadKeys();
      } catch (ex) { toast(ex.message, 'err'); }
    });
    loadKeys();
    Pages.loadNotifications();
  },

  async loadNotifications() {
    try {
      const rows = await api('/api/business/notifications');
      const ST = { SENT: ['Entregado', 'paid'], PENDING: ['Reintentando', 'pending'], FAILED: ['Falló', 'error'] };
      $('#notifs').innerHTML = rows.map(n => `<tr><td>${fmtShort(n.created_at)}</td><td class="mono">${esc(n.event)}</td>
        <td><span class="badge badge-${ST[n.status][1]}">${ST[n.status][0]}</span></td><td>${n.attempts}</td>
        <td>${n.last_status_code ? 'HTTP ' + n.last_status_code : esc(n.last_error || '—')}</td>
        <td><details><summary>Payload</summary><pre>${esc(JSON.stringify(n.payload, null, 2))}</pre></details></td></tr>`).join('')
        || stateRow(6, 'empty', 'Sin avisos. Configura la URL de tu sistema para recibirlos.');
    } catch (e) { toast(e.message, 'err'); }
  },
});
