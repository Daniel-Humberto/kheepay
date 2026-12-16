<?php
$pagina = 'terminos';
$titulo = 'Términos y condiciones';
$descripcion = 'Términos y condiciones de uso de Khee Pay: alcance del servicio, pagos, responsabilidades y licencia del software.';
$sinCierre = true;
require __DIR__ . '/includes/landing_top.php';
?>
  <section class="wrap legal-hero">
    <span class="eyebrow">Legal</span>
    <h1>Términos y condiciones</h1>
    <p class="legal-meta">Última actualización: <span class="ph">[fecha de publicación]</span></p>
  </section>

  <section class="wrap legal-body">
    <aside class="draft" role="note"><b>Borrador, pendiente de revisión legal.</b> Los datos entre corchetes se completan antes de publicar. Este texto no es válido como documento legal hasta que lo apruebe el responsable.</aside>
    <article class="legal-sec" id="s1"><h2><span>01</span>Quiénes somos</h2><p>Khee Pay es un software de código abierto para cobrar con CoDi® mediante QR y link de pago. Lo distribuimos bajo licencia AGPL-3.0. Khee Pay es software independiente: no es un producto de pey, de Banco de México ni de los bancos mostrados.</p><p>El responsable de la plataforma es <span class="ph">[razón social o nombre del responsable]</span>, con domicilio en <span class="ph">[domicilio]</span> y contacto en <span class="ph">[correo de contacto]</span>.</p></article>
    <article class="legal-sec" id="s2"><h2><span>02</span>Uso del servicio</h2><p>Puedes usar Khee Pay para crear cobros y recibir avisos de pago de tu negocio. Eres responsable de la información que registras: datos del negocio, productos, precios y datos de tus clientes.</p><p>No debes usar el servicio para actividades ilícitas, para suplantar a otra persona o para intentar vulnerar la plataforma o a otros usuarios.</p></article>
    <article class="legal-sec" id="s3"><h2><span>03</span>Pagos y fondos</h2><p>Khee Pay no recibe ni custodia fondos. Los pagos se liquidan directamente en la cuenta CLABE del negocio, a través de pey, y dependen de pey y de las instituciones bancarias.</p><p>Si cobramos alguna comisión por el servicio, se mostrará antes de cada operación. <span class="ph">[definir si habrá comisiones y su monto]</span></p></article>
    <article class="legal-sec" id="s4"><h2><span>04</span>Cuenta y seguridad</h2><p>Eres responsable de tus credenciales y de la actividad de tu cuenta. Avisa de inmediato si detectas un uso no autorizado.</p></article>
    <article class="legal-sec" id="s5"><h2><span>05</span>Inteligencia artificial</h2><p>El agente de IA sugiere borradores de catálogo y textos. Tú revisas y apruebas cada cambio. El agente no define precios, no crea cobros y no mueve dinero.</p></article>
    <article class="legal-sec" id="s6"><h2><span>06</span>Disponibilidad y garantías</h2><p>Buscamos que el servicio esté disponible todo el tiempo, pero no garantizamos disponibilidad continua. <span class="ph">[ajustar acuerdo de nivel de servicio, si aplica]</span></p><p>El software se entrega sin garantía, en los términos de la licencia AGPL-3.0.</p></article>
    <article class="legal-sec" id="s7"><h2><span>07</span>Propiedad intelectual</h2><p>El código fuente se rige por la licencia AGPL-3.0. CoDi® es una marca de Banco de México; las demás marcas y logotipos pertenecen a sus respectivos dueños y se usan solo para identificar servicios.</p></article>
    <article class="legal-sec" id="s8"><h2><span>08</span>Cambios a estos términos</h2><p>Podemos actualizar estos términos. Avisaremos de los cambios importantes <span class="ph">[mecanismo de aviso]</span>. Si sigues usando el servicio después del aviso, aceptas la versión vigente.</p></article>
    <article class="legal-sec" id="s9"><h2><span>09</span>Ley aplicable y contacto</h2><p>Estos términos se rigen por las leyes de México. <span class="ph">[jurisdicción aplicable, a definir por el responsable]</span>. Para dudas escribe a <span class="ph">[correo de contacto]</span>.</p></article>

  </section>
<?php require __DIR__ . '/includes/landing_bottom.php'; ?>
