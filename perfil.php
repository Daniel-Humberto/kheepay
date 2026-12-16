<?php
require __DIR__ . '/includes/bootstrap.php';
$user = require_login();
$title = 'Mi perfil'; $active = ''; $page_script = 'Pages.profile(); Pages.profileBusiness();';
$extra_js = ['assets/js/logo-uploader.js'];
$skip_welcome = true; // el aviso de bienvenida de esta página es el de subir el logo
require __DIR__ . '/includes/layout_top.php';
$isAdmin = $user['role'] === 'admin';
?>
<div class="profile">
  <article class="card profile-card">
    <div class="profile-cover" aria-hidden="true"></div>
    <span class="avatar avatar-xl" aria-hidden="true"><?= e($initials) ?></span>
    <h2><?= e($user['full_name']) ?></h2>
    <span class="role-tag<?= $isAdmin ? ' admin' : '' ?>"><?= $isAdmin ? 'Administrador' : 'Usuario (caja)' ?></span>
    <dl class="info-list">
      <div><span class="info-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $U['mail'] ?></svg></span><dt>Correo</dt><dd><?= e($user['email']) ?></dd></div>
      <div><span class="info-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $U['shield'] ?></svg></span><dt>Permisos</dt><dd><?= $isAdmin ? 'Configura el negocio, el equipo y ve todos los cobros' : 'Cobra y consulta sus propios cobros' ?></dd></div>
      <?php if (!empty($user['branch'])): ?><div><span class="info-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $U['pin'] ?></svg></span><dt>Sucursal / caja</dt><dd><?= e($user['branch']) ?></dd></div><?php endif; ?>
    </dl>
    <a class="btn btn-ghost btn-block btn-logout" href="logout.php"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $U['logout'] ?></svg>Cerrar sesión</a>
  </article>
  <form class="card form-card" id="pw-form" novalidate>
    <header class="form-head"><span class="info-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $U['key'] ?></svg></span>
      <div><h2>Cambiar contraseña</h2><p class="muted">Elige una que no uses en otro sitio.</p></div></header>
    <input type="text" name="username" value="<?= e($user['email']) ?>" autocomplete="username" hidden>
    <label class="field"><span>Contraseña actual</span><input type="password" name="current_password" required autocomplete="current-password" placeholder="La que usas hoy para entrar"></label>
    <div class="row-2">
      <label class="field"><span>Nueva contraseña</span><input type="password" name="new_password" minlength="8" maxlength="128" required autocomplete="new-password" placeholder="Mínimo 8 caracteres"></label>
      <label class="field"><span>Repite la nueva</span><input type="password" name="confirm" minlength="8" maxlength="128" required autocomplete="new-password" placeholder="Escríbela otra vez"></label>
    </div>
    <ul class="pw-rules" aria-live="polite">
      <li data-rule="len">8 caracteres o más</li>
      <li data-rule="mix">Combina letras y números <small>(recomendado)</small></li>
      <li data-rule="same">Las dos contraseñas coinciden</li>
    </ul>
    <div class="alert alert-error" id="pw-error" role="alert" hidden></div>
    <button class="btn btn-primary">Actualizar contraseña</button>
  </form>
  <?php if ($isAdmin): ?>
  <section class="card form-card" id="biz-card" aria-labelledby="biz-title">
    <header class="form-head"><span class="info-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $U['shield'] ?></svg></span>
      <div><h2 id="biz-title">Logo y slogan del negocio</h2><p class="muted">Aparecen en la tarjeta de cobro que descarga o envías a tu cliente.</p></div></header>
    <?php if (isset($_GET['bienvenida'])): ?>
    <div class="alert alert-info" role="status" id="logo-welcome"><b>Sube tu logo.</b> Así tus cobros se ven como tu negocio. Puedes hacerlo ahora o después.</div>
    <?php endif; ?>
    <div class="logo-block">
      <h3>Logo</h3>
      <p class="muted">PNG, JPG o WebP de hasta 2 MB.</p>
      <div class="logo-preview" id="perfil-logo-preview" hidden><img id="perfil-logo-img" alt="Logo del negocio"></div>
      <div class="form-row">
        <input type="file" id="perfil-logo-file" accept="image/png,image/jpeg,image/webp" aria-describedby="perfil-logo-msg">
        <button type="button" class="btn btn-primary btn-sm" id="perfil-logo-save" disabled>Guardar logo</button>
      </div>
      <p class="muted small-gap" id="perfil-logo-msg" role="status"></p>
    </div>
    <form id="slogan-form" novalidate>
      <label class="field"><span>Slogan (opcional)</span>
        <input name="slogan" maxlength="60" autocomplete="off" placeholder="Ej. Café de olla desde 1985"></label>
      <p class="muted small-gap" id="slogan-count" aria-live="polite">0/60</p>
      <div class="alert alert-error" id="slogan-error" role="alert" hidden></div>
      <button class="btn btn-primary">Guardar slogan</button>
    </form>
  </section>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
