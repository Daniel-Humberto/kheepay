<?php require_once __DIR__ . '/includes/landing_about.php'; ?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Donaciones · Khee Pay</title>
<meta name="description" content="Apoya a Khee Pay con el monto que gustes y ayuda a mantenerlo gratuito, abierto y en mejora constante.">
<meta name="theme-color" content="#4C1D95">
<link rel="canonical" href="https://kheepay.com/donaciones.php">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Khee Pay">
<meta property="og:locale" content="es_MX">
<meta property="og:title" content="Donaciones · Khee Pay">
<meta property="og:description" content="Apoya a Khee Pay con el monto que gustes y ayuda a mantenerlo gratuito, abierto y en mejora constante.">
<meta property="og:url" content="https://kheepay.com/donaciones.php">
<meta property="og:image" content="https://kheepay.com/assets/landing/img/og/og-card.jpg">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Donaciones · Khee Pay">
<meta name="twitter:description" content="Apoya a Khee Pay con el monto que gustes y ayuda a mantenerlo gratuito, abierto y en mejora constante.">
<meta name="twitter:image" content="https://kheepay.com/assets/landing/img/og/og-card.jpg">
<link rel="icon" href="assets/landing/favicon.svg" type="image/svg+xml">
<script src="assets/js/theme.js"></script>
<link rel="stylesheet" href="assets/landing/css/landing.css?v=21">
<link rel="stylesheet" href="assets/landing/css/conocenos.css?v=21">
<link rel="stylesheet" href="assets/landing/css/donaciones.css?v=21">
<link rel="stylesheet" href="assets/landing/css/manifiesto.css?v=25">
</head>
<body>
<?= iconos_nosotros() ?>
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><symbol id="k" viewBox="0 0 32 32"><g fill="currentColor" stroke="currentColor" stroke-linecap="round"><rect x="7" y="5" width="4.8" height="22" rx="2.4" stroke="none"/><path d="M12 16.5 19.2 10.2" stroke-width="4.8" fill="none"/><rect x="18.6" y="4.2" width="7.4" height="7.4" rx="2" stroke="none"/><path d="M13.2 17.2 21.8 25.6" stroke-width="4.8" fill="none"/><rect x="22.6" y="14.3" width="3.4" height="3.4" rx="1" stroke="none"/></g></symbol><symbol id="i-user-check" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></symbol><symbol id="i-smartphone" viewBox="0 0 24 24"><rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/></symbol><symbol id="i-download" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></symbol><symbol id="i-check" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></symbol><symbol id="i-list-checks" viewBox="0 0 24 24"><path d="m3 17 2 2 4-4"/><path d="m3 7 2 2 4-4"/><path d="M13 6h8"/><path d="M13 12h8"/><path d="M13 18h8"/></symbol><symbol id="i-layout-dashboard" viewBox="0 0 24 24"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></symbol><symbol id="i-sparkles" viewBox="0 0 24 24"><path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/><path d="M20 3v4"/><path d="M22 5h-4"/><path d="M4 17v2"/><path d="M5 18H3"/></symbol><symbol id="i-message-circle-question" viewBox="0 0 24 24"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></symbol><symbol id="i-users" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></symbol><symbol id="i-heart" viewBox="0 0 24 24"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></symbol><symbol id="i-log-in" viewBox="0 0 24 24"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" x2="3" y1="12" y2="12"/></symbol>
<!-- Íconos: Lucide (licencia ISC) --><symbol id="i-eye" viewBox="0 0 24 24"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></symbol><symbol id="i-lightbulb" viewBox="0 0 24 24"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/></symbol><symbol id="i-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></symbol><symbol id="i-qr-code" viewBox="0 0 24 24"><rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/></symbol><symbol id="i-server" viewBox="0 0 24 24"><rect width="20" height="8" x="2" y="2" rx="2" ry="2"/><rect width="20" height="8" x="2" y="14" rx="2" ry="2"/><line x1="6" x2="6.01" y1="6" y2="6"/><line x1="6" x2="6.01" y1="18" y2="18"/></symbol><symbol id="i-shield-check" viewBox="0 0 24 24"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></symbol><symbol id="i-code-xml" viewBox="0 0 24 24"><path d="m18 16 4-4-4-4"/><path d="m6 8-4 4 4 4"/><path d="m14.5 4-5 16"/></symbol><symbol id="i-book-open" viewBox="0 0 24 24"><path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/></symbol><symbol id="i-store" viewBox="0 0 24 24"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><path d="M2 7h20"/><path d="M22 7v3a2 2 0 0 1-2 2a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7"/></symbol><symbol id="i-git-fork" viewBox="0 0 24 24"><circle cx="12" cy="18" r="3"/><circle cx="6" cy="6" r="3"/><circle cx="18" cy="6" r="3"/><path d="M18 9v2c0 .6-.4 1-1 1H7c-.6 0-1-.4-1-1V9"/><path d="M12 12v3"/></symbol><symbol id="i-share-2" viewBox="0 0 24 24"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/></symbol><symbol id="i-mail" viewBox="0 0 24 24"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></symbol></svg>

<a class="skip" href="#contenido">Saltar al contenido</a>

<div class="hero">
  <header class="wrap nav">
    <a class="brand" href="landing.php" aria-label="Khee Pay, inicio"><span class="mark"><svg aria-hidden="true"><use href="#k"/></svg></span><span class="name">khee<span>pay</span></span></a>
    <nav aria-label="Secciones">
      <a href="landing.php#como-funciona"><svg class="ic" aria-hidden="true"><use href="#i-list-checks"/></svg>Cómo funciona</a>
      <a href="landing.php#plataforma"><svg class="ic" aria-hidden="true"><use href="#i-layout-dashboard"/></svg>La plataforma</a>
      <a href="landing.php#agente"><svg class="ic" aria-hidden="true"><use href="#i-sparkles"/></svg>Agente de IA</a>
      <a href="landing.php#preguntas"><svg class="ic" aria-hidden="true"><use href="#i-message-circle-question"/></svg>Preguntas</a>
      <a href="vision.php"><svg class="ic" aria-hidden="true"><use href="#i-eye"/></svg>Visión</a>
      <a href="mision.php"><svg class="ic" aria-hidden="true"><use href="#i-target"/></svg>Misión</a><a href="filosofia.php"><svg class="ic" aria-hidden="true"><use href="#i-lightbulb"/></svg>Filosofía</a>
      <a href="conocenos.php"><svg class="ic" aria-hidden="true"><use href="#i-users"/></svg>Conócenos</a>
      <a href="donaciones.php" aria-current="page"><svg class="ic" aria-hidden="true"><use href="#i-heart"/></svg>Donaciones</a>
    </nav>
    <!-- href vacío a propósito: se llena con URL_PLATAFORMA en assets/landing/js/landing.js?v=7 -->
    <button type="button" class="theme-toggle" data-theme-toggle aria-label="Cambiar a modo oscuro"><svg class="i-sun" width="15" height="15" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm0-5h1v3h-2V2h1Zm0 17h1v3h-2v-3h1ZM2 11h3v2H2v-2Zm17 0h3v2h-3v-2ZM4.9 3.5l2.1 2.1-1.4 1.4-2.1-2.1 1.4-1.4Zm13.5 13.5 2.1 2.1-1.4 1.4-2.1-2.1 1.4-1.4ZM3.5 19.1l2.1-2.1 1.4 1.4-2.1 2.1-1.4-1.4ZM17 5.6l2.1-2.1 1.4 1.4-2.1 2.1L17 5.6Z"/></svg><svg class="i-moon" width="15" height="15" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 14.6A8.5 8.5 0 0 1 9.4 3.5a.7.7 0 0 0-.9-.9A10 10 0 1 0 21.4 15.5a.7.7 0 0 0-.9-.9Z"/></svg></button>
    <a class="btn btn-line" href="" data-plataforma><svg class="ic" aria-hidden="true"><use href="#i-log-in"/></svg>Entrar</a>
    <details class="menu"><summary aria-label="Menú"><span class="bars" aria-hidden="true"></span></summary><div class="menu-panel">
      <nav aria-label="Menú">
      <a href="landing.php#como-funciona"><svg class="ic" aria-hidden="true"><use href="#i-list-checks"/></svg>Cómo funciona</a>
      <a href="landing.php#plataforma"><svg class="ic" aria-hidden="true"><use href="#i-layout-dashboard"/></svg>La plataforma</a>
      <a href="landing.php#agente"><svg class="ic" aria-hidden="true"><use href="#i-sparkles"/></svg>Agente de IA</a>
      <a href="landing.php#preguntas"><svg class="ic" aria-hidden="true"><use href="#i-message-circle-question"/></svg>Preguntas</a>
      <a href="vision.php"><svg class="ic" aria-hidden="true"><use href="#i-eye"/></svg>Visión</a>
      <a href="mision.php"><svg class="ic" aria-hidden="true"><use href="#i-target"/></svg>Misión</a><a href="filosofia.php"><svg class="ic" aria-hidden="true"><use href="#i-lightbulb"/></svg>Filosofía</a>
      <a href="conocenos.php"><svg class="ic" aria-hidden="true"><use href="#i-users"/></svg>Conócenos</a>
      <a href="donaciones.php" aria-current="page"><svg class="ic" aria-hidden="true"><use href="#i-heart"/></svg>Donaciones</a>
      </nav>
      <a class="btn btn-white" href="" data-plataforma><svg class="ic" aria-hidden="true"><use href="#i-log-in"/></svg>Entrar a Khee Pay</a>
    </div></details>
  </header>
  <section class="wrap give">
    <div>
      <h1>Ayúdanos a mantener Khee Pay gratis y abierto.</h1>
      <p class="intro">Queremos que cualquier negocio pueda cobrar de forma profesional, aunque apenas empiece. Si crees en eso, puedes aportar el monto que gustes.</p>
      <ul class="perks">
        <li><svg class="ic" aria-hidden="true"><use href="#i-heart"/></svg>Desde el monto que quieras</li>
        <li><svg class="ic" aria-hidden="true"><use href="#i-user-check"/></svg>Sin registrarte</li>
        <li><svg class="ic" aria-hidden="true"><use href="#i-smartphone"/></svg>Desde la app de tu banco</li>
      </ul>
    </div>
    <div class="qr-card">
      <h2>Dona lo que gustes</h2>
      <p data-con-qr hidden>No hay monto mínimo.</p>
      <p data-sin-qr>Estamos preparando el QR.</p>
      <div class="qr-box qr-empty"><svg class="ic" aria-hidden="true"><use href="#i-qr-code"/></svg><b>Muy pronto</b><span>Aquí aparecerá el código para donar</span></div>
      <dl class="qr-data" hidden>
        <div data-dona="titular" hidden><dt>A nombre de</dt><dd></dd></div>
        <div data-dona="banco" hidden><dt>Banco</dt><dd></dd></div>
        <div data-dona="clabe" hidden><dt>CLABE</dt><dd></dd></div>
      </dl>
      <a class="btn save" href="" download="donar-khee-pay" data-con-qr hidden><svg class="ic" aria-hidden="true"><use href="#i-download"/></svg>Guardar QR</a>
      <button class="btn copy" type="button" hidden>Copiar CLABE</button>
    </div>
  </section>
</div>

<main id="contenido">
  <section class="wrap how" id="como-donar">
    <h2>Cómo donar</h2>
    <p class="lead">Son tres pasos, y todo pasa en la app de tu banco.</p>
    <ol class="sheet screens">
      <li>
        <div class="screen" aria-hidden="true"><div class="scan"><svg class="ic" aria-hidden="true"><use href="#i-qr-code"/></svg></div><small>Apunta al código</small></div>
        <h3>Escanea el QR</h3>
        <p>Abre la app de tu banco y busca la opción para pagar con QR.</p>
      </li>
      <li>
        <div class="screen" aria-hidden="true"><small>Tú decides</small><strong>$<i></i></strong><div class="keys"><span>1</span><span>2</span><span>3</span><span>4</span><span>5</span><span>6</span><span>7</span><span>8</span><span>9</span></div></div>
        <h3>Escribe el monto</h3>
        <p>El que gustes. Una aportación pequeña también cuenta.</p>
      </li>
      <li>
        <div class="screen" aria-hidden="true"><div class="okay"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg></div><strong class="thanks">¡Gracias!</strong><small>Aporte enviado</small></div>
        <h3>Revisa y confirma</h3>
        <p>Verifica que el nombre sea el mismo que aparece en esta página.</p>
      </li>
    </ol>
    <p class="safe"><svg class="ic" aria-hidden="true"><use href="#i-shield-check"/></svg><span><b>Cuídate de fraudes.</b> Nunca te pediremos tu NIP, tu contraseña ni códigos de seguridad. Para donar tampoco necesitas mandarnos una captura.</span></p>
  </section>

  <section class="steps-band reach">
    <div class="wrap">
      <h2>Hasta dónde llega tu aporte</h2>
      <ol class="flow five four">
        <li class="node "><span class="tile"><svg class="ic" aria-hidden="true"><use href="#i-heart"/></svg></span><b>Tú aportas</b><span>El monto que gustes</span></li>
        <li class="node deep"><span class="tile"><svg class="ic" aria-hidden="true"><use href="#i-code-xml"/></svg></span><b>Mejoramos Khee Pay</b><span>Nuevas funciones y seguridad</span></li>
        <li class="node "><span class="tile"><svg class="ic" aria-hidden="true"><use href="#i-git-fork"/></svg></span><b>Queda abierto</b><span>Gratis para instalar y adaptar</span></li>
        <li class="node good"><span class="tile"><svg class="ic" aria-hidden="true"><use href="#i-store"/></svg></span><b>Un negocio cobra mejor</b><span>Sin terminal y sin capturas</span></li>
      </ol>
      <div class="uses">
        <h3>En qué lo usaríamos</h3>
        <ul>
          <li><svg class="ic" aria-hidden="true"><use href="#i-server"/></svg><div><b>Mantenerlo en línea</b><p>Servidor, dominio y respaldos del sitio y de la demo.</p></div></li>
          <li><svg class="ic" aria-hidden="true"><use href="#i-shield-check"/></svg><div><b>Hacerlo más seguro</b><p>Pruebas y revisiones, porque se trata de cobros.</p></div></li>
          <li><svg class="ic" aria-hidden="true"><use href="#i-layout-dashboard"/></svg><div><b>Agregar funciones</b><p>Catálogo, tienda por negocio y lo que pidan quienes lo usan.</p></div></li>
          <li><svg class="ic" aria-hidden="true"><use href="#i-book-open"/></svg><div><b>Explicarlo mejor</b><p>Guías para instalarlo y usarlo sin saber programar.</p></div></li>
        </ul>
      </div>
    </div>
  </section>

  <section class="wrap letter">
    <div class="duo"><div class="mini"><img src="assets/landing/img/equipo/humberto-recorte.webp" width="960" height="1282" alt="Humberto" loading="lazy"></div><div class="mini"><img src="assets/landing/img/equipo/alan-recorte.webp" width="960" height="1282" alt="Alan" loading="lazy"></div></div>
    <div>
      <h2>Somos dos personas con una idea</h2>
      <div class="prose">
        <p>Empezamos Khee Pay en un hackatón porque vimos a muchos negocios depender de una captura de pantalla para saber si ya les pagaron.</p>
        <p>Queremos que la herramienta sea de todos: gratuita, abierta y hecha para quien apenas empieza. Tu apoyo nos ayuda a seguir dedicándole tiempo.</p>
      </div>
      <p class="sign">Humberto y Alan</p>
      <a class="more" href="conocenos.php">Conócenos</a>
    </div>
  </section>

  <section class="business">
    <div class="wrap split other">
      <div>
        <h2>También puedes ayudar sin dinero</h2>
        <p class="lead">Todo suma, sobre todo ahora que empezamos.</p>
      </div>
      <ul>
        <li><svg class="ic" aria-hidden="true"><use href="#i-store"/></svg><div><b>Pruébalo en tu negocio</b><p>Cuéntanos qué te sirvió y qué no.</p></div></li>
        <li><svg class="ic" aria-hidden="true"><use href="#i-git-fork"/></svg><div><b>Súmate al proyecto</b><p>Si programas, diseñas o escribes, hay lugar para ti.</p></div></li>
        <li><svg class="ic" aria-hidden="true"><use href="#i-share-2"/></svg><div><b>Compártelo</b><p>Mándaselo a alguien que cobre por transferencia.</p></div></li>
        <li><svg class="ic" aria-hidden="true"><use href="#i-mail"/></svg><div><b>Escríbenos</b><p><a href="conocenos.php#contacto">Ver correo, WhatsApp y LinkedIn</a></p></div></li>
      </ul>
    </div>
  </section>

  <section class="wrap faq">
    <h2>Dudas sobre donar</h2>
    <div>
      <details open><summary>¿Hay un monto mínimo?</summary><p>No. Puedes aportar lo que quieras, una vez o cuando gustes.</p></details>
      <details><summary>¿Recibo algo a cambio?</summary><p>No. Donar es voluntario: no es una compra ni una inversión, y no da acceso a funciones especiales. La versión que instalas tú es la misma para todos.</p></details>
      <details><summary>¿Me dan un recibo deducible de impuestos?</summary><p>No emitimos recibos deducibles. Tu banco te da el comprobante de la transferencia.</p></details>
      <details><summary>¿Tiene que ver con los cobros de los negocios?</summary><p>No. Las donaciones son solo para el proyecto. El dinero que un negocio cobra con Khee Pay va directo a su CLABE.</p></details>
    </div>
  </section>
</main>

<footer class="wrap foot">
  <div class="foot-id"><a class="brand" href="landing.php" aria-label="Khee Pay, inicio"><span class="mark"><svg aria-hidden="true"><use href="#k"/></svg></span><span class="name">khee<span>pay</span></span></a><a class="foot-link" href="conocenos.php#contacto" data-si-contacto><svg class="ic" aria-hidden="true"><use href="#i-mail"/></svg>Contacto</a></div>
  <nav class="foot-legal" aria-label="Legal y secciones"><a href="vision.php">Visión</a><a href="mision.php">Misión</a><a href="filosofia.php">Filosofía</a><a href="terminos.php">Términos</a><a href="privacidad.php">Privacidad</a><a href="arco.php">Derechos ARCO</a></nav>
  <p>CoDi® es una marca de Banco de México. Khee Pay es software independiente que usa la API de pey; no es un producto oficial de Banxico ni de pey, y no recibe ni custodia los pagos que hacen los clientes a los negocios. </p>
</footer>

<script src="assets/landing/js/landing.js?v=7"></script>
</body>
</html>
