/* Khee Pay · enlaces para compartir un cobro por WhatsApp y Telegram.
 * Función pura: solo arma URLs. No abre ventanas ni envía nada; eso lo hace el usuario al pulsar el enlace. */
(function (root) {
  'use strict';

  const WHATSAPP_SHARE_URL = 'https://wa.me/';
  const TELEGRAM_SHARE_URL = 'https://t.me/share/url';
  const HTTP_URL = /^https?:\/\/\S+$/;

  const firstName = name => String(name || '').trim().split(/\s+/)[0] || '';

  /* Texto breve sin el link; el link se agrega según el canal. */
  function buildShareMessage({ amountText = '', concept = '', customerName = '' } = {}) {
    const name = firstName(customerName);
    const greeting = name ? `Hola ${name}, ` : 'Hola, ';
    const amountPart = amountText ? `${amountText} ` : '';
    const conceptPart = concept ? `(${concept}) ` : '';
    return `${greeting}aquí puedes pagar ${amountPart}${conceptPart}con CoDi desde la app de tu banco.`;
  }

  /* Devuelve { whatsapp, telegram } o null si el link de pago no es http(s). */
  function buildShareLinks(charge) {
    const payUrl = String(charge.payUrl || '').trim();
    if (!HTTP_URL.test(payUrl)) return null;
    const message = buildShareMessage(charge);
    return {
      whatsapp: `${WHATSAPP_SHARE_URL}?text=${encodeURIComponent(`${message} ${payUrl}`)}`,
      telegram: `${TELEGRAM_SHARE_URL}?url=${encodeURIComponent(payUrl)}&text=${encodeURIComponent(message)}`,
    };
  }

  const ShareLinks = { buildShareMessage, buildShareLinks };
  root.ShareLinks = ShareLinks;
  if (typeof module !== 'undefined' && module.exports) module.exports = ShareLinks;
})(typeof globalThis !== 'undefined' ? globalThis : this);
