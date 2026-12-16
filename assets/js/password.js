/* Khee Pay · botón de ojo para ver u ocultar cualquier contraseña o llave.
   Se aplica solo a todos los input[type=password], también a los que aparecen después (diálogos). */
(function () {
  'use strict';
  var EYE = '<svg class="eye-on" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.1 12.3a1 1 0 0 1 0-.7 10.8 10.8 0 0 1 19.8 0 1 1 0 0 1 0 .7 10.8 10.8 0 0 1-19.8 0Z"/><circle cx="12" cy="12" r="3"/></svg>' +
    '<svg class="eye-off" viewBox="0 0 24 24" aria-hidden="true"><path d="M10.7 5.1a10.7 10.7 0 0 1 11.2 6.6 1 1 0 0 1 0 .7 10.8 10.8 0 0 1-1.4 2.5"/><path d="M14.1 14.2a3 3 0 0 1-4.2-4.2"/><path d="M17.5 17.5a10.8 10.8 0 0 1-15.4-5.2 1 1 0 0 1 0-.7 10.8 10.8 0 0 1 4.4-5.1"/><path d="m2 2 20 20"/></svg>';

  function sync(input, btn) {
    var hidden = input.type === 'password';
    var what = input.dataset.secretName || 'contraseña';
    btn.setAttribute('aria-label', (hidden ? 'Mostrar ' : 'Ocultar ') + what);
    btn.setAttribute('aria-pressed', String(!hidden));
    btn.title = btn.getAttribute('aria-label');
    btn.classList.toggle('on', !hidden);
  }

  function enhance(input) {
    if (input.dataset.eye) return;
    input.dataset.eye = '1';
    var focused = document.activeElement === input;
    var box = input.closest('.input-icon');
    if (!box) {
      box = document.createElement('div');
      input.before(box);
      box.append(input);
    }
    box.classList.add('pw-box');
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'pw-eye';
    btn.innerHTML = EYE;
    box.append(btn);
    sync(input, btn);
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      input.type = input.type === 'password' ? 'text' : 'password';
      sync(input, btn);
    });
    /* Al enviar o limpiar el formulario, la contraseña vuelve a quedar oculta */
    if (input.form) {
      ['submit', 'reset'].forEach(function (ev) {
        input.form.addEventListener(ev, function () { input.type = 'password'; sync(input, btn); });
      });
    }
    if (focused) input.focus();
  }

  function scan(root) { (root || document).querySelectorAll('input[type="password"]').forEach(enhance); }
  window.enhancePasswords = scan;
  scan();
  new MutationObserver(function () { scan(); }).observe(document.body, { childList: true, subtree: true });
})();
