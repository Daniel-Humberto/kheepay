<?php
/**
 * Subdominio público de la tienda: <slug>.kheepay.com sirve la misma tienda que tienda.php?t=TOKEN.
 * Solo define funciones y constantes (sin efectos), para que config.php pueda consultarlas.
 * Los reservados y el formato coinciden con backend/app/slugs.py; si cambian, cambian ambos.
 */
const STORE_BASE_DOMAIN = 'kheepay.com';
const STORE_RESERVED_SLUGS = [
    'www', 'api', 'app', 'admin', 'mail', 'pey', 'khee', 'soporte', 'status', 'kheepay', 'humbert',
    'login', 'logout', 'pagos', 'pagar', 'cuenta', 'seguridad', 'dashboard', 'static', 'assets', 'cdn',
    'ayuda', 'docs', 'cobros', 'spei', 'codi', 'tienda', 'tienda-pedido',
];

/**
 * Los subdominios de tienda solo sirven la raíz (index.php) y tienda.php; cualquier otra ruta sigue
 * el redireccionamiento al dominio canónico que ya aplica config.php.
 */
function store_request_on_subdomain(): bool {
    $script = basename($_SERVER['SCRIPT_NAME'] ?? '');
    return store_slug_from_host($_SERVER['HTTP_HOST'] ?? '') !== null
        && in_array($script, ['index.php', 'tienda.php'], true);
}

/** Slug de la tienda según el host de la petición, o null si el host no es <slug>.kheepay.com. */
function store_slug_from_host(string $host): ?string {
    $host = strtolower(preg_replace('/:\d+$/', '', trim($host)));
    $suffix = '.' . STORE_BASE_DOMAIN;
    if (!str_ends_with($host, $suffix)) return null;
    $slug = substr($host, 0, -strlen($suffix));
    if (!preg_match('/^[a-z0-9](?:-?[a-z0-9]){2,29}\z/', $slug)) return null;
    if (in_array($slug, STORE_RESERVED_SLUGS, true)) return null;
    return $slug;
}
