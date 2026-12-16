/* Khee Pay · frontend · página: usuarios (miembros de Pages) */
'use strict';

Object.assign(Pages, {
  /* ---------------- Equipo ---------------- */
  async users() {
    const body = $('#users'), me = (body.dataset.me || '').toLowerCase();
    const ico = d => `<svg viewBox="0 0 24 24" aria-hidden="true"><path d="${d}"/></svg>`;
    const ICON = {
      key: 'M14 2a8 8 0 0 0-7.7 10.2L2 16.5V22h5.5v-3H10v-2.5h2.5l.6-.6A8 8 0 1 0 14 2Zm2.5 7.5a2 2 0 1 1 0-4 2 2 0 0 1 0 4Z',
      off: 'M11 2h2v10h-2V2Zm5.2 2.6A9 9 0 1 1 7.8 4.6l1 1.8a7 7 0 1 0 6.4 0l1-1.8Z',
      edit: 'm3 17.2V21h3.8L17.9 9.9l-3.8-3.8L3 17.2ZM20.7 7a1 1 0 0 0 0-1.4l-2.3-2.3a1 1 0 0 0-1.4 0l-1.8 1.8 3.8 3.8L20.7 7Z',
    };
    const initials = n => esc(String(n || '?').trim().split(/\s+/).slice(0, 2).map(p => p[0]).join('').toUpperCase());
    const row = u => {
      const isMe = u.email.toLowerCase() === me;
      const name = esc(u.full_name);
      return `<tr class="${u.is_active ? '' : 'is-off'}">
        <td><div class="person-cell"><span class="avatar" aria-hidden="true">${initials(u.full_name)}</span>
          <span><b>${name}${isMe ? ' <em class="me-tag">Tú</em>' : ''}</b><small>${esc(u.email)}</small></span></div></td>
        <td><span class="role-tag${u.role === 'admin' ? ' admin' : ''}">${u.role === 'admin' ? 'Administrador' : 'Caja'}</span></td>
        <td><button type="button" class="cell-edit${u.branch ? '' : ' empty-val'}" data-branch="${u.id}" data-current="${esc(u.branch || '')}" aria-label="Cambiar sucursal o caja de ${name}">${esc(u.branch || 'Sin asignar')}${ico(ICON.edit)}</button></td>
        <td class="nowrap">${u.last_login_at ? fmtShort(u.last_login_at) : '<span class="muted">Aún no entra</span>'}</td>
        <td>${u.is_active ? '<span class="badge badge-paid">Activo</span>' : '<span class="badge badge-cancelled">Inactivo</span>'}</td>
        <td class="num"><div class="icon-actions">
          <button type="button" class="act" data-reset="${u.id}" data-name="${name}" title="Restablecer contraseña" aria-label="Restablecer contraseña de ${name}">${ico(ICON.key)}</button>
          ${isMe ? '' : `<button type="button" class="act${u.is_active ? ' act-danger' : ' act-ok'}" data-id="${u.id}" data-active="${u.is_active}" data-name="${name}"
            title="${u.is_active ? 'Desactivar' : 'Activar'}" aria-label="${u.is_active ? 'Desactivar' : 'Activar'} a ${name}">${ico(ICON.off)}</button>`}
        </div></td></tr>`;
    };
    const stats = list => {
      const on = list.filter(u => u.is_active);
      const data = [[list.length, list.length === 1 ? 'persona' : 'personas'], [on.length, on.length === 1 ? 'activa' : 'activas'],
        [list.filter(u => u.role === 'admin').length, 'con rol administrador'], [list.filter(u => u.role !== 'admin').length, 'en caja']];
      $('#team-stats').innerHTML = data.map(([n, l]) => `<li><b>${n}</b> ${l}</li>`).join('');
    };
    const patch = async (id, data, msg) => {
      try { await api(`/api/users/${id}`, { method: 'PATCH', body: data }); toast(msg); await load(); }
      catch (e) { toast(e.message, 'err'); }
    };
    const load = async () => {
      const list = await api('/api/users');
      stats(list);
      body.innerHTML = list.map(row).join('');
    };
    body.addEventListener('click', async e => {
      const b = e.target.closest('button');
      if (!b) return;
      if (b.dataset.id) {
        const on = b.dataset.active === 'true';
        if (on && !await confirmDialog({ title: `¿Desactivar a ${b.dataset.name}?`, message: 'Ya no podrá entrar al panel. Sus cobros se conservan y puedes activarlo otra vez cuando quieras.', confirmText: 'Desactivar', danger: true })) return;
        patch(b.dataset.id, { is_active: !on }, on ? 'Usuario desactivado' : 'Usuario activado');
      } else if (b.dataset.branch) {
        const branch = await promptDialog({ title: 'Sucursal / caja', label: 'Sucursal o caja (vacío para quitarla)', value: b.dataset.current, confirmText: 'Guardar' });
        if (branch !== null) patch(b.dataset.branch, { branch }, 'Sucursal actualizada');
      } else if (b.dataset.reset) {
        const password = await promptDialog({ title: `Nueva contraseña para ${b.dataset.name}`, label: 'Contraseña temporal (mínimo 10 caracteres)', type: 'password', minLength: 10, confirmText: 'Restablecer' });
        if (password) patch(b.dataset.reset, { password }, 'Contraseña restablecida');
      }
    });

    /* Alta de usuario */
    const dlg = $('#user-dialog'), form = $('#user-form'), err = $('#user-error');
    const pw = form.elements.namedItem('password');
    $('#user-add').addEventListener('click', () => { form.reset(); err.hidden = true; dlg.showModal(); form.elements.namedItem('full_name').focus(); });
    dlg.addEventListener('click', e => { if (e.target.closest('[data-close]')) dlg.close(); });
    $('#pw-generate').addEventListener('click', () => {
      const abc = 'ABCDEFGHJKMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';  // sin caracteres que se confunden
      const limit = 256 - (256 % abc.length);
      let out = '';
      while (out.length < 14) for (const n of crypto.getRandomValues(new Uint8Array(32))) if (n < limit && out.length < 14) out += abc[n % abc.length];
      pw.value = out;
      if (pw.type === 'password') $('.pw-eye', pw.parentElement)?.click();
    });
    form.addEventListener('submit', async e => {
      e.preventDefault();
      err.hidden = true;
      const bad = $$('input', form).find(i => !i.checkValidity());
      if (bad) { err.textContent = `${$('span', bad.closest('.field')).firstChild.textContent.trim()}: ${bad.validationMessage}`; err.hidden = false; bad.focus(); return; }
      const btn = $('#user-save');
      setLoading(btn, true, 'Creando…');
      try {
        await api('/api/users', { method: 'POST', body: Object.fromEntries(new FormData(form)) });
        dlg.close(); form.reset(); toast('Usuario creado'); await load();
      } catch (ex) { err.textContent = ex.message; err.hidden = false; }
      finally { setLoading(btn, false); }
    });
    try { await load(); } catch (e) { body.innerHTML = stateRow(6, 'error', esc(e.message)); }
  },
});
