/* Tarjeta de cobro como imagen PNG (canvas): logo, negocio, monto, concepto, QR y link. */
(function () {
  const WIDTH = 800;
  const HEIGHT = 1100;
  const QR_SIZE = 460;
  const LINK_MAX_WIDTH = 720;

  const loadImage = src => new Promise((resolve, reject) => {
    const img = new Image();
    img.onload = () => resolve(img);
    img.onerror = reject;
    img.src = src;
  });

  const wrapText = (ctx, text, maxWidth) => {
    const lines = [];
    let line = '';
    for (const ch of String(text)) {
      const next = line + ch;
      if (ctx.measureText(next).width > maxWidth && line) { lines.push(line); line = ch; } else line = next;
    }
    if (line) lines.push(line);
    return lines;
  };

  async function cardBlob(c) {
    const canvas = document.createElement('canvas');
    canvas.width = WIDTH;
    canvas.height = HEIGHT;
    const ctx = canvas.getContext('2d');
    const amount = Number(c.amount) ? new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(c.amount) : 'Monto abierto';
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, WIDTH, HEIGHT);
    ctx.textAlign = 'center';
    ctx.fillStyle = '#1d1638';
    let y = 60;
    if (c.business_logo) {
      const logo = await loadImage(apiUrl('/api/business/logo'));
      const h = 120;
      const w = logo.width * h / logo.height;
      ctx.drawImage(logo, (WIDTH - w) / 2, y, w, h);
      y += h + 30;
    }
    if (c.business_name) {
      ctx.font = 'bold 34px sans-serif';
      ctx.fillText(c.business_name, WIDTH / 2, y + 30);
      y += 60;
    }
    ctx.font = 'bold 64px sans-serif';
    ctx.fillText(amount, WIDTH / 2, y + 60);
    y += 95;
    ctx.font = '28px sans-serif';
    ctx.fillStyle = '#4a4560';
    ctx.fillText(c.concept || '', WIDTH / 2, y + 28);
    y += 60;
    const qr = await loadImage(c.qr_image);
    ctx.drawImage(qr, (WIDTH - QR_SIZE) / 2, y, QR_SIZE, QR_SIZE);
    y += QR_SIZE + 40;
    ctx.font = '22px sans-serif';
    ctx.fillText('Paga con CoDi desde la app de tu banco', WIDTH / 2, y);
    y += 40;
    ctx.font = '18px monospace';
    ctx.fillStyle = '#6b6680';
    for (const line of wrapText(ctx, c.pay_url || '', LINK_MAX_WIDTH)) {
      ctx.fillText(line, WIDTH / 2, y);
      y += 26;
    }
    ctx.font = '16px sans-serif';
    ctx.fillText(`Folio ${c.folio} · Khee Pay`, WIDTH / 2, HEIGHT - 34);
    return new Promise(resolve => canvas.toBlob(resolve, 'image/png'));
  }

  function downloadBlob(blob, name) {
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = name;
    document.body.appendChild(a);
    a.click();
    a.remove();
    setTimeout(() => URL.revokeObjectURL(url), 1000);
  }

  // Tarjeta v2 desde el servidor (Pillow + QR verificado). Lanza error si no responde con PNG.
  async function serverCardBlob(chargeId, layout) {
    const res = await fetch(apiUrl(`/api/charges/${chargeId}/card.png`, { layout }), { credentials: 'same-origin' });
    if (!res.ok) throw new Error(`Tarjeta ${res.status}`);
    const blob = await res.blob();
    if (blob.type !== 'image/png') throw new Error('Respuesta de tarjeta no válida');
    return blob;
  }

  // Preferido: servidor. Respaldo: canvas del navegador, solo si el endpoint falla.
  async function cardBlobFor(c, layout) {
    try {
      return await serverCardBlob(c.public_id, layout);
    } catch {
      return cardBlob(c);
    }
  }

  window.CardImage = { cardBlob, cardBlobFor, downloadBlob };
})();
