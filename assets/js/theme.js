/* Tema claro/oscuro. Se carga en el <head>, antes del CSS, para que no haya destello blanco.
   Prioridad: elección guardada del usuario > preferencia del sistema. */
(function () {
  var KEY = 'khee-theme';
  var root = document.documentElement;
  var media = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;

  function stored() {
    try { var v = localStorage.getItem(KEY); return v === 'dark' || v === 'light' ? v : null; } catch (e) { return null; }
  }
  function resolve() { return stored() || (media && media.matches ? 'dark' : 'light'); }
  function apply(theme) {
    root.setAttribute('data-theme', theme);
    var meta = document.querySelector('meta[name="theme-color"]');
    if (meta) meta.setAttribute('content', theme === 'dark' ? '#09090B' : '#6D28D9');
    document.querySelectorAll('[data-theme-toggle]').forEach(function (b) {
      b.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
      b.setAttribute('aria-label', theme === 'dark' ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro');
      b.title = b.getAttribute('aria-label');
    });
  }

  apply(resolve());
  document.addEventListener('DOMContentLoaded', function () { apply(resolve()); });

  document.addEventListener('click', function (e) {
    var btn = e.target.closest && e.target.closest('[data-theme-toggle]');
    if (!btn) return;
    var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    try { localStorage.setItem(KEY, next); } catch (err) { /* modo privado: solo vale esta visita */ }
    apply(next);
  });

  if (media && media.addEventListener) {
    media.addEventListener('change', function () { if (!stored()) apply(resolve()); });
  }
})();
