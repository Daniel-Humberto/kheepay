    <footer class="app-foot">CoDi® es una marca de Banco de México. <?= e(APP_NAME) ?> es software independiente que usa la API de pey; no es un producto oficial de Banxico ni de pey y no recibe ni custodia fondos: el dinero va por SPEI directo a la CLABE del negocio.</footer>
  </main>
</div>
<div id="toasts" class="toasts" aria-live="polite"></div>
<script src="<?= asset('assets/js/password.js') ?>"></script>
<script src="<?= asset('assets/js/core.js') ?>"></script><?php foreach (['dashboard', 'cobros', 'nuevo-cobro', 'cobro', 'usuarios', 'catalogo', 'webhooks', 'auditoria', 'perfil', 'configuracion', 'conciliacion', 'agente', 'tarjeta-qr'] as $pageJs): ?><script src="<?= asset('assets/js/pages/' . $pageJs . '.js') ?>"></script><?php endforeach; ?>
<?php foreach ($extra_js ?? [] as $js): ?><script src="<?= e(asset($js)) ?>"></script>
<?php endforeach; ?>
<?php if (!empty($page_script)): ?><script><?= $page_script ?></script><?php endif; ?>
</body>
</html>
