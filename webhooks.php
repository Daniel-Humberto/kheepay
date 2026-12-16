<?php
require __DIR__ . '/includes/bootstrap.php';
require_login(true);
$title = 'Webhooks'; $active = 'webhooks'; $page_script = 'Pages.webhooks()';
require __DIR__ . '/includes/layout_top.php';
?>
<article class="card callout">
  <h2>Configuración en Pey</h2>
  <p>En <b>portal.pey.mx → Desarrollador → Webhook</b> registra la URL pública de tu API:</p>
  <code class="copyable" id="wh-url">https://TU-DOMINIO/api/webhooks/pey</code>
  <p class="muted">Copia el <i>signing secret</i> (<code>whsec_…</code>) en <code>PEY_WEBHOOK_SECRET</code> del archivo <code>backend/.env</code>. Cada evento se valida con Standard Webhooks (HMAC-SHA256) y se deduplica por <code>webhook-id</code> y <code>transactionId</code>.</p>
</article>
<article class="card">
  <header class="card-head"><div><h2>Eventos recibidos</h2><p class="muted">Últimos 50</p></div><button class="btn btn-ghost btn-sm" onclick="Pages.webhooks()">Actualizar</button></header>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Recibido</th><th>Evento</th><th>webhook-id</th><th>Firma</th><th>Procesado</th><th>Detalle</th></tr></thead>
      <tbody id="events"><tr><td colspan="6" class="empty"><div class="state state-loading" role="status"><span>Cargando…</span></div></td></tr></tbody>
    </table>
  </div>
</article>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
