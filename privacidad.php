<?php
$pagina = 'privacidad';
$titulo = 'Aviso de privacidad';
$descripcion = 'Aviso de privacidad de Khee Pay: qué datos tratamos, para qué y cómo ejercer tus derechos.';
$sinCierre = true;
require __DIR__ . '/includes/landing_top.php';
?>
  <section class="wrap legal-hero">
    <span class="eyebrow">Legal</span>
    <h1>Aviso de privacidad</h1>
    <p class="legal-meta">Última actualización: <span class="ph">[fecha de publicación]</span></p>
  </section>

  <section class="wrap legal-body">
    <aside class="draft" role="note"><b>Borrador, pendiente de revisión legal.</b> Los datos entre corchetes se completan antes de publicar. Este texto no es válido como documento legal hasta que lo apruebe el responsable.</aside>
    <article class="legal-sec" id="s1"><h2><span>01</span>Responsable de tus datos</h2><p><span class="ph">[razón social o nombre del responsable]</span>, con domicilio en <span class="ph">[domicilio]</span>, es responsable del tratamiento de tus datos personales conforme a la Ley Federal de Protección de Datos Personales en Posesión de los Particulares (LFPDPPP).</p></article>
    <article class="legal-sec" id="s2"><h2><span>02</span>Datos que recabamos</h2><p>De quien usa el panel del negocio: nombre, correo electrónico, teléfono, datos del negocio, logotipo, y la CLABE del negocio para recibir los pagos. La CLABE y las llaves de pey se guardan cifradas.</p><p>De quien paga un cobro: nombre y correo, si el negocio o el cliente los proporcionan, y la referencia del cobro. Solo guardamos lo necesario para el cobro y su aviso.</p><p>Datos técnicos: dirección IP, registros de acceso y de auditoría para seguridad de la cuenta.</p></article>
    <article class="legal-sec" id="s3"><h2><span>03</span>Para qué usamos tus datos</h2><p>Crear y gestionar cobros, enviar avisos de pago, operar la cuenta, dar soporte, prevenir fraudes y mantener la seguridad.</p><p>Procesar, con tu autorización, la información que das al agente de IA para armar tu catálogo y textos.</p></article>
    <article class="legal-sec" id="s4"><h2><span>04</span>Con quién los compartimos</h2><p>Compartimos datos solo con proveedores que los necesitan para operar el servicio: pey, para generar cobros y recibir avisos de pago; OpenRouter, para el agente de IA, solo con la información que decides enviarle; y proveedores de infraestructura, para alojar la plataforma. <span class="ph">[confirmar lista final de proveedores y sus encargos]</span></p><p>No vendemos tus datos personales.</p></article>
    <article class="legal-sec" id="s5"><h2><span>05</span>Seguridad</h2><p>Ciframos las llaves de pey y la CLABE, verificamos la firma de los avisos de pago y limitamos el acceso a los datos de cada negocio.</p></article>
    <article class="legal-sec" id="s6"><h2><span>06</span>Cuánto tiempo los guardamos</h2><p>Conservamos tus datos mientras tu cuenta esté activa y después el tiempo que exige la ley. <span class="ph">[definir plazos de conservación por tipo de dato]</span></p></article>
    <article class="legal-sec" id="s7"><h2><span>07</span>Tus derechos</h2><p>Puedes pedir el acceso, rectificación, cancelación u oposición al tratamiento de tus datos (derechos ARCO) y revocar tu consentimiento. Consulta cómo ejercerlos en la <a href="arco.php">página de derechos ARCO</a>.</p></article>
    <article class="legal-sec" id="s8"><h2><span>08</span>Cambios a este aviso</h2><p>Si cambiamos este aviso, publicaremos la versión nueva con su fecha de actualización <span class="ph">[mecanismo de aviso]</span>.</p></article>

  </section>
<?php require __DIR__ . '/includes/landing_bottom.php'; ?>
