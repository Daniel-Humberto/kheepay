<?php require_once __DIR__ . '/includes/landing_about.php'; ?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Khee Pay · Cobra con CoDi y recibe por SPEI</title>
<meta name="description" content="Genera un QR CoDi único por cada cobro y entérate cuando el pago llega por SPEI a tu CLABE. Sin terminal y sin capturas de pantalla.">
<meta name="theme-color" content="#4C1D95">
<link rel="canonical" href="https://kheepay.com/">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Khee Pay">
<meta property="og:locale" content="es_MX">
<meta property="og:title" content="Khee Pay · Cobra con CoDi y recibe por SPEI">
<meta property="og:description" content="Genera un QR CoDi único por cada cobro y entérate cuando el pago llega por SPEI a tu CLABE. Sin terminal y sin capturas de pantalla.">
<meta property="og:url" content="https://kheepay.com/">
<meta property="og:image" content="https://kheepay.com/assets/landing/img/og/og-card.jpg">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Khee Pay · Cobra con CoDi y recibe por SPEI">
<meta name="twitter:description" content="Genera un QR CoDi único por cada cobro y entérate cuando el pago llega por SPEI a tu CLABE. Sin terminal y sin capturas de pantalla.">
<meta name="twitter:image" content="https://kheepay.com/assets/landing/img/og/og-card.jpg">
<link rel="icon" href="assets/landing/favicon.svg" type="image/svg+xml">
<script src="assets/js/theme.js"></script>
<link rel="stylesheet" href="assets/landing/css/landing.css?v=21">
<link rel="stylesheet" href="assets/landing/css/manifiesto.css?v=25">
</head>
<body>
<?= iconos_nosotros() ?>
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><symbol id="k" viewBox="0 0 32 32"><g fill="currentColor" stroke="currentColor" stroke-linecap="round"><rect x="7" y="5" width="4.8" height="22" rx="2.4" stroke="none"/><path d="M12 16.5 19.2 10.2" stroke-width="4.8" fill="none"/><rect x="18.6" y="4.2" width="7.4" height="7.4" rx="2" stroke="none"/><path d="M13.2 17.2 21.8 25.6" stroke-width="4.8" fill="none"/><rect x="22.6" y="14.3" width="3.4" height="3.4" rx="1" stroke="none"/></g></symbol>
<!-- Íconos: Lucide (licencia ISC) --><symbol id="i-eye" viewBox="0 0 24 24"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></symbol><symbol id="i-lightbulb" viewBox="0 0 24 24"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/></symbol><symbol id="i-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></symbol><symbol id="i-mail" viewBox="0 0 24 24"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></symbol><symbol id="i-list-checks" viewBox="0 0 24 24"><path d="m3 17 2 2 4-4"/><path d="m3 7 2 2 4-4"/><path d="M13 6h8"/><path d="M13 12h8"/><path d="M13 18h8"/></symbol><symbol id="i-layout-dashboard" viewBox="0 0 24 24"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></symbol><symbol id="i-sparkles" viewBox="0 0 24 24"><path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/><path d="M20 3v4"/><path d="M22 5h-4"/><path d="M4 17v2"/><path d="M5 18H3"/></symbol><symbol id="i-message-circle-question" viewBox="0 0 24 24"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></symbol><symbol id="i-users" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></symbol><symbol id="i-heart" viewBox="0 0 24 24"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></symbol><symbol id="i-log-in" viewBox="0 0 24 24"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" x2="3" y1="12" y2="12"/></symbol></svg>

<a class="skip" href="#contenido">Saltar al contenido</a>

<div class="hero">
  <header class="wrap nav">
    <a class="brand" href="#inicio" aria-label="Khee Pay, inicio"><span class="mark"><svg aria-hidden="true"><use href="#k"/></svg></span><span class="name">khee<span>pay</span></span></a>
    <nav aria-label="Secciones">
      <a href="#como-funciona"><svg class="ic" aria-hidden="true"><use href="#i-list-checks"/></svg>Cómo funciona</a>
      <a href="#plataforma"><svg class="ic" aria-hidden="true"><use href="#i-layout-dashboard"/></svg>La plataforma</a>
      <a href="#agente"><svg class="ic" aria-hidden="true"><use href="#i-sparkles"/></svg>Agente de IA</a>
      <a href="#preguntas"><svg class="ic" aria-hidden="true"><use href="#i-message-circle-question"/></svg>Preguntas</a>
      <a href="vision.php"><svg class="ic" aria-hidden="true"><use href="#i-eye"/></svg>Visión</a>
      <a href="mision.php"><svg class="ic" aria-hidden="true"><use href="#i-target"/></svg>Misión</a><a href="filosofia.php"><svg class="ic" aria-hidden="true"><use href="#i-lightbulb"/></svg>Filosofía</a>
      <a href="conocenos.php"><svg class="ic" aria-hidden="true"><use href="#i-users"/></svg>Conócenos</a>
      <a href="donaciones.php"><svg class="ic" aria-hidden="true"><use href="#i-heart"/></svg>Donaciones</a>
    </nav>
    <!-- href vacío a propósito: se llena con URL_PLATAFORMA en assets/landing/js/landing.js?v=7 -->
    <button type="button" class="theme-toggle" data-theme-toggle aria-label="Cambiar a modo oscuro"><svg class="i-sun" width="15" height="15" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm0-5h1v3h-2V2h1Zm0 17h1v3h-2v-3h1ZM2 11h3v2H2v-2Zm17 0h3v2h-3v-2ZM4.9 3.5l2.1 2.1-1.4 1.4-2.1-2.1 1.4-1.4Zm13.5 13.5 2.1 2.1-1.4 1.4-2.1-2.1 1.4-1.4ZM3.5 19.1l2.1-2.1 1.4 1.4-2.1 2.1-1.4-1.4ZM17 5.6l2.1-2.1 1.4 1.4-2.1 2.1L17 5.6Z"/></svg><svg class="i-moon" width="15" height="15" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 14.6A8.5 8.5 0 0 1 9.4 3.5a.7.7 0 0 0-.9-.9A10 10 0 1 0 21.4 15.5a.7.7 0 0 0-.9-.9Z"/></svg></button>
    <a class="btn btn-line" href="login.php" data-plataforma><svg class="ic" aria-hidden="true"><use href="#i-log-in"/></svg>Entrar</a>
    <details class="menu"><summary aria-label="Menú"><span class="bars" aria-hidden="true"></span></summary><div class="menu-panel">
      <nav aria-label="Menú">
      <a href="#como-funciona"><svg class="ic" aria-hidden="true"><use href="#i-list-checks"/></svg>Cómo funciona</a>
      <a href="#plataforma"><svg class="ic" aria-hidden="true"><use href="#i-layout-dashboard"/></svg>La plataforma</a>
      <a href="#agente"><svg class="ic" aria-hidden="true"><use href="#i-sparkles"/></svg>Agente de IA</a>
      <a href="#preguntas"><svg class="ic" aria-hidden="true"><use href="#i-message-circle-question"/></svg>Preguntas</a>
      <a href="vision.php"><svg class="ic" aria-hidden="true"><use href="#i-eye"/></svg>Visión</a>
      <a href="mision.php"><svg class="ic" aria-hidden="true"><use href="#i-target"/></svg>Misión</a><a href="filosofia.php"><svg class="ic" aria-hidden="true"><use href="#i-lightbulb"/></svg>Filosofía</a>
      <a href="conocenos.php"><svg class="ic" aria-hidden="true"><use href="#i-users"/></svg>Conócenos</a>
      <a href="donaciones.php"><svg class="ic" aria-hidden="true"><use href="#i-heart"/></svg>Donaciones</a>
      </nav>
      <a class="btn btn-white" href="login.php" data-plataforma><svg class="ic" aria-hidden="true"><use href="#i-log-in"/></svg>Entrar a Khee Pay</a>
    </div></details>
  </header>

  <section class="wrap hero-grid" id="inicio">
    <div class="hero-copy">
      <h1>Cobra sin pedir la captura.</h1>
      <p>Khee Pay genera un QR CoDi único por cada cobro y te avisa cuando el pago llega por SPEI, directo a tu CLABE.</p>
      <div class="actions">
        <a class="btn btn-white" href="login.php" data-plataforma><svg class="ic" aria-hidden="true"><use href="#i-log-in"/></svg>Entrar a Khee Pay</a>
        <a class="btn btn-line" href="#como-funciona">Ver cómo funciona</a>
      </div>
    </div>
    <div class="phones">
      <figure><div class="phone"><img src="assets/landing/img/landing/celular-pago.jpg" width="720" height="1558" alt="Página de pago en el celular: total de $650.00, campo para el número celular y código QR CoDi"></div><figcaption><span><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg><b>Tu cliente abre el link</b></span></figcaption></figure>
      <figure class="low"><div class="phone"><img src="assets/landing/img/landing/celular-pagado.jpg" width="720" height="1558" alt="La misma página después de pagar, con el mensaje Pago recibido"></div><figcaption class="done"><span><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><b>Paga y los dos lo ven</b></span></figcaption></figure>
    </div>
  </section>

  <section class="wrap banks" aria-label="Bancos compatibles">
    <p>Tus clientes pagan desde la app de su banco</p>
    <div class="banks-marquee">
      <div class="banks-track">
        <ul>
          <li><img src="assets/landing/img/bancos/bbva.svg" alt="BBVA" width="1000" height="299"></li>
          <li><img src="assets/landing/img/bancos/banorte.svg" alt="Banorte" width="1000" height="122"></li>
          <li><img src="assets/landing/img/bancos/santander.svg" alt="Santander" width="238" height="42"></li>
          <li><img src="assets/landing/img/bancos/banamex.svg" alt="Banamex" width="1000" height="220"></li>
          <li><img src="assets/landing/img/bancos/hsbc.svg" alt="HSBC" width="316" height="85"></li>
          <li><img src="assets/landing/img/bancos/nu.svg" alt="Nu" width="264" height="146"></li>
          <li><img src="assets/landing/img/bancos/azteca.svg" alt="Banco Azteca" width="600" height="68"></li>
          <li><img src="assets/landing/img/bancos/scotiabank.svg" alt="Scotiabank" width="72" height="11"></li>
        </ul>
        <ul aria-hidden="true">
          <li><img src="assets/landing/img/bancos/bbva.svg" alt="" width="1000" height="299"></li>
          <li><img src="assets/landing/img/bancos/banorte.svg" alt="" width="1000" height="122"></li>
          <li><img src="assets/landing/img/bancos/santander.svg" alt="" width="238" height="42"></li>
          <li><img src="assets/landing/img/bancos/banamex.svg" alt="" width="1000" height="220"></li>
          <li><img src="assets/landing/img/bancos/hsbc.svg" alt="" width="316" height="85"></li>
          <li><img src="assets/landing/img/bancos/nu.svg" alt="" width="264" height="146"></li>
          <li><img src="assets/landing/img/bancos/azteca.svg" alt="" width="600" height="68"></li>
          <li><img src="assets/landing/img/bancos/scotiabank.svg" alt="" width="72" height="11"></li>
        </ul>
      </div>
    </div>
  </section>
</div>

<main id="contenido">
  <section class="wrap versus">
    <h2>“Ya te transferí” no es un comprobante.</h2>
    <p class="lead">Una foto se puede editar, llegar tarde o ser de otro pedido. Khee Pay solo marca un cobro como pagado cuando la red lo confirma.</p>
    <div class="versus-grid">
      <div>
        <h3>Como se cobra hoy</h3>
        <div class="chat">
          <p class="them">Ya te transferí<time>3:42 p.m.</time></p>
          <p class="them file"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="9" cy="10" r="1.6"/><path d="m4 18 5-4.5 3.5 3 3.5-4 5 5"/></svg>captura.jpg<time>3:43 p.m.</time></p>
          <p class="me">¿De qué pedido es? Déjame revisar el banco<time>4:15 p.m.</time></p>
          <p class="them">¿Ya te llegó?<time>4:38 p.m.</time></p>
        </div>
      </div>
      <div>
        <h3>Con Khee Pay</h3>
        <div class="receipt">
          <div class="receipt-top"><strong>$650.00</strong><span class="paid">Pagado</span></div>
          <dl>
            <div><dt>Pedido</dt><dd>PED-1042</dd></div>
            <div><dt>Concepto</dt><dd>Ramo de rosas rojas</dd></div>
            <div><dt>Cliente</dt><dd>Laura Méndez</dd></div>
            <div><dt>Clave de rastreo SPEI</dt><dd>Guardada con el pago</dd></div>
          </dl>
        </div>
      </div>
    </div>
  </section>

  <section class="steps-band" id="como-funciona">
    <div class="wrap">
      <h2>De crear el cobro a tenerlo en tu cuenta</h2>
      <ol class="steps">
        <li><h3>Creas el cobro</h3><p>Escribes monto, concepto y número de pedido. Sale un QR que sirve solo para ese cobro.</p></li>
        <li><h3>Lo compartes</h3><p>Lo muestras en el mostrador, mandas el link por WhatsApp o envías la solicitud al celular.</p></li>
        <li><h3>Tu cliente paga</h3><p>Autoriza desde la app de su banco. No descarga nada ni se registra con nosotros.</p></li>
        <li><h3>Se marca pagado</h3><p>La pantalla cambia sola y el pago queda guardado con su clave de rastreo.</p></li>
      </ol>
    </div>
  </section>

  <section class="wrap platform" id="plataforma">
    <h2>Todo lo que cobraste, en una pantalla</h2>
    <p class="lead">Lo de hoy, lo que falta por cobrar, tus ingresos por día y el estado de cada QR.</p>
    <img class="shot" src="assets/landing/img/landing/panel.jpg" width="2000" height="990" alt="Panel de Khee Pay con lo cobrado hoy, ingresos de 14 días y estado de los códigos QR">

    <div class="feature">
      <div><h3>Genera el QR en segundos</h3>
        <p>Fija el monto o deja que el cliente lo escriba. Elige cuánto tiempo es válido. Si repites el número de pedido, el sistema evita que lo cobres dos veces.</p></div>
      <img class="shot" loading="lazy" src="assets/landing/img/landing/nuevo.jpg" width="1600" height="1000" alt="Formulario para generar un cobro con vista previa del código QR">
    </div>
    <div class="feature flip">
      <div><h3>Tus cuentas cuadran sin Excel</h3>
        <p>Busca por fecha, pedido o clave de rastreo y exporta a CSV. La conciliación compara tus pagos con los del procesador y separa los tardíos o con monto distinto para que los revises.</p></div>
      <img class="shot" loading="lazy" src="assets/landing/img/landing/recibidas.jpg" width="1600" height="954" alt="Lista de pagos recibidos con clave de rastreo SPEI, banco y monto">
    </div>
    <div class="feature">
      <div><h3>“Pagar con CoDi” en tu tienda en línea</h3>
        <p>El cliente paga sin salir de tu página. Cuando llega el pago, tu tienda se entera y confirma el pedido.</p>
        <details class="tecnico"><summary>Detalles técnicos</summary><p>Una API crea el cobro y un widget lo muestra. El aviso de pago a tu tienda va firmado.</p></details></div>
      <img class="shot" loading="lazy" src="assets/landing/img/landing/widget.jpg" width="1600" height="1000" alt="Ventana de pago con CoDi abierta sobre una tienda de flores">
    </div>
    <p class="note">Pantallas con datos de demostración. Florería Pétalo es un negocio ficticio.</p>
  </section>

  <section class="steps-band" id="recorrido">
    <div class="wrap split">
      <div>
        <h2>De instalarlo a cobrar, sin escribir código</h2>
        <p class="lead">Generar un QR es solo una parte. Khee Pay acompaña lo que pasa antes, durante y después de cada cobro.</p>
      </div>
      <ol class="path">
        <li><div><h3>Instalas</h3><p>Se instala en tu equipo o en un servidor.</p>
          <details class="tecnico"><summary>Detalles técnicos</summary><p>Un comando lo monta en tu equipo, en un servidor o en un VPS.</p></details></div><span class="tag ok">Listo</span></li>
        <li><div><h3>Creas tu negocio</h3><p>Registras tu cuenta desde el navegador.</p></div><span class="tag ok">Listo</span></li>
        <li><div><h3>Conectas pey</h3><p>Usas tu llave o te guiamos para obtenerla.</p></div><span class="tag ok">Listo</span></li>
        <li><div><h3>Armas tu catálogo y tu sitio</h3><p>Productos, textos y página propia. Lo haces a mano o con ayuda del agente.</p></div><span class="tag wip">En desarrollo</span></li>
        <li><div><h3>Cobras y concilias</h3><p>Por QR o enlace hoy. Cobrar directo desde un producto viene en camino.</p></div><span class="tag ok">Listo</span></li>
      </ol>
    </div>
  </section>

  <section class="agent" id="agente">
    <div class="wrap">
      <div class="agent-head">
        <h2>Un agente de IA que captura tu catálogo. Tú lo apruebas.</h2>
        <p>Le das tu menú o tu lista de precios y prepara los productos en un borrador privado. Nada se publica sin tu visto bueno. Es opcional: sin IA, Khee Pay funciona completo. <strong>Está en desarrollo.</strong></p>
      </div>
      <div class="agent-grid">
        <div class="draft" role="img" aria-label="Ejemplo: un negocio pide armar su catálogo y el agente propone tres productos en un borrador por aprobar">
          <p class="ask">Arma mi catálogo con este menú</p>
          <div class="draft-box">
            <div class="draft-top"><b>Borrador</b><span>Solo tú lo ves</span></div>
            <ul>
              <li><span>Café de olla</span><b>$35.00</b></li>
              <li><span>Concha de vainilla</span><b>$22.00</b></li>
              <li><span>Chilaquiles verdes</span><b>$95.00</b></li>
            </ul>
            <div class="draft-foot"><span>3 productos por revisar</span><i>Aprobar y publicar</i></div>
          </div>
        </div>
        <div class="limits">
          <h3>Lo que el agente no puede hacer</h3>
          <ul>
            <li>Crear un cobro, confirmarlo o reembolsarlo</li>
            <li>Cambiar el monto que paga tu cliente</li>
            <li>Ver tus llaves de pey</li>
            <li>Modificar el código QR</li>
            <li>Publicar sin tu aprobación</li>
          </ul>
          <p>También tendrá un tope de gasto y un botón para apagarlo sin detener tus cobros.</p>
          <a href="conocenos.php#ia">Ver cómo cuidamos el uso de IA</a>
        </div>
      </div>
    </div>
  </section>

  <section class="wrap open" id="open-source">
    <div>
      <h2>Abierto, y en tus manos</h2>
      <p class="lead">Khee Pay es software libre. Lo instalas gratis donde tú decidas y tus datos se quedan en tu equipo.</p>
      <details class="tecnico"><summary>Detalles técnicos</summary><p>Licencia AGPL-3.0.</p></details>
      <p class="lead">Si sabes programar, puedes revisarlo, adaptarlo y construir encima.</p>
      <a class="more" href="conocenos.php">Conoce a quienes lo hacemos</a>
    </div>
    <div class="road">
      <h3>Lo que sigue</h3>
      <dl>
        <div><dt>Ahora</dt><dd>Pantalla “Tu catálogo”, cobro desde un producto y una tienda pública para cada negocio.</dd></div>
        <div><dt>Después</dt><dd>Agente de IA, fondos personalizados para la tarjeta del QR y órdenes que juntan productos, cliente y cobro.</dd></div>
        <div><dt>Más adelante</dt><dd>Reportes por periodo, plugins y modelo de IA local.</dd></div>
      </dl>
    </div>
  </section>

  <section class="business" id="negocios">
    <div class="wrap business-grid">
      <h2>Se adapta a como ya vendes</h2>
      <dl>
        <div><dt>En mostrador</dt><dd>Muestras el QR con el total de la venta y esperas a que la pantalla cambie a pagado.</dd></div>
        <div><dt>Por WhatsApp</dt><dd>Mandas el link de pago en el chat. Cada pedido lleva el suyo.</dd></div>
        <div><dt>En línea</dt><dd>Agregas el widget a tu tienda y los pedidos se confirman con el pago.</dd></div>
        <div><dt>Con equipo</dt><dd>Tus operadores cobran, tú configuras. La bitácora registra quién hizo cada movimiento.</dd></div>
      </dl>
    </div>
  </section>

  <section class="wrap faq" id="preguntas">
    <h2>Preguntas frecuentes</h2>
    <div>
      <details open><summary>¿Khee Pay recibe mi dinero?</summary><p>No. El pago va por SPEI de la cuenta de tu cliente a la CLABE de tu negocio. Khee Pay genera el cobro y registra la confirmación.</p></details>
      <details><summary>¿Qué necesita mi cliente para pagar?</summary><p>La app de un banco que participe en CoDi, con CoDi activado. No tiene que crear una cuenta en Khee Pay.</p></details>
      <details><summary>¿Qué necesito yo para cobrar?</summary><p>Una cuenta con CLABE y una cuenta en pey, el procesador que conecta con CoDi. La CLABE se activa para CoDi antes del primer cobro.</p></details>
      <details><summary>¿Ya se puede usar con dinero real?</summary><p>Sí, cuando conectas tu propia cuenta de pey: el dinero llega directo a tu CLABE. Khee Pay sigue en desarrollo.</p></details>
      <details><summary>¿Tengo que saber programar?</summary><p>No para cobrar. La instalación se hace con un comando y lo demás se configura desde el panel. Para agregar el pago a una tienda en línea que ya tienes sí hace falta apoyo técnico.</p></details>
      <details><summary>¿Cuánto cuesta?</summary><p>La versión que instalas en tu equipo es gratuita. El servidor, si usas uno, y las condiciones de pey van por separado. La nube administrada y el soporte aún no tienen precio definido.</p></details>
      <details><summary>¿Qué pasa si pagan tarde o con otro monto?</summary><p>El pago no se pierde ni se da por bueno solo. Se marca como pago tardío o en revisión para que tú decidas.</p></details>
    </div>
  </section>

  <section class="closing">
    <div class="wrap">
      <h2>Tu próximo cobro, sin captura.</h2>
      <a class="btn btn-white" href="login.php" data-plataforma><svg class="ic" aria-hidden="true"><use href="#i-log-in"/></svg>Entrar a Khee Pay</a>
    </div>
  </section>
</main>

<footer class="wrap foot">
  <div class="foot-id"><a class="brand" href="#inicio" aria-label="Khee Pay, inicio"><span class="mark"><svg aria-hidden="true"><use href="#k"/></svg></span><span class="name">khee<span>pay</span></span></a><a class="foot-link" href="conocenos.php#contacto" data-si-contacto><svg class="ic" aria-hidden="true"><use href="#i-mail"/></svg>Contacto</a></div>
  <nav class="foot-legal" aria-label="Legal y secciones"><a href="vision.php">Visión</a><a href="mision.php">Misión</a><a href="filosofia.php">Filosofía</a><a href="terminos.php">Términos</a><a href="privacidad.php">Privacidad</a><a href="arco.php">Derechos ARCO</a></nav>
  <p>CoDi® es una marca de Banco de México. Khee Pay es software independiente que usa la API de pey; no es un producto oficial de Banxico, de pey ni de los bancos mostrados, y no recibe ni custodia fondos. Los logotipos pertenecen a cada banco y solo indican compatibilidad con CoDi.</p>
</footer>

<script src="assets/landing/js/landing.js?v=7"></script>
</body>
</html>
