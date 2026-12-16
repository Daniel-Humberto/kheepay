<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();
$title = 'Órdenes'; $active = 'pedidos'; $page_script = 'Pages.pedidos()';
$extra_js = ['assets/js/pages/pedidos.js'];
require __DIR__ . '/includes/layout_top.php';
?>
<section class="card">
  <header class="card-head">
    <div><h2>Órdenes</h2><p class="muted">Una orden junta varios productos en un solo cobro. El total sale del catálogo.</p></div>
    <button class="btn btn-primary" type="button" id="order-new-btn" aria-expanded="false" aria-controls="order-form">Nueva orden</button>
  </header>

  <form id="order-form" class="order-form" novalidate hidden>
    <h3>Productos</h3>
    <div id="order-lines" class="order-lines"><p class="muted state state-loading" role="status"><span>Cargando productos…</span></p></div>
    <div class="order-totals">
      <p class="order-total"><span>Total (vista previa)</span> <b id="order-preview">$0.00</b></p>
      <p class="hint">Vista previa con precios del catálogo. El servidor calcula el monto real que se cobra.</p>
    </div>
    <div class="order-fields">
      <label class="field"><span>Nombre del cliente <small class="counter">opcional</small></span><input name="customer_name" maxlength="120" autocomplete="off"></label>
      <label class="field"><span>Canal</span><select name="channel">
        <option value="QR" selected>QR</option><option value="PN">Notificación</option>
      </select></label>
      <label class="field"><span>Vigencia (minutos)</span><input name="expiration_minutes" type="number" inputmode="numeric" min="1" max="1440" step="1" value="15" required></label>
    </div>
    <div class="alert alert-error" id="order-error" role="alert" hidden></div>
    <div class="row-actions">
      <button class="btn btn-primary" type="submit" id="order-submit">Crear cobro</button>
      <button class="btn btn-ghost" type="button" id="order-cancel">Cancelar</button>
    </div>
  </form>

  <div class="alert alert-info" id="order-result" role="status" hidden></div>

  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Fecha</th><th>Cliente</th><th>Productos</th><th class="num">Total</th><th>Estado</th><th class="num">Acciones</th></tr></thead>
      <tbody id="orders"><tr><td colspan="6" class="empty"><div class="state state-loading" role="status"><span>Cargando…</span></div></td></tr></tbody>
    </table>
  </div>

  <section class="order-detail" id="order-detail" aria-live="polite" hidden></section>
</section>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
