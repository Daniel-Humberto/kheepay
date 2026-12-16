<?php
/**
 * Proxy PÚBLICO para el link de pago (sin sesión). Solo permite las rutas /api/public/pay/{token}.
 */
require_once __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

$token  = $_GET['t'] ?? '';
$action = $_GET['a'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];
if (!preg_match('/^[A-Za-z0-9_-]{8,40}$/', $token)) { http_response_code(404); echo '{"detail":"Link no válido"}'; exit; }

$routes = ['' => 'GET', 'status' => 'GET', 'push' => 'POST'];
if (!isset($routes[$action]) || $routes[$action] !== $method) { http_response_code(405); echo '{"detail":"No permitido"}'; exit; }

$path = '/api/public/pay/' . $token . ($action ? '/' . $action : '');
$ch = curl_init(API_URL . $path);
$headers = ['Accept: application/json', 'X-Forwarded-For: ' . real_client_ip()];
if ($method === 'POST') {
    $body = json_decode(file_get_contents('php://input'), true);
    $phone = preg_replace('/\D/', '', (string)($body['phone'] ?? ''));
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['phone' => $phone]));
    $headers[] = 'Content-Type: application/json';
}
curl_setopt_array($ch, [CURLOPT_CUSTOMREQUEST => $method, CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => $headers, CURLOPT_TIMEOUT => 25]);
$resp = curl_exec($ch);
if ($resp === false) { http_response_code(503); echo '{"detail":"Servicio no disponible, intenta en un momento"}'; exit; }
http_response_code(curl_getinfo($ch, CURLINFO_HTTP_CODE));
curl_close($ch);
echo $resp;
