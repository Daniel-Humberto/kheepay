<?php
$pagina = 'vision';
$titulo = 'Visión';
$descripcion = 'La visión de Khee Pay: que cobrar con CoDi y tener presencia digital sea accesible para cualquier negocio en México.';
require __DIR__ . '/includes/landing_top.php';
?>
  <section class="wrap about-hero">
    <div>
      <h1>Cobrar digitalmente no debería depender de saber programar.</h1>
      <p>Imaginamos un México en el que cualquier negocio, desde la florería de la esquina hasta quien vende por WhatsApp, cobre con la misma confianza que una empresa grande.</p>
    </div>
    <div class="climb" aria-hidden="true">
      <svg class="line" viewBox="0 0 600 330" preserveAspectRatio="none"><path d="M0 330C50 320 60 245 100 245S240 150 300 150 420 55 500 55 570 20 600 0"/></svg>
      <div><i><?= icono('qr-code') ?></i>Cobrar</div>
      <div><i><?= icono('store') ?></i>Vender</div>
      <div><i><?= icono('sparkles') ?></i>Personalizar</div>
    </div>
  </section>
</div>

<main id="contenido">
  <section class="wrap quote">
    <blockquote>La tecnología que de verdad cambia algo es la que la gente puede entender, usar y mejorar.</blockquote>
    <p>Nuestro punto de partida</p>
  </section>

  <section class="steps-band">
    <div class="wrap split">
      <h2>El puente que falta</h2>
      <div class="prose">
        <p>La infraestructura ya existe. CoDi permite pagar desde la app del banco con un QR, y SPEI mueve el dinero de banco a banco.</p>
        <p>Lo que todavía falta es el puente: un sistema que un negocio pequeño pueda usar sin contratar a alguien que programe la conexión. Hoy muchos siguen cobrando con una captura de pantalla, esperando el aviso y cuadrando a mano.</p>
      </div>
    </div>
  </section>

  <section class="wrap assure">
    <h2>Lo que queremos asegurar</h2>
    <ul class="sheet trio">
      <li><span class="tile"><?= icono('store') ?></span><h3>Acceso</h3><p>Cobrar desde el primer día, sin importar el tamaño del negocio ni los conocimientos técnicos de quien lo opera.</p></li>
      <li><span class="tile"><?= icono('server') ?></span><h3>Control</h3><p>Cada negocio decide dónde vive su sistema, qué datos guarda y cómo se ve su cobro. Autohospedado y de código abierto.</p></li>
      <li><span class="tile"><?= icono('shield-check') ?></span><h3>Confianza</h3><p>El dinero va directo de banco a banco. Khee Pay crea el cobro y recibe el aviso de pago, nada más. La IA sugiere, pero no mueve dinero.</p></li>
    </ul>
  </section>

  <section class="wrap split route">
    <h2>Tres etapas, en orden</h2>
    <ol class="path">
      <li><div><h3>Cobrar</h3><p>Cobros CoDi con QR único y link de pago, con aviso cuando el cliente paga.</p></div><span class="tag ok">Hoy</span></li>
      <li><div><h3>Vender</h3><p>Catálogo de productos, tienda pública por negocio y órdenes ligadas a su cobro.</p></div><span class="tag wip">En marcha</span></li>
      <li><div><h3>Personalizar con palabras</h3><p>El negocio describe lo que quiere, y el sistema lo construye. Nada se publica sin su aprobación.</p></div><span class="tag next">Lo que sigue</span></li>
    </ol>
  </section>
<?php require __DIR__ . '/includes/landing_bottom.php'; ?>
