<?php
require __DIR__ . '/includes/bootstrap.php';
require_login(true);
$title = 'Conciliación'; $active = 'conciliacion'; $page_script = 'Pages.reconciliation()';
require __DIR__ . '/includes/layout_top.php';
?>
<article class="card callout">
  <h2>Cierre diario contra pey</h2>
  <p>Cada pago queda amarrado por cuatro identificadores: <b>folio</b> interno, <b>IDC</b> de Banxico, <b>ID de transacción</b> de pey y <b>clave de rastreo</b> SPEI.
  La conciliación consulta todas las transacciones de tu API key en pey (<code>GET /transaction/api-key</code>, paginado) y las compara con los pagos registrados aquí.
  Si encuentra un pago que no llegó por webhook, lo registra.</p>
  <button class="btn btn-primary" id="run">Conciliar ahora</button>
</article>
<section class="kpis" id="recon-kpis" hidden>
  <article class="kpi"><span class="kpi-label">Transacciones en pey</span><strong class="kpi-value" id="r-pey">—</strong></article>
  <article class="kpi"><span class="kpi-label">Pagos registrados</span><strong class="kpi-value" id="r-local">—</strong></article>
  <article class="kpi"><span class="kpi-label">Coinciden</span><strong class="kpi-value" id="r-match">—</strong></article>
  <article class="kpi"><span class="kpi-label">Diferencias</span><strong class="kpi-value" id="r-diff">—</strong></article>
</section>
<article class="card" id="recon-detail" hidden></article>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
