<?php
require_once __DIR__ . '/config.php';
$token = $_GET['t'] ?? '';
$embed = isset($_GET['embed']);
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: frame-ancestors *");
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="robots" content="noindex">
  <meta name="theme-color" content="#6D28D9">
  <title>Pagar con CoDi</title>
  <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
  <script src="<?= asset('assets/js/theme.js') ?>"></script>
  <link rel="stylesheet" href="<?= asset('assets/css/pay.css') ?>">
</head>
<body class="<?= $embed ? 'embed' : '' ?>">
<main class="pay" id="pay" data-token="<?= htmlspecialchars($token, ENT_QUOTES) ?>">
  <header class="pay-head">
    <span class="biz-avatar" id="biz-avatar">·</span>
    <div><b id="biz-name">Cargando…</b><small id="biz-ref"></small></div>
  </header>

  <section class="pay-card" id="card">
    <p class="label">Total a pagar</p>
    <strong class="amount" id="amount">—</strong>
    <p class="concept" id="concept"></p>

    <div id="state-pending">
      <div class="qr-box" id="qr-box"><div class="sk"></div></div>
      <p class="hint" id="qr-hint">Abre la app de tu banco, entra a <b>CoDi</b> y escanea el código.</p>

      <div class="divider"><span>¿Estás pagando desde este celular?</span></div>
      <form id="push-form" class="push-form">
        <label for="phone">Recibe la solicitud de pago en tu banca móvil</label>
        <div class="push-row">
          <input id="phone" type="tel" inputmode="numeric" maxlength="12" placeholder="Celular a 10 dígitos" autocomplete="tel-national">
          <button type="submit" id="push-btn">Enviar</button>
        </div>
        <p class="push-msg" id="push-msg" hidden></p>
      </form>

      <p class="waiting"><span class="dot"></span> <span id="wait-text">Esperando pago</span> <span id="timer"></span></p>
    </div>

    <div id="state-paid" class="state-final" hidden>
      <div class="big-check"><svg viewBox="0 0 24 24"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg></div>
      <h2>¡Pago recibido!</h2>
      <p id="paid-detail">Tu pago llegó por SPEI. Puedes cerrar esta ventana.</p>
    </div>

    <div id="state-void" class="state-final" hidden>
      <div class="big-x">!</div>
      <h2 id="void-title">Este cobro ya no está vigente</h2>
      <p id="void-text">Pide al negocio un nuevo link de pago.</p>
    </div>
  </section>

  <footer class="pay-foot">
    <span>🔒 Pago directo de tu banco a la cuenta del negocio vía CoDi® · SPEI</span>
    <span class="muted">Folio <b id="folio">—</b> · Procesado con Khee Pay. No es un producto oficial de Banxico.</span>
  </footer>
</main>
<script src="<?= asset('assets/js/pay.js') ?>"></script>
</body>
</html>
