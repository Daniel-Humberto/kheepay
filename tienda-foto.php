<?php
/**
 * Sirve la foto de un producto de la tienda pública (solo lectura, JPEG reprocesado por la API).
 * Ruta: tienda-foto.php?t=TOKEN&p=ID_PRODUCTO. Cualquier error responde 404 sin detalles.
 */
require_once __DIR__ . '/config.php';

header('X-Content-Type-Options: nosniff');

$token = $_GET['t'] ?? '';
$product = $_GET['p'] ?? '';
if (!preg_match('/^[A-Za-z0-9_-]{12,40}$/', $token) || !ctype_digit((string)$product)) {
    http_response_code(404);
    exit;
}

$ch = curl_init(API_URL . '/api/public/store/' . rawurlencode($token) . '/products/' . (int)$product . '/image');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 10,
    CURLOPT_HTTPHEADER => ['X-Forwarded-For: ' . real_client_ip()],
]);
$resp = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($resp === false || $code !== 200) {
    http_response_code(404);
    exit;
}
header('Content-Type: image/jpeg');
header('Cache-Control: public, max-age=3600');
echo $resp;
