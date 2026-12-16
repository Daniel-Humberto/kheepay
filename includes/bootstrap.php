<?php
require_once __DIR__ . '/../config.php';

ini_set('session.use_strict_mode', '1');
session_name('KHEESESS');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => request_is_https(),
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();

header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_valid(?string $token): bool {
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function current_user(): ?array { return $_SESSION['user'] ?? null; }
function is_admin(): bool { return (current_user()['role'] ?? '') === 'admin'; }

function logout_session(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'] ?? '', $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/**
 * Aviso de un solo uso para la pantalla de acceso ('bye' | 'expired'). Va en una cookie breve porque la
 * sesión ya se destruyó, y así la URL queda limpia (login.php, sin parámetros).
 */
function set_login_notice(string $notice): void {
    setcookie('KHEEAVISO', $notice, ['expires' => time() + 60, 'path' => '/', 'secure' => request_is_https(), 'httponly' => true, 'samesite' => 'Strict']);
}

function take_login_notice(): string {
    $notice = $_COOKIE['KHEEAVISO'] ?? '';
    if ($notice === '') return '';
    setcookie('KHEEAVISO', '', ['expires' => time() - 3600, 'path' => '/', 'secure' => request_is_https(), 'httponly' => true, 'samesite' => 'Strict']);
    return in_array($notice, ['bye', 'expired'], true) ? $notice : '';
}

function session_expired(): bool {
    if (empty($_SESSION['token'])) return true;
    if (time() > ($_SESSION['token_exp'] ?? 0)) return true;
    if (time() - ($_SESSION['last_seen'] ?? 0) > SESSION_IDLE_MINUTES * 60) return true;
    return false;
}

function require_login(bool $admin = false): array {
    if (session_expired()) {
        logout_session();
        set_login_notice('expired');
        header('Location: login.php');
        exit;
    }
    $_SESSION['last_seen'] = time();
    if ($admin && !is_admin()) {
        http_response_code(403);
        exit('Acceso restringido');
    }
    return current_user();
}

/**
 * Llama al backend FastAPI. Devuelve [status, body(array|string), headers].
 */
function api_request(string $method, string $path, $body = null, bool $raw = false): array {
    $ch = curl_init(API_URL . $path);
    $headers = ['Accept: application/json'];
    if (!empty($_SESSION['token'])) $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    if ($body !== null) {
        $headers[] = 'Content-Type: application/json';
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    }
    $fwd = real_client_ip();
    if ($fwd) $headers[] = 'X-Forwarded-For: ' . $fwd;
    $respHeaders = [];
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST  => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_HEADERFUNCTION => function ($c, $h) use (&$respHeaders) {
            $parts = explode(':', $h, 2);
            if (count($parts) === 2) $respHeaders[strtolower(trim($parts[0]))] = trim($parts[1]);
            return strlen($h);
        },
    ]);
    $resp = curl_exec($ch);
    if ($resp === false) {
        $err = curl_error($ch);
        curl_close($ch);
        return [503, ['detail' => 'No se pudo conectar con el servidor de pagos. ¿Está corriendo la API? (' . $err . ')'], []];
    }
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($raw) return [$status, $resp, $respHeaders];
    $decoded = json_decode($resp, true);
    return [$status, $decoded ?? $resp, $respHeaders];
}

/** Guarda la sesión tras login o registro (el JWT nunca sale del servidor). */
function start_session_from_token(array $data): void {
    session_regenerate_id(true);
    $_SESSION['token']     = $data['access_token'];
    $_SESSION['token_exp'] = time() + (int)$data['expires_in'] - 60;
    $_SESSION['last_seen'] = time();
    $_SESSION['user']      = $data['user'];
    unset($_SESSION['csrf']);
}

/** Un admin cuyo negocio aún no conecta pey va directo al asistente; los demás, al resumen. */
function landing_after_login(): string {
    if (!is_admin()) return 'dashboard.php';
    [$status, $data] = api_request('GET', '/api/onboarding');
    return ($status === 200 && ($data['status'] ?? '') !== 'ready') ? 'conectar-pey.php' : 'dashboard.php';
}
