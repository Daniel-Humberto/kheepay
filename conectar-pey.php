<?php
require __DIR__ . '/includes/bootstrap.php';
require_login(true);
$title = 'Conectar pey'; $active = 'conectar'; $page_script = 'Onboarding.init()';
$extra_js = ['assets/js/onboarding.js'];
require __DIR__ . '/includes/layout_top.php';
?>
<?php if (isset($_GET['nuevo'])): ?>
<div class="alert alert-info" role="status"><b>¡Tu cuenta está lista!</b> Sigue estos pasos para empezar a cobrar con CoDi. Tu avance se guarda: puedes cerrar la página y volver.</div>
<?php endif; ?>

<ol class="onboard" id="ob-progress" aria-label="Pasos para empezar a cobrar">
  <li data-step="key"><b>1</b><span>Tu cuenta de pey</span></li>
  <li data-step="clabe"><b>2</b><span>Tu CLABE (CoDi)</span></li>
  <li data-step="webhook"><b>3</b><span>Avisos de pago</span></li>
  <li data-step="first"><b>4</b><span>Primer cobro</span></li>
</ol>

<div class="alert alert-info" id="ob-mock" hidden>Modo demo: las llaves no se validan contra pey y los pagos se simulan.</div>

<!-- Demo con cuenta compartida (plug and play) -->
<section class="card" id="ob-pnp" hidden aria-labelledby="pnp-h">
  <header class="card-head"><div><h2 id="pnp-h">Demo con cuenta compartida activa</h2><p class="muted">Ya puedes cobrar: usas la CLABE de prueba compartida de pey, sin tener cuenta propia.</p></div>
    <span class="chip chip-qr">Prueba</span></header>
  <ul class="status-list">
    <li class="ok">Cobros reales de centavos, con tope de <b id="pnp-max">—</b> por cobro</li>
    <li class="ok">CLABE de prueba de pey: <code class="mono" id="pnp-clabe"></code> <button type="button" class="btn btn-ghost btn-sm" id="pnp-copy">Copiar</button></li>
  </ul>
  <div class="alert alert-warn" role="note"><b>Lo que se paga no se devuelve.</b> El dinero llega a la cuenta de prueba compartida de pey, no a tu banco. Úsalo solo para probar con centavos.</div>
  <div class="btn-row">
    <a class="btn btn-accent" href="nuevo-cobro.php?monto=0.01&amp;concepto=Cobro%20de%20prueba">Hacer un cobro de prueba →</a>
    <button type="button" class="btn btn-primary" id="pnp-to-own">Conectar mi propia cuenta de pey</button>
  </div>
</section>

<!-- Paso 1 (sin camino elegido) -->
<section class="card" id="ob-choose" hidden aria-labelledby="choose-h">
  <h2 id="choose-h">¿Ya tienes una API key de pey?</h2>
  <p class="muted">pey es el servicio que conecta tu cuenta bancaria con CoDi. Con tu propia cuenta, el dinero llega directo a tu CLABE.</p>
  <div class="choice-grid">
    <button type="button" class="choice" data-go="key">
      <b>Sí, ya tengo mi API key</b><span>La pego y la reviso con pey ahora mismo.</span>
    </button>
    <button type="button" class="choice" data-go="guide">
      <b>Todavía no tengo cuenta en pey</b><span>Te guío paso a paso (es gratis, unos 10 minutos).</span>
    </button>
  </div>
  <p class="hint" data-back-pnp hidden>¿Solo quieres probar? <button type="button" class="btn btn-ghost btn-sm" data-action="to-pnp">Volver a la demo con cuenta compartida</button></p>
</section>

<!-- Paso 1: guía para crear la cuenta y la llave en pey -->
<section class="card" id="ob-guide" hidden aria-labelledby="guide-h">
  <header class="card-head"><div><h2 id="guide-h">Crea tu cuenta y tu API key en pey</h2><p class="muted">Son 4 pasos en el portal de pey. Cuando termines, regresa aquí y pega tu llave.</p></div>
    <button type="button" class="btn btn-ghost btn-sm" data-go="choose">← Volver</button></header>
  <ol class="guide-steps">
    <li><b>Crea tu cuenta en pey.</b> Regístrate y completa tu perfil.
      <a class="btn btn-ghost btn-sm" data-portal="signup" target="_blank" rel="noopener">Abrir portal de pey ↗</a></li>
    <li><b>Registra tu CLABE para CoDi.</b> En <i>Finanzas</i> crea una cuenta de pago tipo <code>codi</code>. Banxico la activa en hasta <b>5 días hábiles</b>.
      <a class="btn btn-ghost btn-sm" data-portal="finance" target="_blank" rel="noopener">Ir a Finanzas ↗</a>
      <p class="hint">No quieres esperar: en el paso 2 de este asistente puedes usar la CLABE de prueba de pey, que se activa al instante.</p></li>
    <li><b>Crea tu API key.</b> En <i>Desarrollador</i> haz clic en <i>Crear API Key</i>, ponle un nombre (por ejemplo «Khee Pay») y liga tu cuenta de pago CoDi.
      <a class="btn btn-ghost btn-sm" data-portal="developers" target="_blank" rel="noopener">Ir a Desarrollador ↗</a></li>
    <li><b>Copia la llave y regresa aquí.</b> pey solo la muestra completa al crearla: guárdala en un lugar seguro.</li>
  </ol>
  <div class="btn-row">
    <button type="button" class="btn btn-primary" data-go="key">Ya tengo mi API key →</button>
    <a class="btn btn-ghost" data-portal="docs_api_key" target="_blank" rel="noopener">Guía oficial de pey ↗</a>
  </div>
</section>

<!-- Paso 1: pegar y validar la llave -->
<form class="card form-card" id="ob-key" novalidate hidden aria-labelledby="key-h">
  <header class="card-head"><div><h2 id="key-h">Pega tu API key de pey</h2><p class="muted">La revisamos con pey y la guardamos cifrada. Nadie de tu equipo podrá verla completa.</p></div>
    <button type="button" class="btn btn-ghost btn-sm" data-go="choose">← Volver</button></header>
  <details class="help"><summary>¿Qué es una API key?</summary>
    <p>Es una contraseña especial que le permite a esta plataforma crear cobros en tu nombre dentro de pey. La encuentras (o la creas) en el portal de pey, sección <i>Desarrollador</i>.</p></details>
  <label class="field"><span>API key de pey</span>
    <div class="input-icon no-icon">
      <input type="password" data-secret-name="la llave" name="api_key" id="api-key" required autocomplete="off" spellcheck="false" class="mono" placeholder="Pega aquí la llave que copiaste" aria-describedby="key-error">
    </div></label>
  <div class="alert alert-error" id="key-error" role="alert" hidden></div>
  <button class="btn btn-primary btn-block" id="key-btn">Validar mi llave</button>
  <p class="hint">¿No la encuentras? En <a data-portal="developers" target="_blank" rel="noopener">Desarrollador</a> puedes crear una nueva.
    ¿Aún no tienes cuenta? <button type="button" class="linklike" data-go="guide">Te explico cómo crearla</button>.</p>
</form>

<!-- Paso 2: CLABE / cuenta CoDi -->
<section class="card" id="ob-clabe" hidden aria-labelledby="clabe-h">
  <header class="card-head"><div><h2 id="clabe-h">¿A qué cuenta quieres recibir tu dinero?</h2><p class="muted">Tu llave ya quedó guardada. Ahora elige la CLABE que recibirá los pagos de CoDi.</p></div>
    <span class="chip chip-qr" id="key-chip"></span></header>
  <details class="help"><summary>¿Qué es la CLABE y qué es CoDi?</summary>
    <p>La CLABE son los 18 dígitos de tu cuenta bancaria, donde llega el dinero. CoDi es el sistema de cobro por QR de los bancos de México: para usarlo, Banxico debe activar tu CLABE (puede tardar hasta 5 días hábiles).</p></details>

  <div id="clabe-opts">
    <div class="choice-grid">
      <button type="button" class="choice rec" id="clabe-test-btn">
        <b>Usar la CLABE de prueba de pey <em class="tag">Recomendado para probar</em></b>
        <span>Se activa al instante, para probar.</span>
        <span class="alert alert-danger in-card" role="note"><svg class="warn-ico" viewBox="0 0 24 24" aria-hidden="true" width="18" height="18"><path fill="currentColor" d="M12 2 1 21h22L12 2Zm1 15h-2v-2h2v2Zm0-4h-2V9h2v4Z"/></svg><span><b>Solo para validar que la plataforma funciona. Los cobros son REALES y el dinero NO se reembolsa. Cobra solo centavos.</b></span></span>
      </button>
      <button type="button" class="choice" id="clabe-own-btn">
        <b>Registrar mi propia CLABE</b>
        <span>El dinero llegará a tu cuenta. Banxico la activa en hasta 5 días hábiles.</span>
      </button>
    </div>
  </div>

  <form id="clabe-form" class="form-card flat" novalidate hidden>
    <label class="field"><span>Nombre para reconocerla</span>
      <input name="alias" required maxlength="80" placeholder="Cuenta principal" autocomplete="off"></label>
    <label class="field"><span>Titular de la cuenta</span>
      <input name="holder" required minlength="2" maxlength="200" placeholder="Nombre o razón social tal como aparece en el banco" autocomplete="off"></label>
    <label class="field"><span>CLABE de 18 dígitos <small class="counter" id="clabe-info" aria-live="polite"></small></span>
      <input name="clabe" required inputmode="numeric" maxlength="22" class="mono" placeholder="18 dígitos" autocomplete="off" aria-describedby="clabe-error"></label>
    <div class="alert alert-error" id="clabe-error" role="alert" hidden></div>
    <div class="btn-row">
      <button class="btn btn-primary" id="clabe-save">Registrar mi CLABE</button>
      <button type="button" class="btn btn-ghost" id="clabe-back">← Elegir otra opción</button>
    </div>
  </form>

  <div id="clabe-wait" class="wait-box" role="status" aria-live="polite" hidden>
    <span class="spinner" aria-hidden="true"></span>
    <p><b id="clabe-wait-title">Activando tu CLABE…</b><br><span class="muted" id="clabe-wait-sub">Esto toma unos segundos. No cierres la página.</span></p>
  </div>

  <div id="clabe-result" class="alert alert-warn" role="status" hidden>
    <p id="clabe-result-text"></p>
    <div class="btn-row">
      <button type="button" class="btn btn-primary btn-sm" id="clabe-continue">Continuar →</button>
      <button type="button" class="btn btn-ghost btn-sm" id="clabe-use-test" hidden>Usar la CLABE de prueba mientras tanto</button>
    </div>
  </div>
  <div class="alert alert-error" id="clabe-global-error" role="alert" hidden></div>
</section>

<!-- Paso 3: avisos de pago (webhook) -->
<form class="card form-card" id="ob-webhook" novalidate hidden aria-labelledby="hook-h">
  <header class="card-head"><div><h2 id="hook-h">Activa los avisos de pago</h2><p class="muted">Para que el cobro cambie a <b>Pagado</b> solo, cuando tu cliente paga.</p></div></header>
  <details class="help"><summary>¿Qué es un webhook?</summary>
    <p>Es una dirección de internet a la que pey avisa cuando alguien paga. Tú solo la copias de aquí y la pegas en el portal de pey.</p></details>
  <ol class="guide-steps">
    <li><b>Copia la dirección de avisos.</b> Es única para tu negocio.
      <div class="copy-field"><input readonly id="webhook-url" class="mono" aria-label="Dirección de avisos (URL del webhook)"><button type="button" class="btn btn-primary btn-sm" id="copy-url">Copiar</button></div></li>
    <li><b>Pégala en pey.</b> En <i>Desarrollador</i>, haz clic en el <b>engrane</b> de tu API key → <i>Webhook</i>, pega la dirección y presiona <i>Crear Webhook</i>.
      <a class="btn btn-ghost btn-sm" data-portal="developers" target="_blank" rel="noopener">Ir a Desarrollador ↗</a></li>
    <li><b>Copia el secreto que te muestra pey</b> (empieza con <code>whsec_</code>) y pégalo aquí abajo.</li>
  </ol>
  <label class="field"><span>Secreto del webhook</span>
    <input type="password" data-secret-name="el secreto" name="secret" id="webhook-secret" required autocomplete="off" spellcheck="false" class="mono" placeholder="whsec_…" aria-describedby="webhook-error"></label>
  <div class="alert alert-error" id="webhook-error" role="alert" hidden></div>
  <div class="btn-row">
    <button class="btn btn-primary" id="webhook-btn">Guardar y terminar</button>
    <button type="button" class="btn btn-ghost" data-go="key">Usar otra API key</button>
  </div>
</form>

<!-- Paso 4: listo -->
<section class="card" id="ob-ready" hidden aria-labelledby="ready-h">
  <h2 id="ready-h">¡Listo! Tu negocio ya puede cobrar con CoDi</h2>
  <ul class="status-list">
    <li class="ok">API key de pey validada <span class="mono" id="ready-key"></span></li>
    <li id="ready-clabe">Revisando tu CLABE…</li>
    <li id="ready-event">Esperando el primer aviso de pey: se confirma solo con tu primer cobro.</li>
  </ul>
  <div class="btn-row">
    <a class="btn btn-accent" href="nuevo-cobro.php?monto=0.01&amp;concepto=Cobro%20de%20prueba">Hacer un cobro de prueba de $0.01 →</a>
    <a class="btn btn-ghost" href="usuarios.php">Agregar cajas o sucursales</a>
    <a class="btn btn-ghost" href="dashboard.php">Ir al resumen</a>
  </div>
  <div class="alert alert-danger" id="ready-test-alert" role="note" hidden><svg class="warn-ico" viewBox="0 0 24 24" aria-hidden="true" width="18" height="18"><path fill="currentColor" d="M12 2 1 21h22L12 2Zm1 15h-2v-2h2v2Zm0-4h-2V9h2v4Z"/></svg><span><b>Estás usando la CLABE de prueba: los pagos NO se reembolsan.</b> Cobra solo centavos y cambia a tu CLABE real cuando estés listo.</span></div>
  <p class="hint">Paga el QR desde la app de tu banco: el cobro se marca como Pagado automáticamente. Con la CLABE de prueba el dinero no se devuelve, por eso son solo centavos.</p>
  <details class="more"><summary>Cambiar la conexión</summary>
    <p class="hint">Si cambias la API key, el webhook anterior deja de valer y tendrás que registrarlo de nuevo en pey.</p>
    <div class="btn-row">
      <button type="button" class="btn btn-danger-ghost btn-sm" data-go="key">Reemplazar API key</button>
      <button type="button" class="btn btn-ghost btn-sm" data-go="clabe">Cambiar mi CLABE</button>
    </div>
    <p class="hint" data-back-pnp hidden>También puedes volver a probar sin cuenta propia:
      <button type="button" class="btn btn-ghost btn-sm" data-action="to-pnp">Volver a la demo con cuenta compartida</button></p>
  </details>
</section>

<details class="more tech" id="ob-tech">
  <summary>Detalles técnicos</summary>
  <dl class="tech-list">
    <dt>URL del webhook</dt><dd class="mono" id="tech-webhook">—</dd>
    <dt>Base de la API</dt><dd class="mono" id="tech-api">—</dd>
  </dl>
  <pre class="code" id="tech-state" tabindex="0" aria-label="Estado crudo de la conexión (sin secretos)"></pre>
</details>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
