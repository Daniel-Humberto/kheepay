/* Tarjeta con pestañas (.cat-shell) y diálogos (.cat-dlg) con atributos data-*.
   Lo usa Mi negocio; no depende de la página. Sin datos ni llamadas a la API. */
(() => {
  document.querySelectorAll('.cat-shell').forEach(shell => {
    const tabs = [...shell.querySelectorAll(':scope > .cat-tabs [role="tab"]')];
    const panels = [...shell.querySelectorAll(':scope > .cat-panel')];
    if (!tabs.length) return;

    const showTab = key => {
      tabs.forEach(tab => {
        const on = tab.dataset.tab === key;
        tab.setAttribute('aria-selected', String(on));
        tab.tabIndex = on ? 0 : -1;
      });
      panels.forEach(panel => { panel.hidden = panel.dataset.panel !== key; });
    };

    tabs.forEach((tab, index) => {
      tab.addEventListener('click', () => showTab(tab.dataset.tab));
      tab.addEventListener('keydown', e => {
        if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
        const step = e.key === 'ArrowRight' ? 1 : -1;
        const next = tabs[(index + step + tabs.length) % tabs.length];
        next.focus();
        showTab(next.dataset.tab);
      });
    });

    const wanted = new URLSearchParams(location.search).get('tab');
    showTab(tabs.some(tab => tab.dataset.tab === wanted) ? wanted : tabs[0].dataset.tab);
  });

  document.querySelectorAll('[data-open-dialog]').forEach(button => {
    button.addEventListener('click', () => {
      const dialog = document.getElementById(button.dataset.openDialog);
      if (!dialog) return;
      dialog.showModal();
      dialog.querySelector('input:not([type="hidden"]), select, textarea')?.focus();
    });
  });

  document.querySelectorAll('dialog.cat-dlg').forEach(dialog => {
    dialog.querySelectorAll('[data-close-dialog]').forEach(button => {
      button.addEventListener('click', () => dialog.close());
    });
    dialog.addEventListener('click', e => { if (e.target === dialog) dialog.close(); });
  });
})();
