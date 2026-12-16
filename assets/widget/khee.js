/*!
 * Khee Pay · Widget de cobro CoDi (MIT)
 * Uso:
 *   <script src="https://TU-DOMINIO/Khee/assets/widget/khee.js"></script>
 *   KheePay.open(payUrl, { onPaid: (e) => {...}, onClose: () => {...} });
 * payUrl lo devuelve tu backend al crear el cobro con POST /v1/charges (nunca expongas tu sk_live_ en el navegador).
 */
(function (w, d) {
  'use strict';
  var css = '.khee-ov{position:fixed;inset:0;background:rgba(30,27,46,.55);backdrop-filter:blur(4px);display:flex;align-items:center;justify-content:center;z-index:2147483000;opacity:0;transition:opacity .2s}' +
    '.khee-ov.on{opacity:1}.khee-box{position:relative;width:min(440px,94vw);max-height:94vh;background:#F6F5FA;border-radius:26px;overflow:hidden;box-shadow:0 30px 80px rgba(30,10,70,.4);transform:translateY(14px);transition:transform .25s}' +
    '.khee-ov.on .khee-box{transform:none}.khee-box iframe{display:block;width:100%;height:640px;max-height:94vh;border:0}' +
    '.khee-x{position:absolute;top:12px;right:12px;width:34px;height:34px;border-radius:50%;border:0;background:#fff;color:#1E1B2E;font:700 18px/1 system-ui;cursor:pointer;box-shadow:0 4px 12px rgba(0,0,0,.12);z-index:2}';
  var styled = false, current = null;

  function close() {
    if (!current) return;
    var c = current; current = null;
    c.ov.classList.remove('on');
    w.removeEventListener('message', c.onMsg);
    setTimeout(function () { c.ov.remove(); }, 200);
    if (c.opts.onClose) c.opts.onClose();
  }

  function open(payUrl, opts) {
    opts = opts || {};
    if (!styled) { var s = d.createElement('style'); s.textContent = css; d.head.appendChild(s); styled = true; }
    close();
    var ov = d.createElement('div'); ov.className = 'khee-ov';
    ov.innerHTML = '<div class="khee-box" role="dialog" aria-label="Pagar con CoDi"><button class="khee-x" aria-label="Cerrar">×</button>' +
      '<iframe allow="clipboard-write" title="Pagar con CoDi"></iframe></div>';
    var frame = ov.querySelector('iframe');
    frame.src = payUrl + (payUrl.indexOf('?') > -1 ? '&' : '?') + 'embed=1';
    ov.querySelector('.khee-x').onclick = close;
    ov.addEventListener('click', function (e) { if (e.target === ov) close(); });
    var origin = new URL(payUrl, w.location.href).origin;
    var onMsg = function (e) {
      if (e.origin !== origin || !e.data || e.data.source !== 'khee-pay') return;
      if (e.data.height) frame.style.height = Math.min(e.data.height + 8, w.innerHeight * .94) + 'px';
      if (e.data.status === 'paid' && opts.onPaid) opts.onPaid(e.data);
      if (e.data.status && e.data.status !== 'paid' && opts.onExpired) opts.onExpired(e.data);
    };
    w.addEventListener('message', onMsg);
    d.body.appendChild(ov);
    requestAnimationFrame(function () { ov.classList.add('on'); });
    current = { ov: ov, onMsg: onMsg, opts: opts };
    return { close: close };
  }

  w.KheePay = { open: open, close: close, version: '1.0.0' };
})(window, document);
