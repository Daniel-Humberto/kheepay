'use strict';
// Carrito simple de la tienda pública. El total mostrado es solo informativo: el servidor recalcula con su catálogo.
(() => {
  const MAX_QTY = 20;
  const MAX_LINES = 20;
  const NOTE_MAX = 200;
  const PAY_LINK_RE = /^pagar\.php\?t=[A-Za-z0-9_-]+$/;

  const cartEl = document.getElementById('cart');
  if (!cartEl) return;

  const $ = id => document.getElementById(id);
  const linesEl = $('cart-lines');
  const emptyEl = $('cart-empty');
  const totalEl = $('cart-total');
  const formEl = $('cart-form');
  const noteEl = $('cart-note');
  const submitEl = $('cart-submit');
  const msgEl = $('cart-msg');
  const endpoint = cartEl.dataset.endpoint;
  const money = value => new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(value);

  let lines = [];   // [{ id, name, price, qty }]; cada cambio crea un arreglo nuevo
  let busy = false;

  const setMessage = text => { msgEl.textContent = text; };

  const lineTotal = line => Math.round(line.price * line.qty * 100) / 100;

  const cartTotal = () => lines.reduce((sum, line) => sum + lineTotal(line), 0);

  const BUTTON_LABELS = {
    inc: { text: '+', aria: 'Aumentar' },
    dec: { text: '−', aria: 'Quitar uno de' },
    remove: { text: 'Eliminar', aria: 'Eliminar' },
  };

  const button = (action, line) => {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.textContent = BUTTON_LABELS[action].text;
    btn.dataset.action = action;
    btn.dataset.id = String(line.id);
    btn.setAttribute('aria-label', `${BUTTON_LABELS[action].aria} ${line.name}`);
    return btn;
  };

  const renderLine = line => {
    const item = document.createElement('li');
    item.className = 'cart-line';
    const name = document.createElement('span');
    name.className = 'cart-name';
    name.textContent = line.name;
    const qty = document.createElement('div');
    qty.className = 'qty';
    const count = document.createElement('span');
    count.textContent = String(line.qty);
    count.setAttribute('aria-label', `${line.qty} de ${line.name}`);
    qty.append(button('dec', line), count, button('inc', line));
    const amount = document.createElement('span');
    amount.className = 'cart-amount';
    amount.textContent = money(lineTotal(line));
    const remove = button('remove', line);
    remove.className = 'btn-remove';
    item.append(name, qty, amount, remove);
    return item;
  };

  const render = () => {
    linesEl.replaceChildren(...lines.map(renderLine));
    emptyEl.hidden = lines.length > 0;
    totalEl.textContent = money(cartTotal());
    submitEl.disabled = busy || lines.length === 0;
  };

  const setLines = next => {
    lines = next;
    render();
  };

  const addProduct = product => {
    const existing = lines.find(line => line.id === product.id);
    if (existing) {
      changeQty(product.id, 1);
      return;
    }
    if (lines.length >= MAX_LINES) {
      setMessage(`Tu pedido puede tener hasta ${MAX_LINES} productos distintos.`);
      return;
    }
    setMessage('');
    setLines([...lines, { ...product, qty: 1 }]);
  };

  const changeQty = (id, delta) => {
    setLines(lines.flatMap(line => {
      if (line.id !== id) return [line];
      const next = line.qty + delta;
      if (next < 1) return [];
      if (next > MAX_QTY) {
        setMessage(`Máximo ${MAX_QTY} piezas por producto.`);
        return [line];
      }
      setMessage('');
      return [{ ...line, qty: next }];
    }));
  };

  const removeProduct = id => setLines(lines.filter(line => line.id !== id));

  document.querySelectorAll('[data-add-id]').forEach(btn => {
    btn.addEventListener('click', () => addProduct({
      id: Number(btn.dataset.addId),
      name: btn.dataset.addName || '',
      price: Number(btn.dataset.addPrice),
    }));
  });

  linesEl.addEventListener('click', event => {
    const btn = event.target.closest('button[data-action]');
    if (!btn) return;
    const id = Number(btn.dataset.id);
    if (btn.dataset.action === 'inc') changeQty(id, 1);
    if (btn.dataset.action === 'dec') changeQty(id, -1);
    if (btn.dataset.action === 'remove') removeProduct(id);
  });

  const requestCheckout = async () => {
    const response = await fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify({
        items: lines.map(line => ({ product_id: line.id, qty: line.qty })),
        customer_note: noteEl.value.trim().slice(0, NOTE_MAX),
      }),
    });
    const data = await response.json().catch(() => ({}));
    if (!response.ok) {
      throw new Error(typeof data.detail === 'string' ? data.detail : 'No pudimos crear tu pedido. Intenta de nuevo.');
    }
    if (typeof data.pay_url !== 'string' || !PAY_LINK_RE.test(data.pay_url)) {
      throw new Error('No pudimos abrir el pago. Intenta de nuevo.');
    }
    return data.pay_url;
  };

  formEl.addEventListener('submit', async event => {
    event.preventDefault();
    if (busy || lines.length === 0) return;
    busy = true;
    render();
    setMessage('Creando tu pedido…');
    try {
      const payUrl = await requestCheckout();
      window.location.assign(payUrl);
    } catch (error) {
      setMessage(error.message);
      busy = false;
      render();
    }
  });

  render();
})();
