<?php
/** @var string $title  @var string $active */
$u = current_user();
$initials = implode('', array_map(fn($p) => mb_strtoupper(mb_substr($p, 0, 1)), array_slice(preg_split('/\s+/', trim($u['full_name'] ?? 'U')), 0, 2)));
function nav_item(string $href, string $key, string $label, string $icon, string $active): string {
    $cls = $key === $active ? ' class="active" aria-current="page"' : '';
    return "<a href=\"$href\"$cls data-tip=\"$label\"><svg viewBox=\"0 0 24 24\" aria-hidden=\"true\">$icon</svg><span>$label</span></a>";
}
$I = [
  'dash'  => '<path d="M4 13h6V4H4v9Zm0 7h6v-5H4v5Zm10 0h6v-9h-6v9Zm0-16v5h6V4h-6Z"/>',
  'list'  => '<path d="M4 6h2v2H4V6Zm4 0h12v2H8V6Zm-4 5h2v2H4v-2Zm4 0h12v2H8v-2Zm-4 5h2v2H4v-2Zm4 0h12v2H8v-2Z"/>',
  'qr'    => '<path d="M3 3h8v8H3V3Zm2 2v4h4V5H5Zm8-2h8v8h-8V3Zm2 2v4h4V5h-4ZM3 13h8v8H3v-8Zm2 2v4h4v-4H5Zm8-2h3v3h-3v-3Zm5 0h3v3h-3v-3Zm-5 5h3v3h-3v-3Zm5 0h3v3h-3v-3Z"/>',
  'users' => '<path d="M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 9a7 7 0 0 1 14 0H2Zm15.5-9a3.5 3.5 0 1 0 0-7v7Zm1 2.1A7 7 0 0 1 22 20h-4a9 9 0 0 0-2.3-6 6 6 0 0 1 2.8-.9Z"/>',
  'hook'  => '<path d="M12 2a5 5 0 0 1 4.6 7l-2-1A3 3 0 1 0 10 9.9L6.8 15a2 2 0 1 1-1.7-1l2.7-4.5A5 5 0 0 1 12 2Zm5 10.5a5 5 0 1 1-2.9 9.1l1.2-1.6A3 3 0 1 0 17 14.5H11a2 2 0 1 1 0-2h6Zm-12 2.6 1.6 1.2A3 3 0 0 0 9 21v2a5 5 0 0 1-4-7.9Z"/>',
  'audit' => '<path d="M12 2 4 5v6c0 5 3.4 9.7 8 11 4.6-1.3 8-6 8-11V5l-8-3Zm-1 14-4-4 1.4-1.4L11 13.2l5.6-5.6L18 9l-7 7Z"/>',
  'gear'  => '<path d="M19.4 13a7.7 7.7 0 0 0 0-2l2.1-1.6-2-3.5-2.5 1a7.4 7.4 0 0 0-1.7-1L15 3h-4l-.4 2.7a7.4 7.4 0 0 0-1.7 1l-2.5-1-2 3.5L4.6 11a7.7 7.7 0 0 0 0 2l-2.1 1.6 2 3.5 2.5-1c.5.4 1.1.7 1.7 1L11 21h4l.4-2.7c.6-.3 1.2-.6 1.7-1l2.5 1 2-3.5-2.2-1.8ZM13 15.5a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7Z"/>',
  'recon' => '<path d="M12 4V1L8 5l4 4V6a6 6 0 0 1 6 6 6 6 0 0 1-.7 2.8l1.5 1.5A8 8 0 0 0 12 4Zm0 14a6 6 0 0 1-6-6c0-1 .3-2 .7-2.8L5.2 7.7A8 8 0 0 0 12 20v3l4-4-4-4v3Z"/>',
  'store' => '<path d="M4 4h16l1 5a3 3 0 0 1-2 2.8V20H5v-8.2A3 3 0 0 1 3 9l1-5Zm3 9v5h4v-5H7Zm6 0v5h4v-5h-4Z"/>',
  'globe' => '<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 2c1.6 0 3.3 2.6 3.7 6h-7.4C8.7 6.6 10.4 4 12 4Zm-4.9.9C6.4 6.2 6.1 7.5 6 9H3.5a8 8 0 0 1 3.6-5.1ZM3.5 11H6c.1 1.5.4 2.8 1.1 4.1A8 8 0 0 1 3.5 11Zm4.9 6c.8 0 1.5 0 2.6-2.8h-5a8 8 0 0 0 2.4 2.8Zm3.6 0c1.6 0 3.3-2.6 3.7-6H8.3c.4 3.4 2.1 6 3.7 6Zm4.4-.9a8 8 0 0 0 3.6-5.1H18c-.1 1.5-.4 2.8-1.1 4.1Zm.9-5.1H18a8 8 0 0 0-3.6-5.1c.7 1.3 1 2.6 1.1 4.1Z"/>',
  'user'  => '<path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm-9 10a9 9 0 0 1 18 0H3Z"/>',
  'plug'  => '<path d="M16 7V3h-2v4h-4V3H8v4H6v5a6 6 0 0 0 5 5.9V22h2v-4.1a6 6 0 0 0 5-5.9V7h-2Z"/>',
  'bag'   => '<path d="M7 7V6a5 5 0 0 1 10 0v1h3l1 15H3L4 7h3Zm2 0h6V6a3 3 0 0 0-6 0v1Zm-2 3v2h2v-2H7Zm8 0v2h2v-2h-2Z"/>',
  'card'  => '<path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Zm1 4v8h8V8H5Zm2 2h4v4H7v-4Zm8-2v2h4V8h-4Zm0 4v2h4v-2h-4Z"/>',
  'code'  => '<path d="m8.6 16.6-4.6-4.6 4.6-4.6L7.2 6l-6 6 6 6 1.4-1.4Zm6.8 0 4.6-4.6-4.6-4.6L16.8 6l6 6-6 6-1.4-1.4Z"/>',
  'plus'  => '<path d="M11 5h2v6h6v2h-6v6h-2v-6H5v-2h6V5Z"/>',
  'chat'  => '<path d="M4 4h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H9l-5 4v-4H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/>',
];
/* Íconos de cuenta, equipo y archivos */
$U = [
  'user'   => $I['user'],
  'mail'   => '<path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Zm8 7 8-5H4l8 5Zm0 2L4 8v10h16V8l-8 5Z"/>',
  'shield' => $I['audit'],
  'pin'    => '<path d="M12 2a7 7 0 0 1 7 7c0 5.2-7 13-7 13S5 14.2 5 9a7 7 0 0 1 7-7Zm0 9.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/>',
  'key'    => '<path d="M14 2a8 8 0 0 0-7.7 10.2L2 16.5V22h5.5v-3H10v-2.5h2.5l.6-.6A8 8 0 1 0 14 2Zm2.5 7.5a2 2 0 1 1 0-4 2 2 0 0 1 0 4Z"/>',
  'logout' => '<path d="M5 3h8v2H5v14h8v2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm11.6 4.4L21.2 12l-4.6 4.6-1.4-1.4 2.2-2.2H9v-2h8.4l-2.2-2.2 1.4-1.4Z"/>',
  'user-plus' => '<path d="M10 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm-8 9a8 8 0 0 1 13.2-6.1A5 5 0 0 0 13 19c0 .7.1 1.4.4 2H2Zm16-7h2v3h3v2h-3v3h-2v-3h-3v-2h3v-3Z"/>',
  'table'  => '<path d="M4 3h16a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm0 6v4h5V9H4Zm7 0v4h9V9h-9Zm-7 6v4h5v-4H4Zm7 0v4h9v-4h-9Z"/>',
  'upload' => '<path d="m12 3 5.5 5.5-1.4 1.4L13 6.8V16h-2V6.8L7.9 9.9 6.5 8.5 12 3ZM4 15h2v4h12v-4h2v4a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-4Z"/>',
  'download' => '<path d="m12 16-5.5-5.5 1.4-1.4 3.1 3.1V3h2v9.2l3.1-3.1 1.4 1.4L12 16Zm-8-1h2v4h12v-4h2v4a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-4Z"/>',
  'spark'  => '<path d="m12 2 2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4L12 2Z"/>',
];
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <title><?= e($title) ?> · <?= e(APP_NAME) ?></title>
  <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
  <script src="<?= asset('assets/js/theme.js') ?>"></script>
  <script>try{if(localStorage.getItem('khee-nav')==='mini')document.documentElement.setAttribute('data-nav','mini')}catch(e){}</script>
  <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
</head>
<body class="app" data-role="<?= e($u['role'] ?? '') ?>">
<aside class="sidebar" id="sidebar">
  <a class="brand-row" href="dashboard.php">
    <span class="logo-mark" aria-hidden="true"><svg class="k-glyph" viewBox="0 0 32 32" fill="currentColor" stroke="currentColor" stroke-linecap="round"><rect x="7" y="5" width="4.8" height="22" rx="2.4" stroke="none"/><path d="M12 16.5 19.2 10.2" stroke-width="4.8" fill="none"/><rect x="18.6" y="4.2" width="7.4" height="7.4" rx="2" stroke="none"/><path d="M13.2 17.2 21.8 25.6" stroke-width="4.8" fill="none"/><rect x="22.6" y="14.3" width="3.4" height="3.4" rx="1" stroke="none"/></svg></span>
    <span class="brand-name">khee<span>pay</span></span>
  </a>
  <a href="nuevo-cobro.php" class="btn btn-accent btn-block sidebar-cta" data-tip="Nuevo cobro"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $I['plus'] ?></svg><span>Nuevo cobro</span></a>
  <nav aria-label="Menú principal">
    <p class="nav-label">Operación</p>
    <?= nav_item('dashboard.php', 'dashboard', 'Resumen', $I['dash'], $active) ?>
    <?= nav_item('cobros.php', 'cobros', 'Transacciones', $I['list'], $active) ?>
    <?= nav_item('nuevo-cobro.php', 'nuevo', 'Generar QR', $I['qr'], $active) ?>
    <?= nav_item('pedidos.php', 'pedidos', 'Órdenes', $I['bag'], $active) ?>
    <?= nav_item('tarjeta-qr.php', 'tarjeta-qr', 'Tarjeta QR', $I['card'], $active) ?>
    <?= nav_item('catalogo.php', 'catalogo', 'Tu catálogo', $I['store'], $active) ?>
    <?php if (is_admin()): ?>
    <?= nav_item('catalogo.php?tab=pagina', 'tienda', 'Tienda en línea', $I['globe'], $active) ?>
    <?php endif; ?>
    <?= nav_item('agente.php', 'agente', 'Agente', $I['chat'], $active) ?>
    <?php if (is_admin()): ?>
    <?= nav_item('configuracion.php', 'configuracion', 'Mi negocio', $I['gear'], $active) ?>
    <?= nav_item('usuarios.php', 'usuarios', 'Equipo', $I['users'], $active) ?>
    <?= nav_item('conectar-pey.php', 'conectar', 'Conectar pey', $I['plug'], $active) ?>
    <details class="nav-advanced"<?= in_array($active, ['conciliacion', 'webhooks', 'auditoria'], true) ? ' open' : '' ?>>
      <summary class="nav-label" data-tip="Para desarrolladores"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $I['code'] ?></svg><span>Para desarrolladores</span></summary>
      <?= nav_item('conciliacion.php', 'conciliacion', 'Conciliación', $I['recon'], $active) ?>
      <?= nav_item('webhooks.php', 'webhooks', 'Webhooks', $I['hook'], $active) ?>
      <?= nav_item('auditoria.php', 'auditoria', 'Auditoría', $I['audit'], $active) ?>
      <a href="demo-tienda.php" target="_blank" rel="noopener" data-tip="Tienda demo"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $I['store'] ?></svg><span>Tienda demo ↗</span></a>
    </details>
    <?php endif; ?>
    <button type="button" class="nav-theme" data-theme-toggle aria-label="Cambiar a modo oscuro"><span class="theme-ico" aria-hidden="true"><svg class="i-sun" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm0-5h1v3h-2V2h1Zm0 17h1v3h-2v-3h1ZM2 11h3v2H2v-2Zm17 0h3v2h-3v-2ZM4.9 3.5l2.1 2.1-1.4 1.4-2.1-2.1 1.4-1.4Zm13.5 13.5 2.1 2.1-1.4 1.4-2.1-2.1 1.4-1.4ZM3.5 19.1l2.1-2.1 1.4 1.4-2.1 2.1-1.4-1.4ZM17 5.6l2.1-2.1 1.4 1.4-2.1 2.1L17 5.6Z"/></svg><svg class="i-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 14.6A8.5 8.5 0 0 1 9.4 3.5a.7.7 0 0 0-.9-.9A10 10 0 1 0 21.4 15.5a.7.7 0 0 0-.9-.9Z"/></svg></span><span>Modo oscuro</span><i class="switch" aria-hidden="true"></i></button>
  </nav>
  <div class="sidebar-foot">
    <div id="mode-pill" class="mode-pill" role="status"><i aria-hidden="true"></i><span><b>Conectando…</b><small></small></span></div>
  </div>
</aside>
<div class="main">
  <header class="topbar">
    <button type="button" class="icon-btn nav-collapse" aria-label="Minimizar menú" aria-controls="sidebar" aria-expanded="true">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm0 2v14h4V5H5Zm6 0v14h8V5h-8Z"/></svg>
    </button>
    <a class="top-brand" href="dashboard.php" aria-label="Khee Pay, ir al resumen"><span class="logo-mark" aria-hidden="true"><svg class="k-glyph" viewBox="0 0 32 32" fill="currentColor" stroke="currentColor" stroke-linecap="round"><rect x="7" y="5" width="4.8" height="22" rx="2.4" stroke="none"/><path d="M12 16.5 19.2 10.2" stroke-width="4.8" fill="none"/><rect x="18.6" y="4.2" width="7.4" height="7.4" rx="2" stroke="none"/><path d="M13.2 17.2 21.8 25.6" stroke-width="4.8" fill="none"/><rect x="22.6" y="14.3" width="3.4" height="3.4" rx="1" stroke="none"/></svg></span><span class="brand-name">khee<span>pay</span></span></a>
    <h1 class="page-title"><?= e($title) ?></h1>
    <span class="pnp-tag" id="pnp-tag" hidden title="Cobros de prueba con la CLABE compartida de pey">Plug and play · prueba</span>
    <button type="button" class="icon-btn theme-toggle" data-theme-toggle aria-label="Cambiar a modo oscuro"><svg class="i-sun" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm0-5h1v3h-2V2h1Zm0 17h1v3h-2v-3h1ZM2 11h3v2H2v-2Zm17 0h3v2h-3v-2ZM4.9 3.5l2.1 2.1-1.4 1.4-2.1-2.1 1.4-1.4Zm13.5 13.5 2.1 2.1-1.4 1.4-2.1-2.1 1.4-1.4ZM3.5 19.1l2.1-2.1 1.4 1.4-2.1 2.1-1.4-1.4ZM17 5.6l2.1-2.1 1.4 1.4-2.1 2.1L17 5.6Z"/></svg><svg class="i-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 14.6A8.5 8.5 0 0 1 9.4 3.5a.7.7 0 0 0-.9-.9A10 10 0 1 0 21.4 15.5a.7.7 0 0 0-.9-.9Z"/></svg></button>
    <div class="user-menu">
      <button class="user-chip" onclick="this.parentElement.classList.toggle('open')" aria-haspopup="true">
        <span class="avatar"><?= e($initials) ?></span>
        <span class="user-meta"><b><?= e($u['full_name']) ?></b><small><?= $u['role'] === 'admin' ? 'Administrador' : 'Usuario (caja)' ?><?= !empty($u['branch']) ? ' · ' . e($u['branch']) : '' ?></small></span>
      </button>
      <div class="dropdown">
        <div class="dropdown-head"><span class="avatar" aria-hidden="true"><?= e($initials) ?></span><span><b><?= e($u['full_name']) ?></b><small><?= e($u['email'] ?? '') ?></small></span></div>
        <a href="perfil.php"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $U['user'] ?></svg>Mi perfil y contraseña</a>
        <a href="logout.php" class="danger"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $U['logout'] ?></svg>Cerrar sesión</a>
      </div>
    </div>
    <button type="button" class="menu-btn" aria-label="Abrir menú" aria-controls="sidebar" aria-expanded="false"><span class="bars" aria-hidden="true"></span></button>
  </header>
  <main class="content">
    <p class="mobile-title" aria-hidden="true"><?= e($title) ?></p>
    <?php if (isset($_GET['bienvenida']) && empty($skip_welcome)): ?>
    <div class="alert alert-info" role="status"><b>¡Bienvenido!</b> Ya puedes cobrar: <a href="nuevo-cobro.php">hacer tu primer QR →</a></div>
    <?php endif; ?>
    <div class="test-banner" id="test-banner" hidden>
      <div class="alert alert-danger" id="test-banner-full" role="alert">
        <svg class="warn-ico" viewBox="0 0 24 24" aria-hidden="true" width="20" height="20"><path fill="currentColor" d="M12 2 1 21h22L12 2Zm1 15h-2v-2h2v2Zm0-4h-2V9h2v4Z"/></svg>
        <span id="test-banner-text"></span>
        <button type="button" class="btn btn-ghost btn-sm" id="test-banner-min-btn" aria-label="Minimizar aviso de cuenta de prueba">Minimizar</button>
      </div>
      <button type="button" class="tag-test tag-test-btn" id="test-banner-mini" hidden aria-label="Cuenta de prueba, sin reembolso. Mostrar aviso completo"><svg class="warn-ico" viewBox="0 0 24 24" aria-hidden="true" width="16" height="16"><path fill="currentColor" d="M12 2 1 21h22L12 2Zm1 15h-2v-2h2v2Zm0-4h-2V9h2v4Z"/></svg>PRUEBA · sin reembolso</button>
    </div>
    <div class="alert alert-warn" id="pey-banner" hidden></div>
