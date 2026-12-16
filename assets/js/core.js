/* Khee Pay · frontend */
'use strict';

const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';
const $ = (s, el = document) => el.querySelector(s);
const $$ = (s, el = document) => [...el.querySelectorAll(s)];

const fmtMXN = new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' });
const money = v => fmtMXN.format(Number(v || 0));
const fmtDate = v => v ? new Date(v).toLocaleString('es-MX', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '—';
const fmtShort = v => v ? new Date(v).toLocaleString('es-MX', { day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' }) : '—';
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const maskClabe = c => c ? '•••• ' + String(c).slice(-4) : '—';

const WARN_SVG = '<svg class="warn-ico" viewBox="0 0 24 24" aria-hidden="true" width="18" height="18"><path fill="currentColor" d="M12 2 1 21h22L12 2Zm1 15h-2v-2h2v2Zm0-4h-2V9h2v4Z"/></svg>';
const TEST_CLABE_LAST4_LEN = 4;
/* is_test_account manda; si el backend aún no lo envía, se infiere por los últimos 4 dígitos de la CLABE de prueba */
const isTestAccount = (o, testClabe) => {
  if (typeof o?.is_test_account === 'boolean') return o.is_test_account;
  if (o?.connection_mode === 'plug_and_play') return true;
  const tail = String(testClabe || '').slice(-TEST_CLABE_LAST4_LEN);
  return Boolean(tail) && (o?.clabe_last4 === tail || String(o?.clabe_masked || '').endsWith(tail));
};
const testTag = c => c?.is_test ? `<span class="tag-test">${WARN_SVG}Prueba · no reembolsable</span>` : '';

const STATUS = {
  PENDING: ['Pendiente', 'pending'], PAID: ['Pagado', 'paid'], EXPIRED: ['Vencido', 'expired'],
  CANCELLED: ['Cancelado', 'cancelled'], ERROR: ['Error', 'error'],
  LATE_PAID: ['Pago tardío', 'late'], IN_REVIEW: ['En revisión', 'review'],
};
const EVENTS = {
  created: ['Cobro creado', 'qr'], shown: ['Cliente abrió el link', 'eye'], push_sent: ['Solicitud enviada al celular', 'phone'],
  paid: ['Pago recibido', 'ok'], late_paid: ['Pago tardío recibido', 'warn'], review: ['Enviado a revisión', 'warn'],
  notified: ['Aviso entregado a tu sistema', 'bell'], notify_failed: ['Aviso a tu sistema falló', 'err'],
  expired: ['Cobro vencido', 'clock'], cancelled: ['Cobro cancelado', 'err'], verified: ['Verificado con pey', 'ok'],
};
const badge = s => { const [l, c] = STATUS[s] || [s, 'cancelled']; return `<span class="badge badge-${c}">${l}</span>`; };
const channel = c => c === 'PN' ? '<span class="chip">Notificación</span>' : '<span class="chip chip-qr">QR</span>';

const BANKS = {
  '40002': 'Banamex', '40012': 'BBVA', '40014': 'Santander', '40021': 'HSBC', '40030': 'BanBajío', '40036': 'Inbursa',
  '40044': 'Scotiabank', '40058': 'Banregio', '40072': 'Banorte', '40127': 'Banco Azteca', '40137': 'BanCoppel',
  '90646': 'STP', '90638': 'Nu México', '90722': 'Mercado Pago', '90684': 'Transfer', '40130': 'Compartamos',
};
const bank = code => code ? (BANKS[String(code)] || `Banco ${code}`) : '—';

async function api(path, { method = 'GET', body, params } = {}) {
  const q = new URLSearchParams({ path, ...(params || {}) });
  const res = await fetch('api.php?' + q.toString(), {
    method,
    headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': CSRF },
    body: body !== undefined ? JSON.stringify(body) : undefined,
    credentials: 'same-origin',
  });
  let data = null;
  try { data = await res.json(); } catch { /* vacío */ }
  if (res.status === 401) { location.href = 'login.php?expired=1'; throw new Error('Sesión expirada'); }
  if (!res.ok) throw new Error((data && (typeof data.detail === 'string' ? data.detail : JSON.stringify(data.detail))) || `Error ${res.status}`);
  if (data && typeof data === 'object' && !Array.isArray(data)) Object.defineProperty(data, '_status', { value: res.status });
  return data;
}

function apiUrl(path, params = {}) {
  return 'api.php?' + new URLSearchParams({ path, ...params }).toString();
}

function toast(msg, type = 'ok') {
  const t = document.createElement('div');
  t.className = `toast toast-${type}`;
  t.textContent = msg;
  $('#toasts').appendChild(t);
  setTimeout(() => t.classList.add('out'), 3200);
  setTimeout(() => t.remove(), 3600);
}

async function copy(text, label = 'Copiado') {
  try { await navigator.clipboard.writeText(text); toast(label); } catch { toast('No se pudo copiar', 'err'); }
}

function setLoading(btn, on, text) {
  if (!btn) return;
  if (on) { btn.dataset.text = btn.textContent; btn.textContent = text || 'Procesando…'; btn.disabled = true; }
  else { btn.textContent = btn.dataset.text || btn.textContent; btn.disabled = false; }
}

/* ---------- Diálogos modales accesibles (sustituyen a los diálogos nativos de confirmación y entrada) ----------
   Foco al primer control, Escape cierra, el foco vuelve al disparador y el texto de cada botón es configurable. */
let dialogSeq = 0;
function openDialog({ title, message = '', confirmText = 'Aceptar', cancelText = 'Cancelar', danger = false, requireCheck = '', field = null }) {
  const id = `dlg-${++dialogSeq}`;
  const trigger = document.activeElement;
  const fieldHTML = field ? `<label class="field dlg-field"><span>${esc(field.label)}</span>
      <input name="dlg-value" type="${field.type === 'password' ? 'password' : 'text'}" value="${esc(field.value ?? '')}"
        autocomplete="${field.type === 'password' ? 'new-password' : 'off'}"></label>
      <p class="dlg-error" role="alert" hidden></p>` : '';
  const ackHTML = requireCheck ? `<label class="check dlg-check"><input type="checkbox" name="dlg-ack"><span><b>${esc(requireCheck)}</b></span></label>` : '';
  const d = document.createElement('dialog');
  d.className = 'dlg' + (danger || requireCheck ? ' dlg-danger' : '');
  d.setAttribute('role', 'dialog');
  d.setAttribute('aria-modal', 'true');
  d.setAttribute('aria-labelledby', `${id}-title`);
  if (message) d.setAttribute('aria-describedby', `${id}-msg`);
  d.innerHTML = `<form>
    <h2 id="${id}-title">${requireCheck ? WARN_SVG : ''}${esc(title)}</h2>
    ${message ? `<p id="${id}-msg">${esc(message)}</p>` : ''}
    ${fieldHTML}${ackHTML}
    <div class="dlg-actions">
      <button type="submit" value="ok" class="btn ${danger ? 'btn-danger-solid' : 'btn-primary'}"${requireCheck ? ' disabled' : ''}>${esc(confirmText)}</button>
      <button type="submit" value="cancel" class="btn btn-ghost">${esc(cancelText)}</button>
    </div></form>`;
  const form = d.querySelector('form');
  const input = d.querySelector('input[name="dlg-value"]');
  const ack = d.querySelector('input[name="dlg-ack"]');
  const okBtn = d.querySelector('button[value="ok"]');
  const cancelBtn = d.querySelector('button[value="cancel"]');
  const errBox = d.querySelector('.dlg-error');
  let result = null;

  if (ack) ack.addEventListener('change', () => { okBtn.disabled = !ack.checked; });
  form.addEventListener('submit', e => {
    e.preventDefault();
    if (e.submitter?.value !== 'ok') return d.close();
    if (field?.validate && input) {
      const problem = field.validate(input.value);
      if (problem) {
        errBox.textContent = problem; errBox.hidden = false;
        input.setAttribute('aria-invalid', 'true'); input.focus();
        return;
      }
    }
    result = input ? input.value : true;
    d.close();
  });
  d.addEventListener('click', e => { if (e.target === d) d.close(); });
  return new Promise(resolve => {
    d.addEventListener('close', () => { d.remove(); trigger?.focus?.(); resolve(result); });
    document.body.append(d);
    window.enhancePasswords?.(d);
    d.showModal();
    (input || ack || (danger ? cancelBtn : okBtn)).focus();
  });
}

/* Confirmación: Promise<boolean>. */
const confirmDialog = opts => openDialog(opts).then(v => v === true);

/* Entrada de texto: Promise<string|null> (null si se cancela). minLength valida la longitud mínima. */
const promptDialog = ({ title, label, value = '', type = 'text', message = '', confirmText = 'Guardar', minLength = 0 }) =>
  openDialog({
    title, message, confirmText,
    field: {
      label, value, type,
      validate: v => (minLength && v.length < minLength ? `Mínimo ${minLength} caracteres.` : ''),
    },
  });

/* Estados uniformes del panel: kind = 'loading' | 'empty' | 'error'. message es HTML ya escapado.
   Con retry, muestra «Reintentar»; la página debe enlazar [data-retry] a su función de carga. */
function stateHTML(kind, message, { retry = false } = {}) {
  const btn = retry ? '<button type="button" class="btn btn-ghost btn-sm" data-retry>Reintentar</button>' : '';
  return `<div class="state state-${kind}" role="${kind === 'error' ? 'alert' : 'status'}"><span>${message}</span>${btn}</div>`;
}
/* Fila de tabla con un estado (colspan = número de columnas). */
const stateRow = (colspan, kind, message, opts) =>
  `<tr><td colspan="${colspan}" class="empty">${stateHTML(kind, message, opts)}</td></tr>`;

/* Tablas responsive: copia el encabezado de cada columna a data-label para la vista de tarjetas (<= 640 px).
   Se aplica a todas las tablas del panel, también a las que se rellenan después con innerHTML. */
const labelTable = table => {
  const heads = $$('thead th', table).map(th => th.textContent.trim());
  $$('tbody tr', table).forEach(tr => {
    [...tr.children].forEach((td, i) => {
      if (td.tagName === 'TD' && td.colSpan === 1) td.dataset.label = heads[i] ?? '';
    });
  });
};
const labelAllTables = () => $$('table.table').forEach(labelTable);
new MutationObserver(labelAllTables).observe(document.body, { childList: true, subtree: true });
document.addEventListener('DOMContentLoaded', labelAllTables);
labelAllTables();

/* Menú en móvil: pantalla completa, con cierre por botón, Escape o al elegir una opción */
const menuBtn = $('.menu-btn');
const setNavOpen = open => {
  document.body.classList.toggle('nav-open', open);
  menuBtn?.setAttribute('aria-expanded', String(open));
  menuBtn?.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
};
menuBtn?.addEventListener('click', () => setNavOpen(!document.body.classList.contains('nav-open')));
document.addEventListener('keydown', e => {
  if (e.key === 'Escape' && document.body.classList.contains('nav-open')) { setNavOpen(false); menuBtn?.focus(); }
});
$('#sidebar')?.addEventListener('click', e => { if (e.target.closest('a')) setNavOpen(false); });
window.matchMedia('(min-width: 981px)').addEventListener('change', e => { if (e.matches) setNavOpen(false); });

/* Menú lateral en escritorio: se puede minimizar a íconos; la elección se recuerda en este navegador */
const navMini = () => document.documentElement.getAttribute('data-nav') === 'mini';
const collapseBtn = $('.nav-collapse');
const syncCollapse = () => {
  const label = navMini() ? 'Expandir menú' : 'Minimizar menú';
  collapseBtn?.setAttribute('aria-expanded', String(!navMini()));
  collapseBtn?.setAttribute('aria-label', label);
  if (collapseBtn) collapseBtn.title = label;
};
collapseBtn?.addEventListener('click', () => {
  if (navMini()) document.documentElement.removeAttribute('data-nav');
  else document.documentElement.setAttribute('data-nav', 'mini');
  try { localStorage.setItem('khee-nav', navMini() ? 'mini' : 'full'); } catch { /* modo privado */ }
  syncCollapse();
});
syncCollapse();

/* Con el menú minimizado, el nombre de cada opción aparece al pasar el mouse o con el teclado */
(() => {
  const side = $('#sidebar');
  if (!side) return;
  const tip = document.createElement('div');
  tip.className = 'nav-tip'; tip.hidden = true; tip.setAttribute('aria-hidden', 'true');
  document.body.append(tip);
  const hide = () => { tip.hidden = true; };
  const show = e => {
    const el = e.target.closest?.('[data-tip]');
    if (!el || !navMini() || window.innerWidth <= 980) return hide();
    const r = el.getBoundingClientRect();
    tip.textContent = el.dataset.tip; tip.hidden = false;
    tip.style.left = `${r.right + 12}px`; tip.style.top = `${r.top + r.height / 2}px`;
  };
  side.addEventListener('mouseover', show);
  side.addEventListener('focusin', show);
  side.addEventListener('mouseleave', hide);
  side.addEventListener('focusout', hide);
  side.addEventListener('scroll', () => {
    const el = $(':focus-visible', side);
    if (el) show({ target: el }); else hide();
  }, true);
})();

/* Menú de usuario: cerrar al hacer clic fuera */
document.addEventListener('click', e => {
  $$('.user-menu.open').forEach(m => { if (!m.contains(e.target)) m.classList.remove('open'); });
});

/* Indicador de modo (mock / live) */
(async () => {
  const pill = $('#mode-pill');
  if (!pill) return;
  const setMode = (cls, name, detail) => {
    pill.className = 'mode-pill ' + cls;
    $('b', pill).textContent = name;
    $('small', pill).textContent = detail;
    pill.dataset.tip = `${name} · ${detail}`;
  };
  try {
    const h = await api('/api/health');
    window.PEY_MODE = h.pey_mode;
    if (h.pey_mode === 'live') setMode('live', 'Producción', 'Cobros reales con pey');
    else setMode('mock', 'Modo demo', 'Sin dinero real');
    document.dispatchEvent(new CustomEvent('mode', { detail: h.pey_mode }));
  } catch {
    setMode('down', 'Sin conexión', 'La API no responde');
  }
})();

/* Estado de conexión del negocio (una sola consulta compartida por banner, etiqueta y formulario de cobro) */
const onboardingState = (() => { let p = null; return () => (p ??= api('/api/onboarding')); })();

/* Banner rojo persistente mientras se use la CLABE de prueba: se puede minimizar a una etiqueta, nunca ocultar */
async function showTestBanner(s) {
  return; // Sin banner global: basta la etiqueta «Prueba · no reembolsable» junto al estado de cada cobro.
  const box = $('#test-banner');
  if (!box) return;
  let o = s;
  if (typeof s.is_test_account !== 'boolean' && s.connection_mode !== 'plug_and_play' && document.body.dataset.role === 'admin') {
    try { o = { ...s, ...(await api('/api/business')) }; } catch { return; }
  }
  if (!isTestAccount(o, s.test_clabe)) return;
  const admin = document.body.dataset.role === 'admin';
  const href = s.connection_mode === 'plug_and_play' ? 'conectar-pey.php' : 'configuracion.php';
  const fix = admin ? `<a href="${href}">${s.connection_mode === 'plug_and_play' ? 'Conecta tu propia cuenta de pey' : 'Cambia a tu CLABE real en Mi negocio'}</a>` : 'Pide a tu administrador cambiar a la CLABE real';
  $('#test-banner-text').innerHTML = `<b>CUENTA DE PRUEBA</b> · Los pagos <b>NO se reembolsan</b> · ${fix}`;
  const MIN_KEY = 'khee.testBannerMin';
  const apply = min => {
    $('#test-banner-full').hidden = min;
    $('#test-banner-mini').hidden = !min;
    try { localStorage.setItem(MIN_KEY, min ? '1' : ''); } catch { /* sin almacenamiento */ }
  };
  $('#test-banner-min-btn').onclick = () => { apply(true); $('#test-banner-mini').focus(); };
  $('#test-banner-mini').onclick = () => { apply(false); $('#test-banner-min-btn').focus(); };
  let min = false; try { min = Boolean(localStorage.getItem(MIN_KEY)); } catch { /* sin almacenamiento */ }
  apply(min);
  box.hidden = false;
}

/* Etiqueta "Plug and play" y aviso si el negocio aún no conecta pey (el aviso se omite dentro del asistente) */
(async () => {
  const banner = $('#pey-banner');
  if (!banner) return;
  try {
    const s = await onboardingState();
    showTestBanner(s);
    if (s.connection_mode === 'plug_and_play') { const tag = $('#pnp-tag'); if (tag) tag.hidden = false; return; }
    if (s.status === 'ready' || location.pathname.endsWith('conectar-pey.php')) return;
    const isAdmin = document.body.dataset.role === 'admin';
    banner.innerHTML = isAdmin
      ? `<b>Tu negocio aún no está conectado a pey.</b> Sin esa conexión no puedes cobrar con CoDi real. <a href="conectar-pey.php">Conectar ahora →</a>`
      : '<b>Tu negocio aún no está conectado a pey.</b> Pide a tu administrador que termine la conexión para cobrar con CoDi real.';
    banner.hidden = false;
  } catch { /* el indicador de modo ya muestra si la API no responde */ }
})();

const Pages = {};
window.Pages = Pages;
