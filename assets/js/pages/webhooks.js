/* Khee Pay · frontend · página: webhooks (miembros de Pages) */
'use strict';

Object.assign(Pages, {
  /* ---------------- Webhooks ---------------- */
  async webhooks() {
    try {
      const ev = await api('/api/webhooks/events');
      $('#events').innerHTML = ev.length ? ev.map(x => `<tr>
        <td>${fmtDate(x.received_at)}</td><td class="mono">${esc(x.event_type)}</td><td class="mono small">${esc(x.webhook_id || '—')}</td>
        <td>${x.signature_valid ? '<span class="badge badge-paid">Válida</span>' : '<span class="badge badge-error">Inválida</span>'}</td>
        <td>${x.processed ? '<span class="badge badge-paid">Sí</span>' : '<span class="badge badge-pending">No</span>'}</td>
        <td><details><summary>${esc(x.error || 'Ver payload')}</summary><pre>${esc(JSON.stringify(x.payload, null, 2))}</pre></details></td></tr>`).join('')
        : stateRow(6, 'empty', 'Aún no llegan eventos de Pey.');
    } catch (e) { toast(e.message, 'err'); }
  },
});
