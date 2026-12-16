/* Khee Pay · frontend · página: agente (miembros de Pages) */
'use strict';

Object.assign(Pages, {
  /* ---------------- Agente (chat directo; el agente propone, el usuario confirma) ---------------- */
  agente() {
    const MAX_HISTORY = 20;
    const MAX_CHARS = 2000;
    const conversation = [];
    let pending = false;
    const log = $('#chat-log');
    const form = $('#chat-form');
    const input = $('#chat-input');
    const sendBtn = $('#chat-send');
    const chipBtns = $$('[data-chip]');

    const scrollDown = () => { log.scrollTop = log.scrollHeight; };

    /* Cuerpo del cobro QR: con producto, el servidor fija el precio; sin producto, va el monto y concepto propuestos */
    const qrChargeBody = p => {
      if (p.product_id != null) return { channel: 'QR', product_id: p.product_id, expiration_minutes: 30 };
      if (!p.amount || !p.concept) throw new Error('La propuesta está incompleta. Pide otra al agente.');
      return { channel: 'QR', amount: p.amount, concept: p.concept, expiration_minutes: 30 };
    };

    const proposalCard = p => {
      const card = document.createElement('div');
      card.className = 'card chat-proposal';
      const title = document.createElement('p');
      title.className = 'chat-proposal-title';
      const amountText = p.amount ? money(p.amount) : 'precio del producto';
      title.textContent = `Propuesta: cobro de ${amountText} · ${p.concept || 'sin concepto'}`;
      const actions = document.createElement('div');
      actions.className = 'chat-proposal-actions';
      const createBtn = document.createElement('button');
      createBtn.type = 'button';
      createBtn.className = 'btn btn-primary btn-sm';
      createBtn.textContent = 'Crear QR';
      const discardBtn = document.createElement('button');
      discardBtn.type = 'button';
      discardBtn.className = 'btn btn-ghost btn-sm';
      discardBtn.textContent = 'Descartar';
      const err = document.createElement('div');
      err.className = 'alert alert-error';
      err.setAttribute('role', 'alert');
      err.hidden = true;
      actions.append(createBtn, discardBtn);
      card.append(title, actions, err);

      discardBtn.onclick = () => card.remove();
      createBtn.onclick = async () => {
        createBtn.disabled = true; discardBtn.disabled = true; createBtn.textContent = 'Creando…'; err.hidden = true;
        try {
          const c = await api('/api/charges', { method: 'POST', body: qrChargeBody(p) });
          location.href = 'cobro.php?id=' + encodeURIComponent(c.public_id);
        } catch (ex) {
          err.textContent = ex.message; err.hidden = false;
          createBtn.disabled = false; discardBtn.disabled = false; createBtn.textContent = 'Crear QR';
        }
      };
      return card;
    };

    const addRow = (role, text, proposals = []) => {
      const row = document.createElement('div');
      row.className = `chat-row chat-row-${role}`;
      const bubble = document.createElement('div');
      bubble.className = `chat-bubble chat-${role}`;
      bubble.textContent = text;
      row.append(bubble, ...proposals.map(proposalCard));
      log.append(row);
      scrollDown();
      return row;
    };

    const setBusy = on => {
      sendBtn.disabled = on;
      chipBtns.forEach(b => { b.disabled = on; });
    };

    const send = async text => {
      const content = String(text).trim();
      if (!content || pending) return;
      if (content.length > MAX_CHARS) { addRow('system', `El mensaje es demasiado largo (máximo ${MAX_CHARS} caracteres).`); return; }
      pending = true; setBusy(true);
      conversation.push({ role: 'user', content });
      addRow('user', content);
      input.value = '';
      const thinking = addRow('thinking', 'Pensando…');
      try {
        const r = await api('/api/agent/chat', { method: 'POST', body: { messages: conversation.slice(-MAX_HISTORY) } });
        thinking.remove();
        const reply = String(r.reply || 'El agente no devolvió texto.');
        conversation.push({ role: 'assistant', content: reply });
        const proposals = (Array.isArray(r.proposals) ? r.proposals : []).filter(p => p && p.kind === 'qr');
        addRow('agent', reply, proposals);
      } catch (ex) {
        thinking.remove();
        conversation.pop(); /* quita el mensaje que no llegó al agente */
        addRow('system', ex.message);
        if (!input.value) input.value = content;
      } finally {
        pending = false; setBusy(false); input.focus();
      }
    };

    form.addEventListener('submit', e => { e.preventDefault(); send(input.value); });
    input.addEventListener('keydown', e => {
      if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) { e.preventDefault(); send(input.value); }
    });
    chipBtns.forEach(b => { b.onclick = () => send(b.dataset.chip); });
    input.focus();
  },
});
