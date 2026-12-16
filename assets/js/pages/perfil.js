/* Khee Pay · frontend · página: perfil (miembros de Pages) */
'use strict';

Object.assign(Pages, {
  /* ---------------- Perfil ---------------- */
  profile() {
    const form = $('#pw-form'), err = $('#pw-error');
    const MIN = 8;
    const checks = () => {
      const a = form.new_password.value, b = form.confirm.value;
      return { len: a.length >= MIN, mix: /[a-záéíóúñ]/i.test(a) && /\d/.test(a), same: a.length > 0 && a === b };
    };
    const paint = () => Object.entries(checks()).forEach(([rule, ok]) => $(`[data-rule="${rule}"]`, form).classList.toggle('ok', ok));
    form.addEventListener('input', paint);
    form.addEventListener('submit', async e => {
      e.preventDefault();
      err.hidden = true;
      const fail = (msg, field) => { err.textContent = msg; err.hidden = false; field?.focus(); };
      const c = checks();
      if (!form.current_password.value) return fail('Escribe tu contraseña actual.', form.current_password);
      if (!c.len) return fail(`La nueva contraseña debe tener al menos ${MIN} caracteres.`, form.new_password);
      if (!c.same) return fail('Las contraseñas no coinciden.', form.confirm);
      const btn = $('button.btn-primary', form);
      setLoading(btn, true, 'Actualizando…');
      try {
        await api('/api/auth/change-password', { method: 'POST', body: { current_password: form.current_password.value, new_password: form.new_password.value } });
        form.reset(); paint(); toast('Contraseña actualizada');
      } catch (ex) { fail(ex.message); }
      finally { setLoading(btn, false); }
    });
  },

  /* ---------------- Logo y slogan del negocio (solo administradores) ---------------- */
  async profileBusiness() {
    const card = $('#biz-card');
    if (!card) return;
    const SLOGAN_MAX = 60;
    /* PUT /api/business reemplaza los datos del negocio: se reenvían los actuales para no borrarlos */
    const BIZ_KEYS = ['trade_name', 'person_type', 'industry', 'city', 'owner_name', 'owner_phone', 'legal_name', 'rfc', 'webhook_url'];
    const sForm = $('#slogan-form'), sErr = $('#slogan-error'), sCount = $('#slogan-count');
    const paintCount = () => { sCount.textContent = `${sForm.slogan.value.length}/${SLOGAN_MAX}`; };
    sForm.slogan.addEventListener('input', paintCount);

    let biz;
    try { biz = await api('/api/business'); } catch (e) { toast(e.message, 'err'); return; }
    sForm.slogan.value = biz.slogan || '';
    paintCount();

    const hasLogo = await LogoUploader.mount({
      preview: $('#perfil-logo-preview'), img: $('#perfil-logo-img'),
      file: $('#perfil-logo-file'), save: $('#perfil-logo-save'), msg: $('#perfil-logo-msg'),
    });
    const welcome = $('#logo-welcome');
    if (welcome && hasLogo) welcome.hidden = true;
    if (welcome && !hasLogo) { card.scrollIntoView({ block: 'center' }); $('#perfil-logo-file').focus(); }

    sForm.addEventListener('submit', async e => {
      e.preventDefault();
      sErr.hidden = true;
      const btn = $('button.btn-primary', sForm);
      setLoading(btn, true, 'Guardando…');
      try {
        const body = Object.fromEntries(BIZ_KEYS.map(k => [k, biz[k] ?? null]));
        body.trade_name = biz.trade_name;
        body.person_type = biz.person_type || 'BUSINESS';
        body.slogan = sForm.slogan.value.trim() || null;
        biz = await api('/api/business', { method: 'PUT', body });
        sForm.slogan.value = biz.slogan || '';
        paintCount();
        toast('Slogan guardado');
      } catch (ex) { sErr.textContent = ex.message; sErr.hidden = false; }
      finally { setLoading(btn, false); }
    });
  },
});
