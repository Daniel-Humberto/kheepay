/* Khee Pay · frontend · página: catalogo (miembros de Pages) */
'use strict';

/* ---------------- Importar productos desde CSV ----------------
   Acepta encabezados en español o inglés, separados por coma, punto y coma o tabulador (Excel), y archivos UTF-8 o ANSI.
   Se revisa todo en el navegador, se muestra la tabla y solo entonces se envía como propuesta por aprobar. */
const CSV_MAX_BYTES = 100000;
const CSV_MAX_ROWS = 50;
const CSV_COLUMNS = {
  name: ['nombre', 'name', 'producto'],
  price: ['precio', 'price', 'precio mxn', 'precio (mxn)'],
  description: ['descripcion', 'description', 'detalle'],
};
const CSV_TEMPLATE = [['nombre', 'precio', 'descripcion'], ['Ramo mediano', '350.00', '12 rosas con follaje'],
  ['Ramo grande', '650.00', '24 rosas rojas'], ['Tarjeta dedicada', '25.50', '']];
const csvCell = v => (/[",\n\r]/.test(v) ? `"${v.replace(/"/g, '""')}"` : v);
const csvJoin = rows => rows.map(r => r.map(csvCell).join(',')).join('\r\n');

function csvParse(text) {
  const src = text.replace(/^﻿/, '');
  const head = src.split(/\r?\n/, 1)[0];
  const sep = [',', ';', '\t'].map(c => [c, head.split(c).length]).sort((a, b) => b[1] - a[1])[0][0];
  const rows = [];
  let row = [], cell = '', quoted = false;
  for (let i = 0; i < src.length; i++) {
    const c = src[i];
    if (quoted) {
      if (c === '"' && src[i + 1] === '"') { cell += '"'; i++; }
      else if (c === '"') quoted = false;
      else cell += c;
    } else if (c === '"' && cell === '') quoted = true;
    else if (c === sep) { row.push(cell); cell = ''; }
    else if (c === '\n' || c === '\r') {
      if (c === '\r' && src[i + 1] === '\n') i++;
      row.push(cell); rows.push(row); row = []; cell = '';
    } else cell += c;
  }
  if (cell || row.length) { row.push(cell); rows.push(row); }
  return rows.filter(r => r.some(v => v.trim()));
}

async function csvDecode(file) {
  const bytes = await file.arrayBuffer();
  try { return new TextDecoder('utf-8', { fatal: true }).decode(bytes); }
  catch { return new TextDecoder('windows-1252').decode(bytes); }  // «CSV (delimitado por comas)» de Excel en Windows
}

/* '$1,250.50' -> '1250.50'; '25,5' -> '25.5' */
function csvPrice(v) {
  const t = v.replace(/[$\s]|mxn/gi, '');
  if (/^\d{1,3}(,\d{3})+(\.\d+)?$/.test(t)) return t.replace(/,/g, '');
  return /^\d+,\d{1,2}$/.test(t) ? t.replace(',', '.') : t;
}

function bindCsvImport({ productProblem, money, onDone }) {
  const form = $('#csv-form'), input = form.elements.namedItem('file'), drop = $('#csv-drop');
  const err = $('#csv-error'), preview = $('#csv-preview');
  let products = [];
  const reset = () => {
    form.reset(); products = []; preview.hidden = true; preview.innerHTML = ''; drop.classList.remove('has-file');
    $('#csv-name').textContent = 'Elige tu archivo CSV';
    $('#csv-hint').textContent = 'o arrástralo hasta aquí · máximo 100 KB';
  };
  const fail = msg => { reset(); err.textContent = msg; err.hidden = false; };
  const plain = s => s.trim().toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');

  const read = async file => {
    err.hidden = true;
    if (!file) return reset();
    if (/\.(xlsx?|numbers|ods)$/i.test(file.name)) return fail('Ese archivo es de Excel. Ábrelo, guárdalo como «CSV UTF-8» y sube ese archivo.');
    if (file.size > CSV_MAX_BYTES) return fail('El archivo pesa más de 100 KB.');
    const [head = [], ...lines] = csvParse(await csvDecode(file));
    const at = Object.fromEntries(Object.entries(CSV_COLUMNS).map(([k, names]) => [k, head.findIndex(h => names.includes(plain(h)))]));
    if (at.name < 0 || at.price < 0) return fail('No encontramos las columnas «nombre» y «precio» en la primera fila. Descarga la plantilla y copia ahí tus productos.');
    if (!lines.length) return fail('El archivo no tiene productos. Agrega al menos una fila debajo de los encabezados.');
    if (lines.length > CSV_MAX_ROWS) return fail(`El archivo tiene ${lines.length} productos y el máximo es ${CSV_MAX_ROWS}. Divídelo en varios archivos.`);
    products = lines.map(l => {
      const p = { name: (l[at.name] || '').trim(), price: csvPrice(l[at.price] || ''), description: at.description < 0 ? '' : (l[at.description] || '').trim() };
      const tooLong = p.name.length > 120 ? 'El nombre pasa de 120 caracteres.' : p.description.length > 500 ? 'La descripción pasa de 500 caracteres.' : '';
      return { ...p, problem: productProblem(p) || tooLong };
    });
    const bad = products.filter(p => p.problem).length, n = products.length;
    drop.classList.add('has-file');
    $('#csv-name').textContent = file.name;
    $('#csv-hint').textContent = 'Haz clic para elegir otro archivo';
    const summary = bad ? `${bad} de ${n} ${n === 1 ? 'fila necesita' : 'filas necesitan'} corrección` : `${n} ${n === 1 ? 'producto listo' : 'productos listos'} para revisar`;
    preview.innerHTML = `<p class="csv-summary ${bad ? 'bad' : 'ok'}">${summary}</p>
      <div class="sheet-demo csv-rows" tabindex="0" role="region" aria-label="Productos del archivo"><table>
        <thead><tr><th aria-label="Producto número"></th><th>nombre</th><th>precio</th><th>descripcion</th></tr></thead>
        <tbody>${products.map((p, i) => `<tr class="${p.problem ? 'row-bad' : ''}"><td>${i + 1}</td>
          <td>${esc(p.name) || '—'}${p.problem ? `<small>${esc(p.problem)}</small>` : ''}</td>
          <td class="num">${p.problem ? esc(p.price) || '—' : money(p.price)}</td><td>${esc(p.description)}</td></tr>`).join('')}</tbody></table></div>
      ${bad ? '<p class="hint">Corrige esas filas en tu archivo y vuelve a subirlo.</p>' : ''}
      <div class="draft-actions"><button class="btn btn-primary"${bad ? ' disabled' : ''}>Enviar a revisión</button>
        <button type="button" class="btn btn-ghost" data-csv-cancel>Quitar archivo</button></div>`;
    preview.hidden = false;
  };
  const tryRead = file => read(file).catch(() => fail('No se pudo leer el archivo.'));

  $('#csv-template').addEventListener('click', () => {
    const url = URL.createObjectURL(new Blob(['﻿' + csvJoin(CSV_TEMPLATE)], { type: 'text/csv;charset=utf-8' }));
    const a = Object.assign(document.createElement('a'), { href: url, download: 'plantilla-productos-kheepay.csv' });
    document.body.append(a); a.click(); a.remove();
    setTimeout(() => URL.revokeObjectURL(url), 1000);
  });
  input.addEventListener('change', () => tryRead(input.files[0]));
  ['dragenter', 'dragover'].forEach(t => drop.addEventListener(t, e => { e.preventDefault(); drop.classList.add('over'); }));
  ['dragleave', 'drop'].forEach(t => drop.addEventListener(t, e => { e.preventDefault(); drop.classList.remove('over'); }));
  drop.addEventListener('drop', e => tryRead(e.dataTransfer.files[0]));
  preview.addEventListener('click', e => { if (e.target.closest('[data-csv-cancel]')) { err.hidden = true; reset(); } });
  form.addEventListener('submit', async e => {
    e.preventDefault();
    if (!products.length || products.some(p => p.problem)) return;
    const btn = $('.btn-primary', preview);
    setLoading(btn, true, 'Enviando…');
    try {
      const csv_text = csvJoin([['name', 'price', 'description'], ...products.map(p => [p.name, p.price, p.description])]);
      await api('/api/catalog-drafts/csv', { method: 'POST', body: { csv_text } });
      reset(); toast('Lista para revisar y aprobar'); await onDone();
      $('#drafts').scrollIntoView({ behavior: 'smooth', block: 'center' });
    } catch (ex) { err.textContent = ex.message; err.hidden = false; setLoading(btn, false); }
  });
}

Object.assign(Pages, {
  /* ---------------- Catálogo (F2) ---------------- */
  async catalogo() {
    const canEdit = !!document.querySelector('#product-form');
    const money = v => Number(v).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
    api('/api/products/store-link').then(r => {
      const a = $('#store-url');
      if (!a) return;
      a.href = new URL(`tienda.php?t=${encodeURIComponent(r.token)}`, document.baseURI).href;
      a.textContent = a.href;
    }).catch(() => { const a = $('#store-url'); if (a) a.textContent = 'No se pudo generar el enlace; recarga la página.'; });
    const MAX_PHOTO_BYTES = 2 * 1024 * 1024;
    const PHOTO_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
    const COLS = canEdit ? 6 : 4;
    const PRICE_RE = /^\d+(\.\d{1,2})?$/;
    const photoVersion = {};
    let editingId = null;
    /* Único panel de foto abierto: { id, query, results } o null */
    let photo = null;
    const showError = (el, msg) => { el.textContent = msg; el.hidden = false; };
    const httpsUrl = u => (/^https:\/\//i.test(String(u || '')) ? u : '');
    const photoSrc = p => apiUrl(`/api/products/${p.id}/image`, { v: photoVersion[p.id] || 0 });
    const readAsBase64 = file => new Promise((resolve, reject) => {
      if (file.size > MAX_PHOTO_BYTES) return reject(new Error('La imagen pesa más de 2 MB'));
      const reader = new FileReader();
      reader.onload = () => resolve(String(reader.result).split(',')[1]);
      reader.onerror = () => reject(new Error('No se pudo leer el archivo'));
      reader.readAsDataURL(file);
    });
    const readFields = f => ({
      name: (f.elements.namedItem('name')?.value || '').trim(),
      description: (f.elements.namedItem('description')?.value || '').trim(),
      price: (f.elements.namedItem('price')?.value || '').trim(),
      isActive: f.elements.namedItem('is_active')?.checked,
    });
    const productProblem = ({ name, price }) => {
      if (!name) return 'Escribe el nombre del producto.';
      if (!PRICE_RE.test(price) || Number(price) <= 0) return 'El precio debe ser mayor que 0, con números y punto decimal, y máximo 2 decimales (por ejemplo 120.50).';
      return '';
    };
    const photoCell = p => (p.has_image
      ? `<img class="photo-thumb" src="${esc(photoSrc(p))}" alt="Foto de ${esc(p.name)}" loading="lazy">`
      : '<span class="photo-empty">Sin foto</span>');
    const productRow = p => `<tr>
        <td><b>${esc(p.name)}</b></td><td class="muted">${esc(p.description || '—')}</td>
        <td class="num">${money(p.price)}</td>
        <td>${p.is_active ? '<span class="badge badge-paid">Activo</span>' : '<span class="badge badge-cancelled">Inactivo</span>'}</td>
        ${canEdit ? `<td><div class="photo-cell">${photoCell(p)}
          <button class="btn btn-ghost btn-sm" type="button" data-photo="${p.id}" aria-expanded="${photo?.id === p.id}">Foto</button></div></td>
        <td class="num"><div class="row-actions">
          <button class="btn btn-ghost btn-sm" data-edit="${p.id}">Editar</button>
          <button class="btn btn-ghost btn-sm" data-toggle="${p.id}" data-active="${p.is_active}">${p.is_active ? 'Desactivar' : 'Activar'}</button>
          <button class="btn btn-ghost btn-sm" data-del="${p.id}">Eliminar</button></div></td>` : ''}</tr>`;
    const editRow = p => `<tr class="row-edit"><td colspan="${COLS}">
        <form class="edit-grid" data-edit-form="${p.id}" novalidate>
          <label class="field"><span>Nombre</span><input name="name" maxlength="120" required value="${esc(p.name)}"></label>
          <label class="field"><span>Descripción <small class="counter">opcional, vacía para quitarla</small></span><input name="description" maxlength="500" value="${esc(p.description || '')}"></label>
          <label class="field"><span>Precio (MXN)</span><input name="price" inputmode="decimal" required value="${esc(Number(p.price).toFixed(2))}"></label>
          <label class="edit-active"><input type="checkbox" name="is_active" ${p.is_active ? 'checked' : ''}> Activo (disponible para cobrar)</label>
          <div class="alert alert-error" data-edit-error hidden></div>
          <div class="row-actions">
            <button class="btn btn-primary btn-sm" type="submit">Guardar cambios</button>
            <button class="btn btn-ghost btn-sm" type="button" data-edit-cancel>Cancelar</button>
          </div>
        </form></td></tr>`;
    const photoRow = p => `<tr class="row-photo"><td colspan="${COLS}">
        <section class="photo-panel" data-photo-panel="${p.id}" aria-labelledby="photo-title-${p.id}" tabindex="-1">
          <h3 class="photo-title" id="photo-title-${p.id}">Foto de ${esc(p.name)}</h3>
          <div class="photo-grid-2">
            <div class="photo-current">
              ${p.has_image
                ? `<img class="photo-preview" src="${esc(photoSrc(p))}" alt="Foto actual de ${esc(p.name)}">`
                : '<div class="photo-empty photo-empty-lg">Sin foto</div>'}
              ${p.has_image && p.image_credit ? `<p class="hint photo-credit">${esc(p.image_credit)}</p>` : ''}
              <div class="row-actions">
                <button class="btn btn-ghost btn-sm" type="button" data-photo-upload>Subir foto</button>
                ${p.has_image ? '<button class="btn btn-ghost btn-sm" type="button" data-photo-remove>Quitar foto</button>' : ''}
              </div>
              <input type="file" data-photo-file accept="image/jpeg,image/png,image/webp" hidden>
            </div>
            <div class="photo-search-box">
              <form class="photo-search" data-photo-search novalidate>
                <label class="field"><span>Buscar en línea</span><input name="q" maxlength="100" value="${esc(photo.query)}" placeholder="Ej. rosas rojas"></label>
                <button class="btn btn-ghost btn-sm" type="submit">Buscar</button>
              </form>
              <p class="hint">Buscar solo muestra opciones. Nada se guarda hasta que elijas «Usar esta».</p>
              <div class="photo-results" data-photo-results aria-live="polite"></div>
            </div>
          </div>
          <div class="alert alert-error" data-photo-error hidden></div>
          <div class="row-actions"><button class="btn btn-ghost btn-sm" type="button" data-photo-close>Cerrar</button></div>
        </section></td></tr>`;
    const reload = () => load().catch(e => toast(e.message, 'err'));
    const closePhoto = () => {
      const id = photo?.id;
      photo = null;
      reload().then(() => { if (id) $(`#products [data-photo="${id}"]`)?.focus(); });
    };
    /* Ejecuta una escritura de foto: bloquea controles del panel, muestra error con err.message y refresca la tabla al terminar */
    const runPhotoWrite = async (panel, id, btn, busyText, write, okMsg) => {
      const errBox = panel.querySelector('[data-photo-error]');
      const controls = [...panel.querySelectorAll('button, input')];
      errBox.hidden = true;
      controls.forEach(c => { c.disabled = true; });
      setLoading(btn, true, busyText);
      try {
        await write();
        photoVersion[id] = Date.now();
        toast(okMsg);
        await reload();
      } catch (ex) {
        showError(errBox, ex.message);
        setLoading(btn, false);
        controls.forEach(c => { c.disabled = false; });
      }
    };
    const useResult = (index, btn) => {
      const id = photo?.id;
      const picked = photo?.results?.[index];
      const panel = $('#products [data-photo-panel]');
      if (!picked || !panel) return;
      runPhotoWrite(panel, id, btn, 'Guardando…', async () => {
        await api(`/api/products/${id}/image/from-url`, { method: 'POST', body: {
          url: picked.url,
          credit: `Foto: ${picked.creator || 'autor desconocido'} (${String(picked.license || '').toUpperCase()}, Openverse)`,
          source: picked.landing || picked.url,
        } });
        photo = { ...photo, results: null };
      }, 'Foto guardada con su crédito');
    };
    const renderResults = () => {
      const box = $('#products [data-photo-results]');
      if (!box || !photo) return;
      const results = photo.results;
      if (!results) { box.innerHTML = ''; return; }
      if (!results.length) { box.innerHTML = '<p class="muted">Sin resultados con licencia libre.</p>'; return; }
      box.innerHTML = `<ul class="photo-results-grid">${results.map((r, i) => {
        const thumb = httpsUrl(r.thumbnail);
        return `<li class="photo-card">
          ${thumb ? `<img src="${esc(thumb)}" alt="${esc(r.title || 'Resultado de búsqueda')}" referrerpolicy="no-referrer" loading="lazy">` : '<span class="photo-empty">Sin miniatura</span>'}
          <p class="photo-card-title"><b>${esc(r.title || 'Sin título')}</b></p>
          <p class="muted small">${esc(r.creator || 'Autor desconocido')} · ${esc(String(r.license || '').toUpperCase())}</p>
          <button class="btn btn-primary btn-sm" type="button" data-photo-use="${i}">Usar esta</button>
        </li>`;
      }).join('')}</ul>`;
      $$('#products [data-photo-use]').forEach(b => b.addEventListener('click', () => useResult(Number(b.dataset.photoUse), b)));
    };
    const bindPhotoPanel = () => {
      const panel = $('#products [data-photo-panel]');
      if (!panel) return;
      const id = Number(panel.dataset.photoPanel);
      const fileInput = panel.querySelector('[data-photo-file]');
      const uploadBtn = panel.querySelector('[data-photo-upload]');
      const errBox = panel.querySelector('[data-photo-error]');
      uploadBtn.addEventListener('click', () => fileInput.click());
      fileInput.addEventListener('change', async () => {
        const file = fileInput.files[0];
        fileInput.value = '';
        if (!file) return;
        if (!PHOTO_TYPES.includes(file.type)) return showError(errBox, 'Usa una imagen JPG, PNG o WebP.');
        await runPhotoWrite(panel, id, uploadBtn, 'Guardando…', async () => {
          const data_base64 = await readAsBase64(file);
          await api(`/api/products/${id}/image`, { method: 'PUT', body: { data_base64 } });
        }, 'Foto guardada');
      });
      panel.querySelector('[data-photo-remove]')?.addEventListener('click', e => runPhotoWrite(panel, id, e.currentTarget, 'Quitando…',
        () => api(`/api/products/${id}/image`, { method: 'DELETE' }), 'Foto quitada'));
      panel.querySelector('[data-photo-close]').addEventListener('click', closePhoto);
      panel.querySelector('[data-photo-search]').addEventListener('submit', async e => {
        e.preventDefault();
        const form = e.target, btn = form.querySelector('button[type="submit"]');
        const q = form.q.value.trim();
        errBox.hidden = true;
        if (q.length < 2) return showError(errBox, 'Escribe al menos 2 letras para buscar.');
        setLoading(btn, true, 'Buscando…');
        try {
          const results = await api('/api/products/image-search', { params: { q } });
          photo = { ...photo, query: q, results };
          renderResults();
        } catch (ex) { showError(errBox, ex.message); }
        finally { setLoading(btn, false); }
      });
      renderResults();
    };
    const bindRowActions = () => {
      $$('#products [data-edit]').forEach(b => b.onclick = () => { editingId = Number(b.dataset.edit); reload(); });
      $$('#products [data-edit-cancel]').forEach(b => b.onclick = () => { editingId = null; reload(); });
      $$('#products [data-edit-form]').forEach(f => f.addEventListener('submit', e => saveEdit(e, Number(f.dataset.editForm))));
      $$('#products [data-toggle]').forEach(b => b.onclick = async () => {
        try { await api(`/api/products/${b.dataset.toggle}`, { method: 'PATCH', body: { is_active: b.dataset.active !== 'true' } }); toast('Producto actualizado'); reload(); }
        catch (e) { toast(e.message, 'err'); }
      });
      $$('#products [data-del]').forEach(b => b.onclick = async () => {
        if (!await confirmDialog({ title: '¿Eliminar este producto?', message: 'Los cobros ya creados se conservan.', confirmText: 'Eliminar', danger: true })) return;
        try { await api(`/api/products/${b.dataset.del}`, { method: 'DELETE' }); toast('Producto eliminado'); reload(); }
        catch (e) { toast(e.message, 'err'); }
      });
      $$('#products [data-photo]').forEach(b => b.onclick = () => {
        const id = Number(b.dataset.photo);
        if (photo?.id === id) return closePhoto();
        photo = { id, query: '', results: null };
        reload().then(() => $('#products [data-photo-panel]')?.focus());
      });
      bindPhotoPanel();
    };
    const saveEdit = async (e, id) => {
      e.preventDefault();
      const f = e.target, err = f.querySelector('[data-edit-error]'), btn = f.querySelector('button[type="submit"]');
      const { name, description, price, isActive } = readFields(f);
      const problem = productProblem({ name, price });
      if (problem) return showError(err, problem);
      err.hidden = true;
      setLoading(btn, true, 'Guardando…');
      try {
        await api(`/api/products/${id}`, { method: 'PATCH', body: { name, description, price, is_active: isActive } });
        editingId = null;
        toast('Producto actualizado');
        reload();
      } catch (ex) { setLoading(btn, false); showError(err, ex.message); }
    };
    const load = async () => {
      const list = await api('/api/products');
      if (photo && !list.some(p => p.id === photo.id)) photo = null;
      $('#products').innerHTML = list.length
        ? list.map(p => (canEdit && p.id === editingId ? editRow(p) : productRow(p))
          + (canEdit && photo?.id === p.id ? photoRow(p) : '')).join('')
        : stateRow(COLS, 'empty', 'Aún no tienes productos. Agrega el primero.');
      if (canEdit) bindRowActions();
    };
    if (canEdit) {
      document.addEventListener('keydown', e => { if (e.key === 'Escape' && photo) closePhoto(); });
      $('#product-form').addEventListener('submit', async e => {
        e.preventDefault();
        const f = e.target, err = $('#product-error'); err.hidden = true;
        const { name, description, price } = readFields(f);
        const problem = productProblem({ name, price });
        if (problem) return showError(err, problem);
        const body = { name, price, ...(description ? { description } : {}) };
        try {
          await api('/api/products', { method: 'POST', body });
          f.reset(); document.getElementById('product-dialog')?.close(); toast('Producto guardado'); reload();
        } catch (ex) { showError(err, ex.message); }
      });
    }
    if (canEdit) {
      const renderDrafts = async () => {
        const drafts = await api('/api/catalog-drafts');
        const label = { PENDING: 'Pendiente', APPROVED: 'Aprobada', DISCARDED: 'Descartada' };
        $('#drafts').innerHTML = drafts.length ? drafts.map(d => `<article class="draft">
          <header><span class="badge badge-${{ PENDING: 'pending', APPROVED: 'paid' }[d.status] || 'cancelled'}">${label[d.status] || esc(d.status)}</span><b>${esc(d.instruction)}</b><small>${d.products.length} ${d.products.length === 1 ? 'producto' : 'productos'}</small></header>
          <div class="draft-table"><table class="table"><thead><tr><th>Producto</th><th>Descripción</th><th class="num">Precio</th></tr></thead><tbody>${d.products.map(p => `<tr><td>${esc(p.name)}</td>
            <td class="muted">${esc(p.description || '—')}</td><td class="num">${money(p.price)}</td></tr>`).join('')}</tbody></table></div>
          ${d.status === 'PENDING' ? `<div class="draft-actions">
            <button class="btn btn-primary btn-sm" data-approve="${d.id}">Aprobar y publicar en el catálogo</button>
            <button class="btn btn-ghost btn-sm" data-discard="${d.id}">Descartar</button></div>` : ''}
        </article>`).join('') : stateHTML('empty', 'Aún no hay propuestas. Sube tu plantilla o descríbele al agente lo que vendes.');
        $$('#drafts [data-approve]').forEach(b => b.onclick = async () => {
          try { await api(`/api/catalog-drafts/${b.dataset.approve}/approve`, { method: 'POST' }); toast('Catálogo actualizado'); renderDrafts(); load(); }
          catch (e) { toast(e.message, 'err'); }
        });
        $$('#drafts [data-discard]').forEach(b => b.onclick = async () => {
          try { await api(`/api/catalog-drafts/${b.dataset.discard}/discard`, { method: 'POST' }); toast('Propuesta descartada'); renderDrafts(); }
          catch (e) { toast(e.message, 'err'); }
        });
      };
      const showAgentError = msg => { const el = $('#agent-error'); el.textContent = msg; el.hidden = false; };
      $('#agent-form').addEventListener('submit', async e => {
        e.preventDefault(); $('#agent-error').hidden = true;
        const instruction = e.target.instruction.value.trim();
        try { await api('/api/catalog-drafts', { method: 'POST', body: { instruction } }); e.target.reset(); toast('Propuesta lista para revisar'); renderDrafts(); }
        catch (ex) { showAgentError(ex.message); }
      });
      bindCsvImport({ productProblem, money, onDone: renderDrafts });
      renderDrafts().catch(ex => toast(ex.message, 'err'));
      const pageForm = $('#page-form');
      const fillPage = s => { pageForm.theme.value = s.theme; pageForm.headline.value = s.headline; pageForm.intro.value = s.intro || ''; };
      api('/api/store-settings').then(fillPage).catch(ex => toast(ex.message, 'err'));
      pageForm.addEventListener('submit', async e => {
        e.preventDefault();
        const body = Object.fromEntries(new FormData(pageForm));
        try { await api('/api/store-settings', { method: 'PUT', body }); toast('Página guardada'); }
        catch (ex) { toast(ex.message, 'err'); }
      });
      $('#page-suggest').addEventListener('submit', async e => {
        e.preventDefault();
        const style = e.target.style.value.trim();
        try { fillPage(await api('/api/store-settings/propose', { method: 'POST', body: { style } })); toast('Revisa la sugerencia y guárdala si te gusta'); }
        catch (ex) { toast(ex.message, 'err'); }
      });
    }
    try { await load(); } catch (e) { toast(e.message, 'err'); }
  },
});
