<?php
require __DIR__ . '/includes/bootstrap.php';
$user = require_login();
$title = 'Resumen'; $active = 'dashboard'; $page_script = 'Pages.dashboard()';
require __DIR__ . '/includes/layout_top.php';
?>
<p class="greeting">Hola, <b><?= e(explode(' ', $user['full_name'])[0]) ?></b>. Así va tu cobranza.</p>

<section class="kpis">
  <article class="kpi kpi-hero">
    <span class="kpi-label">Cobrado hoy</span>
    <strong class="kpi-value" data-k="collected_today">—</strong>
    <span class="kpi-sub">Liquidado por SPEI</span>
  </article>
  <article class="kpi">
    <span class="kpi-label">Cobrado total</span>
    <strong class="kpi-value" data-k="collected_total">—</strong>
    <span class="kpi-sub"><b data-k="payments_count">0</b> pagos recibidos</span>
  </article>
  <article class="kpi">
    <span class="kpi-label">Por cobrar</span>
    <strong class="kpi-value" data-k="pending_amount">—</strong>
    <span class="kpi-sub"><b data-k="pending_count">0</b> cobros vigentes</span>
  </article>
  <article class="kpi">
    <span class="kpi-label">Conversión</span>
    <strong class="kpi-value" data-k="conversion_rate">—</strong>
    <span class="kpi-sub">Ticket promedio <b data-k="average_ticket">—</b></span>
  </article>
</section>

<section class="grid-2">
  <article class="card">
    <header class="card-head">
      <div><h2>Ingresos de los últimos 14 días</h2><p class="muted">Monto cobrado por día</p></div>
    </header>
    <div id="chart" class="bar-chart" role="img" aria-label="Gráfica de ingresos diarios"></div>
  </article>
  <article class="card">
    <header class="card-head"><div><h2>Estado de los QR</h2><p class="muted"><span data-k="charges_total">0</span> cobros generados</p></div></header>
    <div id="status-break" class="status-break"></div>
  </article>
</section>

<article class="card">
  <header class="card-head">
    <div><h2>Últimos pagos recibidos</h2><p class="muted">Confirmados por la red CoDi</p></div>
    <a href="cobros.php?status=PAID" class="btn btn-ghost btn-sm">Ver todos</a>
  </header>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Folio</th><th>Canal</th><th>Clave de rastreo</th><th>Cuenta origen</th><th>Fecha</th><th class="num">Monto</th></tr></thead>
      <tbody id="recent"><tr><td colspan="6" class="empty"><div class="state state-loading" role="status"><span>Cargando…</span></div></td></tr></tbody>
    </table>
  </div>
</article>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
