<?php
require __DIR__ . '/subdominio.php';
// <slug>.kheepay.com: la raíz es la tienda pública (no el panel ni la landing).
if (store_slug_from_host($_SERVER['HTTP_HOST'] ?? '') !== null) {
    require __DIR__ . '/tienda.php';
    exit;
}
require __DIR__ . '/includes/bootstrap.php';
if (session_expired()) {
    require __DIR__ . '/landing.php';
    exit;
}
header('Location: dashboard.php');
