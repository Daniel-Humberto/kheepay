<?php
require __DIR__ . '/includes/bootstrap.php';
require_login(true);
$title = 'Mi negocio'; $active = 'configuracion'; $page_script = 'Pages.business()';
$extra_js = ['assets/js/logo-uploader.js'];
require __DIR__ . '/includes/layout_top.php';
$tabs = [
  'negocio' => 'Negocio',
  'cobros' => 'Cobros y CoDi',
  'integracion' => 'Integración',
  'avisos' => 'Avisos',
];
?>
<section class="card store-shortcut" aria-labelledby="store-shortcut-title">
  <div>
    <h2 id="store-shortcut-title">Tienda en línea</h2>
    <p class="muted">Vende con cobros por CoDi y personaliza la página de tu tienda con ayuda del agente de IA.</p>
  </div>
  <a class="btn btn-primary" href="catalogo.php?tab=pagina">Configurar tienda</a>
</section>
<ol class="onboard" id="onboard">
  <li data-step="biz"><b>1</b><span>Datos del negocio</span></li>
  <li data-step="clabe"><b>2</b><span>Cuenta CLABE</span></li>
  <li data-step="active"><b>3</b><span>Activación CoDi</span></li>
  <li data-step="first"><b>4</b><span>Primer cobro</span></li>
</ol>

<section class="card cat-shell" aria-labelledby="negocio-title">
  <header class="cat-head">
    <div>
      <h2 id="negocio-title">Mi negocio</h2>
      <p class="muted">Datos, cobros, integraciones y avisos. Cada formulario se abre en una ventana.</p>
    </div>
  </header>

  <nav class="cat-tabs cat-tabs--wrap" role="tablist" aria-label="Secciones de Mi negocio">
    <?php foreach ($tabs as $key => $label): ?>
    <button type="button" role="tab" id="tab-<?= $key ?>" aria-controls="panel-<?= $key ?>" data-tab="<?= $key ?>"
      aria-selected="<?= $key === 'negocio' ? 'true' : 'false' ?>" tabindex="<?= $key === 'negocio' ? '0' : '-1' ?>"><?= $label ?></button>
    <?php endforeach; ?>
  </nav>

  <div class="cat-panel" role="tabpanel" id="panel-negocio" data-panel="negocio" aria-labelledby="tab-negocio">
    <div class="cat-grid">
      <div class="cat-block" id="logo-card">
        <h3>Logo del negocio</h3>
        <p class="muted">Aparece arriba, al centro, en la tarjeta de cobro que descarga o envías a tu cliente. PNG, JPG o WebP de hasta 2 MB.</p>
        <div class="logo-preview" id="logo-preview" hidden><img id="logo-img" alt="Logo del negocio"></div>
        <div class="form-row">
          <input type="file" id="logo-file" accept="image/png,image/jpeg,image/webp" aria-describedby="logo-msg">
          <button type="button" class="btn btn-primary btn-sm" id="logo-save" disabled>Guardar logo</button>
        </div>
        <p class="muted small-gap" id="logo-msg" role="status"></p>
      </div>
      <div class="cat-block">
        <h3>Datos del negocio</h3>
        <p class="muted">Nombre comercial, giro, ciudad y datos del dueño. Aparecen en el link de pago que ve tu cliente.</p>
        <button type="button" class="btn btn-primary" data-open-dialog="biz-dialog">Editar datos</button>
      </div>
    </div>
  </div>

  <div class="cat-panel" role="tabpanel" id="panel-cobros" data-panel="cobros" aria-labelledby="tab-cobros" hidden>
    <div class="cat-grid">
      <div class="cat-block">
        <header class="cat-block-head"><h3>Cuenta CLABE</h3><span id="codi-badge"></span></header>
        <p class="muted">Aquí llega el dinero por SPEI. Se valida el dígito verificador y se guarda cifrada.</p>
        <div class="bank-current" id="bank-current" hidden></div>
        <p class="hint">Banxico puede tardar hasta 5 días hábiles en activar una cuenta nueva (PENDING → PROCESSING → ACTIVE).</p>
        <div class="btn-row">
          <button type="button" class="btn btn-primary" data-open-dialog="bank-dialog">Registrar CLABE</button>
          <button type="button" class="btn btn-ghost" id="bank-refresh">Consultar estado</button>
        </div>
      </div>
    </div>
  </div>

  <div class="cat-panel" role="tabpanel" id="panel-integracion" data-panel="integracion" aria-labelledby="tab-integracion" hidden>
    <div class="cat-grid">
      <div class="cat-block">
        <h3>Aviso a tu sistema (webhook)</h3>
        <p class="muted">Cuando un cobro se paga, enviamos un POST firmado a tu URL y reintentamos con espera creciente si falla.</p>
        <button type="button" class="btn btn-primary" data-open-dialog="hook-dialog">Configurar aviso</button>
      </div>
      <div class="cat-block">
        <header class="cat-block-head"><h3>Llaves de API</h3>
          <button type="button" class="btn btn-primary btn-sm" data-open-dialog="key-dialog">Nueva llave</button></header>
        <p class="muted">Para que tu tienda en línea, POS o automatizaciones creen cobros con <code>POST /v1/charges</code>.</p>
        <div class="alert alert-info" id="new-key" hidden></div>
      </div>
    </div>
    <div class="table-wrap">
      <table class="table"><thead><tr><th>Nombre</th><th>Llave</th><th>Creada</th><th>Último uso</th><th>Estado</th><th></th></tr></thead><tbody id="keys"></tbody></table>
    </div>
    <div class="cat-grid">
      <div class="cat-block">
        <h3>Ejemplo: crear un cobro desde tu backend</h3>
        <pre class="code" id="curl-example"></pre>
      </div>
      <div class="cat-block">
        <h3>Widget para tu sitio</h3>
        <pre class="code" id="widget-example"></pre>
        <p class="hint">Mira la <a href="demo-tienda.php" target="_blank">tienda demo</a> funcionando con este widget.</p>
      </div>
    </div>
  </div>

  <div class="cat-panel" role="tabpanel" id="panel-avisos" data-panel="avisos" aria-labelledby="tab-avisos" hidden>
    <header class="cat-block-head"><p class="muted">Últimos 50 · reintentos automáticos hasta 8 veces</p>
      <button class="btn btn-ghost btn-sm" onclick="Pages.loadNotifications()">Actualizar</button></header>
    <div class="table-wrap">
      <table class="table"><thead><tr><th>Creado</th><th>Evento</th><th>Estado</th><th>Intentos</th><th>Respuesta</th><th>Detalle</th></tr></thead><tbody id="notifs"></tbody></table>
    </div>
  </div>
</section>

<dialog class="dlg cat-dlg" id="biz-dialog" aria-labelledby="biz-dialog-title">
  <form id="biz-form" novalidate>
    <h2 id="biz-dialog-title">Datos del negocio</h2>
    <label class="field"><span>Nombre comercial</span><input name="trade_name" required maxlength="120"></label>
    <div class="row-2">
      <label class="field"><span>Tipo de persona</span><select name="person_type"><option value="BUSINESS">Persona moral</option><option value="PERSON">Persona física</option></select></label>
      <label class="field"><span>Giro</span><input name="industry" maxlength="80" placeholder="Florería, restaurante…"></label>
    </div>
    <div class="row-2">
      <label class="field"><span>Ciudad</span><input name="city" maxlength="80"></label>
      <label class="field"><span>WhatsApp del dueño</span><input name="owner_phone" inputmode="numeric" maxlength="10" placeholder="10 dígitos"></label>
    </div>
    <label class="field"><span>Nombre del dueño</span><input name="owner_name" maxlength="150"></label>
    <details class="more"><summary>Datos fiscales (para facturar en la fase 2)</summary>
      <div class="row-2">
        <label class="field"><span>Razón social</span><input name="legal_name" maxlength="200"></label>
        <label class="field"><span>RFC</span><input name="rfc" maxlength="13" style="text-transform:uppercase"></label>
      </div>
    </details>
    <div class="alert alert-error" id="biz-error" hidden></div>
    <div class="dlg-actions">
      <button class="btn btn-primary" type="submit">Guardar datos</button>
      <button class="btn btn-ghost" type="button" data-close-dialog>Cancelar</button>
    </div>
  </form>
</dialog>

<dialog class="dlg cat-dlg" id="bank-dialog" aria-labelledby="bank-dialog-title">
  <form id="bank-form" novalidate>
    <h2 id="bank-dialog-title">Registrar CLABE en CoDi</h2>
    <p class="muted">Se valida el dígito verificador y se guarda cifrada.</p>
    <div class="row-2">
      <label class="field"><span>Alias</span><input name="alias" maxlength="80" placeholder="Cuenta principal"></label>
      <label class="field"><span>Titular</span><input name="holder" maxlength="200" placeholder="Nombre como aparece en el banco"></label>
    </div>
    <label class="field"><span>CLABE interbancaria <small class="counter" id="clabe-info"></small></span>
      <input name="clabe" inputmode="numeric" maxlength="22" placeholder="18 dígitos" class="mono"></label>
    <div class="alert alert-error" id="bank-error" hidden></div>
    <div class="dlg-actions">
      <button class="btn btn-primary" type="submit">Registrar CLABE</button>
      <button class="btn btn-ghost" type="button" data-close-dialog>Cancelar</button>
    </div>
  </form>
</dialog>

<dialog class="dlg cat-dlg" id="hook-dialog" aria-labelledby="hook-dialog-title">
  <form id="hook-form" novalidate>
    <h2 id="hook-dialog-title">Aviso a tu sistema (webhook)</h2>
    <label class="field"><span>URL de tu sistema</span><input name="webhook_url" placeholder="https://mitienda.com/webhooks/khee"></label>
    <div class="secret-row"><span class="muted">Secreto de firma:</span> <code id="secret-hint">—</code>
      <button type="button" class="btn btn-ghost btn-sm" id="rotate">Generar nuevo</button></div>
    <p class="hint">Verifica <code>X-Signature: t=…,v1=…</code> con HMAC-SHA256 de <code>{t}.{cuerpo}</code> usando tu secreto.</p>
    <div class="dlg-actions">
      <button class="btn btn-primary" type="submit">Guardar URL</button>
      <button type="button" class="btn btn-ghost" id="hook-test">Enviar prueba</button>
      <button class="btn btn-ghost" type="button" data-close-dialog>Cerrar</button>
    </div>
  </form>
</dialog>

<dialog class="dlg cat-dlg" id="key-dialog" aria-labelledby="key-dialog-title">
  <form id="key-form" novalidate>
    <h2 id="key-dialog-title">Nueva llave de API</h2>
    <label class="field"><span>Nombre</span><input name="name" placeholder="Ej. Tienda web" required maxlength="80"></label>
    <div class="dlg-actions">
      <button class="btn btn-primary" type="submit">Crear llave</button>
      <button class="btn btn-ghost" type="button" data-close-dialog>Cancelar</button>
    </div>
  </form>
</dialog>

<script src="<?= asset('assets/js/ui-shell.js') ?>"></script>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
