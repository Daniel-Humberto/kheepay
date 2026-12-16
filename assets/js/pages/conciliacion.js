/* Khee Pay · frontend · página: conciliacion (miembros de Pages) */
'use strict';

Object.assign(Pages, {
  /* ---------------- Conciliación ---------------- */
  reconciliation() {
    $('#run').onclick = async () => {
      const btn = $('#run'); setLoading(btn, true, 'Conciliando…');
      try {
        const r = await api('/api/reconciliation/run', { method: 'POST', body: {} });
        $('#recon-kpis').hidden = false;
        $('#r-pey').textContent = r.pey_count ?? 'n/d';
        $('#r-local').textContent = r.local_count;
        $('#r-match').textContent = r.matched;
        const diffs = r.missing_local.length + r.missing_pey.length + r.amount_mismatch.length;
        $('#r-diff').textContent = diffs;
        const det = $('#recon-detail'); det.hidden = false;
        const list = (title, items, fmt) => items.length ? `<h3>${title} (${items.length})</h3><ul class="recon-list">${items.map(fmt).join('')}</ul>` : '';
        det.innerHTML = `<header class="card-head"><div><h2>${diffs ? 'Diferencias encontradas' : '✓ Todo cuadra'}</h2><p class="muted">Revisado ${fmtDate(r.checked_at)}${r.mode === 'mock' ? ' · modo demo' : ''}</p></div></header>
          ${r.note ? `<p class="muted">${esc(r.note)}</p>` : ''}
          ${r.imported ? `<p class="pos">Se registraron ${r.imported} pago(s) que no habían llegado por webhook.</p>` : ''}
          ${list('En pey pero no aquí', r.missing_local, x => `<li class="mono">${esc(x.transaction_id)} · ${money(x.amount)} · ${esc(x.type || '')}</li>`)}
          ${list('Aquí pero no en pey', r.missing_pey, x => `<li class="mono">${esc(x.transaction_id)} · ${money(x.amount)}</li>`)}
          ${list('Montos distintos', r.amount_mismatch, x => `<li class="mono">${esc(x.transaction_id)} · pey ${money(x.pey)} vs ${money(x.local)}</li>`)}`;
        toast('Conciliación terminada');
      } catch (e) { toast(e.message, 'err'); }
      setLoading(btn, false);
    };
  },
});
