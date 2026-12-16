/* Khee Pay · frontend · página: nuevo-cobro (miembros de Pages) */
'use strict';

Object.assign(Pages, {
  /* ---------------- Nuevo cobro ---------------- */
  newCharge() {
    const f = $('#charge-form');
    const amount = f.amount, concept = f.concept;

    /* Panel posterior a crear el cobro: link de pago y enlaces para compartir (solo al pulsar) */
    const showCreated = c => { location.assign('cobro.php?id=' + encodeURIComponent(c.public_id)); };
    const parseAmount = () => Number(String(amount.value).replace(/[^0-9.]/g, '')) || 0;

    /* Cobro de producto del catálogo: el monto y el concepto del campo se fijan al precio/nombre del producto */
    const productSelect = $('#product-select');
    const productHint = $('#product-hint');
    const productById = new Map();
    let selectedProduct = null;
    let freeAmountText = '', freeConceptText = '';
    const effectiveAmount = () => (selectedProduct ? Number(selectedProduct.price) : parseAmount());

    /* Plug and play: tope por cobro (el servidor es la autoridad; aquí solo se avisa antes) */
    let maxAmount = 0;
    onboardingState().then(o => {
      if (o.connection_mode === 'plug_and_play' && Number(o.max_amount) > 0) maxAmount = Number(o.max_amount);
      sync();
    }).catch(() => {});

    let sampleQr = null;
    api('/api/charges/preview-qr').then(r => { sampleQr = r.qr_image; sync(); }).catch(() => {});
    const PHONE_SVG = '<svg class="pv-phone" viewBox="0 0 24 24"><path d="M7 1h10a2 2 0 0 1 2 2v18a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2Zm0 4v14h10V5H7Z"/></svg>';

    const sync = () => {
      const ch = f.channel.value;
      const box = $('#pv-qr');
      const want = ch === 'PN' ? 'pn' : (sampleQr ? 'qr' : 'ghost');
      if (box.dataset.mode !== want) {
        box.dataset.mode = want;
        box.innerHTML = want === 'pn' ? PHONE_SVG + `<b class="pv-phone-num"></b>`
          : want === 'qr' ? `<img src="${sampleQr}" alt="Vista previa del código QR CoDi"><span class="pv-tag">Muestra</span>`
          : '<div class="qr-ghost"></div>';
      }
      if (want === 'pn') {
        const n = f.phone_number.value;
        $('.pv-phone-num', box).textContent = n ? n.replace(/(\d{2})(\d{4})(\d{0,4})/, '$1 $2 $3').trim() : 'Celular del cliente';
      }
      $('#pv-note').textContent = ch === 'PN' ? 'Le llegará una solicitud de pago a su banca móvil.' : 'El QR definitivo y único se genera al confirmar.';
      $('.pn-only').hidden = ch !== 'PN';
      $('[data-qr-only]').disabled = ch === 'PN';
      if (ch === 'PN' && f.expiration_minutes.value === '0') f.expiration_minutes.value = '30';
      $('#amount-hint').textContent = selectedProduct ? 'Precio fijo del catálogo.'
        : maxAmount ? `Plug and play: tope de ${money(maxAmount)} por cobro (cobros reales, no reembolsables).`
        : (ch === 'PN' ? 'Monto máximo $1,000,000.00 MXN.' : 'Deja 0 para que el cliente capture el monto (solo QR).');
      $('#submit-btn').textContent = ch === 'PN' ? 'Enviar solicitud de pago' : 'Generar QR único';
      const shownAmount = effectiveAmount();
      $('#pv-amount').textContent = shownAmount ? money(shownAmount) : (ch === 'QR' ? 'Monto abierto' : '$0.00');
      $('#pv-concept').textContent = concept.value || 'Concepto del cobro';
      $('#concept-count').textContent = `${concept.value.length}/40`;
    };
    amount.addEventListener('input', () => { amount.value = amount.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1').replace(/(\.\d{2}).+/, '$1'); sync(); });
    amount.addEventListener('blur', () => { if (amount.value) amount.value = parseAmount().toFixed(2); });
    f.phone_number.addEventListener('input', () => { f.phone_number.value = f.phone_number.value.replace(/\D/g, '').slice(0, 10); sync(); });
    concept.addEventListener('input', sync);
    $$('input[name=channel]', f).forEach(r => r.addEventListener('change', sync));

    /* Selección de producto: al elegir uno se bloquea el monto con su precio; al volver a "Monto libre" se restauran los valores tecleados */
    const selectProduct = id => {
      const product = productById.get(id) || null;
      if (product && !selectedProduct) { freeAmountText = amount.value; freeConceptText = concept.value; }
      if (!product && selectedProduct) { amount.value = freeAmountText; concept.value = freeConceptText; }
      selectedProduct = product;
      amount.readOnly = Boolean(product);
      concept.readOnly = Boolean(product); /* el servidor usa el nombre del producto como concepto */
      if (product) {
        amount.value = Number(product.price).toFixed(2);
        concept.value = product.name.slice(0, 40);
      }
      sync();
    };
    productSelect.addEventListener('change', () => selectProduct(productSelect.value));
    api('/api/products', { params: { only_active: 'true' } }).then(list => {
      list.forEach(p => {
        const id = String(p.id);
        productById.set(id, p);
        productSelect.append(new Option(`${p.name} · ${money(p.price)}`, id));
      });
    }).catch(() => {
      productHint.textContent = 'No se pudo cargar el catálogo de productos. Puedes cobrar con monto libre.';
      productHint.hidden = false;
    });

    /* Precarga desde enlaces del asistente: ?monto=0.01&concepto=... (solo aplica al monto libre) */
    const qs = new URLSearchParams(location.search);
    if (/^\d+(\.\d{1,2})?$/.test(qs.get('monto') || '')) amount.value = Number(qs.get('monto')).toFixed(2);
    if (qs.get('concepto')) concept.value = qs.get('concepto').slice(0, 40);
    sync();

    f.addEventListener('submit', async e => {
      e.preventDefault();
      const err = $('#form-error'); err.hidden = true;
      const body = {
        channel: f.channel.value,
        product_id: selectedProduct ? Number(selectedProduct.id) : null,
        amount: selectedProduct ? null : parseAmount().toFixed(2),
        concept: concept.value.trim(),
        expiration_minutes: Number(f.expiration_minutes.value),
        phone_number: f.channel.value === 'PN' ? f.phone_number.value : null,
        customer_name: f.customer_name.value.trim() || null,
        customer_email: f.customer_email.value.trim() || null,
        reference: f.reference.value.trim() || null,
      };
      if (maxAmount && effectiveAmount() > maxAmount) {
        err.textContent = `En plug and play el monto máximo por cobro es ${money(maxAmount)}.`;
        err.hidden = false; amount.focus(); return;
      }
      if (!body.concept) { err.textContent = 'Escribe un concepto para el cobro.'; err.hidden = false; concept.focus(); return; }
      const btn = $('#submit-btn');
      setLoading(btn, true, body.channel === 'PN' ? 'Enviando…' : 'Generando QR…');
      try {
        const c = await api('/api/charges', { method: 'POST', body });
        showCreated(c, c._status === 200);
      } catch (ex) {
        err.textContent = ex.message; err.hidden = false; setLoading(btn, false);
      }
    });
  },
});
