'use strict';
(() => {
  const $ = s => document.querySelector(s);
  const root = $('#pay');
  const token = root.dataset.token;
  const money = v => new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(Number(v || 0));
  const embedded = document.body.classList.contains('embed');
  if (matchMedia('(pointer: coarse)').matches) document.body.classList.add('touch');

  let data = null, timer = null, tick = null;

  const api = async (a = '', opts = {}) => {
    const r = await fetch(`pay-api.php?t=${encodeURIComponent(token)}${a ? '&a=' + a : ''}`, opts);
    const j = await r.json().catch(() => ({}));
    if (!r.ok) throw new Error(j.detail || 'No se pudo cargar el cobro');
    return j;
  };

  const notifyParent = status => {
    if (window.parent !== window) window.parent.postMessage({ source: 'khee-pay', status, folio: data?.folio }, '*');
  };

  const show = status => {
    const pending = status === 'PENDING';
    const paid = ['PAID', 'LATE_PAID', 'IN_REVIEW'].includes(status);
    $('#state-pending').hidden = !pending;
    $('#state-paid').hidden = !paid;
    $('#state-void').hidden = pending || paid;
    if (paid) {
      clearInterval(tick); clearTimeout(timer);
      $('#paid-detail').textContent = `Se recibieron ${money(data.paid_amount || data.amount)} por SPEI. Puedes cerrar esta ventana.`;
      notifyParent('paid');
    } else if (!pending) {
      clearInterval(tick); clearTimeout(timer);
      $('#void-title').textContent = status === 'CANCELLED' ? 'Este cobro fue cancelado' : 'Este cobro venció';
      notifyParent(status.toLowerCase());
    }
  };

  const countdown = () => {
    clearInterval(tick);
    if (!data.expires_at) { $('#timer').textContent = ''; return; }
    const end = new Date(data.expires_at).getTime();
    const upd = () => {
      const s = Math.max(0, Math.floor((end - Date.now()) / 1000));
      const m = Math.floor(s / 60), ss = s % 60;
      $('#timer').textContent = `· ${m}:${String(ss).padStart(2, '0')}`;
      if (!s) { clearInterval(tick); poll(); }
    };
    upd(); tick = setInterval(upd, 1000);
  };

  const poll = async () => {
    clearTimeout(timer);
    try {
      const s = await api('status');
      if (s.status !== data.status) { data = { ...data, ...s }; show(s.status); }
    } catch { /* reintenta */ }
    if (data.status === 'PENDING') timer = setTimeout(poll, document.hidden ? 8000 : 3000);
  };

  const load = async () => {
    try {
      data = await api();
    } catch (e) {
      $('#biz-name').textContent = 'Link de pago';
      $('#state-pending').hidden = true; $('#state-void').hidden = false;
      $('#void-title').textContent = 'No encontramos este cobro'; $('#void-text').textContent = e.message;
      $('#amount').textContent = '—';
      return;
    }
    document.title = `Pagar ${Number(data.amount) ? money(data.amount) : ''} · ${data.business}`;
    if (data.is_test && !$('#test-strip')) {
      const strip = document.createElement('div');
      strip.id = 'test-strip'; strip.className = 'test-strip'; strip.setAttribute('role', 'alert');
      strip.innerHTML = '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M12 2 1 21h22L12 2Zm1 15h-2v-2h2v2Zm0-4h-2V9h2v4Z"/></svg><span><b>Cobro de prueba:</b> este pago NO se reembolsa</span>';
      document.body.prepend(strip);
    }
    $('#biz-name').textContent = data.business;
    $('#biz-avatar').textContent = (data.business || '·').trim().charAt(0).toUpperCase();
    $('#biz-ref').textContent = data.reference ? `Pedido ${data.reference}` : data.folio;
    $('#amount').textContent = Number(data.amount) ? money(data.amount) : 'Monto libre';
    $('#concept').textContent = data.concept || '';
    $('#folio').textContent = data.folio;
    if (data.qr_image) $('#qr-box').innerHTML = `<img src="${data.qr_image}" alt="Código QR CoDi para pagar">`;
    else $('#qr-box').hidden = true;
    if (!data.can_request_push) { $('#push-form').hidden = true; document.querySelector('.divider').hidden = true; }
    if (data.push_phone_masked) $('#wait-text').textContent = `Solicitud enviada a ${data.push_phone_masked}`;
    show(data.status);
    if (data.status === 'PENDING') { countdown(); timer = setTimeout(poll, 3000); }
  };

  $('#phone').addEventListener('input', e => {
    const d = e.target.value.replace(/\D/g, '').slice(0, 10);
    e.target.value = d.replace(/(\d{2})(\d{0,4})(\d{0,4})/, (m, a, b, c) => [a, b, c].filter(Boolean).join(' '));
  });

  $('#push-form').addEventListener('submit', async e => {
    e.preventDefault();
    const phone = $('#phone').value.replace(/\D/g, '');
    const msg = $('#push-msg'); msg.hidden = false; msg.className = 'push-msg';
    if (phone.length !== 10) { msg.textContent = 'Escribe tu celular a 10 dígitos, sin +52.'; msg.classList.add('err'); return; }
    const btn = $('#push-btn'); btn.disabled = true; btn.textContent = 'Enviando…';
    try {
      const r = await api('push', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ phone }) });
      msg.textContent = `Listo. Abre la app de tu banco y autoriza el cobro (enviado a ${r.push_phone_masked}).`;
      $('#wait-text').textContent = 'Esperando tu autorización';
      btn.textContent = 'Reenviar';
    } catch (ex) {
      msg.textContent = ex.message; msg.classList.add('err'); btn.textContent = 'Enviar';
    }
    btn.disabled = false;
  });

  if (embedded) new ResizeObserver(() => window.parent.postMessage({ source: 'khee-pay', height: document.body.scrollHeight }, '*')).observe(document.body);
  load();
})();
