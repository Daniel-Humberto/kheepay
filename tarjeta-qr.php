<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();
$title = 'Tarjeta QR'; $active = 'tarjeta-qr'; $page_script = 'Pages.tarjetaQr()';
require __DIR__ . '/includes/layout_top.php';
?>
<div class="grid-2 wide-left">
  <article class="card">
    <header class="card-head"><div><h2>Tarjeta QR</h2><p class="muted">Crea una tarjeta lista para imprimir con el QR de un cobro. El QR es el de CoDi; la tarjeta solo cambia el diseño.</p></div></header>
    <form id="card-form" class="form-card" novalidate>
      <label class="field"><span>Cobro</span><select name="charge" required><option value="">Cargando cobros…</option></select></label>

      <fieldset class="field">
        <legend>Describe tu tarjeta <small class="counter">opcional, máx. 300 caracteres</small></legend>
        <div class="form-inline">
          <input name="prompt" maxlength="300" placeholder="Ej. Algo elegante para una cafetería de noche" aria-label="Describe tu tarjeta" aria-describedby="prompt-hint">
          <button class="btn btn-ghost" type="button" id="propose-btn">Proponer diseño con IA</button>
        </div>
        <p class="hint" id="prompt-hint">La IA solo propone; tú decides antes de generar la vista previa.</p>
        <p class="hint" id="proposal-summary" role="status" aria-live="polite" hidden></p>
      </fieldset>

      <fieldset class="field">
        <legend>Plantilla</legend>
        <div class="segmented segmented-3" id="layout-options">
          <label><input type="radio" name="layout" value="clasica" checked><span><b>Clásica</b><small>QR centrado y título arriba</small></span></label>
          <label><input type="radio" name="layout" value="poster"><span><b>Cartel</b><small>Título grande y monto</small></span></label>
          <label><input type="radio" name="layout" value="ticket"><span><b>Boleto</b><small>Franja lateral</small></span></label>
        </div>
      </fieldset>

      <fieldset class="field">
        <legend>Color</legend>
        <div class="form-inline" id="palette-options">
          <label class="check"><input type="radio" name="palette" value="menta" checked> <span>Menta</span></label>
          <label class="check"><input type="radio" name="palette" value="arena"> <span>Arena</span></label>
          <label class="check"><input type="radio" name="palette" value="rosa"> <span>Rosa</span></label>
          <label class="check"><input type="radio" name="palette" value="pizarra"> <span>Pizarra</span></label>
        </div>
      </fieldset>

      <label class="field"><span>Título <small class="counter">opcional, máx. 60 caracteres</small></span><input name="title" maxlength="60" placeholder="Ej. Paga aquí con CoDi"></label>

      <label class="check" id="logo-option" hidden><input type="checkbox" name="show_logo" checked> <span>Mostrar logo del negocio</span></label>

      <div class="alert alert-error" role="alert" id="card-error" hidden></div>
      <button class="btn btn-primary btn-block" type="submit">Generar vista previa</button>
    </form>
  </article>
  <article class="card form-card">
    <h2>Vista previa</h2>
    <div id="card-preview" class="muted">Elige un cobro y genera la tarjeta para verla aquí.</div>
    <div class="alert alert-info" id="card-warning" hidden>No se pudo verificar la tarjeta; se muestra el QR sencillo, que sí se puede escanear.</div>
    <img id="card-image" alt="Tarjeta QR del cobro" hidden style="max-width:100%">
    <div class="form-inline" id="card-actions" hidden>
      <a id="card-download" class="btn btn-ghost" hidden>Descargar PNG</a>
      <button class="btn btn-ghost" type="button" id="card-copy-msg">Copiar mensaje</button>
      <button class="btn btn-primary" type="button" id="card-send" hidden>Enviar imagen</button>
    </div>
  </article>
</div>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
