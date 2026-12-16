<?php
require __DIR__ . '/includes/bootstrap.php';
require_login(true);
$title = 'Equipo'; $active = 'usuarios'; $page_script = 'Pages.users()';
require __DIR__ . '/includes/layout_top.php';
?>
<section class="card">
  <header class="card-head team-head">
    <div><h2>Personas con acceso</h2><p class="muted">Cada usuario de caja solo ve sus propios cobros. Los administradores ven todo el negocio.</p></div>
    <button type="button" class="btn btn-primary" id="user-add"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $U['user-plus'] ?></svg>Agregar usuario</button>
  </header>
  <ul class="team-stats" id="team-stats" aria-label="Resumen del equipo"></ul>
  <div class="table-wrap">
    <table class="table team-table">
      <thead><tr><th>Persona</th><th>Rol</th><th>Sucursal / caja</th><th>Último acceso</th><th>Estado</th><th class="num">Acciones</th></tr></thead>
      <tbody id="users" data-me="<?= e($u['email'] ?? '') ?>"><tr><td colspan="6" class="empty"><div class="state state-loading" role="status"><span>Cargando…</span></div></td></tr></tbody>
    </table>
  </div>
</section>

<dialog class="dlg dlg-form" id="user-dialog" aria-labelledby="user-dialog-title">
  <form id="user-form" novalidate autocomplete="off">
    <header class="form-head"><span class="info-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $U['user-plus'] ?></svg></span>
      <div><h2 id="user-dialog-title">Agregar usuario</h2><p class="muted">Entrará con su correo y la contraseña temporal.</p></div>
      <button type="button" class="icon-btn dlg-close" data-close aria-label="Cerrar"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6.4 5 5.6 5.6L17.6 5 19 6.4 13.4 12l5.6 5.6-1.4 1.4-5.6-5.6L6.4 19 5 17.6l5.6-5.6L5 6.4 6.4 5Z"/></svg></button></header>
    <div class="row-2">
      <label class="field"><span>Nombre completo</span><input name="full_name" required minlength="2" maxlength="150" placeholder="Ej. Mariana Torres"></label>
      <label class="field"><span>Correo</span><input type="email" name="email" required placeholder="mariana@tunegocio.com"></label>
    </div>
    <fieldset class="role-picker"><legend>¿Qué podrá hacer?</legend>
      <label><input type="radio" name="role" value="operator" checked><span><b>Usuario (caja)</b><small>Cobra y ve solo sus cobros</small></span></label>
      <label><input type="radio" name="role" value="admin"><span><b>Administrador</b><small>Todo el negocio, el equipo y pey</small></span></label>
    </fieldset>
    <div class="row-2">
      <label class="field"><span>Contraseña temporal</span><input type="password" name="password" minlength="10" maxlength="128" required autocomplete="new-password" placeholder="Mínimo 10 caracteres"></label>
      <label class="field"><span>Sucursal / caja <small class="counter">opcional</small></span><input name="branch" maxlength="80" placeholder="Ej. Centro · Caja 1"></label>
    </div>
    <p class="hint"><button type="button" class="linklike" id="pw-generate">Generar una contraseña segura</button> y compártela con la persona; después podrá cambiarla en su perfil.</p>
    <div class="alert alert-error" id="user-error" role="alert" hidden></div>
    <div class="dlg-actions">
      <button class="btn btn-primary" id="user-save">Crear usuario</button>
      <button type="button" class="btn btn-ghost" data-close>Cancelar</button>
    </div>
  </form>
</dialog>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
