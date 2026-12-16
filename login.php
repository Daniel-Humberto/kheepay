<?php
require __DIR__ . '/includes/bootstrap.php';

if (!session_expired()) { header('Location: dashboard.php'); exit; }

// Enlaces con ?expired=1 o ?bye=1 (p. ej. desde JavaScript): mismo aviso, con la URL limpia
if (isset($_GET['expired']) || isset($_GET['bye'])) {
    set_login_notice(isset($_GET['expired']) ? 'expired' : 'bye');
    header('Location: login.php');
    exit;
}

$error = '';
$email = '';
$notice = take_login_notice();
[$optStatus, $opts] = api_request('GET', '/api/auth/options');
$signupOpen = !($optStatus === 200 && is_array($opts) && ($opts['signup_open'] ?? true) === false);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $error = 'La sesión del formulario expiró. Intenta de nuevo.';
    } else {
        [$status, $data] = api_request('POST', '/api/auth/login', [
            'email' => $email, 'password' => $_POST['password'] ?? '',
        ]);
        if ($status === 200 && !empty($data['access_token'])) {
            start_session_from_token($data);
            header('Location: ' . landing_after_login());
            exit;
        }
        $error = is_array($data) ? ($data['detail'] ?? 'No fue posible iniciar sesión') : 'No fue posible iniciar sesión';
        if (is_array($error)) $error = 'Revisa tu correo y contraseña';
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Iniciar sesión · <?= e(APP_NAME) ?></title>
  <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
  <script src="<?= asset('assets/js/theme.js') ?>"></script>
  <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
</head>
<body class="auth">
<button type="button" class="icon-btn theme-toggle theme-float" data-theme-toggle aria-label="Cambiar a modo oscuro"><svg class="i-sun" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm0-5h1v3h-2V2h1Zm0 17h1v3h-2v-3h1ZM2 11h3v2H2v-2Zm17 0h3v2h-3v-2ZM4.9 3.5l2.1 2.1-1.4 1.4-2.1-2.1 1.4-1.4Zm13.5 13.5 2.1 2.1-1.4 1.4-2.1-2.1 1.4-1.4ZM3.5 19.1l2.1-2.1 1.4 1.4-2.1 2.1-1.4-1.4ZM17 5.6l2.1-2.1 1.4 1.4-2.1 2.1L17 5.6Z"/></svg><svg class="i-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 14.6A8.5 8.5 0 0 1 9.4 3.5a.7.7 0 0 0-.9-.9A10 10 0 1 0 21.4 15.5a.7.7 0 0 0-.9-.9Z"/></svg></button>
<a class="icon-btn theme-toggle back-float" href="landing.php" aria-label="Volver a la portada" title="Volver a la portada"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.4 5.4 14 4l-8 8 8 8 1.4-1.4L8.8 12l6.6-6.6Z"/></svg></a>
<div class="auth-shell">
  <?php require __DIR__ . '/includes/auth_brand.php'; ?>

  <main class="auth-panel">
    <form method="post" class="auth-form" autocomplete="on" novalidate>
      <span class="auth-logo" aria-hidden="true" hidden><svg class="k-glyph" viewBox="0 0 32 32" fill="currentColor" stroke="currentColor" stroke-linecap="round"><rect x="7" y="5" width="4.8" height="22" rx="2.4" stroke="none"/><path d="M12 16.5 19.2 10.2" stroke-width="4.8" fill="none"/><rect x="18.6" y="4.2" width="7.4" height="7.4" rx="2" stroke="none"/><path d="M13.2 17.2 21.8 25.6" stroke-width="4.8" fill="none"/><rect x="22.6" y="14.3" width="3.4" height="3.4" rx="1" stroke="none"/></svg></span>
      <h2>Inicia sesión</h2>
      <p class="muted">Entra a tu panel de cobros.</p>

      <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
      <?php if ($notice === 'expired'): ?><div class="alert alert-info">Tu sesión expiró por seguridad. Vuelve a ingresar.</div><?php endif; ?>

      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <label class="field">
        <span>Correo electrónico</span>
        <div class="input-icon">
          <svg viewBox="0 0 24 24"><path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Zm8 7 8-5H4l8 5Zm0 2L4 8v10h16V8l-8 5Z"/></svg>
          <input type="email" name="email" value="<?= e($email) ?>" required autofocus autocomplete="username" placeholder="tu@empresa.com">
        </div>
      </label>
      <label class="field">
        <span>Contraseña</span>
        <div class="input-icon">
          <svg viewBox="0 0 24 24"><path d="M12 2a5 5 0 0 0-5 5v3H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-1V7a5 5 0 0 0-5-5Zm-3 8V7a3 3 0 1 1 6 0v3H9Z"/></svg>
          <input type="password" name="password" required autocomplete="current-password" placeholder="Tu contraseña" id="pw">
        </div>
      </label>
      <button class="btn btn-primary btn-block" type="submit">Entrar al panel</button>
      <?php if ($notice === 'bye'): ?><div class="bye-note" id="bye-note" role="status"><p><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg>Cerraste sesión correctamente</p></div><?php endif; ?>
      <?php if ($signupOpen): ?><p class="auth-switch">¿Tu negocio aún no usa <?= e(APP_NAME) ?>? <a href="registro.php">Crea tu cuenta</a></p><?php endif; ?>
      <p class="auth-help">¿Olvidaste tu contraseña? Pide a tu administrador que la restablezca.</p>
      <p class="secure-note"><svg viewBox="0 0 24 24" width="13" height="13"><path fill="currentColor" d="M12 2a5 5 0 0 0-5 5v3H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-1V7a5 5 0 0 0-5-5Zm-3 8V7a3 3 0 1 1 6 0v3H9Z"/></svg> Conexión cifrada · bloqueo tras 5 intentos fallidos</p>
    </form>
  </main>
</div>
<script src="<?= asset('assets/js/password.js') ?>"></script>
<?php if ($notice === 'bye'): ?><script>
(function () {
  var n = document.getElementById('bye-note');
  setTimeout(function () { n.classList.add('out'); setTimeout(function () { n.remove(); }, 400); }, 2600);
})();
</script><?php endif; ?>

</body>
</html>
