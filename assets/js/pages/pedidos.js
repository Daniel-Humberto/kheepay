/* Khee Pay · frontend · página: pedidos (Órdenes, miembros de Pages) */
'use strict';

Object.assign(Pages, {
  /* ---------------- Órdenes (F12) ---------------- */
  async pedidos() {
    const QTY_MIN = 1, QTY_MAX = 99, LINES_MAX = 20;
    const EXP_MIN = 1, EXP_MAX = 1440, EXP_DEFAULT = 15;
    const ORDER_STATUS = {
      PENDING: ['Pendiente', 'pending'], PAID: ['Pagada', 'paid'], EXPIRED: ['Vencida', 'expired'],
      CANCELLED: ['Cancelada', 'cancelled'],
    };
    const COLS = 6;
    const QTY_RE = /^\d+$/;
    let products = [];
    const orderStatus = s => { const [label, cls] = ORDER_STATUS[s] || [String(s ?? ''), 'cancelled']; return `<span class="badge badge-${cls}">${esc(label)}</span>`; };
    const toPrice = v => Number(v) || 0;
    const sumUnits = items => items.reduce((n, i) => n + i.qty, 0);
    const productSummary = items => {
      const shown = items.slice(0, 2).map(i => `${i.qty} × ${esc(i.name)}`).join(', ');
      const rest = items.length - 2;
      return shown + (rest > 0 ? ` y ${rest} más` : '');
    };
    const showError = (el, msg) => { el.textContent = msg; el.hidden = false; };
    const cobroLink = publicId => `cobro.php?id=${encodeURIComponent(publicId)}`;

    /* ----- Formulario: líneas de productos ----- */
    const form = $('#order-form');
    const linesBox = $('#order-lines');
    const preview = $('#order-preview');
    const errBox = $('#order-error');

    const readLines = () => $$('input[data-product-qty]', linesBox).map(input => ({
      productId: Number(input.dataset.productQty),
      price: toPrice(input.dataset.price),
      name: input.dataset.name,
      raw: input.value.trim(),
    }));
    const selectedLines = () => readLines().filter(l => l.raw !== '' && l.raw !== '0');

    const updatePreview = () => {
      const total = selectedLines().reduce((sum, l) => sum + l.price * Number(l.raw), 0);
      preview.textContent = money(total);
    };

    const renderLines = () => {
      linesBox.innerHTML = products.length
        ? products.map(p => `<label class="order-line">
            <span class="order-line-name"><b>${esc(p.name)}</b> <span class="muted">${money(p.price)}</span></span>
            <input type="number" inputmode="numeric" min="0" max="${QTY_MAX}" step="1" value="0"
              aria-label="Cantidad de ${esc(p.name)}" data-product-qty="${esc(p.id)}"
              data-price="${esc(toPrice(p.price))}" data-name="${esc(p.name)}">
          </label>`).join('')
        : '<p class="muted">No tienes productos activos. Activa o agrega productos en <a href="catalogo.php">Tu catálogo</a>.</p>';
      $$('input[data-product-qty]', linesBox).forEach(i => i.addEventListener('input', updatePreview));
      updatePreview();
    };

    /* Valida y devuelve { items, total, units, customer, channel, expiration } o lanza un Error con el mensaje al usuario */
    const buildOrder = () => {
      const lines = selectedLines();
      if (!lines.length) throw new Error('Agrega al menos un producto con cantidad mayor que 0.');
      if (lines.length > LINES_MAX) throw new Error(`Una orden puede tener máximo ${LINES_MAX} productos distintos.`);
      const bad = lines.find(l => !QTY_RE.test(l.raw) || Number(l.raw) < QTY_MIN || Number(l.raw) > QTY_MAX);
      if (bad) throw new Error(`La cantidad de ${bad.name} debe ser un número entero entre ${QTY_MIN} y ${QTY_MAX}.`);
      const expRaw = form.elements.namedItem('expiration_minutes').value.trim();
      const expiration = Number(expRaw);
      if (!QTY_RE.test(expRaw) || expiration < EXP_MIN || expiration > EXP_MAX) {
        throw new Error(`La vigencia debe ser un número entero de ${EXP_MIN} a ${EXP_MAX} minutos.`);
      }
      const items = lines.map(l => ({ product_id: l.productId, qty: Number(l.raw) }));
      const total = lines.reduce((sum, l) => sum + l.price * Number(l.raw), 0);
      const customer = form.elements.namedItem('customer_name').value.trim();
      const channel = form.elements.namedItem('channel').value;
      return { items, total, units: sumUnits(items), customer, channel, expiration };
    };

    const resetForm = () => {
      form.reset();
      form.elements.namedItem('expiration_minutes').value = String(EXP_DEFAULT);
      renderLines();
    };

    const setFormOpen = open => {
      form.hidden = !open;
      $('#order-new-btn').setAttribute('aria-expanded', String(open));
      if (open) { renderLines(); form.elements.namedItem('customer_name').focus(); }
    };

    const showResult = (created, total) => {
      const box = $('#order-result');
      const link = created?.charge_public_id
        ? ` <a class="btn btn-accent btn-sm" href="${esc(cobroLink(created.charge_public_id))}">Abrir cobro →</a>`
        : '';
      box.innerHTML = `<p><b>Orden creada.</b> Cobro por ${money(total)}.${link}</p>`;
      box.hidden = false;
    };

    const submitOrder = async e => {
      e.preventDefault();
      errBox.hidden = true;
      let order;
      try { order = buildOrder(); }
      catch (ex) { return showError(errBox, ex.message); }
      const question = `Crear cobro por ${money(order.total)} por ${order.units} productos. ¿Continuar?`;
      if (!await confirmDialog({ title: 'Crear cobro', message: question, confirmText: 'Crear cobro' })) return;
      const btn = $('#order-submit');
      setLoading(btn, true, 'Creando…');
      const body = {
        items: order.items,
        channel: order.channel,
        expiration_minutes: order.expiration,
        ...(order.customer ? { customer_name: order.customer } : {}),
      };
      try {
        const created = await api('/api/orders', { method: 'POST', body });
        showResult(created, order.total);
        resetForm();
        setFormOpen(false);
        toast('Orden creada');
        loadOrders();
      } catch (ex) {
        showError(errBox, ex.message);
      } finally {
        setLoading(btn, false);
      }
    };

    /* ----- Tabla de órdenes ----- */
    const orderRow = o => {
      const items = o.items || [];
      return `<tr>
        <td>${esc(fmtDate(o.created_at))}</td>
        <td>${o.customer_name ? esc(o.customer_name) : '—'}</td>
        <td>${items.length ? productSummary(items) : '—'}</td>
        <td class="num">${money(o.total)}</td>
        <td>${orderStatus(o.status)}</td>
        <td class="num"><div class="row-actions">
          <button class="btn btn-ghost btn-sm" type="button" data-view="${esc(o.id)}">Ver</button>
        </div></td>
      </tr>`;
    };

    const bindTable = () => {
      $$('#orders [data-view]').forEach(b => b.addEventListener('click', () => showDetail(b.dataset.view, b)));
      $$('#orders [data-retry]').forEach(b => b.addEventListener('click', loadOrders));
    };

    const loadOrders = async () => {
      const tbody = $('#orders');
      tbody.innerHTML = stateRow(COLS, 'loading', 'Cargando…');
      try {
        const list = await api('/api/orders');
        tbody.innerHTML = list.length
          ? list.map(orderRow).join('')
          : stateRow(COLS, 'empty', 'Aún no hay órdenes. Crea la primera con Nueva orden.');
      } catch (ex) {
        tbody.innerHTML = stateRow(COLS, 'error', esc(ex.message), { retry: true });
      }
      bindTable();
    };

    /* ----- Detalle de una orden ----- */
    const detailBox = $('#order-detail');
    const detailLine = i => `<li><span>${i.qty} × ${esc(i.name)}</span>
      <span class="muted">${money(i.unit_price)} c/u</span></li>`;

    const showDetail = async (id, btn) => {
      setLoading(btn, true, 'Cargando…');
      try {
        const o = await api(`/api/orders/${encodeURIComponent(id)}`);
        const items = o.items || [];
        detailBox.innerHTML = `<header class="card-head"><div><h3>Detalle de la orden</h3>
            <p class="muted">${esc(fmtDate(o.created_at))} · ${o.customer_name ? esc(o.customer_name) : 'Sin nombre de cliente'}</p></div>
            <button class="btn btn-ghost btn-sm" type="button" data-detail-close>Cerrar</button></header>
          <p>${orderStatus(o.status)} <b class="order-detail-total">${money(o.total)}</b></p>
          <ul class="order-detail-items">${items.map(detailLine).join('') || '<li class="muted">Sin productos</li>'}</ul>
          ${o.charge_public_id ? `<a class="btn btn-accent btn-sm" href="${esc(cobroLink(o.charge_public_id))}">Abrir cobro →</a>` : ''}`;
        detailBox.hidden = false;
        detailBox.querySelector('[data-detail-close]').addEventListener('click', () => { detailBox.hidden = true; });
      } catch (ex) {
        toast(ex.message, 'err');
      } finally {
        setLoading(btn, false);
      }
    };

    /* ----- Arranque ----- */
    $('#order-new-btn').addEventListener('click', () => setFormOpen(form.hidden));
    $('#order-cancel').addEventListener('click', () => setFormOpen(false));
    form.addEventListener('submit', submitOrder);
    form.elements.namedItem('expiration_minutes').value = String(EXP_DEFAULT);

    try {
      products = await api('/api/products', { params: { only_active: 'true' } });
    } catch (ex) {
      linesBox.innerHTML = `<p class="alert alert-error">${esc(ex.message)}</p>`;
    }
    await loadOrders();
  },
});
