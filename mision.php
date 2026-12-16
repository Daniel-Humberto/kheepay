<?php
$pagina = 'mision';
$titulo = 'Misión';
$descripcion = 'La misión de Khee Pay: un sistema de cobro abierto, sencillo y propio para cualquier negocio.';
require __DIR__ . '/includes/landing_top.php';
?>
  <section class="wrap about-hero">
    <div>
      <h1>Dar a cualquier negocio un sistema de cobro abierto, sencillo y suyo.</h1>
      <p>Khee Pay existe para que un negocio cobre con CoDi, venda en línea y tenga su propia presencia digital, sin necesidad de ser programador.</p>
    </div>
    <ul class="mosaic">
      <li><?= icono('qr-code') ?><div><h3>Cobrar con CoDi</h3><p>QR único y link de pago. Aviso cuando el cliente paga.</p></div></li>
      <li><?= icono('store') ?><div><h3>Vender en línea</h3><p>Catálogo y tienda pública con botón o QR de pago.</p></div></li>
      <li class="wide"><?= icono('pen-line') ?><div><h3>Ajustarlo con palabras</h3><p>Cambios en lenguaje natural, con un flujo que muestra qué va a cambiar antes de aplicarlo.</p></div></li>
      <li class="wide"><?= icono('palette') ?><div><h3>Presencia propia <span class="tag wip">En construcción</span></h3><p>Una página web para el negocio, con imágenes que le den buena imagen.</p></div></li>
    </ul>
  </section>
</div>

<main id="contenido">
  <section class="wrap money" id="dinero">
    <h2>Cómo se mueve tu dinero</h2>
    <p class="lead">Va de banco a banco. Khee Pay crea el cobro y recibe el aviso de que se pagó, nada más.</p>
    <div class="sheet">
      <ol class="flow five">
        <li class="node"><span class="tile"><?= icono('smartphone') ?></span><b>Tu cliente</b><span>Escanea el QR o abre el link</span></li>
        <li class="node white"><span class="tile"><span class="bankset"><img src="assets/landing/img/bancos/bbva.svg" alt="BBVA"><img src="assets/landing/img/bancos/nu.svg" alt="Nu"><img src="assets/landing/img/bancos/santander.svg" alt="Santander"><img src="assets/landing/img/bancos/banorte.svg" alt="Banorte"></span></span><b>Su banco</b><span>Autoriza en su propia app</span></li>
        <li class="node deep"><span class="tile"><?= icono('arrow-left-right') ?></span><b>SPEI</b><span>El sistema de Banco de México mueve el dinero</span></li>
        <li class="node"><span class="tile"><?= icono('landmark') ?></span><b>Tu banco</b><span>Recibe la transferencia</span></li>
        <li class="node good"><span class="tile"><?= icono('wallet') ?></span><b>Tu CLABE</b><span>El dinero queda en tu cuenta</span></li>
      </ol>
      <div class="loop">
        <p><img src="assets/landing/img/marcas/codi.png" alt="">Crea el cobro CoDi</p>
        <div class="khee"><span class="tile"><svg class="kg" aria-hidden="true"><use href="#k"/></svg></span><b>Khee Pay</b><span>Fuera del camino del dinero</span></div>
        <p><?= icono('bell') ?>Recibe el aviso de pago</p>
      </div>
    </div>
    <p class="note">Bancos mostrados como ejemplo de compatibilidad con CoDi. No respaldan ni patrocinan Khee Pay.</p>
  </section>

  <section class="steps-band limits-band">
    <div class="wrap whatif">
      <h2>Los límites también son parte de la misión</h2>
      <ul>
        <li><?= icono('landmark') ?><div><b>No somos un banco</b><p>No custodiamos dinero ni lo movemos por nuestra cuenta.</p></div></li>
        <li><?= icono('ban') ?><div><b>No somos un producto oficial</b><p>No pertenecemos a Banco de México, pey ni a los bancos mostrados.</p></div></li>
        <li><?= icono('lock') ?><div><b>La IA no mueve dinero</b><p>No define precios ni crea cobros por su cuenta.</p></div></li>
        <li><?= icono('pen-line') ?><div><b>Sin promesas vacías</b><p>Lo que todavía está en construcción se dice como tal.</p></div></li>
      </ul>
    </div>
  </section>

  <section class="wrap principles promises">
    <h2>Cinco compromisos de todos los días</h2>
    <dl>
      <div><dt><?= icono('code-xml') ?>Código abierto <span class="tag">AGPL</span></dt><dd>Cualquiera puede leerlo, probarlo, mejorarlo y alojarlo.</dd></div>
      <div><dt><?= icono('wallet') ?>Sin custodia <span class="tag">pey</span></dt><dd>Los pagos se liquidan en la cuenta del negocio.</dd></div>
      <div><dt><?= icono('user-check') ?>Flujos validados <span class="tag">CoDi</span></dt><dd>Cada acción importante pide confirmación clara.</dd></div>
      <div><dt><?= icono('sparkles') ?>Con límites <span class="tag">IA</span></dt><dd>Propone borradores. No define precios ni crea cobros.</dd></div>
      <div><dt><?= icono('zap') ?>Instalación simple <span class="tag">khee.sh</span></dt><dd>Un instalador y documentación para empezar.</dd></div>
    </dl>
  </section>
<?php require __DIR__ . '/includes/landing_bottom.php'; ?>
