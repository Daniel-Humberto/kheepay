<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();
$tab = ($_GET['tab'] ?? '') === 'recibidas' ? 'recibidas' : 'generadas';
$title = 'Transacciones'; $active = 'cobros'; $page_script = $tab === 'recibidas' ? 'Pages.received()' : 'Pages.charges()';
require __DIR__ . '/includes/layout_top.php';
?>
<nav class="tabs">
  <a href="cobros.php" class="<?= $tab === 'generadas' ? 'on' : '' ?>">Cobros generados</a>
  <a href="cobros.php?tab=recibidas" class="<?= $tab === 'recibidas' ? 'on' : '' ?>">Pagos recibidos</a>
</nav>
<article class="card">
<?php if ($tab === 'generadas'): ?>
  <form id="filters" class="filters">
    <label class="field grow"><span>Buscar</span>
      <input type="search" name="q" placeholder="Folio, referencia, concepto, IDC, cliente, celular…" value="<?= e($_GET['q'] ?? '') ?>">
    </label>
    <label class="field"><span>Estatus</span>
      <select name="status">
        <?php foreach (['' => 'Todos', 'PENDING' => 'Pendiente', 'PAID' => 'Pagado', 'LATE_PAID' => 'Pago tardío', 'IN_REVIEW' => 'En revisión', 'EXPIRED' => 'Vencido', 'CANCELLED' => 'Cancelado'] as $k => $v): ?>
        <option value="<?= $k ?>" <?= ($_GET['status'] ?? '') === $k ? 'selected' : '' ?>><?= $v ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label class="field"><span>Canal</span>
      <select name="channel"><option value="">Todos</option><option value="QR">Código QR</option><option value="PN">Notificación</option></select>
    </label>
    <label class="field"><span>Desde</span><input type="date" name="date_from"></label>
    <label class="field"><span>Hasta</span><input type="date" name="date_to"></label>
    <div class="filter-actions">
      <button class="btn btn-primary" type="submit">Filtrar</button>
      <button class="btn btn-ghost" type="button" id="export">Exportar CSV</button>
    </div>
  </form>
  <div class="summary-strip">
    <div><span>Resultados</span><b id="s-total">0</b></div>
    <div><span>Monto emitido</span><b id="s-amount">$0.00</b></div>
    <div><span>Monto cobrado</span><b id="s-paid" class="pos">$0.00</b></div>
  </div>
  <div class="table-wrap">
    <table class="table table-hover">
      <thead><tr><th>Folio</th><th>Concepto</th><th>Canal</th><th>Estatus</th><th>Creado</th><th>Vence / Pagado</th><th class="num">Monto</th><th class="num">Cobrado</th></tr></thead>
      <tbody id="rows"><tr><td colspan="8" class="empty"><div class="state state-loading" role="status"><span>Cargando…</span></div></td></tr></tbody>
    </table>
  </div>
<?php else: ?>
  <form id="filters" class="filters">
    <label class="field grow"><span>Buscar</span>
      <input type="search" name="q" placeholder="Clave de rastreo, folio, referencia, ID de transacción…">
    </label>
    <label class="field"><span>Desde</span><input type="date" name="date_from"></label>
    <label class="field"><span>Hasta</span><input type="date" name="date_to"></label>
    <div class="filter-actions"><button class="btn btn-primary" type="submit">Filtrar</button></div>
  </form>
  <div class="summary-strip">
    <div><span>Pagos</span><b id="s-total">0</b></div>
    <div><span>Total recibido</span><b id="s-amount" class="pos">$0.00</b></div>
  </div>
  <div class="table-wrap">
    <table class="table table-hover">
      <thead><tr><th>Fecha</th><th>Cobro</th><th>Clave de rastreo SPEI</th><th>Cuenta origen</th><th>Banco</th><th>ID transacción pey</th><th class="num">Monto</th></tr></thead>
      <tbody id="rows"><tr><td colspan="7" class="empty"><div class="state state-loading" role="status"><span>Cargando…</span></div></td></tr></tbody>
    </table>
  </div>
  <p class="scope-note">Este registro incluye los cobros hechos con <?= e(APP_NAME) ?>. Una transferencia que llegue a tu CLABE por fuera de la plataforma no aparece aquí.</p>
<?php endif; ?>
  <nav class="pager" id="pager"></nav>
</article>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
