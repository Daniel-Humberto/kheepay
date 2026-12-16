/* Khee Pay · frontend · página: cobro (miembros de Pages) */
'use strict';

Object.assign(Pages, {
  /* ---------------- Detalle ---------------- */
  charge(id) {
    let timer = null, tick = null, last = null;

    const render = c => {
      const wasPending = last && last.status === 'PENDING';
      last = c;
      $('#d-amount').textContent = Number(c.amount) ? money(c.amount) : 'Monto abierto';
      $('#d-concept').textContent = c.concept;
      $('#d-folio').textContent = c.folio;
      $('#d-created').textContent = 'Creado ' + fmtDate(c.created_at) + (c.created_by ? ' por ' + c.created_by : '') + (c.branch ? ' · ' + c.branch : '');
      $('#d-badge').innerHTML = badge(c.status) + testTag(c);
      const card = $('#qr-card');
      card.className = 'card qr-card st-' + STATUS[c.status][1];

      const statusTxt = {
        PENDING: c.channel === 'PN' ? 'Solicitud enviada · esperando autorización' : 'Esperando pago',
        PAID: 'Pago recibido', EXPIRED: 'Cobro vencido', CANCELLED: 'Cobro cancelado', ERROR: 'Error',
        LATE_PAID: 'Pago tardío · revisa antes de entregar', IN_REVIEW: 'Monto distinto · en revisión',
      }[c.status];
      $('#qr-status').innerHTML = `<span class="dot"></span>${statusTxt}`;

      if (c.channel === 'QR' && c.qr_image) {
        $('#qr-frame').innerHTML = `<img src="${c.qr_image}" alt="Código QR CoDi ${esc(c.folio)}">` +
          (['PAID', 'LATE_PAID', 'IN_REVIEW'].includes(c.status) ? '<div class="qr-overlay paid"><svg viewBox="0 0 24 24"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg></div>' : '') +
          (['EXPIRED', 'CANCELLED'].includes(c.status) ? '<div class="qr-overlay void">No válido</div>' : '');
      } else if (c.channel === 'PN') {
        $('#qr-frame').innerHTML = `<div class="pn-visual ${c.status === 'PAID' ? 'paid' : ''}">
          <svg viewBox="0 0 24 24"><path d="M7 1h10a2 2 0 0 1 2 2v18a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2Zm0 4v14h10V5H7Z"/></svg>
          <b>${esc(c.phone_number?.replace(/(\d{2})(\d{4})(\d{4})/, '$1 $2 $3'))}</b>
          <small>Folio CoDi ${esc(c.pey_codi_id)}</small></div>`;
      }

      const acts = [];
      if (c.channel === 'QR' && c.qr_string) {
        acts.push(`<a class="btn btn-ghost btn-sm" href="${apiUrl(`/api/charges/${c.public_id}/qr.png`)}">Descargar PNG</a>`);
        acts.push(`<button class="btn btn-ghost btn-sm" data-act="print">Imprimir</button>`);
        acts.push(`<button class="btn btn-ghost btn-sm" data-act="copy">Copiar código</button>`);
      }
      if (c.status === 'PENDING') {
        if (window.PEY_MODE === 'mock') acts.push(`<button class="btn btn-accent btn-sm" data-act="simulate">Simular pago</button>`);
        if (c.pey_qr_id) acts.push(`<button class="btn btn-ghost btn-sm" data-act="verify" title="Consulta a pey por si el webhook no llegó">Verificar con pey</button>`);
        acts.push(`<button class="btn btn-danger-ghost btn-sm" data-act="cancel">Cancelar</button>`);
      }
      if (c.status === 'EXPIRED' && window.PEY_MODE === 'mock') acts.push(`<button class="btn btn-ghost btn-sm" data-act="simulate">Simular pago tardío</button>`);
      $('#qr-actions').innerHTML = acts.join('');
      $$('#qr-actions [data-act]').forEach(b => b.onclick = () => actions[b.dataset.act](b));

      // link de pago
      const share = $('#share-card');
      const links = c.status === 'PENDING' && c.pay_url && ShareLinks.buildShareLinks({
        amountText: Number(c.amount) ? money(c.amount) : '', concept: c.concept, customerName: c.customer_name, payUrl: c.pay_url,
      });
      if (links) {
        share.hidden = false;
        $('#pay-link').value = c.pay_url;
        $('#share-wa').href = links.whatsapp;
        $('#share-tg').href = links.telegram;
        $('#share-open').href = c.pay_url;
        $('[data-share=copy]').onclick = () => copy(c.pay_url, 'Link copiado');
        const amountTxt = Number(c.amount) ? money(c.amount) : 'un monto abierto';
        const message = `Hola, aquí puedes pagar ${amountTxt} por ${c.concept} con CoDi desde la app de tu banco: ${c.pay_url}`;
        $('#share-msg').onclick = () => copy(message, 'Mensaje copiado');
        const cardBlob = () => CardImage.cardBlobFor(c, $('#card-layout').value);
        $('#share-card-img').onclick = async () => CardImage.downloadBlob(await cardBlob(), `${c.folio}.png`);
        $('#share-card-send').hidden = typeof navigator.share !== 'function';
        $('#share-card-send').onclick = async () => {
          const file = new File([await cardBlob()], `${c.folio}.png`, { type: 'image/png' });
          if (!navigator.canShare || !navigator.canShare({ files: [file] })) { toast('Este navegador no envía archivos: descarga la tarjeta'); return; }
          navigator.share({ files: [file], text: message }).catch(() => {});
        };
      } else share.hidden = true;

      // línea de tiempo
      $('#timeline').innerHTML = (c.events || []).map(ev => {
        const [label, kind] = EVENTS[ev.type] || [ev.type, 'qr'];
        return `<li class="tl-${kind}"><span class="tl-dot"></span><div><b>${label}</b>${ev.detail ? `<small>${esc(ev.detail)}</small>` : ''}</div><time>${fmtShort(ev.created_at)}</time></li>`;
      }).join('') || '<li class="tl-empty">Sin eventos</li>';

      const kv = [
        ['Estatus', badge(c.status)],
        c.reference ? ['Referencia del pedido', `<span class="chip">${esc(c.reference)}</span>`] : null,
        ['Origen', c.source === 'api' ? 'API / integración' : 'Panel'],
        ['Canal', c.channel === 'QR' ? 'CoDi · Código QR' : 'CoDi · Notificación push'],
        ['Monto solicitado', Number(c.amount) ? money(c.amount) : 'Abierto (lo define el pagador)'],
        ['Monto cobrado', `<b class="${Number(c.paid_amount) ? 'pos' : ''}">${money(c.paid_amount)}</b>`],
        ['Referencia numérica', `<span class="mono">${esc(c.num_ref)}</span>`],
        c.pey_qr_id ? ['IDC (Banxico)', `<span class="mono">${esc(c.pey_qr_id)}</span>`] : null,
        c.pey_transaction_id ? ['ID transacción Pey', `<span class="mono">${esc(c.pey_transaction_id)}</span>`] : null,
        ['Vigencia', c.expires_at ? fmtDate(c.expires_at) : 'Sin vencimiento'],
        c.paid_at ? ['Pagado', fmtDate(c.paid_at)] : null,
        c.customer_name ? ['Cliente', esc(c.customer_name)] : null,
        c.customer_email ? ['Correo', esc(c.customer_email)] : null,
      ].filter(Boolean);
      $('#kv').innerHTML = kv.map(([k, v]) => `<dt>${k}</dt><dd>${v}</dd>`).join('');

      $('#payments').innerHTML = c.payments.length ? c.payments.map(p => `<tr>
        <td>${fmtDate(p.paid_at)}</td><td class="mono">${esc(p.tracking_key || '—')}</td>
        <td class="mono">${maskClabe(p.payer_clabe)}</td><td>${bank(p.payer_bank_code)}</td>
        <td class="num pos">${money(p.amount)}</td></tr>`).join('')
        : stateRow(5, 'empty', 'Aún no hay pagos');

      // cuenta regresiva
      clearInterval(tick);
      const cd = $('#countdown');
      if (c.status === 'PENDING' && c.expires_at) {
        const end = new Date(c.expires_at).getTime();
        const upd = () => {
          const s = Math.max(0, Math.floor((end - Date.now()) / 1000));
          const h = Math.floor(s / 3600), m = Math.floor(s % 3600 / 60), ss = s % 60;
          cd.innerHTML = `Vence en <b>${h ? h + 'h ' : ''}${String(m).padStart(2, '0')}:${String(ss).padStart(2, '0')}</b>`;
          if (!s) { clearInterval(tick); load(); }
        };
        upd(); tick = setInterval(upd, 1000);
      } else cd.textContent = c.status === 'PENDING' ? 'Sin vencimiento' : '';

      if (wasPending && ['PAID', 'LATE_PAID', 'IN_REVIEW'].includes(c.status)) { toast('¡Pago recibido! ' + money(c.paid_amount)); card.classList.add('celebrate'); }

      clearTimeout(timer);
      if (c.status === 'PENDING') timer = setTimeout(poll, 4000);
    };

    const load = async () => {
      try { render(await api(`/api/charges/${id}`)); }
      catch (e) { $('#detail').innerHTML = `<div class="card">${stateHTML('error', esc(e.message), { retry: true })}</div>`; $$('#detail [data-retry]').forEach(b => b.onclick = load); }
    };
    const poll = async () => {
      if (document.hidden) { timer = setTimeout(poll, 4000); return; }
      try {
        const s = await api(`/api/charges/${id}/status`);
        if (s.status !== last.status || s.payments !== last.payments.length) return load();
      } catch { /* reintenta */ }
      timer = setTimeout(poll, 4000);
    };

    const actions = {
      copy: () => copy(last.qr_string, 'Código CoDi copiado'),
      print: () => {
        const w = window.open('', '_blank', 'width=480,height=640');
        w.document.write(`<html><head><title>${esc(last.folio)}</title><style>body{font-family:system-ui;text-align:center;padding:24px;color:#2E1065}img{width:320px}h1{margin:.2em 0;font-size:34px}p{margin:.3em 0;color:#475569}</style></head><body>
          <p><b>Paga con CoDi</b> desde la app de tu banco</p><img src="${last.qr_image}"><h1>${Number(last.amount) ? money(last.amount) : 'Monto abierto'}</h1>
          <p>${esc(last.concept)}</p><p style="font-size:12px">Folio ${esc(last.folio)} · Ref ${esc(last.num_ref)}</p>
          <script>onload=()=>{print();}<\/script></body></html>`);
        w.document.close();
      },
      cancel: async b => {
        if (!await confirmDialog({ title: '¿Cancelar este cobro?', message: 'El QR dejará de mostrarse como válido en el panel.', confirmText: 'Sí, cancelar cobro', cancelText: 'No, conservarlo', danger: true })) return;
        setLoading(b, true);
        try { await api(`/api/charges/${id}/cancel`, { method: 'POST', body: {} }); toast('Cobro cancelado'); load(); }
        catch (e) { toast(e.message, 'err'); setLoading(b, false); }
      },
      verify: async b => {
        setLoading(b, true, 'Consultando…');
        try { render(await api(`/api/charges/${id}/verify`, { method: 'POST', body: {} })); toast('Consulta a pey completada'); }
        catch (e) { toast(e.message, 'err'); setLoading(b, false); }
      },
      simulate: async b => {
        setLoading(b, true, 'Simulando…');
        try { render(await api(`/api/charges/${id}/simulate-payment`, { method: 'POST', body: {} })); }
        catch (e) { toast(e.message, 'err'); setLoading(b, false); }
      },
    };

    document.addEventListener('mode', () => last && render(last));
    if (new URLSearchParams(location.search).get('new')) toast('Cobro generado correctamente');
    if (new URLSearchParams(location.search).get('existing')) toast('Ya había un cobro pendiente con esa referencia; te mostramos ese', 'err');
    load();
  },
});
