<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();
$title = 'Tu catálogo'; $page_script = 'Pages.catalogo()';
$openTab = $_GET['tab'] ?? 'productos';
$active = $openTab === 'pagina' ? 'tienda' : 'catalogo';
require __DIR__ . '/includes/layout_top.php';
$can_edit = is_admin();
$bienvenida = isset($_GET['bienvenida']);
$tabs = [
  'productos' => 'Productos',
  'pagina' => 'Página de tienda',
  'importar' => 'Importar CSV',
  'agente' => 'Agente IA',
  'propuestas' => 'Propuestas',
];
?>
<?php if ($bienvenida): ?>
<div class="alert alert-info">Paso 3 de 4 · Agrega tus productos y precios. Después, tu primer cobro.
  <a class="btn btn-accent btn-sm" href="nuevo-cobro.php">Ir al primer cobro →</a></div>
<?php endif; ?>

<section class="card cat-shell" aria-labelledby="cat-title">
  <header class="cat-head">
    <div>
      <h2 id="cat-title">Tu catálogo</h2>
      <p class="muted">El precio de este catálogo es el que se cobra cuando eliges un producto al cobrar; el monto nunca se toma de lo que se teclea en ese caso.</p>
    </div>
    <?php if ($can_edit): ?>
    <button type="button" class="btn btn-primary" data-open-product>
      <svg viewBox="0 0 24 24" aria-hidden="true"><?= $I['plus'] ?? '' ?></svg>Agregar producto
    </button>
    <?php endif; ?>
  </header>

  <?php if ($can_edit): ?>
  <nav class="cat-tabs" role="tablist" aria-label="Secciones del catálogo">
    <?php foreach ($tabs as $key => $label): ?>
    <button type="button" role="tab" id="tab-<?= $key ?>" aria-controls="panel-<?= $key ?>" data-tab="<?= $key ?>"
      aria-selected="<?= $key === 'productos' ? 'true' : 'false' ?>" tabindex="<?= $key === 'productos' ? '0' : '-1' ?>"><?= $label ?></button>
    <?php endforeach; ?>
  </nav>
  <?php endif; ?>

  <div class="cat-panel" role="tabpanel" id="panel-productos" data-panel="productos" aria-labelledby="tab-productos">
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Producto</th><th>Descripción</th><th class="num">Precio</th><th>Estado</th><?= $can_edit ? '<th>Foto</th><th class="num">Acciones</th>' : '' ?></tr></thead>
        <tbody id="products"><tr><td colspan="<?= $can_edit ? 6 : 4 ?>" class="empty"><div class="state state-loading" role="status"><span>Cargando…</span></div></td></tr></tbody>
      </table>
    </div>
    <?php if (!$can_edit): ?>
    <p class="muted">Tu cuenta de caja puede cobrar productos, pero el catálogo lo administra el dueño o un administrador.</p>
    <?php endif; ?>
    <p class="hint">Tu tienda pública (solo lectura, sin cobros): <a id="store-url" href="#" target="_blank" rel="noopener">generando enlace…</a></p>
  </div>

  <?php if ($can_edit): ?>
  <div class="cat-panel" role="tabpanel" id="panel-pagina" data-panel="pagina" aria-labelledby="tab-pagina" hidden>
    <p class="muted">Así se ve tu catálogo público. La sugerencia del agente solo llena el formulario: nada cambia hasta que guardes.</p>
    <form id="page-form" class="form-inline">
      <label class="field"><span>Tema</span><select name="theme">
        <option value="menta">Menta</option><option value="arena">Arena</option><option value="rosa">Rosa</option><option value="pizarra">Pizarra</option>
      </select></label>
      <label class="field"><span>Título</span><input name="headline" maxlength="120" required></label>
      <label class="field"><span>Bienvenida <small class="counter">opcional</small></span><input name="intro" maxlength="300"></label>
      <button class="btn btn-primary">Guardar página</button>
    </form>
    <form id="page-suggest" class="form-inline">
      <label class="field"><span>Describe el estilo que quieres</span><input name="style" maxlength="300" placeholder="Ej. cafetería moderna y tranquila"></label>
      <button class="btn btn-ghost">Sugerir con el agente</button>
    </form>
  </div>

  <div class="cat-panel" role="tabpanel" id="panel-importar" data-panel="importar" aria-labelledby="tab-importar" hidden>
    <p class="muted">Llena la plantilla en Excel o Google Sheets y súbela aquí.</p>
    <ol class="csv-steps">
      <li><b>Descarga la plantilla</b><span>Ya trae las columnas correctas y tres ejemplos.</span>
        <button type="button" class="btn btn-ghost btn-sm" id="csv-template"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $U['download'] ?></svg>Descargar plantilla</button></li>
      <li><b>Llénala así</b><span>Un producto por fila. Borra los ejemplos.</span>
        <div class="sheet-demo" tabindex="0" role="region" aria-label="Ejemplo de la plantilla"><table>
          <thead><tr><th aria-hidden="true"></th><th>nombre</th><th>precio</th><th>descripcion <small>(opcional)</small></th></tr></thead>
          <tbody>
            <tr><td aria-hidden="true">1</td><td>Ramo mediano</td><td class="num">350.00</td><td>12 rosas con follaje</td></tr>
            <tr><td aria-hidden="true">2</td><td>Ramo grande</td><td class="num">650.00</td><td>24 rosas rojas</td></tr>
            <tr><td aria-hidden="true">3</td><td>Tarjeta dedicada</td><td class="num">25.50</td><td></td></tr>
          </tbody></table></div></li>
      <li><b>Guárdala como CSV y súbela</b><span>En Excel: Archivo → Guardar como → CSV UTF-8. Hasta 50 productos por archivo.</span>
        <form id="csv-form" novalidate>
          <label class="drop" id="csv-drop">
            <input type="file" name="file" accept=".csv,text/csv" aria-describedby="csv-error">
            <span class="drop-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $U['upload'] ?></svg></span>
            <span><b id="csv-name">Elige tu archivo CSV</b><small id="csv-hint">o arrástralo hasta aquí · máximo 100 KB</small></span>
          </label>
          <div class="alert alert-error" id="csv-error" role="alert" hidden></div>
          <div id="csv-preview" hidden></div>
        </form></li>
    </ol>
  </div>

  <div class="cat-panel" role="tabpanel" id="panel-agente" data-panel="agente" aria-labelledby="tab-agente" hidden>
    <p class="muted">El agente propone productos; tú decides qué se publica.</p>
    <form id="agent-form">
      <label class="field"><span>Cuéntale qué vendes</span><textarea name="instruction" rows="5" maxlength="1000" required placeholder="Ej. Vendo ramos de rosas de 12 y 24 piezas, desde 350 pesos"></textarea></label>
      <div class="alert alert-error" id="agent-error" role="alert" hidden></div>
      <button class="btn btn-primary"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $U['spark'] ?></svg>Proponer productos</button>
    </form>
  </div>

  <div class="cat-panel" role="tabpanel" id="panel-propuestas" data-panel="propuestas" aria-labelledby="tab-propuestas" hidden>
    <p class="muted">Lo que subes por CSV o arma el agente espera aquí. Tu catálogo no cambia hasta que apruebes.</p>
    <div id="drafts"></div>
  </div>
  <?php endif; ?>
</section>

<?php if ($can_edit): ?>
<dialog class="dlg cat-dlg" id="product-dialog" aria-labelledby="product-dialog-title">
  <form id="product-form" novalidate>
    <h2 id="product-dialog-title">Agregar producto</h2>
    <label class="field"><span>Nombre</span><input name="name" maxlength="120" required placeholder="Ej. Ramo mediano"></label>
    <label class="field"><span>Descripción <small class="counter">opcional</small></span><input name="description" maxlength="500" placeholder="Ej. 12 rosas con follaje"></label>
    <label class="field"><span>Precio (MXN)</span><input name="price" inputmode="decimal" required placeholder="0.00"></label>
    <p class="hint">Solo texto plano, sin etiquetas HTML. Máximo 2 decimales.</p>
    <div class="alert alert-error" id="product-error" hidden></div>
    <div class="dlg-actions">
      <button class="btn btn-primary" type="submit">Guardar producto</button>
      <button class="btn btn-ghost" type="button" data-close-product>Cancelar</button>
    </div>
  </form>
</dialog>
<script>
(() => {
  const tabs = [...document.querySelectorAll('.cat-tabs [role="tab"]')];
  const panels = [...document.querySelectorAll('.cat-panel')];
  const showTab = key => {
    tabs.forEach(t => { const on = t.dataset.tab === key; t.setAttribute('aria-selected', String(on)); t.tabIndex = on ? 0 : -1; });
    panels.forEach(p => { p.hidden = p.dataset.panel !== key; });
  };
  tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => showTab(tab.dataset.tab));
    tab.addEventListener('keydown', e => {
      if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
      const step = e.key === 'ArrowRight' ? 1 : -1;
      const next = tabs[(index + step + tabs.length) % tabs.length];
      next.focus();
      showTab(next.dataset.tab);
    });
  });
  const wanted = new URLSearchParams(location.search).get('tab');
  if (tabs.some(t => t.dataset.tab === wanted)) showTab(wanted);
  const dialog = document.getElementById('product-dialog');
  document.querySelector('[data-open-product]')?.addEventListener('click', () => {
    dialog.showModal();
    dialog.querySelector('input[name="name"]').focus();
  });
  dialog.querySelector('[data-close-product]').addEventListener('click', () => dialog.close());
  dialog.addEventListener('click', e => { if (e.target === dialog) dialog.close(); });
})();
</script>
<?php endif; ?>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
