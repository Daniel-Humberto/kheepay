<?php
/**
 * Proxy PÚBLICO del carrito de la tienda (sin sesión): crea el cobro del pedido y devuelve el link de pago.
 * Ruta: POST tienda-pedido.php?t=TOKEN (o ?s=SLUG en el subdominio) con JSON {items:[{product_id, qty}], customer_note?}.
 * Solo reenvía IDs, cantidades y la nota; el precio lo calcula siempre la API.
 */
require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

const CHECKOUT_MAX_NOTE = 200;

function checkout_fail(int $code, string $detail): void {
    http_response_code($code);
    echo json_encode(['detail' => $detail], JSON_UNESCAPED_UNICODE);
    exit;
}

// Dos entradas: ?t=TOKEN o ?s=SLUG (subdominio <slug>.kheepay.com). Las dos llegan al mismo pedido.
$token = $_GET['t'] ?? '';
$slug = $_GET['s'] ?? '';
if (preg_match('/^[A-Za-z0-9_-]{12,40}$/', $token)) {
    $checkoutPath = '/api/public/store/' . rawurlencode($token) . '/checkout';
} elseif (preg_match('/^[a-z0-9](?:-?[a-z0-9]){2,29}$/', $slug)) {
    $checkoutPath = '/api/public/store-by-slug/' . rawurlencode($slug) . '/checkout';
} else {
    checkout_fail(404, 'Tienda no encontrada');
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') checkout_fail(405, 'No permitido');

$body = json_decode(file_get_contents('php://input') ?: '', true);
if (!is_array($body) || !is_array($body['items'] ?? null)) checkout_fail(422, 'Carrito no válido');

$items = [];
foreach ($body['items'] as $item) {
    if (!is_array($item) || !is_int($item['product_id'] ?? null) || !is_int($item['qty'] ?? null)) {
        checkout_fail(422, 'Carrito no válido');
    }
    $items[] = ['product_id' => $item['product_id'], 'qty' => $item['qty']];
}
$payload = ['items' => $items];
$note = trim((string)($body['customer_note'] ?? ''));
if ($note !== '') {
    if (mb_strlen($note) > CHECKOUT_MAX_NOTE) checkout_fail(422, 'La nota no puede pasar de 200 caracteres');
    $payload['customer_note'] = $note;
}

$ch = curl_init(API_URL . $checkoutPath);
curl_setopt_array($ch, [
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 25,
    CURLOPT_HTTPHEADER => ['Accept: application/json', 'Content-Type: application/json',
        'X-Forwarded-For: ' . real_client_ip()],
]);
$resp = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($resp === false) checkout_fail(503, 'Servicio no disponible, intenta en un momento');
$data = json_decode($resp, true);
if ($code !== 201 || !is_array($data)) {
    $detail = is_string($data['detail'] ?? null) ? $data['detail'] : 'No se pudo crear el pedido';
    checkout_fail($code >= 400 && $code < 600 ? $code : 502, $detail);
}

// Solo se devuelve un enlace relativo al propio sitio: nunca una URL que la API declare.
$pay = (string)($data['pay_url'] ?? '');
if (!preg_match('/pagar\.php\?t=([A-Za-z0-9_-]{8,40})$/', $pay, $m)) checkout_fail(502, 'No se pudo crear el pago');
echo json_encode(['pay_url' => 'pagar.php?t=' . $m[1]], JSON_UNESCAPED_SLASHES);
