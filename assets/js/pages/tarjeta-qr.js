/* Khee Pay · frontend · página: tarjeta-qr (miembros de Pages) */
'use strict';

Object.assign(Pages, {
  /* ---------------- Tarjeta QR (F11 · v2 con propuesta de IA) ---------------- */
  tarjetaQr() {
    const CHARGES_PAGE_SIZE = 100;
    const TITLE_MAX = 60;
    const PROMPT_MIN = 3;
    const PREVIEW_DELAY_MS = 350;
    const LAYOUT_LABELS = { clasica: 'Clásica', poster: 'Cartel', ticket: 'Boleto' };
    const PALETTE_LABELS = { menta: 'Menta', arena: 'Arena', rosa: 'Rosa', pizarra: 'Pizarra' };
    const HTML_TAG_CHARS = /[<>]/;
    const form = $('#card-form');
    const errorBox = $('#card-error');
    const preview = $('#card-preview');
    const warning = $('#card-warning');
    const image = $('#card-image');
    const download = $('#card-download');
    const actions = $('#card-actions');
    const copyBtn = $('#card-copy-msg');
    const sendBtn = $('#card-send');
    const proposeBtn = $('#propose-btn');
    const proposalSummary = $('#proposal-summary');
    const logoOption = $('#logo-option');
    const submitBtn = form.querySelector('button[type="submit"]');
    const chargeSelect = form.elements.namedItem('charge');
    const promptInput = form.elements.namedItem('prompt');
    const titleInput = form.elements.namedItem('title');
    const logoBox = form.elements.namedItem('show_logo');
    const PREVIEW_DEFAULT = 'Elige un cobro y genera la tarjeta para verla aquí.';
    const SUBMIT_LABEL = submitBtn.textContent;
    const PROPOSE_LABEL = proposeBtn.textContent;

    const charges = new Map();
    let objectUrl = null;
    let currentBlob = null;
    let currentCharge = null;
    let requestSeq = 0;
    let renderTimer = null;

    const showError = msg => { errorBox.textContent = msg; errorBox.hidden = false; };
    const clearError = () => { errorBox.textContent = ''; errorBox.hidden = true; };
    const safeFileName = folio => String(folio || 'cobro').replace(/[^\w-]/g, '') || 'cobro';

    const chargeOption = c => `<option value="${esc(c.public_id)}" data-folio="${esc(c.folio)}">${esc(c.folio)} · ${esc(money(c.amount))} · ${esc(c.status)}</option>`;

    /* La lista puede venir como arreglo o como {items: [...]}; solo sirven cobros con los campos que se muestran */
    const usableCharges = data => {
      const list = Array.isArray(data) ? data : (data?.items || []);
      return list.filter(c => c && c.public_id && c.folio && c.amount !== undefined && c.status);
    };

    const loadCharges = async () => {
      try {
        const data = await api('/api/charges', { params: { page_size: CHARGES_PAGE_SIZE } });
        const list = usableCharges(data);
        list.forEach(c => charges.set(c.public_id, c));
        chargeSelect.innerHTML = list.length
          ? `<option value="">Elige un cobro</option>${list.map(chargeOption).join('')}`
          : '<option value="">No hay cobros para usar todavía</option>';
      } catch (err) {
        chargeSelect.innerHTML = '<option value="">No se pudieron cargar los cobros</option>';
        showError(err.message);
      }
    };

    /* El logo se muestra en la tarjeta solo si el negocio tiene uno (404 = sin logo) */
    const loadLogoOption = async () => {
      try {
        const res = await fetch(apiUrl('/api/business/logo'), { credentials: 'same-origin' });
        logoOption.hidden = !res.ok;
      } catch {
        logoOption.hidden = true;
      }
    };

    const selectedValue = (name, fallback) => form.querySelector(`input[name="${name}"]:checked`)?.value || fallback;
    const selectedCharge = () => charges.get(chargeSelect.value) || null;

    const canSendMessage = c => c.status === 'PENDING' && /^https?:\/\/\S+$/.test(c.pay_url || '');
    /* Mismo texto que cobro.php: monto, concepto y link de pago */
    const chargeMessage = c => {
      const amountTxt = Number(c.amount) ? money(c.amount) : 'un monto abierto';
      return `Hola, aquí puedes pagar ${amountTxt} por ${c.concept} con CoDi desde la app de tu banco: ${c.pay_url}`;
    };

    const canSendFile = blob => {
      if (typeof navigator.share !== 'function' || typeof navigator.canShare !== 'function') return false;
      try {
        return navigator.canShare({ files: [new File([blob], 'tarjeta-qr.png', { type: 'image/png' })] });
      } catch {
        return false;
      }
    };

    const readDetail = async res => {
      const data = await res.json().catch(() => null);
      return typeof data?.detail === 'string' ? data.detail : `No se pudo generar la tarjeta (${res.status})`;
    };

    const cardParams = () => {
      const title = titleInput.value.trim().slice(0, TITLE_MAX);
      if (HTML_TAG_CHARS.test(title)) throw new Error('El título no puede llevar < ni >');
      const params = {
        layout: selectedValue('layout', 'clasica'),
        palette: selectedValue('palette', 'menta'),
        show_logo: logoBox.checked && !logoOption.hidden ? 'true' : 'false',
      };
      if (title) params.title = title;
      return params;
    };

    /* Tarjeta v2 desde el servidor, misma fuente que cobro.php. La cabecera indica si el QR se lee de vuelta. */
    const fetchCard = async (chargeId, params) => {
      const res = await fetch(apiUrl(`/api/charges/${chargeId}/card.png`, params), { credentials: 'same-origin' });
      if (res.status === 401) { location.href = 'login.php?expired=1'; throw new Error('Sesión expirada'); }
      if (!res.ok) throw new Error(await readDetail(res));
      const blob = await res.blob();
      if (blob.type !== 'image/png') throw new Error('Respuesta de tarjeta no válida');
      return { blob, readable: res.headers.get('X-Card-Readable') !== '0' };
    };

    const hidePreview = () => {
      image.hidden = true;
      image.removeAttribute('src');
      download.hidden = true;
      download.removeAttribute('href');
      actions.hidden = true;
      warning.hidden = true;
      preview.textContent = PREVIEW_DEFAULT;
      preview.hidden = false;
      if (objectUrl) URL.revokeObjectURL(objectUrl);
      objectUrl = null;
      currentBlob = null;
      currentCharge = null;
    };

    const showCard = (blob, readable, charge) => {
      if (objectUrl) URL.revokeObjectURL(objectUrl);
      objectUrl = URL.createObjectURL(blob);
      currentBlob = blob;
      currentCharge = charge;
      preview.hidden = true;
      warning.hidden = readable;
      image.src = objectUrl;
      image.alt = `Tarjeta QR del cobro ${charge.folio}`;
      image.hidden = false;
      download.href = objectUrl;
      download.setAttribute('download', `tarjeta-qr-${safeFileName(charge.folio)}.png`);
      download.hidden = false;
      copyBtn.disabled = !canSendMessage(charge);
      sendBtn.hidden = !canSendFile(blob);
      actions.hidden = false;
    };

    /* Etiquetas fijas: setLoading guardaría "Generando…" si dos renderizados se solapan */
    const setRendering = busy => {
      submitBtn.disabled = busy;
      submitBtn.textContent = busy ? 'Generando…' : SUBMIT_LABEL;
    };

    /* Genera la vista previa; si llega una respuesta vieja (el usuario cambió algo), se descarta. */
    const renderPreview = async () => {
      clearError();
      const charge = selectedCharge();
      if (!charge) { hidePreview(); return; }
      const seq = ++requestSeq;
      hidePreview();
      preview.textContent = 'Generando vista previa…';
      setRendering(true);
      try {
        const { blob, readable } = await fetchCard(charge.public_id, cardParams());
        if (seq === requestSeq) showCard(blob, readable, charge);
      } catch (err) {
        if (seq === requestSeq) { hidePreview(); showError(err.message); }
      } finally {
        if (seq === requestSeq) setRendering(false);
      }
    };

    const scheduleRender = () => {
      clearTimeout(renderTimer);
      renderTimer = setTimeout(renderPreview, PREVIEW_DELAY_MS);
    };

    const checkOption = (name, value) => {
      form.querySelectorAll(`input[name="${name}"]`).forEach(input => { input.checked = input.value === value; });
    };

    /* Pone en el formulario lo que propuso la IA; el usuario puede cambiarlo después. */
    const applyProposal = proposal => {
      checkOption('layout', proposal.layout);
      checkOption('palette', proposal.palette);
      titleInput.value = String(proposal.title || '').slice(0, TITLE_MAX);
      if (!logoOption.hidden) logoBox.checked = Boolean(proposal.show_logo);
      proposalSummary.textContent = `Propuesta: ${LAYOUT_LABELS[proposal.layout] || proposal.layout} · `
        + `${PALETTE_LABELS[proposal.palette] || proposal.palette} · "${proposal.title}". Puedes cambiarla.`;
      proposalSummary.hidden = false;
    };

    const setProposing = busy => {
      proposeBtn.disabled = busy;
      proposeBtn.textContent = busy ? 'Proponiendo…' : PROPOSE_LABEL;
    };

    const proposeDesign = async () => {
      clearError();
      const prompt = promptInput.value.trim();
      if (prompt.length < PROMPT_MIN) { showError(`Describe tu tarjeta con al menos ${PROMPT_MIN} caracteres.`); return; }
      if (HTML_TAG_CHARS.test(prompt)) { showError('La descripción no puede llevar < ni >.'); return; }
      setProposing(true);
      try {
        const proposal = await api('/api/qr-cards/propose', { method: 'POST', body: { prompt } });
        applyProposal(proposal);
        if (selectedCharge()) renderPreview();
      } catch (err) {
        showError(err.message);
      } finally {
        setProposing(false);
      }
    };

    form.addEventListener('submit', e => {
      e.preventDefault();
      clearError();
      if (!chargeSelect.value) { showError('Elige un cobro para generar la tarjeta.'); return; }
      renderPreview();
    });

    chargeSelect.addEventListener('change', () => renderPreview());
    form.addEventListener('change', e => {
      if (['layout', 'palette', 'show_logo'].includes(e.target.name)) scheduleRender();
    });
    titleInput.addEventListener('input', scheduleRender);
    proposeBtn.addEventListener('click', proposeDesign);

    copyBtn.addEventListener('click', () => {
      if (currentCharge && canSendMessage(currentCharge)) copy(chargeMessage(currentCharge), 'Mensaje copiado');
    });

    sendBtn.addEventListener('click', async () => {
      if (!currentBlob || !currentCharge) return;
      const file = new File([currentBlob], `tarjeta-qr-${safeFileName(currentCharge.folio)}.png`, { type: 'image/png' });
      if (!navigator.canShare({ files: [file] })) { toast('Este navegador no envía archivos: descarga la tarjeta', 'err'); return; }
      const payload = canSendMessage(currentCharge) ? { files: [file], text: chargeMessage(currentCharge) } : { files: [file] };
      try {
        await navigator.share(payload);
      } catch (err) {
        if (err?.name !== 'AbortError') toast('No se pudo enviar la imagen', 'err');
      }
    });

    loadCharges();
    loadLogoOption();
  },
});
