
<?php if (!($sinCierre ?? false)): ?>
  <section class="wrap doc-links tight">
    <h2>Sigue conociéndonos</h2>
    <?= tarjetas_nosotros($pagina) ?>
  </section>

  <section class="closing" id="contacto">
    <div class="wrap contact">
      <div>
        <h2>Hagámoslo crecer.</h2>
        <p>¿Quieres sumarte o probarlo en tu negocio? Escríbenos.</p>
        <a class="btn btn-white" href="" data-plataforma><svg class="ic" aria-hidden="true"><use href="#i-log-in"/></svg>Entrar a Khee Pay</a>
      </div>
      <!-- Los datos se llenan en assets/landing/js/landing.js?v=7 (CONTACTO) -->
      <ul class="contact-list" aria-label="Contacto">
        <li><a href="" data-contacto="correo"><svg class="ic" aria-hidden="true"><use href="#i-mail"/></svg><span><b>Correo</b><span class="dato"></span></span></a></li>
        <li><div class="doble"><img src="assets/landing/img/marcas/whatsapp.svg" alt=""><span><b>WhatsApp</b><span class="nums"><a href="" data-contacto="whatsapp1"><span class="dato"></span></a><span class="sep" aria-hidden="true">|</span><a href="" data-contacto="whatsapp2"><span class="dato"></span></a></span></span></div></li>
        <li><a href="" data-contacto="linkedinHumberto"><svg class="ic" aria-hidden="true"><use href="#i-linkedin"/></svg><span><b>LinkedIn de Humberto</b><span class="dato"></span></span></a></li>
        <li><a href="" data-contacto="linkedinAlan"><svg class="ic" aria-hidden="true"><use href="#i-linkedin"/></svg><span><b>LinkedIn de Alan</b><span class="dato"></span></span></a></li>
        <li><a href="" data-contacto="github"><svg class="ic" aria-hidden="true"><use href="#i-github"/></svg><span><b>Código en GitHub</b><span class="dato"></span></span></a></li>
      </ul>
    </div>
  </section>
<?php endif; ?>
</main>

<footer class="wrap foot">
  <div class="foot-id"><a class="brand" href="landing.php" aria-label="Khee Pay, inicio"><span class="mark"><svg aria-hidden="true"><use href="#k"/></svg></span><span class="name">khee<span>pay</span></span></a><a class="foot-link" href="#contacto" data-si-contacto><svg class="ic" aria-hidden="true"><use href="#i-mail"/></svg>Contacto</a></div>
  <?= pie_legal($pagina) ?>
  <p>CoDi® es una marca de Banco de México. Khee Pay es software independiente que usa la API de pey; no es un producto oficial de Banxico, de pey ni de los bancos mostrados, y no recibe ni custodia fondos. Los logotipos pertenecen a sus respectivos dueños y no implican respaldo a Khee Pay.</p>
</footer>

<script src="assets/landing/js/landing.js?v=7"></script>
</body>
</html>
