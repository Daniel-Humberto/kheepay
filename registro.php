<?php
require __DIR__ . '/includes/bootstrap.php';

if (!session_expired()) { header('Location: dashboard.php'); exit; }

const MIN_PASSWORD = 10;
const LOGO_MAX_BYTES = 2 * 1024 * 1024; // mismo límite que assets/js/logo-uploader.js
const LOGO_TYPES = ['image/png', 'image/jpeg', 'image/webp'];
$error = '';

/* Sube el logo elegido en el alta con la sesión recién iniciada. El archivo nunca vuelve al navegador.
   Devuelve false si no hay archivo utilizable o la API lo rechaza; el alta no se bloquea por eso. */
function registro_guardar_logo(): bool {
    $file = $_FILES['logo'] ?? null;
    if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return false;
    if (($file['size'] ?? 0) > LOGO_MAX_BYTES) return false;
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!in_array($mime, LOGO_TYPES, true)) return false;
    $bytes = file_get_contents($file['tmp_name']);
    if ($bytes === false) return false;
    [$status] = api_request('PUT', '/api/business/logo', ['data_base64' => base64_encode($bytes)]);
    return $status === 200;
}
$v = ['trade_name' => '', 'person_type' => 'BUSINESS', 'full_name' => '', 'email' => ''];

/* Opciones públicas del backend; si fallan, se asume solo cuenta propia y registro abierto. */
[$optStatus, $opts] = api_request('GET', '/api/auth/options');
$optsOk = $optStatus === 200 && is_array($opts);
$signupOpen = !$optsOk || ($opts['signup_open'] ?? true) !== false;
$pnAvailable = $optsOk && !empty($opts['plug_and_play']);
$maxAmount = $optsOk ? (float)($opts['max_amount'] ?? 0) : 0.0;
$camino = 'guia';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $default) $v[$k] = trim((string)($_POST[$k] ?? $default)) ?: $default;
    $password = (string)($_POST['password'] ?? '');
    $camino = (string)($_POST['camino'] ?? 'guia');
    if (!in_array($camino, ['tengo', 'guia', 'demo'], true) || ($camino === 'demo' && !$pnAvailable)) $camino = 'guia';
    $connection = $camino === 'demo' ? 'plug_and_play' : 'own';
    if (!$signupOpen) {
        $error = 'El registro está cerrado por ahora.';
    } elseif (!csrf_valid($_POST['csrf'] ?? null)) {
        $error = 'El formulario expiró. Intenta de nuevo.';
    } elseif (mb_strlen($password) < MIN_PASSWORD) {
        $error = 'La contraseña debe tener al menos ' . MIN_PASSWORD . ' caracteres.';
    } elseif ($password !== (string)($_POST['password2'] ?? '')) {
        $error = 'Las contraseñas no coinciden.';
    } elseif (empty($_POST['accept_terms'])) {
        $error = 'Debes aceptar los términos para crear tu cuenta.';
    } else {
        [$status, $data] = api_request('POST', '/api/auth/register', $v + [
            'password' => $password, 'accept_terms' => true, 'connection' => $connection,
        ]);
        if ($status === 201 && !empty($data['access_token'])) {
            start_session_from_token($data);
            $logoChosen = ($_FILES['logo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
            $logoSaved = $logoChosen && registro_guardar_logo();
            $next = $connection === 'plug_and_play' ? 'catalogo.php?bienvenida=1' : 'conectar-pey.php?nuevo=1&camino=' . $camino;
            if ($logoChosen && !$logoSaved) $next = 'perfil.php?bienvenida=1'; // el logo se sube desde Mi perfil
            header('Location: ' . $next);
            exit;
        }
        $error = is_array($data) && is_string($data['detail'] ?? null) ? $data['detail'] : 'No fue posible crear la cuenta. Intenta de nuevo.';
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Crea tu cuenta · <?= e(APP_NAME) ?></title>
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
    <?php if (!$signupOpen): ?>
    <div class="auth-form">
      <h2>El registro está cerrado</h2>
      <div class="alert alert-info" role="status">Por ahora esta instalación no admite cuentas nuevas. Si ya tienes cuenta, inicia sesión; si no, pide acceso a quien administra este servicio.</div>
      <p class="auth-switch"><a href="login.php">Ir a iniciar sesión</a></p>
    </div>
    <?php else: ?>
    <form method="post" class="auth-form" autocomplete="on" novalidate enctype="multipart/form-data">
      <h2>Crea la cuenta de tu negocio</h2>
      <p class="muted">Dos minutos. Elige cómo quieres empezar a cobrar con CoDi.</p>

      <ol class="reg-steps" aria-label="Pasos">
        <li class="on"><b>1</b>Tu negocio</li><li><b>2</b>Conectar pey</li><li><b>3</b>Tu catálogo</li><li><b>4</b>Primer cobro</li>
      </ol>

      <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>

      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <div data-step="1">
      <label class="field"><span>Nombre comercial</span>
        <input name="trade_name" value="<?= e($v['trade_name']) ?>" required minlength="2" maxlength="120" placeholder="Florería Pétalo" autofocus></label>
      <div class="row-2">
        <label class="field"><span>Tipo de persona</span>
          <select name="person_type">
            <option value="BUSINESS" <?= $v['person_type'] === 'BUSINESS' ? 'selected' : '' ?>>Persona moral</option>
            <option value="PERSON" <?= $v['person_type'] === 'PERSON' ? 'selected' : '' ?>>Persona física</option>
          </select></label>
        <label class="field"><span>Tu nombre</span>
          <input name="full_name" value="<?= e($v['full_name']) ?>" required minlength="2" maxlength="150" autocomplete="name"></label>
      </div>
      <label class="field"><span>Correo</span>
        <input type="email" name="email" value="<?= e($v['email']) ?>" required autocomplete="username" placeholder="tu@negocio.com"></label>
      <div class="row-2">
        <label class="field"><span>Contraseña</span>
          <input type="password" name="password" required minlength="<?= MIN_PASSWORD ?>" autocomplete="new-password" placeholder="Mínimo <?= MIN_PASSWORD ?> caracteres"></label>
        <label class="field"><span>Repite la contraseña</span>
          <input type="password" name="password2" required minlength="<?= MIN_PASSWORD ?>" autocomplete="new-password"></label>
      </div>
      <button class="btn btn-primary btn-block" type="button" id="reg-next">Continuar</button>
      </div>
      <div data-step="2" hidden>
      <button type="button" class="btn btn-ghost btn-sm" id="reg-back">← Volver</button>
      <fieldset class="conn-picker">
        <legend>Conectar pey: ¿cómo quieres empezar?</legend>
        <p class="hint">pey es el servicio que conecta tu cuenta bancaria con CoDi. Es gratis y el siguiente paso te acompaña según lo que elijas.</p>
        <label class="conn-card">
          <input type="radio" name="camino" value="tengo" <?= $camino === 'tengo' ? 'checked' : '' ?>>
          <span class="conn-body"><b>Ya tengo mi API key de pey</b>
            <span>La pego y empiezo a cobrar.</span></span>
        </label>
        <label class="conn-card">
          <input type="radio" name="camino" value="guia" <?= $camino === 'guia' ? 'checked' : '' ?>>
          <span class="conn-body"><b>Todavía no tengo cuenta en pey</b>
            <span>Guíame paso a paso (es gratis, unos minutos).</span></span>
        </label>
      </fieldset>
      <label class="field"><span>Logo de tu negocio (opcional)</span>
        <input type="file" name="logo" accept="image/png,image/jpeg,image/webp" aria-describedby="logo-hint">
        <small class="hint" id="logo-hint">PNG, JPG o WebP de hasta 2 MB. Si no lo subes ahora, lo puedes hacer después en Mi perfil.</small></label>
      <label class="check"><input type="checkbox" name="accept_terms" value="1" required>
        <span>Entiendo que <?= e(APP_NAME) ?> es software independiente: el dinero llega por SPEI directo a mi CLABE a través de <b>mi propia cuenta de pey</b>, y <?= e(APP_NAME) ?> no recibe ni custodia fondos.<?php if ($pnAvailable): ?> En la demo con cuenta compartida los cobros van a la CLABE de prueba de pey y <b>no se devuelven</b>.<?php endif; ?></span></label>
      <button class="btn btn-primary btn-block" type="submit">Crear cuenta</button>
      </div>
      <p class="auth-switch">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
    </form>
    <?php endif; ?>
  </main>
</div>
<script src="<?= asset('assets/js/password.js') ?>"></script>
<script>
(function(){
  var f=document.querySelector('form.auth-form'); if(!f) return;
  var s1=f.querySelector('[data-step="1"]'), s2=f.querySelector('[data-step="2"]'), li=f.querySelectorAll('.reg-steps li');
  function go(n){ s1.hidden=n!==1; s2.hidden=n!==2; li[0].className=n===1?'on':'done'; li[1].className=n===2?'on':''; window.scrollTo(0,0); }
  document.getElementById('reg-next').addEventListener('click',function(){
    var ok=true; s1.querySelectorAll('input,select').forEach(function(i){ if(!i.checkValidity()){ if(ok) i.reportValidity(); ok=false; } });
    if(ok && f.password.value!==f.password2.value){ f.password2.setCustomValidity('Las contraseñas no coinciden'); f.password2.reportValidity(); f.password2.setCustomValidity(''); ok=false; }
    if(ok) go(2);
  });
  document.getElementById('reg-back').addEventListener('click',function(){ go(1); });
})();
</script>
</body>
</html>
