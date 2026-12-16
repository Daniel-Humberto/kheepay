<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();
$title = 'Generar cobro'; $active = 'nuevo'; $page_script = 'Pages.newCharge()';
$extra_js = ['assets/js/share-links.js'];
require __DIR__ . '/includes/layout_top.php';
?>
<div class="new-charge" id="new-charge">
  <form id="charge-form" class="card form-card" novalidate>
    <div class="segmented" role="tablist">
      <label><input type="radio" name="channel" value="QR" checked><span><b>Código QR</b><small>El cliente escanea con su app bancaria</small></span></label>
      <label><input type="radio" name="channel" value="PN"><span><b>Notificación al celular</b><small>Llega una solicitud de pago a su banca móvil</small></span></label>
    </div>

    <label class="field">
      <span>Cobrar un producto del catálogo</span>
      <select name="product_id" id="product-select">
        <option value="">Monto libre</option>
      </select>
      <small class="hint" id="product-hint" hidden></small>
    </label>

    <label class="field amount-field">
      <span>Monto a cobrar</span>
      <div class="amount-input"><em>$</em><input type="text" inputmode="decimal" name="amount" placeholder="0.00" autocomplete="off" required><i>MXN</i></div>
      <small class="hint" id="amount-hint">Deja 0 para que el cliente capture el monto (solo QR).</small>
    </label>

    <label class="field">
      <span>Concepto <small class="counter" id="concept-count">0/40</small></span>
      <input type="text" name="concept" maxlength="40" placeholder="Ej. Pedido #1045 · Mensualidad diciembre" required>
    </label>

    <div class="row-2">
      <label class="field"><span>Vigencia</span>
        <select name="expiration_minutes">
          <option value="10">10 minutos</option>
          <option value="30" selected>30 minutos</option>
          <option value="60">1 hora</option>
          <option value="1440">24 horas</option>
          <option value="10080">7 días</option>
          <option value="0" data-qr-only>Sin vencimiento</option>
        </select>
      </label>
      <label class="field pn-only" hidden><span>Celular del cliente</span>
        <input type="tel" name="phone_number" inputmode="numeric" maxlength="10" placeholder="10 dígitos">
      </label>
    </div>

    <details class="more">
      <summary>Referencia y datos del cliente (opcional)</summary>
      <label class="field"><span>Referencia del pedido <small class="counter">opcional · evita cobros duplicados</small></span>
        <input type="text" name="reference" maxlength="40" placeholder="Ej. PED-1042"></label>
      <div class="row-2">
        <label class="field"><span>Nombre</span><input type="text" name="customer_name" maxlength="120"></label>
        <label class="field"><span>Correo</span><input type="email" name="customer_email"></label>
      </div>
    </details>

    <div class="alert alert-error" id="form-error" hidden></div>
    <button class="btn btn-primary btn-lg btn-block" type="submit" id="submit-btn">Generar QR único</button>
  </form>

  <aside class="preview card" id="preview">
    <p class="eyebrow">Vista previa</p>
    <div class="preview-qr" id="pv-qr"><div class="qr-ghost"></div><span class="pv-tag">Muestra</span></div>
    <p class="pv-note" id="pv-note">El QR definitivo y único se genera al confirmar.</p>
    <strong class="preview-amount" id="pv-amount">$0.00</strong>
    <p class="preview-concept" id="pv-concept">Concepto del cobro</p>
    <ul class="steps">
      <li><b>1</b> Se genera un IDC único registrado ante Banxico</li>
      <li><b>2</b> Tu cliente paga desde su app bancaria con CoDi</li>
      <li><b>3</b> El dinero llega por SPEI y verás el cobro como <span class="badge badge-paid">Pagado</span></li>
    </ul>
  </aside>
</div>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
