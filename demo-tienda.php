<?php
/**
 * Tienda demo "Florería Pétalo": muestra cómo un sitio real integra Khee Pay.
 *  1) El backend de la tienda calcula el total y crea el cobro con POST /v1/charges (llave sk_live_ en el servidor).
 *  2) El navegador abre el link de pago con el widget KheePay.open().
 *  3) Al pagarse, el widget avisa (onPaid) y el pedido se confirma; además llega el webhook firmado al negocio.
 */
require_once __DIR__ . '/config.php';

$products = [
    'rosas'     => ['name' => 'Ramo Pasión', 'desc' => '24 rosas rojas de tallo largo con follaje', 'price' => 650.00, 'tag' => 'Más vendido', 'rating' => 4.9, 'reviews' => 214, 'img' => 'rosas.jpg'],
    'tulipanes' => ['name' => 'Tulipanes Aurora', 'desc' => '30 tulipanes holandeses en tonos de temporada', 'price' => 520.00, 'tag' => 'Temporada', 'rating' => 4.8, 'reviews' => 96, 'img' => 'tulipanes.jpg'],
    'rosassol'  => ['name' => 'Rosas Sol', 'desc' => '18 rosas rojas y amarillas para alegrar el día', 'price' => 480.00, 'tag' => null, 'rating' => 4.7, 'reviews' => 128, 'img' => 'rosas-sol.jpg'],
    'blanca'    => ['name' => 'Elegancia Blanca', 'desc' => '12 tulipanes blancos en florero de cristal', 'price' => 780.00, 'tag' => 'Premium', 'rating' => 5.0, 'reviews' => 57, 'img' => 'tulipanes-blancos.jpg'],
    'jardin'    => ['name' => 'Jardín Primaveral', 'desc' => 'Rosas, alstroemerias y follaje de temporada', 'price' => 590.00, 'tag' => null, 'rating' => 4.8, 'reviews' => 143, 'img' => 'jardin.jpg'],
    'prueba'    => ['name' => 'Lilis de prueba', 'desc' => 'Producto de $1.00 para hacer un pago real de prueba', 'price' => 1.00, 'tag' => 'Prueba', 'rating' => 5.0, 'reviews' => 1, 'img' => 'lilis.jpg'],
];
const SHIPPING = 89.00;

/* -------- Checkout: el servidor calcula el total y crea el cobro -------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    $in = json_decode(file_get_contents('php://input'), true) ?: [];
    $items = is_array($in['items'] ?? null) ? $in['items'] : [];
    $subtotal = 0; $names = [];
    foreach ($items as $it) {
        $p = $products[$it['id'] ?? ''] ?? null;
        $qty = max(1, min(20, (int)($it['qty'] ?? 1)));
        if (!$p) continue;
        $subtotal += $p['price'] * $qty;
        $names[] = $p['name'];
    }
    if ($subtotal <= 0) { http_response_code(400); echo json_encode(['detail' => 'Tu carrito está vacío']); exit; }
    $onlyTest = count($items) === 1 && ($items[0]['id'] ?? '') === 'prueba';
    $total = round($subtotal + ($onlyTest ? 0 : SHIPPING), 2);
    if (!KHEE_DEMO_API_KEY) { http_response_code(500); echo json_encode(['detail' => 'Falta configurar KHEE_DEMO_API_KEY en config.local.php']); exit; }
    $ref = 'PET-' . random_int(10000, 99999);
    $concept = mb_substr(count($names) === 1 ? $names[0] : 'Pedido ' . $ref, 0, 40);
    $ch = curl_init(API_URL . '/v1/charges');
    curl_setopt_array($ch, [
        CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 25,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer ' . KHEE_DEMO_API_KEY],
        CURLOPT_POSTFIELDS => json_encode(['amount' => $total, 'ref' => $ref, 'type' => 'qr', 'expires_in' => 900,
            'concept' => $concept, 'customer_name' => mb_substr((string)($in['name'] ?? ''), 0, 120) ?: null]),
    ]);
    $resp = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $data = json_decode($resp ?: '{}', true) ?: [];
    if ($code >= 300 || empty($data['pay_url'])) { http_response_code(502); echo json_encode(['detail' => $data['detail'] ?? 'No se pudo iniciar el pago']); exit; }
    echo json_encode(['pay_url' => $data['pay_url'], 'ref' => $ref, 'total' => $total]);
    exit;
}

?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Florería Pétalo · Flores a domicilio en San Luis Potosí</title>
  <meta name="description" content="Ramos y arreglos florales con entrega el mismo día. Paga con CoDi desde la app de tu banco.">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 40 40'><g transform='translate(20 20)'><path d='M0 -2 C-5 -6 -5 -15 0 -18 C5 -15 5 -6 0 -2Z' transform='rotate(0)' fill='%23BE123C'/><path d='M0 -2 C-5 -6 -5 -15 0 -18 C5 -15 5 -6 0 -2Z' transform='rotate(72)' fill='%23E11D48'/><path d='M0 -2 C-5 -6 -5 -15 0 -18 C5 -15 5 -6 0 -2Z' transform='rotate(144)' fill='%23F43F5E'/><path d='M0 -2 C-5 -6 -5 -15 0 -18 C5 -15 5 -6 0 -2Z' transform='rotate(216)' fill='%23E11D48'/><path d='M0 -2 C-5 -6 -5 -15 0 -18 C5 -15 5 -6 0 -2Z' transform='rotate(288)' fill='%23FB7185'/><circle r='3.2' fill='white'/><circle r='1.8' fill='%23F59E0B'/></g></svg>">
  <link rel="stylesheet" href="<?= asset('assets/css/tienda.css') ?>">
</head>
<body>
  <div class="demo-bar">Sitio de demostración de una tienda ficticia que cobra con Khee Pay · <a href="index.php">Ver el panel del negocio</a></div>

  <header class="top">
    <div class="wrap top-in">
      <a class="logo" href="demo-tienda.php"><svg class="petalo-mark" viewBox="0 0 40 40" aria-hidden="true"><g transform="translate(20 20)"><path d="M0 -2 C-5 -6 -5 -15 0 -18 C5 -15 5 -6 0 -2Z" fill="#BE123C"/><path d="M0 -2 C-5 -6 -5 -15 0 -18 C5 -15 5 -6 0 -2Z" transform="rotate(72)" fill="#E11D48"/><path d="M0 -2 C-5 -6 -5 -15 0 -18 C5 -15 5 -6 0 -2Z" transform="rotate(144)" fill="#F43F5E"/><path d="M0 -2 C-5 -6 -5 -15 0 -18 C5 -15 5 -6 0 -2Z" transform="rotate(216)" fill="#E11D48"/><path d="M0 -2 C-5 -6 -5 -15 0 -18 C5 -15 5 -6 0 -2Z" transform="rotate(288)" fill="#FB7185"/><circle r="3.2" class="petalo-hole"/><circle r="1.8" fill="#F59E0B"/></g></svg><span class="wm"><small>FLORERÍA</small><b>Pétalo</b></span></a>
      <nav class="menu"><a href="#catalogo">Ramos</a><a href="#catalogo">Arreglos</a><a href="#catalogo">Cumpleaños</a><a href="#catalogo">Aniversario</a><a href="#nosotros">Nosotros</a></nav>
      <div class="top-actions">
        <span class="deliver"><svg viewBox="0 0 24 24"><path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6a2.5 2.5 0 0 1 0 5.5Z"/></svg>San Luis Potosí</span>
        <button class="cart-btn" id="cart-open" aria-label="Abrir carrito"><svg viewBox="0 0 24 24"><path d="M7 18a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm10 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4ZM5.2 4H2V2h4.8l.9 2H21l-3 9H8.1l-.9 2H19v2H4l2.2-4.4L5.2 4Z"/></svg><span id="cart-count">0</span></button>
      </div>
    </div>
  </header>

  <section class="hero">
    <div class="wrap hero-in">
      <div class="hero-copy">
        <span class="eyebrow">Entrega el mismo día · pedidos antes de las 3 p.m.</span>
        <h1>Flores frescas que dicen lo que sientes</h1>
        <p>Ramos armados a mano por nuestras floristas y entregados en tu puerta. Paga en segundos con CoDi desde la app de tu banco, sin tarjeta.</p>
        <div class="hero-cta"><a href="#catalogo" class="btn-dark">Ver catálogo</a><span class="pay-note"><svg viewBox="0 0 24 24"><path d="M12 2 4 5v6c0 5 3.4 9.7 8 11 4.6-1.3 8-6 8-11V5l-8-3Z"/></svg>Pago seguro con CoDi</span></div>
        <ul class="hero-stats"><li><b>4.9</b><span>+2,300 reseñas</span></li><li><b>2 h</b><span>tiempo de entrega</span></li><li><b>12 años</b><span>en la ciudad</span></li></ul>
      </div>
      <div class="hero-art"><div class="hero-circle"></div><div class="hero-photo"><img src="assets/img/tienda/hero.jpg" alt="Ramo de rosas y margaritas envuelto para regalo" width="960" height="1705"></div><div class="hero-badge"><b>★ 4.9</b><span>Clientes felices<br>esta semana: 312</span></div></div>
    </div>
  </section>

  <section class="perks wrap">
    <div><svg viewBox="0 0 24 24"><path d="M3 4h12v10H3zM15 8h4l2 3v3h-6zM6.5 19a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Zm11 0a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z"/></svg><b>Entrega mismo día</b><span>En toda la zona metropolitana</span></div>
    <div><svg viewBox="0 0 24 24"><path d="M12 21s-7-4.4-9.3-9A5.4 5.4 0 0 1 12 6.3 5.4 5.4 0 0 1 21.3 12C19 16.6 12 21 12 21Z"/></svg><b>Frescura garantizada</b><span>Si no te encanta, lo reponemos</span></div>
    <div><svg viewBox="0 0 24 24"><path d="M3 3h8v8H3V3Zm2 2v4h4V5H5Zm8-2h8v8h-8V3Zm2 2v4h4V5h-4ZM3 13h8v8H3v-8Zm2 2v4h4v-4H5Zm8-2h3v3h-3v-3Zm5 0h3v3h-3v-3Zm-5 5h3v3h-3v-3Zm5 0h3v3h-3v-3Z"/></svg><b>Paga con CoDi</b><span>Desde la app de tu banco, sin comisiones</span></div>
    <div><svg viewBox="0 0 24 24"><path d="M20 2H4a2 2 0 0 0-2 2v18l4-4h14a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2Z"/></svg><b>Tarjeta con mensaje</b><span>Escrita a mano, sin costo</span></div>
  </section>

  <main class="wrap" id="catalogo">
    <div class="section-head"><h2>Nuestros favoritos</h2><p>Precios con IVA incluido · envío $<?= number_format(SHIPPING, 2) ?></p></div>
    <div class="grid">
      <?php foreach ($products as $id => $p): ?>
      <article class="prod">
        <div class="pic">
          <?php if ($p['tag']): ?><span class="tag<?= $p['tag'] === 'Prueba' ? ' tag-test' : '' ?>"><?= htmlspecialchars($p['tag']) ?></span><?php endif; ?>
          <img src="assets/img/tienda/<?= $p['img'] ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
        </div>
        <div class="body">
          <div class="rating"><span class="stars">★★★★★</span> <?= number_format($p['rating'], 1) ?> <small>(<?= $p['reviews'] ?>)</small></div>
          <h3><?= htmlspecialchars($p['name']) ?></h3>
          <p><?= htmlspecialchars($p['desc']) ?></p>
          <div class="buy-row">
            <span class="price">$<?= number_format($p['price'], 2) ?></span>
            <button class="add" data-id="<?= $id ?>" data-name="<?= htmlspecialchars($p['name']) ?>" data-price="<?= $p['price'] ?>">Agregar</button>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </main>

  <section class="about wrap" id="nosotros">
    <div><h2>Una florería de barrio, ahora en línea</h2><p>Desde 2014 armamos ramos para cumpleaños, aniversarios y momentos que importan. Cada pedido se paga con CoDi: el dinero llega directo a nuestra cuenta y tu pedido se confirma al instante, sin enviar capturas de pantalla.</p></div>
    <blockquote>“Pedí a las 11, pagué desde mi celular y a la 1 ya estaban las flores en la oficina de mi esposa.”<cite>— Carlos R., cliente desde 2021</cite></blockquote>
  </section>

  <footer class="foot">
    <div class="wrap foot-in">
      <div><a class="logo" href="demo-tienda.php"><svg class="petalo-mark" viewBox="0 0 40 40" aria-hidden="true"><g transform="translate(20 20)"><path d="M0 -2 C-5 -6 -5 -15 0 -18 C5 -15 5 -6 0 -2Z" fill="#BE123C"/><path d="M0 -2 C-5 -6 -5 -15 0 -18 C5 -15 5 -6 0 -2Z" transform="rotate(72)" fill="#E11D48"/><path d="M0 -2 C-5 -6 -5 -15 0 -18 C5 -15 5 -6 0 -2Z" transform="rotate(144)" fill="#F43F5E"/><path d="M0 -2 C-5 -6 -5 -15 0 -18 C5 -15 5 -6 0 -2Z" transform="rotate(216)" fill="#E11D48"/><path d="M0 -2 C-5 -6 -5 -15 0 -18 C5 -15 5 -6 0 -2Z" transform="rotate(288)" fill="#FB7185"/><circle r="3.2" class="petalo-hole"/><circle r="1.8" fill="#F59E0B"/></g></svg><span class="wm"><small>FLORERÍA</small><b>Pétalo</b></span></a><p>Av. Carranza 1450, Col. Tequisquiapan, San Luis Potosí · Lun a Sáb 9:00–19:00</p></div>
      <div><b>Tienda</b><a href="#catalogo">Ramos</a><a href="#catalogo">Arreglos</a><a href="#catalogo">Ocasiones</a></div>
      <div><b>Ayuda</b><a href="#">Envíos</a><a href="#">Cambios</a><a href="#">Facturación</a></div>
      <div><b>Pagos</b><span class="codi-badge">Paga con CoDi®</span><small>Procesado por Khee Pay</small></div>
    </div>
    <p class="wrap legal">Tienda ficticia de demostración. Dirección, reseñas y precios son ilustrativos. CoDi® es una marca de Banco de México.</p>
  </footer>

  <!-- Carrito -->
  <div class="drawer-bg" id="drawer-bg"></div>
  <aside class="drawer" id="drawer" aria-label="Carrito">
    <header><h3>Tu carrito</h3><button class="x" id="cart-close" aria-label="Cerrar">×</button></header>
    <div class="lines" id="lines"></div>
    <div class="totals" id="totals"></div>
    <label class="field"><span>Nombre para el pedido</span><input id="cust-name" placeholder="Ej. Laura Méndez" maxlength="80"></label>
    <button class="checkout" id="checkout" disabled><svg viewBox="0 0 24 24"><path d="M3 3h8v8H3V3Zm2 2v4h4V5H5Zm8-2h8v8h-8V3Zm2 2v4h4V5h-4ZM3 13h8v8H3v-8Zm2 2v4h4v-4H5Zm8-2h3v3h-3v-3Zm5 0h3v3h-3v-3Zm-5 5h3v3h-3v-3Zm5 0h3v3h-3v-3Z"/></svg>Pagar con CoDi</button>
    <p class="err" id="err" hidden></p>
    <p class="secure">Pagas desde la app de tu banco. Tu pedido se confirma automáticamente.</p>
  </aside>

  <div class="done" id="done"><div class="done-card">
    <div class="ok"><svg viewBox="0 0 24 24"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg></div>
    <h2>¡Pedido confirmado!</h2><p id="done-text">Recibimos tu pago.</p>
    <button onclick="document.getElementById('done').classList.remove('on')">Seguir comprando</button>
  </div></div>
  <div class="toast" id="toast"></div>

  <script src="assets/widget/khee.js"></script>
  <script>
  (() => {
    const SHIPPING = <?= json_encode(SHIPPING) ?>;
    const $ = s => document.querySelector(s);
    const money = v => new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(v);
    const cart = new Map();
    const open = on => { $('#drawer').classList.toggle('on', on); $('#drawer-bg').classList.toggle('on', on); };
    const toast = t => { const el = $('#toast'); el.textContent = t; el.classList.add('on'); clearTimeout(el._t); el._t = setTimeout(() => el.classList.remove('on'), 2200); };

    const render = () => {
      let sub = 0, n = 0;
      $('#lines').innerHTML = [...cart.values()].map(it => {
        sub += it.price * it.qty; n += it.qty;
        return `<div class="line"><div><b>${it.name}</b><small>${money(it.price)}</small></div>
          <div class="qty"><button data-q="-1" data-id="${it.id}">−</button><span>${it.qty}</span><button data-q="1" data-id="${it.id}">+</button></div>
          <b>${money(it.price * it.qty)}</b></div>`;
      }).join('') || '<p class="empty">Tu carrito está vacío.</p>';
      const onlyTest = cart.size === 1 && cart.has('prueba');
      const ship = sub && !onlyTest ? SHIPPING : 0;
      $('#totals').innerHTML = sub ? `<div><span>Subtotal</span><span>${money(sub)}</span></div><div><span>Envío</span><span>${ship ? money(ship) : 'Gratis'}</span></div><div class="t"><span>Total</span><span>${money(sub + ship)}</span></div>` : '';
      $('#cart-count').textContent = n;
      $('#checkout').disabled = !sub;
      document.querySelectorAll('.qty button').forEach(b => b.onclick = () => {
        const it = cart.get(b.dataset.id); it.qty += Number(b.dataset.q);
        if (it.qty <= 0) cart.delete(it.id); render();
      });
    };

    document.querySelectorAll('.add').forEach(b => b.addEventListener('click', () => {
      const id = b.dataset.id;
      const it = cart.get(id) || { id, name: b.dataset.name, price: Number(b.dataset.price), qty: 0 };
      it.qty++; cart.set(id, it); render(); toast(`${it.name} agregado al carrito`);
    }));
    $('#cart-open').onclick = () => open(true);
    $('#cart-close').onclick = () => open(false);
    $('#drawer-bg').onclick = () => open(false);

    $('#checkout').onclick = async () => {
      const btn = $('#checkout'), err = $('#err'); err.hidden = true;
      btn.disabled = true; const t = btn.innerHTML; btn.textContent = 'Preparando tu pago…';
      try {
        const r = await fetch('demo-tienda.php', { method: 'POST', headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ items: [...cart.values()].map(i => ({ id: i.id, qty: i.qty })), name: $('#cust-name').value }) });
        const j = await r.json();
        if (!r.ok) throw new Error(j.detail || 'No se pudo iniciar el pago');
        open(false);
        KheePay.open(j.pay_url, { onPaid: () => setTimeout(() => {
          KheePay.close(); cart.clear(); render();
          $('#done-text').textContent = `Recibimos tu pago de ${money(j.total)}. Tu pedido ${j.ref} ya está en preparación y te avisaremos cuando salga a entrega.`;
          $('#done').classList.add('on');
        }, 1300) });
      } catch (e) { err.textContent = e.message; err.hidden = false; }
      btn.disabled = false; btn.innerHTML = t;
    };
    render();
  })();
  </script>
</body>
</html>
