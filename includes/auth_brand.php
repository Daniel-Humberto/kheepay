<?php /* Panel de marca compartido por login.php y registro.php */ ?>
  <section class="auth-brand">
    <div class="brand-row">
      <span class="logo-mark" aria-hidden="true"><svg class="k-glyph" viewBox="0 0 32 32" fill="currentColor" stroke="currentColor" stroke-linecap="round"><rect x="7" y="5" width="4.8" height="22" rx="2.4" stroke="none"/><path d="M12 16.5 19.2 10.2" stroke-width="4.8" fill="none"/><rect x="18.6" y="4.2" width="7.4" height="7.4" rx="2" stroke="none"/><path d="M13.2 17.2 21.8 25.6" stroke-width="4.8" fill="none"/><rect x="22.6" y="14.3" width="3.4" height="3.4" rx="1" stroke="none"/></svg></span>
      <span class="brand-name">khee<span>pay</span></span>
    </div>

    <div class="auth-middle">
    <div class="auth-pitch">
      <h1>Cobra con CoDi.<br>Recibe por SPEI al instante.</h1>
      <p>Genera cobros con QR o link, y confirma cada pago automáticamente. Sin capturas de pantalla.</p>
    </div>

    <ul class="auth-points">
      <li><svg viewBox="0 0 24 24"><path d="M3 3h8v8H3V3Zm2 2v4h4V5H5Zm8-2h8v8h-8V3Zm2 2v4h4V5h-4ZM3 13h8v8H3v-8Zm2 2v4h4v-4H5Zm8-2h3v3h-3v-3Zm5 0h3v3h-3v-3Zm-5 5h3v3h-3v-3Zm5 0h3v3h-3v-3Z"/></svg><span><b>QR, link o solicitud al celular</b>Tu cliente paga desde la app de su banco</span></li>
      <li><svg viewBox="0 0 24 24"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg><span><b>Confirmación automática</b>El cobro cambia a Pagado sin revisar el banco</span></li>
      <li><svg viewBox="0 0 24 24"><path d="M3 10h18v2H3v-2Zm2 3h2v6H5v-6Zm4 0h2v6H9v-6Zm4 0h2v6h-2v-6Zm4 0h2v6h-2v-6ZM3 20h18v2H3v-2ZM12 1l10 6v2H2V7l10-6Z"/></svg><span><b>Directo a tu CLABE</b>Sin comisión de CoDi y con clave de rastreo</span></li>
    </ul>
    </div>

    <div class="banks">
      <p>Tus clientes pagan desde su banco</p>
      <ul class="bank-row" aria-label="Algunos bancos participantes en CoDi">
        <?php
        $banks = ['bbva' => 'BBVA', 'banorte' => 'Banorte', 'santander' => 'Santander', 'banamex' => 'Banamex',
                  'hsbc' => 'HSBC', 'nu' => 'Nu', 'azteca' => 'Banco Azteca', 'scotiabank' => 'Scotiabank'];
        foreach ($banks as $slug => $name):
            $img = null;
            foreach (['svg', 'png', 'webp'] as $ext) if (is_file(dirname(__DIR__) . "/assets/img/bancos/$slug.$ext")) { $img = "assets/img/bancos/$slug.$ext"; break; }
        ?>
        <li class="b-<?= $slug ?>"><?php if ($img): ?><img src="<?= $img ?>" alt="<?= e($name) ?>" loading="lazy"><?php else: ?><?= e($name) ?><?php endif; ?></li>
        <?php endforeach; ?>
      </ul>
      <p class="auth-legal">© <?= date('Y') ?> <?= e(APP_NAME) ?> · Software independiente que usa CoDi®, marca de Banco de México. No es un producto oficial de Banxico, de pey ni de los bancos mencionados.</p>
    </div>
  </section>
