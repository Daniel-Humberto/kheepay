<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();
$id = $_GET['id'] ?? '';
if (!preg_match('/^[0-9a-f-]{36}$/', $id)) { header('Location: cobros.php'); exit; }
$title = 'Detalle del cobro'; $active = 'cobros';
$page_script = 'Pages.charge(' . json_encode($id) . ')';
$extra_js = ['assets/js/share-links.js', 'assets/js/card-image.js'];
require __DIR__ . '/includes/layout_top.php';
?>
<a href="cobros.php" class="back-link">← Transacciones</a>
<div class="charge-detail" id="detail">
  <section class="card qr-card" id="qr-card">
    <div class="qr-status" id="qr-status"></div>
    <div class="qr-frame" id="qr-frame"><div class="skeleton sq"></div></div>
    <strong class="qr-amount" id="d-amount">—</strong>
    <p class="qr-concept" id="d-concept"></p>
    <p class="qr-countdown" id="countdown"></p>
    <div class="qr-actions" id="qr-actions"></div>
  </section>
  <section class="side">
    <article class="card">
      <header class="card-head"><div><h2 id="d-folio">—</h2><p class="muted" id="d-created"></p></div><span id="d-badge"></span></header>
      <dl class="kv" id="kv"></dl>
    </article>
    <article class="card share-card" id="share-card" hidden>
      <header class="card-head"><div><h2>Link de pago</h2><p class="muted">Compártelo por WhatsApp, correo o redes. Tu cliente ve el QR o pide la solicitud en su celular.</p></div></header>
      <div class="share-row">
        <input type="text" readonly id="pay-link" class="mono">
        <button class="btn btn-ghost btn-sm" data-share="copy">Copiar</button>
        <a class="btn btn-ghost btn-sm share-link" id="share-wa" target="_blank" rel="noopener" aria-label="Compartir por WhatsApp">WhatsApp</a>
        <a class="btn btn-ghost btn-sm share-link" id="share-tg" target="_blank" rel="noopener" aria-label="Compartir por Telegram">Telegram</a>
        <a class="btn btn-ghost btn-sm" id="share-open" target="_blank" rel="noopener">Abrir</a>
      </div>
      <div class="share-row share-row-links">
        <button class="btn btn-ghost btn-sm" id="share-msg" type="button">Copiar mensaje</button>
        <select id="card-layout" aria-label="Diseño de la tarjeta">
          <option value="clasica">Clásica</option>
          <option value="poster">Cartel</option>
          <option value="ticket">Boleto</option>
        </select>
        <button class="btn btn-ghost btn-sm" id="share-card-img" type="button">Descargar tarjeta</button>
        <button class="btn btn-primary btn-sm" id="share-card-send" type="button" hidden>Enviar tarjeta</button>
      </div>
    </article>
    <article class="card">
      <header class="card-head"><div><h2>Línea de tiempo</h2><p class="muted">Todo lo que ha pasado con este cobro</p></div></header>
      <ol class="timeline" id="timeline"></ol>
    </article>
    <article class="card">
      <header class="card-head"><div><h2>Pagos recibidos</h2><p class="muted">Cada pago CoDi se liquida por SPEI</p></div></header>
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Fecha</th><th>Clave de rastreo</th><th>Cuenta origen</th><th>Banco</th><th class="num">Monto</th></tr></thead>
          <tbody id="payments"><tr><td colspan="5" class="empty"><div class="state state-empty" role="status"><span>Aún no hay pagos</span></div></td></tr></tbody>
        </table>
      </div>
    </article>
  </section>
</div>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
