<?php
/**
 * Tienda pública para cualquier negocio: diseño publicado (StoreDesign v1) o la vista clásica si no hay diseño.
 * Muestra catálogo, fotos, descripción e información del negocio, y un carrito que crea el cobro (pagar.php).
 * Todo texto se escapa al imprimir. Ruta: tienda.php?t=TOKEN (el token lo genera el negocio en su panel).
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/subdominio.php';

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Cache-Control: public, max-age=60');

const TIENDA_TEMPLATES = ['boutique', 'menu', 'minimal', 'vitrina'];
const TIENDA_HEADING_FONTS = ['Fraunces', 'Inter', 'Playfair Display', 'Space Grotesk', 'Nunito'];
const TIENDA_BODY_FONTS = ['Inter', 'Nunito', 'Source Sans 3'];
const TIENDA_MAX_SECTIONS = 8;
const TIENDA_HERO_IMAGE_RE = '/^(logo|none|product:\d+)$/';

function store_not_found(): void {
    http_response_code(404);
    // Mismo tono neutro que la tienda pública (sin color de marca: el negocio no se ha resuelto).
    echo '<!doctype html><html lang="es"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>Tienda no encontrada · Khee Pay</title>'
        . '<link rel="stylesheet" href="' . asset('assets/css/tienda-publica.css') . '"></head>'
        . '<body><main class="wrap empty"><h1>Tienda no encontrada</h1>'
        . '<p class="muted">Revisa el enlace o pide uno nuevo al negocio.</p></main></body></html>';
    exit;
}

function tienda_esc($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function tienda_hex($value, string $fallback): string {
    return (is_string($value) && preg_match('/^#[0-9A-Fa-f]{6}$/', $value)) ? strtoupper($value) : $fallback;
}

function tienda_pick($value, array $allowed, string $fallback): string {
    return (is_string($value) && in_array($value, $allowed, true)) ? $value : $fallback;
}

function tienda_text($value, int $max): string {
    return mb_substr(trim((string)($value ?? '')), 0, $max);
}

function tienda_list($value): array {
    return is_array($value) ? $value : [];
}

/** Secciones validadas contra la lista blanca del esquema; lo que no encaje se descarta. */
function tienda_sections($raw): array {
    $out = [];
    foreach (array_slice(tienda_list($raw), 0, TIENDA_MAX_SECTIONS) as $section) {
        if (!is_array($section)) continue;
        $type = $section['type'] ?? '';
        if ($type === 'featured') {
            $ids = array_values(array_filter(array_map('intval', tienda_list($section['product_ids'] ?? [])), static fn($id): bool => $id > 0));
            $out[] = ['type' => 'featured', 'product_ids' => $ids];
        } elseif ($type === 'gallery') {
            $out[] = ['type' => 'gallery', 'layout' => tienda_pick($section['layout'] ?? null, ['grid', 'carousel'], 'grid'),
                'columns' => min(4, max(1, (int)($section['columns'] ?? 2)))];
        } elseif ($type === 'about' || $type === 'hours') {
            $out[] = ['type' => $type, 'text' => tienda_text($section['text'] ?? '', 600)];
        } elseif ($type === 'faq') {
            $items = [];
            foreach (array_slice(tienda_list($section['items'] ?? []), 0, 20) as $qa) {
                $q = tienda_text(is_array($qa) ? ($qa['q'] ?? '') : '', 120);
                if ($q !== '') $items[] = ['q' => $q, 'a' => tienda_text(is_array($qa) ? ($qa['a'] ?? '') : '', 400)];
            }
            $out[] = ['type' => 'faq', 'items' => $items];
        } elseif ($type === 'contact') {
            $whatsapp = is_string($section['whatsapp'] ?? null) && preg_match('/^\+52\d{10}$/', $section['whatsapp']) ? $section['whatsapp'] : null;
            $instagram = is_string($section['instagram'] ?? null) && preg_match('/^[A-Za-z0-9._]{1,30}$/', $section['instagram']) ? $section['instagram'] : null;
            $out[] = ['type' => 'contact', 'whatsapp' => $whatsapp, 'instagram' => $instagram];
        }
    }
    return $out;
}

/**
 * Diseño listo para pintar. Sin diseño publicado (null) usa la vista clásica: carrusel de productos
 * y los textos de la configuración del negocio.
 */
function tienda_design(?array $raw, array $page): array {
    if ($raw === null) {
        return [
            'template' => 'minimal',
            'palette' => ['primary' => tienda_hex($page['brand_color'] ?? null, '#0F766E'), 'surface' => '#F7F8FA',
                'ink' => '#1F2328', 'accent' => '#F59E0B'],
            'fonts' => ['heading' => null, 'body' => null],  // null: pila del sistema, sin descargar fuentes
            'hero' => ['title' => tienda_text($page['headline'] ?? 'Catálogo en línea', 80),
                'subtitle' => tienda_text($page['intro'] ?? '', 200), 'image' => 'none', 'align' => 'left'],
            'sections' => [['type' => 'gallery', 'layout' => 'carousel', 'columns' => 2]],
            'card' => ['layout' => 'clasica', 'show_logo' => true, 'tagline' => ''],
        ];
    }
    $palette = is_array($raw['palette'] ?? null) ? $raw['palette'] : [];
    $typography = is_array($raw['typography'] ?? null) ? $raw['typography'] : [];
    $hero = is_array($raw['hero'] ?? null) ? $raw['hero'] : [];
    $card = is_array($raw['card'] ?? null) ? $raw['card'] : [];
    return [
        'template' => tienda_pick($raw['template'] ?? null, TIENDA_TEMPLATES, 'minimal'),
        'palette' => [
            'primary' => tienda_hex($palette['primary'] ?? null, '#0F766E'),
            'surface' => tienda_hex($palette['surface'] ?? null, '#FFFFFF'),
            'ink' => tienda_hex($palette['ink'] ?? null, '#1F2328'),
            'accent' => tienda_hex($palette['accent'] ?? null, '#F59E0B'),
        ],
        'fonts' => [
            'heading' => tienda_pick($typography['heading'] ?? null, TIENDA_HEADING_FONTS, 'Inter'),
            'body' => tienda_pick($typography['body'] ?? null, TIENDA_BODY_FONTS, 'Inter'),
        ],
        'hero' => [
            'title' => tienda_text($hero['title'] ?? '', 80),
            'subtitle' => tienda_text($hero['subtitle'] ?? '', 200),
            'image' => is_string($hero['image'] ?? null) && preg_match(TIENDA_HERO_IMAGE_RE, $hero['image']) ? $hero['image'] : 'none',
            'align' => tienda_pick($hero['align'] ?? null, ['left', 'center'], 'left'),
        ],
        'sections' => tienda_sections($raw['sections'] ?? []),
        'card' => [
            'layout' => tienda_pick($card['layout'] ?? null, ['clasica', 'poster', 'ticket'], 'clasica'),
            'show_logo' => ($card['show_logo'] ?? true) !== false,
            'tagline' => tienda_text($card['tagline'] ?? '', 60),
        ],
    ];
}

function tienda_money($value): string {
    return '$' . number_format((float)$value, 2, '.', ',') . ' MXN';
}

/** Foto del producto servida por tienda-foto.php; vacío si el producto no tiene imagen. */
/**
 * Foto del producto servida por tienda-foto.php. La API ya incluye el token en image_url, así que la misma
 * función sirve para ?t=TOKEN y para el subdominio (que no recibe token en la URL). Vacío si no hay foto.
 */
function tienda_photo_url(array $product): string {
    $image = (string)($product['image_url'] ?? '');
    if (!preg_match('#^/api/public/store/([A-Za-z0-9_-]{12,40})/products/(\d+)/image$#', $image, $m)) return '';
    return 'tienda-foto.php?t=' . rawurlencode($m[1]) . '&p=' . (int)$m[2];
}

function tienda_product_card(array $product, string $layout): string {
    $id = (int)($product['id'] ?? 0);
    $name = (string)($product['name'] ?? '');
    $price = (string)($product['price'] ?? '0');
    $photo = tienda_photo_url($product);
    $html = '<article class="card-product card-' . tienda_esc($layout) . '">';
    if ($photo !== '') {
        $credit = !empty($product['image_credit']) ? '<figcaption>' . tienda_esc($product['image_credit']) . '</figcaption>' : '';
        $html .= '<figure class="card-photo"><img src="' . tienda_esc($photo) . '" alt="' . tienda_esc($name)
            . '" loading="lazy">' . $credit . '</figure>';
    }
    $html .= '<h2>' . tienda_esc($name) . '</h2>';
    if (!empty($product['description'])) $html .= '<p>' . tienda_esc($product['description']) . '</p>';
    $html .= '<div class="card-foot"><strong class="price">' . tienda_esc(tienda_money($price)) . '</strong>'
        . '<button type="button" class="btn-add" data-add-id="' . $id . '" data-add-name="' . tienda_esc($name)
        . '" data-add-price="' . tienda_esc($price) . '" aria-label="Agregar ' . tienda_esc($name) . ' al pedido">Agregar</button>'
        . '</div></article>';
    return $html;
}

function tienda_section_html(array $section, array $ctx): string {
    $type = $section['type'];
    if ($type === 'featured') {
        $picked = array_values(array_filter(array_map(static fn(int $id): ?array => $ctx['by_id'][$id] ?? null, $section['product_ids'])));
        if (!$picked) return '';
        $cards = implode('', array_map(static fn(array $p): string => tienda_product_card($p, $ctx['card_layout']), $picked));
        return '<section class="sec sec-featured" aria-labelledby="sec-featured"><h2 id="sec-featured" class="sec-title">Destacados</h2>'
            . '<div class="gallery-grid" style="--cols:2">' . $cards . '</div></section>';
    }
    if ($type === 'gallery') {
        if (!$ctx['products']) return '';
        $cards = implode('', array_map(static fn(array $p): string => tienda_product_card($p, $ctx['card_layout']), $ctx['products']));
        if ($section['layout'] === 'carousel') {
            return '<section aria-label="Productos" class="carousel" tabindex="0">' . $cards . '</section>';
        }
        return '<section aria-label="Productos" class="gallery-grid" style="--cols:' . (int)$section['columns'] . '">' . $cards . '</section>';
    }
    if ($type === 'about' || $type === 'hours') {
        if ($section['text'] === '') return '';
        $title = $type === 'about' ? 'Sobre nosotros' : 'Horarios';
        return '<section class="sec"><h2 class="sec-title">' . $title . '</h2><p class="prose">' . tienda_esc($section['text']) . '</p></section>';
    }
    if ($type === 'faq') {
        if (!$section['items']) return '';
        $items = implode('', array_map(static fn(array $qa): string => '<details><summary>' . tienda_esc($qa['q']) . '</summary><p>'
            . tienda_esc($qa['a']) . '</p></details>', $section['items']));
        return '<section class="sec"><h2 class="sec-title">Preguntas frecuentes</h2>' . $items . '</section>';
    }
    if ($type === 'contact') {
        $links = [];
        if ($section['whatsapp']) {
            $links[] = '<a class="contact-link" href="https://wa.me/' . substr($section['whatsapp'], 1) . '" rel="noopener noreferrer" target="_blank">WhatsApp</a>';
        }
        if ($section['instagram']) {
            $links[] = '<a class="contact-link" href="https://www.instagram.com/' . tienda_esc($section['instagram']) . '/" rel="noopener noreferrer" target="_blank">Instagram @' . tienda_esc($section['instagram']) . '</a>';
        }
        if (!$links) return '';
        return '<section class="sec"><h2 class="sec-title">Contacto</h2><div class="contact-links">' . implode('', $links) . '</div></section>';
    }
    return '';
}

/** Foto de la portada: solo si el diseño apunta a un producto con imagen. */
function tienda_hero_photo(array $design, array $byId): string {
    if (!str_starts_with($design['hero']['image'], 'product:')) return '';
    $product = $byId[(int)substr($design['hero']['image'], 8)] ?? null;
    $photo = $product ? tienda_photo_url($product) : '';
    if ($photo === '') return '';
    return '<figure class="hero-photo"><img src="' . tienda_esc($photo) . '" alt="' . tienda_esc($product['name'] ?? '') . '"></figure>';
}

// Dos entradas a la misma tienda: ?t=TOKEN (siempre) o el subdominio del host (solo si no hay ?t).
$slug = store_slug_from_host($_SERVER['HTTP_HOST'] ?? '');
$byToken = $slug === null || isset($_GET['t']);
if ($byToken) {
    $token = $_GET['t'] ?? '';
    if (!preg_match('/^[A-Za-z0-9_-]{12,40}$/', $token)) store_not_found();
    $storeUrl = API_URL . '/api/public/store/' . rawurlencode($token);
    $cartEndpoint = 'tienda-pedido.php?t=' . rawurlencode($token);
} else {
    $storeUrl = API_URL . '/api/public/store-by-slug/' . rawurlencode($slug);
    $cartEndpoint = 'tienda-pedido.php?s=' . rawurlencode($slug);
}

$ch = curl_init($storeUrl);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 10,
    CURLOPT_HTTPHEADER => ['Accept: application/json', 'X-Forwarded-For: ' . real_client_ip()],
]);
$resp = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$store = ($resp !== false && $code === 200) ? json_decode($resp, true) : null;
if (!is_array($store) || !isset($store['business'], $store['products'])) store_not_found();

$page = is_array($store['settings'] ?? null) ? $store['settings'] : [];
$design = tienda_design(is_array($store['design'] ?? null) ? $store['design'] : null, $page);
$products = array_values(array_filter(tienda_list($store['products']), 'is_array'));
$byId = [];
foreach ($products as $product) $byId[(int)($product['id'] ?? 0)] = $product;

$name = (string)$store['business'];
$initials = mb_strtoupper(mb_substr(trim($name) !== '' ? trim($name) : '?', 0, 2));
$palette = $design['palette'];

// Contraste WCAG: texto del botón de marca en blanco o tinta, el que tenga más contraste (AA = 4.5:1).
$luminance = static function (string $hex): float {
    $channels = [hexdec(substr($hex, 1, 2)) / 255, hexdec(substr($hex, 3, 2)) / 255, hexdec(substr($hex, 5, 2)) / 255];
    $lin = array_map(static fn(float $c): float => $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4, $channels);
    return 0.2126 * $lin[0] + 0.7152 * $lin[1] + 0.0722 * $lin[2];
};
$contrast = static fn(float $a, float $b): float => (max($a, $b) + 0.05) / (min($a, $b) + 0.05);
$brandLum = $luminance($palette['primary']);
$onBrand = $contrast(1.0, $brandLum) >= $contrast($luminance($palette['ink']), $brandLum) ? '#FFFFFF' : $palette['ink'];
$brandText = $contrast(1.0, $brandLum) >= 4.5 ? $palette['primary'] : $palette['ink'];

$fonts = $design['fonts'];
// Fuentes autoalojadas (assets/fonts, licencia OFL) declaradas en la hoja: sin peticiones a terceros.
$headFont = $fonts['heading'] !== null ? '"' . $fonts['heading'] . '", Georgia, serif' : 'system-ui';
$bodyFont = $fonts['body'] !== null ? '"' . $fonts['body'] . '", system-ui, sans-serif' : 'system-ui';
$cardLayout = $design['card']['layout'];
$showBadge = $design['card']['show_logo'] || $design['hero']['image'] === 'logo';
$ctx = ['by_id' => $byId, 'products' => $products, 'card_layout' => $cardLayout];
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title><?= tienda_esc($name) ?> · Catálogo</title>
  <link rel="stylesheet" href="<?= asset('assets/css/tienda-publica.css') ?>">
  <style>:root {
    --brand: <?= $palette['primary'] ?>; --on-brand: <?= $onBrand ?>; --brand-text: <?= $brandText ?>;
    --page: <?= $palette['surface'] ?>; --ink: <?= $palette['ink'] ?>; --accent: <?= $palette['accent'] ?>;
    --font-head: <?= $headFont ?>; --font-body: <?= $bodyFont ?>;
  }</style>
</head>
<body class="tpl-<?= tienda_esc($design['template']) ?>">
  <nav class="store-top" aria-label="Principal">
    <div class="wrap store-top-inner">
      <span class="store-top-brand">Khee Pay</span>
      <a class="store-top-link" href="login.php">Portal</a>
    </div>
  </nav>
  <header class="store-head align-<?= tienda_esc($design['hero']['align']) ?>">
    <div class="wrap store-head-inner">
      <?php if ($showBadge): ?><span class="badge" aria-hidden="true"><?= tienda_esc($initials) ?></span><?php endif; ?>
      <div class="store-head-text">
        <h1><?= tienda_esc($name) ?></h1>
        <?php if ($design['hero']['title'] !== ''): ?><p class="headline"><?= tienda_esc($design['hero']['title']) ?></p><?php endif; ?>
        <?php if ($design['hero']['subtitle'] !== ''): ?><p class="intro"><?= tienda_esc($design['hero']['subtitle']) ?></p><?php endif; ?>
        <?php if ($design['card']['tagline'] !== ''): ?><p class="tagline"><?= tienda_esc($design['card']['tagline']) ?></p><?php endif; ?>
      </div>
      <?= tienda_hero_photo($design, $byId) ?>
    </div>
  </header>

  <main class="wrap">
    <?php if (!$products): ?>
      <section class="empty">
        <p>Aún no hay productos publicados.</p>
        <p class="muted">Vuelve pronto: aquí aparecerá lo que este negocio ofrece.</p>
      </section>
    <?php endif; ?>
    <?php foreach ($design['sections'] as $section): ?>
      <?= tienda_section_html($section, $ctx) ?>
    <?php endforeach; ?>
  </main>

  <?php if ($products): ?>
  <section class="cart" id="cart" aria-labelledby="cart-title" data-endpoint="<?= tienda_esc($cartEndpoint) ?>">
    <div class="wrap">
      <h2 id="cart-title">Tu pedido</h2>
      <p class="cart-empty" id="cart-empty">Agrega productos del catálogo para pedir y pagar con CoDi.</p>
      <ul class="cart-lines" id="cart-lines"></ul>
      <p class="cart-total">Total: <strong id="cart-total">$0.00 MXN</strong></p>
      <form id="cart-form" class="cart-form">
        <label for="cart-note">Nota para el negocio (opcional)</label>
        <textarea id="cart-note" name="customer_note" maxlength="200" rows="2"></textarea>
        <button type="submit" id="cart-submit" class="btn-pay" disabled>Pagar con CoDi</button>
      </form>
      <p class="cart-msg" id="cart-msg" role="status"></p>
    </div>
  </section>
  <?php endif; ?>

  <footer class="wrap legal">
    <p>Catálogo de solo lectura. Los cobros se pagan con CoDi® a través de Khee Pay.</p>
  </footer>
  <script src="<?= asset('assets/js/tienda-checkout.js') ?>" defer></script>
</body>
</html>
