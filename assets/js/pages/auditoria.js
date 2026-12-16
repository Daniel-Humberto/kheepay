/* Khee Pay · frontend · página: auditoria (miembros de Pages) */
'use strict';

Object.assign(Pages, {
  /* ---------------- Auditoría ---------------- */
  async audit() {
    const LABEL = {
      'login.success': 'Inicio de sesión', 'login.failed': 'Intento fallido', 'login.locked': 'Cuenta bloqueada',
      'charge.created': 'Cobro generado', 'charge.cancelled': 'Cobro cancelado', 'charge.error': 'Error al generar',
      'charge.simulated_payment': 'Pago simulado', 'user.created': 'Usuario creado', 'user.updated': 'Usuario actualizado',
      'password.changed': 'Cambio de contraseña', 'business.registered': 'Negocio registrado',
      'pey.api_key_connected': 'API key de pey conectada', 'pey.webhook_secret_saved': 'Webhook de pey configurado',
    };
    try {
      const rows = await api('/api/audit', { params: { limit: 200 } });
      $('#audit').innerHTML = rows.map(r => `<tr><td>${fmtDate(r.created_at)}</td><td>${esc(r.user || '—')}</td>
        <td><span class="chip ${r.action.includes('fail') || r.action.includes('lock') || r.action.includes('error') ? 'chip-err' : ''}">${esc(LABEL[r.action] || r.action)}</span></td>
        <td>${esc(r.detail || '')}</td><td class="mono small">${esc(r.ip || '')}</td></tr>`).join('')
        || stateRow(5, 'empty', 'Sin actividad');
    } catch (e) { toast(e.message, 'err'); }
  },
});
