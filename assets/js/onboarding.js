/* Khee Pay · asistente "Conectar pey" (depende de app.js: api, toast, copy, setLoading, confirmDialog, money, $, $$) */
'use strict';

const Onboarding = (() => {
  const SECTIONS = ['pnp', 'choose', 'guide', 'key', 'clabe', 'webhook', 'ready'];
  const DONE_STEPS = { pnp: 0, choose: 0, guide: 0, key: 0, clabe: 1, webhook: 2, ready: 3 };
  const POLL_MS = 5000;
  const REFRESH_TRIES = 10;          // 10 x 3 s = 30 s máximo esperando la activación
  const REFRESH_MS = 3000;
  const CLABE_LENGTH = 18;
  const TEST_CLABE_FALLBACK = '012180015826225713';
  const CAMINO = new URLSearchParams(location.search).get('camino'); // 'tengo' | 'guia' | null

  let state = null;
  let biz = null;
  let pollTimer = null;
  let clabeSkipped = false;          // el usuario eligió continuar con la CLABE aún en revisión

  const sleep = ms => new Promise(r => setTimeout(r, ms));
  const testClabe = () => state?.test_clabe || TEST_CLABE_FALLBACK;

  /* Mensajes de error en español sencillo: nunca se muestra texto técnico crudo */
  function friendly(e, fallback) {
    const m = String(e?.message || '').trim();
    if (/codi not enabled/i.test(m)) return 'Tu cuenta de pey todavía no tiene CoDi habilitado. Actívalo en el portal de pey o usa la CLABE de prueba.';
    if (!m || /^[[{<]/.test(m) || /traceback|exception|undefined|\bHTTP \d{3}\b/i.test(m)) return fallback;
    return m;
  }

  /* ---------- Navegación entre secciones ---------- */
  function show(name, { focus = true } = {}) {
    SECTIONS.forEach(s => { $(`#ob-${s}`).hidden = s !== name; });
    const done = DONE_STEPS[name];
    $('#ob-progress').hidden = name === 'pnp';
    $$('#ob-progress li').forEach((li, i) => {
      const complete = i < done || (name === 'ready' && i === 3 && state?.webhook_verified_at);
      li.classList.toggle('done', Boolean(complete));
      if (!complete && i === done) li.setAttribute('aria-current', 'step'); else li.removeAttribute('aria-current');
    });
    if (name === 'clabe') setClabeView('opts');
    if (!focus) return;
    if (name === 'key') { $('#api-key').focus(); return; }
    if (name === 'webhook') { $('#webhook-secret').focus(); return; }
    const h = $(`#ob-${name} h2`);
    if (h) { h.tabIndex = -1; h.focus(); }
  }

  const clabeDone = b => Boolean(b) && (b.codi_status === 'ACTIVE'
    || (Boolean(b.pey_bank_account_id) && ['PENDING', 'PROCESSING'].includes(b.codi_status)));

  async function loadBiz() {
    try { biz = await api('/api/business'); } catch { biz = null; }
    return biz;
  }

  async function nextSection(s) {
    if (s.connection_mode === 'plug_and_play') return 'pnp';
    if (s.status === 'needs_key') return CAMINO === 'tengo' ? 'key' : CAMINO === 'guia' ? 'guide' : 'choose';
    await loadBiz();
    renderBiz();
    if (biz && !clabeSkipped && !clabeDone(biz)) return 'clabe';
    return s.status === 'needs_webhook' ? 'webhook' : 'ready';
  }

  /* ---------- Pintado ---------- */
  function render(s) {
    state = s;
    $('#ob-mock').hidden = s.pey_mode !== 'mock';
    $$('[data-portal]').forEach(a => { a.href = s.portal[a.dataset.portal]; });
    $('#pnp-clabe').textContent = s.test_clabe || '';
    $('#pnp-max').textContent = Number(s.max_amount) > 0 ? money(s.max_amount) : '—';
    const canReturn = s.connection_mode !== 'plug_and_play' && Boolean(s.plug_and_play_available);
    $$('[data-pnp-card]').forEach(c => { c.hidden = !canReturn; });
    $$('[data-back-pnp]').forEach(el => { el.hidden = !canReturn; });
    if (s.webhook_url) $('#webhook-url').value = s.webhook_url;
    $('#tech-webhook').textContent = s.webhook_url || '—';
    $('#tech-state').textContent = JSON.stringify(s, null, 2);
    $('#key-chip').textContent = s.api_key_last4 ? `API key ••••${s.api_key_last4}` : '';
    $('#ready-key').textContent = s.api_key_last4 ? `••••${s.api_key_last4}` : '';
    const ev = $('#ready-event');
    ev.classList.toggle('ok', Boolean(s.webhook_verified_at));
    ev.textContent = s.webhook_verified_at
      ? `Primer aviso de pey recibido el ${fmtDate(s.webhook_verified_at)}: la conexión funciona.`
      : 'Esperando el primer aviso de pey: se confirma solo con tu primer cobro.';
  }

  function renderBiz() {
    $('#tech-api').textContent = biz?.api_base_url || location.origin;
    $('#ready-test-alert').hidden = !isTestAccount(biz, state?.test_clabe);
    const li = $('#ready-clabe');
    const active = biz?.codi_status === 'ACTIVE';
    li.classList.toggle('ok', active);
    if (active) li.textContent = `CLABE activa: ${biz.bank_name || 'cuenta'} ${biz.clabe_masked || ''}`.trim();
    else if (biz?.pey_bank_account_id) li.textContent = 'Tu CLABE está en revisión de Banxico (hasta 5 días hábiles). Mientras tanto puedes probar con la CLABE de prueba de pey.';
    else li.textContent = 'Todavía no hay una CLABE registrada: sin ella no se pueden crear cobros reales.';
  }

  function pollUntilVerified() {
    clearInterval(pollTimer);
    if (state.status !== 'ready' || state.webhook_verified_at) return;
    pollTimer = setInterval(async () => {
      try {
        const s = await api('/api/onboarding');
        render(s);
        if (s.webhook_verified_at) {
          clearInterval(pollTimer);
          toast('¡pey ya nos avisó! La conexión funciona');
          if (!$('#ob-ready').hidden) show('ready', { focus: false });
        }
      } catch { clearInterval(pollTimer); }
    }, POLL_MS);
  }

  /* ---------- Paso 1 y 3: llave y webhook ---------- */
  async function submit(form, btn, errBox, path, body, okMsg, loadingText, fallback) {
    errBox.hidden = true;
    setLoading(btn, true, loadingText);
    try {
      const s = await api(path, { method: 'POST', body });
      form.reset();
      render(s);
      toast(okMsg);
      show(await nextSection(s));
      pollUntilVerified();
    } catch (e) {
      errBox.textContent = friendly(e, fallback);
      errBox.hidden = false;
    } finally {
      setLoading(btn, false);
    }
  }

  /* ---------- Paso 2: CLABE ---------- */
  function setClabeView(view) {
    $('#clabe-opts').hidden = view !== 'opts';
    $('#clabe-form').hidden = view !== 'form';
    $('#clabe-wait').hidden = view !== 'wait';
    $('#clabe-result').hidden = view !== 'result';
    $('#clabe-error').hidden = true;
    $('#clabe-global-error').hidden = true;
    if (view === 'form') $('#clabe-form').alias.focus();
  }

  function clabeCheck(digits) {
    if (digits.length !== CLABE_LENGTH) return { ok: false, text: `${digits.length}/${CLABE_LENGTH}` };
    const w = [3, 7, 1];
    let sum = 0;
    for (let i = 0; i < CLABE_LENGTH - 1; i++) sum += (Number(digits[i]) * w[i % 3]) % 10;
    const ok = (10 - sum % 10) % 10 === Number(digits[CLABE_LENGTH - 1]);
    return { ok, text: ok ? '✓ CLABE válida' : '✗ Revisa los dígitos: no parece una CLABE válida' };
  }

  async function advanceFromClabe() {
    clabeSkipped = true;
    show(await nextSection(state));
    pollUntilVerified();
  }

  function finishClabe(b, isTest) {
    if (b?.codi_status === 'ACTIVE') {
      toast('Tu CLABE está activa');
      advanceFromClabe();
      return;
    }
    if (b?.codi_status === 'ERROR') {
      setClabeView(isTest ? 'opts' : 'form');
      const box = isTest ? $('#clabe-global-error') : $('#clabe-error');
      box.textContent = friendly({ message: b.codi_error }, 'pey no pudo activar esta CLABE. Revisa los datos o usa la CLABE de prueba.');
      box.hidden = false;
      return;
    }
    $('#clabe-result-text').textContent = isTest
      ? 'Tu CLABE de prueba tarda un poco más de lo normal en activarse. Puedes continuar: se activará sola y te avisaremos aquí.'
      : 'Tu CLABE quedó registrada. Banxico la activa en hasta 5 días hábiles; mientras tanto puedes probar con la CLABE de prueba de pey.';
    $('#clabe-use-test').hidden = isTest;
    setClabeView('result');
  }

  async function registerClabe(body, isTest) {
    setClabeView('wait');
    $('#clabe-wait-title').textContent = isTest ? 'Activando la CLABE de prueba…' : 'Registrando tu CLABE…';
    let b;
    try {
      b = await api('/api/business/bank-account', { method: 'POST', body });
      biz = b;
    } catch (e) {
      setClabeView(isTest ? 'opts' : 'form');
      const box = isTest ? $('#clabe-global-error') : $('#clabe-error');
      box.textContent = friendly(e, 'No pudimos registrar la CLABE. Revisa los datos e inténtalo de nuevo.');
      box.hidden = false;
      return;
    }
    for (let i = 0; i < REFRESH_TRIES && b?.codi_status !== 'ACTIVE' && b?.codi_status !== 'ERROR'; i++) {
      await sleep(REFRESH_MS);
      try { b = await api('/api/business/bank-account/refresh', { method: 'POST', body: {} }); biz = b; }
      catch { break; }           // la cuenta ya quedó registrada: se trata como "en revisión"
    }
    renderBiz();
    finishClabe(b, isTest);
  }

  async function useTestClabe() {
    const ok = await confirmDialog({
      title: '¿Usar la CLABE de prueba de pey?',
      message: 'SOLO para validar que la plataforma funciona. Los cobros serán REALES y el dinero llega a una cuenta de prueba de pey: NO se reembolsa. Cobra solo centavos. Después puedes registrar tu propia CLABE.',
      confirmText: 'Usar CLABE de prueba',
      danger: true,
      requireCheck: 'Entiendo que no hay reembolso',
    });
    if (ok) registerClabe({ alias: 'Khee Pay prueba', holder: 'Khee Pay Prueba', clabe: testClabe() }, true);
  }

  function bindClabe() {
    const f = $('#clabe-form');
    $('#clabe-test-btn').addEventListener('click', useTestClabe);
    $('#clabe-use-test').addEventListener('click', useTestClabe);
    $('#clabe-own-btn').addEventListener('click', () => setClabeView('form'));
    $('#clabe-back').addEventListener('click', () => setClabeView('opts'));
    $('#clabe-continue').addEventListener('click', advanceFromClabe);
    f.clabe.addEventListener('input', e => {
      const d = e.target.value.replace(/\D/g, '').slice(0, CLABE_LENGTH);
      e.target.value = d.replace(/(\d{3})(\d{0,3})(\d{0,11})(\d{0,1})/, (m, a, b, c, x) => [a, b, c, x].filter(Boolean).join(' '));
      const r = clabeCheck(d);
      const info = $('#clabe-info');
      info.textContent = r.text;
      info.style.color = d.length === CLABE_LENGTH ? (r.ok ? 'var(--green)' : 'var(--red)') : '';
    });
    f.addEventListener('submit', e => {
      e.preventDefault();
      const err = $('#clabe-error');
      const digits = f.clabe.value.replace(/\D/g, '');
      const alias = f.alias.value.trim();
      const holder = f.holder.value.trim();
      const fail = (msg, field) => { err.textContent = msg; err.hidden = false; field.focus(); };
      err.hidden = true;
      if (!alias) return fail('Ponle un nombre a la cuenta para reconocerla.', f.alias);
      if (holder.length < 2) return fail('Escribe el nombre del titular de la cuenta.', f.holder);
      if (!clabeCheck(digits).ok) return fail('La CLABE debe tener 18 dígitos válidos. Revísala en tu app del banco.', f.clabe);
      registerClabe({ alias, holder, clabe: digits }, false);
    });
  }

  /* ---------- Cambio de modo (demo <-> cuenta propia) ---------- */
  async function switchMode(mode, btn, okMsg) {
    setLoading(btn, true, 'Cambiando…');
    try {
      let s = await api('/api/onboarding/connection', { method: 'POST', body: { mode } });
      if (!s || !s.status) s = await api('/api/onboarding');
      clabeSkipped = false;
      render(s);
      toast(okMsg);
      show(await nextSection(s));
      pollUntilVerified();
    } catch (e) {
      toast(friendly(e, 'No pudimos cambiar la conexión. Inténtalo de nuevo.'), 'err');
    } finally {
      setLoading(btn, false);
    }
  }

  function bind() {
    $$('[data-go]').forEach(b => b.addEventListener('click', () => show(b.dataset.go)));
    $('#pnp-to-own').addEventListener('click', e => switchMode('own', e.currentTarget, 'Ahora conectarás tu propia cuenta de pey'));
    $$('[data-action="to-pnp"]').forEach(b => b.addEventListener('click', async e => {
      const btn = e.currentTarget;
      const ok = await confirmDialog({
        title: '¿Usar la demo con cuenta compartida?',
        message: 'SOLO para validar la plataforma. Los cobros son REALES, van a la CLABE de prueba compartida de pey, con tope por cobro, y el dinero NO se reembolsa.',
        confirmText: 'Entiendo, usar la demo',
      });
      if (ok) switchMode('plug_and_play', btn, 'Demo con cuenta compartida activada');
    }));
    $('#pnp-copy').addEventListener('click', () => copy(state.test_clabe, 'CLABE de prueba copiada'));
    $('#copy-url').addEventListener('click', () => copy($('#webhook-url').value, 'Dirección copiada'));
    $('#ob-key').addEventListener('submit', e => {
      e.preventDefault();
      submit(e.target, $('#key-btn'), $('#key-error'), '/api/onboarding/pey-key',
        { api_key: $('#api-key').value.trim() },
        state?.pey_mode === 'mock' ? 'API key guardada (modo demo: no se validó con pey)' : 'API key validada con pey',
        'Validando con pey…', 'No pudimos validar tu llave. Revisa que esté completa y vuelve a intentarlo.');
    });
    $('#ob-webhook').addEventListener('submit', e => {
      e.preventDefault();
      submit(e.target, $('#webhook-btn'), $('#webhook-error'), '/api/onboarding/webhook-secret',
        { secret: $('#webhook-secret').value.trim() }, 'Avisos de pago guardados',
        'Guardando…', 'No pudimos guardar el secreto. Revisa que empiece con whsec_ y esté completo.');
    });
    bindClabe();
  }

  async function init() {
    bind();
    try {
      render(await api('/api/onboarding'));
      show(await nextSection(state), { focus: false });
      pollUntilVerified();
    } catch (e) { toast(friendly(e, 'No pudimos cargar el asistente. Recarga la página.'), 'err'); }
  }

  return { init };
})();
