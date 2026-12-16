<?php
// Valores locales (llaves, etc.) que no se versionan
if (is_file(__DIR__ . '/config.local.php')) require_once __DIR__ . '/config.local.php';
require_once __DIR__ . '/subdominio.php';
// Configuración del frontend PHP
define('APP_NAME', 'Khee Pay');
define('API_URL', getenv('KHEE_API_URL') ?: 'http://127.0.0.1:8000'); // FastAPI
define('SESSION_IDLE_MINUTES', 30);
if (!defined('KHEE_DEMO_API_KEY')) define('KHEE_DEMO_API_KEY', getenv('KHEE_DEMO_API_KEY') ?: '');
// Detrás de Cloudflare Tunnel PHP no ve HTTPS ni la IP real: llegan en X-Forwarded-Proto y
// CF-Connecting-IP. Solo se confía en ellos con KHEE_BEHIND_PROXY=1 (Apache no publica puertos:
// únicamente cloudflared lo alcanza por la red interna de Docker).
define('BEHIND_PROXY', getenv('KHEE_BEHIND_PROXY') === '1');
// Dominio oficial: cualquier otro host público (www, dominio anterior) redirige con 301.
define('CANONICAL_HOST', strtolower(getenv('KHEE_CANONICAL_HOST') ?: ''));

function redirect_to_canonical_host(): void {
    if (CANONICAL_HOST === '' || PHP_SAPI === 'cli') return;
    $host = strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
    if ($host === '' || $host === CANONICAL_HOST || in_array($host, ['localhost', '127.0.0.1', 'web'], true)) return;
    if (store_request_on_subdomain()) return; // <slug>.kheepay.com: la raíz y tienda.php son de la tienda
    header('Location: https://' . CANONICAL_HOST . ($_SERVER['REQUEST_URI'] ?? '/'), true, 301);
    exit;
}
redirect_to_canonical_host();

// URL de un archivo estático con su fecha de modificación: Cloudflare cachea CSS/JS por horas y
// sin esto los cambios tardarían en verse. Con ?v= cada cambio cambia la URL.
function asset(string $path): string {
    $file = __DIR__ . '/' . $path;
    return $path . (is_file($file) ? '?v=' . filemtime($file) : '');
}

function request_is_https(): bool {
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') return true;
    return BEHIND_PROXY && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

function real_client_ip(): string {
    // CF-Connecting-IP lo reescribe Cloudflare; el primer valor de X-Forwarded-For lo puede inventar el cliente.
    $cf = trim($_SERVER['HTTP_CF_CONNECTING_IP'] ?? '');
    if (BEHIND_PROXY && filter_var($cf, FILTER_VALIDATE_IP)) return $cf;
    return $_SERVER['REMOTE_ADDR'] ?? '';
}
