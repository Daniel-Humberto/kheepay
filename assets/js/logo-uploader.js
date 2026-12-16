/* Khee Pay · subida del logo del negocio, reutilizable (configuración y perfil).
   window.LogoUploader.mount({ preview, img, file, save, msg }) muestra el logo actual si existe
   y devuelve una promesa con true si el negocio ya tiene logo. Requiere core.js (api, apiUrl). */
(function () {
  'use strict';

  const LOGO_MAX_BYTES = 2 * 1024 * 1024;
  const LOGO_TYPES = ['image/png', 'image/jpeg', 'image/webp'];

  const readBase64 = file => new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.onload = () => resolve(String(reader.result).split(',')[1]);
    reader.onerror = () => reject(new Error('No se pudo leer el archivo'));
    reader.readAsDataURL(file);
  });

  const fileProblem = file => {
    if (!LOGO_TYPES.includes(file.type)) return 'Usa una imagen PNG, JPG o WebP';
    if (file.size > LOGO_MAX_BYTES) return 'La imagen pesa más de 2 MB';
    return '';
  };

  const serverHasLogo = async () => {
    const res = await fetch(apiUrl('/api/business/logo'), { credentials: 'same-origin' });
    return res.ok;
  };

  function mount({ preview, img, file, save, msg }) {
    const show = version => {
      preview.hidden = false;
      img.src = apiUrl('/api/business/logo', { v: version });
    };
    const say = text => { msg.textContent = text; };

    file.addEventListener('change', () => {
      const chosen = file.files[0];
      const problem = chosen ? fileProblem(chosen) : '';
      say(problem);
      save.disabled = !chosen || Boolean(problem);
    });

    save.addEventListener('click', async () => {
      const chosen = file.files[0];
      if (!chosen) return;
      save.disabled = true;
      try {
        const data_base64 = await readBase64(chosen);
        await api('/api/business/logo', { method: 'PUT', body: { data_base64 } });
        show(Date.now());
        file.value = '';
        say('Logo guardado');
        toast('Logo guardado');
      } catch (e) {
        say(e.message);
        save.disabled = false;
      }
    });

    return serverHasLogo().catch(() => false).then(ok => {
      if (ok) show(Date.now());
      return ok;
    });
  }

  window.LogoUploader = { mount, LOGO_MAX_BYTES, LOGO_TYPES };
})();
