<?php
require __DIR__ . '/includes/bootstrap.php';
require_login(true);
$title = 'Auditoría'; $active = 'auditoria'; $page_script = 'Pages.audit()';
require __DIR__ . '/includes/layout_top.php';
?>
<article class="card">
  <header class="card-head"><div><h2>Bitácora de actividad</h2><p class="muted">Inicios de sesión, cobros y cambios de configuración</p></div></header>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Fecha</th><th>Usuario</th><th>Acción</th><th>Detalle</th><th>IP</th></tr></thead>
      <tbody id="audit"><tr><td colspan="5" class="empty"><div class="state state-loading" role="status"><span>Cargando…</span></div></td></tr></tbody>
    </table>
  </div>
</article>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
