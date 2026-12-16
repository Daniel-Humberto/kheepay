<?php
$pagina = 'filosofia';
$titulo = 'Filosofía';
$descripcion = 'Las creencias y criterios que guían las decisiones técnicas y de diseño de Khee Pay.';
require __DIR__ . '/includes/landing_top.php';
?>
  <section class="wrap about-hero">
    <div>
      <h1>Lo sencillo se adopta. Lo complejo se abandona.</h1>
      <p>Estas son las ideas que guían cada decisión técnica y de diseño de Khee Pay. Cuando dudamos, volvemos aquí.</p>
    </div>
    <div class="pieces" aria-hidden="true">
      <i></i><i></i><i></i><i></i><i></i><i class="lg"><svg class="kg" aria-hidden="true"><use href="#k"/></svg></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i>
    </div>
  </section>
</div>

<main id="contenido">
  <section class="wrap split beliefs">
    <div class="side">
      <h2>Lo que guía cada decisión</h2>
      <p>Cinco ideas que no cambian cuando el proyecto crece, aunque sí cambian las herramientas.</p>
    </div>
    <ol class="path">
      <li><div><h3>La solución elegante usa menos piezas</h3><p>Resuelve el problema con lo mínimo. Lo sencillo se entiende, se mantiene y se adopta mejor, y no buscamos la solución más sofisticada sino la que alguien puede explicar en una frase.</p></div></li>
      <li><div><h3>La comunidad es parte del producto</h3><p>Una tecnología se sostiene cuando la gente la usa, la prueba, la corrige y la comparte. Por eso el código es abierto y la documentación está pensada para quien empieza.</p></div></li>
      <li><div><h3>Menos frameworks, más estándares</h3><p>PHP y JavaScript sin framework de interfaz. Menos capas significan menos sorpresas, menos actualizaciones forzadas y una curva de aprendizaje más corta.</p></div></li>
      <li><div><h3>Plug and play antes que configuración infinita</h3><p>Un negocio debe poder instalar y empezar a cobrar con pasos claros. Lo avanzado existe, pero no debe estorbar en el primer uso.</p></div></li>
      <li><div><h3>La IA ayuda; las reglas cuidan el dinero</h3><p>La IA redacta, sugiere y personaliza. Los cobros, los precios y los avisos de pago siguen reglas fijas y pasan por la aprobación de la persona.</p></div></li>
    </ol>
  </section>

  <section class="wrap choices">
    <h2>Cuando dudamos, elegimos</h2>
    <table>
      <thead><tr><th scope="col">Dudamos entre</th><th scope="col">Elegimos</th></tr></thead>
      <tbody>
        <tr><th scope="row">Una dependencia nueva</th><td><?= icono('circle-check') ?>La librería madura, con documentación y comunidad activa.</td></tr>
        <tr><th scope="row">Un framework de interfaz</th><td><?= icono('circle-check') ?>HTML, CSS y JavaScript sencillo.</td></tr>
        <tr><th scope="row">Más opciones de configuración</th><td><?= icono('circle-check') ?>El valor por defecto que funciona a la primera.</td></tr>
        <tr><th scope="row">Automatizar una decisión de dinero</th><td><?= icono('circle-check') ?>Pedir la confirmación de la persona.</td></tr>
        <tr><th scope="row">Un diseño llamativo</th><td><?= icono('circle-check') ?>Uno que se entienda sin explicación.</td></tr>
      </tbody>
    </table>
  </section>

  <section class="democ-band">
    <div class="wrap democ">
      <span class="sec-kicker">Democratizar la tecnología</span>
      <blockquote>Democratizar la tecnología no es solo dar acceso. Es que las herramientas sean fáciles de usar y de aprender. Una solución muy buena pero complicada se queda en pocas manos, y lo elegante que nadie puede usar no transforma a nadie.</blockquote>
    </div>
  </section>

  <section class="quote-band">
    <div class="wrap quote">
      <blockquote>Un botón debe decir lo que hace, un error debe decir qué hacer y un cobro no debe requerir leer un manual.</blockquote>
      <p>Diseño que da confianza</p>
    </div>
  </section>
<?php require __DIR__ . '/includes/landing_bottom.php'; ?>
