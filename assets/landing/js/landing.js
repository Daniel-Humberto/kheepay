// Enlace de los botones "Entrar" de landing.html y conocenos.html.
// Vacío = todavía sin conectar. Para conectarlos escribe la dirección, por ejemplo: 'login.php'
const URL_PLATAFORMA = 'login.php';

document.querySelectorAll('[data-plataforma]').forEach(a => {
  if (URL_PLATAFORMA) a.href = URL_PLATAFORMA;
  else a.addEventListener('click', e => e.preventDefault());
});

// Datos de contacto (sección "Contacto" de conocenos.html). Son públicos.
// Vacío = se ve como "Falta agregar" en localhost y se oculta en el sitio publicado.
const CONTACTO = {
  correo: 'kheepay@gmail.com',
  whatsapp1: '4443406977',  // 10 dígitos, sin 52
  whatsapp2: '4445431284',
  linkedinHumberto: 'https://www.linkedin.com/in/daniel-humberto/',
  linkedinAlan: 'https://www.linkedin.com/in/alan-m-medina-solis-989807246/',
  github: 'Muy pronto',     // al publicar el código, cámbialo por 'https://github.com/...'
};

// Donaciones (donaciones.html). Mientras "qr" esté vacío la página dice "Muy pronto".
const DONACIONES = {
  qr: '',       // por ejemplo 'assets/img/donaciones/qr.png'
  titular: '',  // nombre que verá quien dona al confirmar en su banco
  banco: '',
  clabe: '',    // opcional, 18 dígitos, para quien prefiera transferir
};

const enLocal = ['localhost', '127.0.0.1'].includes(location.hostname);
const web = v => ({ href: v, texto: v.replace(/^https?:\/\/(www\.)?/, '').replace(/\/$/, '') });
const formato = {
  correo: v => ({ href: `mailto:${v}?subject=${encodeURIComponent('Khee Pay')}`, texto: v }),
  whatsapp: v => { // sirve para whatsapp1 y whatsapp2
    const n = v.replace(/\D/g, '').slice(-10);
    return { href: `https://wa.me/52${n}?text=${encodeURIComponent('Hola, vi Khee Pay y me gustaría platicar.')}`, texto: n.replace(/(\d{3})(\d{3})(\d{4})/, '$1 $2 $3') };
  },
};
document.querySelectorAll('[data-contacto]').forEach(a => {
  const clave = a.dataset.contacto, valor = CONTACTO[clave].trim(), dato = a.querySelector('.dato');
  if (valor) {
    const { href, texto } = (formato[clave.replace(/\d$/, '')] || web)(valor);
    dato.textContent = texto;
    if (!/^(https|mailto):/.test(href)) { a.removeAttribute('href'); return; } // solo texto, como "Muy pronto"
    a.href = href;
    if (clave !== 'correo') { a.target = '_blank'; a.rel = 'noopener'; }
  } else {
    dato.textContent = 'Falta agregar';
    a.classList.add('falta');
    (a.closest('.doble') ? a : a.parentElement).hidden = !enLocal;
    a.addEventListener('click', e => e.preventDefault());
  }
});
const hayContacto = enLocal || Object.values(CONTACTO).some(v => v.trim());
document.querySelectorAll('[data-si-contacto], .contact-list').forEach(el => { el.hidden = !hayContacto; });

// Tarjeta del QR de donaciones
const tarjeta = document.querySelector('.qr-card');
if (tarjeta) {
  const { qr, titular, banco, clabe } = DONACIONES;
  if (qr) {
    const img = new Image();
    img.src = qr; img.alt = 'Código QR para donar a Khee Pay';
    const caja = tarjeta.querySelector('.qr-box');
    caja.classList.remove('qr-empty'); caja.replaceChildren(img);
    tarjeta.querySelector('.save').href = qr;
  }
  tarjeta.querySelectorAll('[data-con-qr]').forEach(el => { el.hidden = !qr; });
  tarjeta.querySelectorAll('[data-sin-qr]').forEach(el => { el.hidden = !!qr; });
  const datos = { titular, banco, clabe: clabe.replace(/(\d{3})(\d{3})(\d{11})(\d)/, '$1 $2 $3 $4') };
  Object.entries(datos).forEach(([k, v]) => {
    const fila = tarjeta.querySelector(`[data-dona="${k}"]`);
    fila.hidden = !v; fila.querySelector('dd').textContent = v;
  });
  tarjeta.querySelector('.qr-data').hidden = !(titular || banco || clabe);
  const copiar = tarjeta.querySelector('.copy');
  copiar.hidden = !clabe;
  copiar.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(clabe); copiar.textContent = 'CLABE copiada'; }
    catch { copiar.textContent = 'No se pudo copiar'; }
    setTimeout(() => { copiar.textContent = 'Copiar CLABE'; }, 2500);
  });
}

// Menú del celular: se cierra al elegir una opción, con Escape o al pasar a pantalla grande
const menu = document.querySelector('.menu');
const cerrarMenu = () => { menu.open = false; };
menu.querySelectorAll('a:not([data-plataforma])').forEach(a => a.addEventListener('click', cerrarMenu));
document.addEventListener('keydown', e => {
  if (e.key === 'Escape' && menu.open) { cerrarMenu(); menu.querySelector('summary').focus(); }
});
matchMedia('(min-width: 961px)').addEventListener('change', cerrarMenu);
// Mientras está abierto, lo de atrás no recibe foco
menu.addEventListener('toggle', () => {
  document.querySelectorAll('main, footer, .hero > section').forEach(el => { el.inert = menu.open; });
});
