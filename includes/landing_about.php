<?php
/* Piezas compartidas por Conócenos, Visión, Misión y Filosofía: menú y tarjetas para seguir leyendo. */

const PAGINAS_NOSOTROS = [
    'conocenos' => ['Conócenos', 'users', 'El equipo, cómo se mueve tu dinero y qué sostiene la plataforma.'],
    'vision'    => ['Visión', 'compass', 'Cobrar digitalmente sin privilegios técnicos, y el reto de personalizar con palabras.'],
    'mision'    => ['Misión', 'target', 'Cobros CoDi, venta en línea y presencia propia, con código abierto y sin custodia de fondos.'],
    'filosofia' => ['Filosofía', 'lightbulb', 'Lo sencillo se adopta. Lo complejo se abandona. Las reglas que seguimos al construir.'],
];

function icono(string $id): string {
    return '<svg class="ic" aria-hidden="true"><use href="#i-' . $id . '"/></svg>';
}

/** Enlaces a las páginas de "nosotros"; marca la actual. */
function enlaces_nosotros(string $actual, array $claves, bool $conIcono = true): string {
    $html = '';
    foreach ($claves as $clave) {
        [$nombre, $ic] = PAGINAS_NOSOTROS[$clave];
        $html .= '<a href="' . $clave . '.php"' . ($clave === $actual ? ' aria-current="page"' : '') . '>'
            . ($conIcono ? icono($ic) : '') . $nombre . '</a>';
    }
    return $html;
}

/** Símbolos que usan el menú y las tarjetas (Lucide, licencia ISC). */
function iconos_nosotros(): string {
    return '<svg width="0" height="0" style="position:absolute" aria-hidden="true">'
        . '<symbol id="i-compass" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="m16.24 7.76-1.8 5.41a2 2 0 0 1-1.27 1.27l-5.41 1.8 1.8-5.41a2 2 0 0 1 1.27-1.27z"/></symbol>'
        . '<symbol id="i-eye" viewBox="0 0 24 24"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></symbol>'
        . '<symbol id="i-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></symbol>'
        . '<symbol id="i-lightbulb" viewBox="0 0 24 24"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/></symbol></svg>';
}

/** Enlaces de la barra principal (escritorio y menú móvil). Visión y Misión son botones propios. */
function nav_principal(string $actual): string {
    $items = [
        ['landing.php#como-funciona', 'Cómo funciona', 'list-checks', 'como-funciona'],
        ['landing.php#plataforma', 'La plataforma', 'layout-dashboard', 'plataforma'],
        ['landing.php#agente', 'Agente de IA', 'sparkles', 'agente'],
        ['landing.php#preguntas', 'Preguntas', 'message-circle-question', 'preguntas'],
        ['vision.php', 'Visión', 'eye', 'vision'],
        ['mision.php', 'Misión', 'target', 'mision'],
        ['filosofia.php', 'Filosofía', 'lightbulb', 'filosofia'],
        ['conocenos.php', 'Conócenos', 'users', 'conocenos'],
        ['donaciones.php', 'Donaciones', 'heart', 'donaciones'],
    ];
    $html = '';
    foreach ($items as [$href, $nombre, $ic, $clave]) {
        $html .= '<a href="' . $href . '"' . ($clave === $actual ? ' aria-current="page"' : '') . '>'
            . icono($ic) . $nombre . '</a>';
    }
    return $html;
}

/** Enlaces legales y de secciones en el pie. */
function pie_legal(string $actual): string {
    $items = [
        ['vision.php', 'Visión', 'vision'], ['mision.php', 'Misión', 'mision'], ['filosofia.php', 'Filosofía', 'filosofia'],
        ['terminos.php', 'Términos', 'terminos'], ['privacidad.php', 'Privacidad', 'privacidad'], ['arco.php', 'Derechos ARCO', 'arco'],
    ];
    $html = '';
    foreach ($items as [$href, $nombre, $clave]) {
        $html .= '<a href="' . $href . '"' . ($clave === $actual ? ' aria-current="page"' : '') . '>' . $nombre . '</a>';
    }
    return '<nav class="foot-legal" aria-label="Legal y secciones">' . $html . '</nav>';
}

function desplegable_nosotros(string $actual): string {
    return '<span class="nav-dd-panel">' . enlaces_nosotros($actual, ['vision', 'mision', 'filosofia']) . '</span>';
}

function submenu_nosotros(string $actual): string {
    return '<div class="menu-sub">' . enlaces_nosotros($actual, ['vision', 'mision', 'filosofia'], false) . '</div>';
}

/** Tarjetas hacia las otras páginas. */
function tarjetas_nosotros(string $actual): string {
    $html = '<nav class="doc-cards" aria-label="Sigue leyendo">';
    foreach (PAGINAS_NOSOTROS as $clave => [$nombre, $ic, $texto]) {
        if ($clave === $actual) continue;
        $html .= '<a href="' . $clave . '.php"><span class="tile">' . icono($ic) . '</span><span><b>' . $nombre . icono('arrow-right') . '</b>' . $texto . '</span></a>';
    }
    return $html . '</nav>';
}
