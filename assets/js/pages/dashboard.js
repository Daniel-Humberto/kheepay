/* Khee Pay · frontend · página: dashboard (miembros de Pages) */
'use strict';

Object.assign(Pages, {
  /* ---------------- Resumen ---------------- */
  async dashboard() {
    let d;
    try { d = await api('/api/dashboard/summary', { params: { days: 14 } }); }
    catch (e) { toast(e.message, 'err'); $('#recent').innerHTML = stateRow(6, 'error', esc(e.message), { retry: true }); $$('#recent [data-retry]').forEach(b => b.onclick = () => Pages.dashboard()); return; }

    const set = (k, v) => $$(`[data-k="${k}"]`).forEach(el => { el.textContent = v; });
    set('collected_today', money(d.collected_today));
    set('collected_total', money(d.collected_total));
    set('pending_amount', money(d.pending_amount));
    set('payments_count', d.payments_count);
    set('pending_count', d.by_status.PENDING);
    set('conversion_rate', d.conversion_rate + '%');
    set('average_ticket', money(d.average_ticket));
    set('charges_total', d.charges_total);

    const max = Math.max(1, ...d.series.map(s => Number(s.amount)));
    $('#chart').innerHTML = d.series.map(s => {
      const h = Math.max(2, Math.round(Number(s.amount) / max * 100));
      const day = new Date(s.date + 'T12:00:00');
      const lbl = day.toLocaleDateString('es-MX', { day: '2-digit', month: 'short' });
      return `<div class="bar" title="${lbl}: ${money(s.amount)} · ${s.count} pagos · ${s.created} QR">
        <span class="bar-fill ${Number(s.amount) ? '' : 'zero'}" style="height:${h}%"></span>
        <small>${day.getDate()}</small></div>`;
    }).join('');

    const total = Math.max(1, d.charges_total);
    $('#status-break').innerHTML = ['PAID', 'PENDING', 'LATE_PAID', 'IN_REVIEW', 'EXPIRED', 'CANCELLED'].filter(s => s === 'PAID' || s === 'PENDING' || d.by_status[s]).map(s => {
      const n = d.by_status[s] || 0; const pct = Math.round(n / total * 100);
      return `<a class="sb-row" href="cobros.php?status=${s}">
        <span class="sb-top">${badge(s)}<b>${n}</b></span>
        <span class="sb-track"><span class="sb-fill sb-${STATUS[s][1]}" style="width:${pct}%"></span></span></a>`;
    }).join('');

    $('#recent').innerHTML = d.recent_payments.length ? d.recent_payments.map(p => `
      <tr onclick="location.href='cobro.php?id=${p.public_id}'" class="clickable">
        <td><b>${esc(p.folio)}</b></td><td>${channel(p.channel)}</td>
        <td class="mono">${esc(p.tracking_key || '—')}</td><td class="mono">${maskClabe(p.payer_clabe)}</td>
        <td>${fmtShort(p.paid_at)}</td><td class="num pos">${money(p.amount)}</td></tr>`).join('')
      : stateRow(6, 'empty', 'Todavía no recibes pagos. <a href="nuevo-cobro.php">Genera tu primer QR</a>.');
  },
});
