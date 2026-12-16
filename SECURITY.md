# Política de seguridad

Khee Pay maneja credenciales de pago y datos de cobros, así que nos tomamos los reportes de seguridad muy en serio.

## Cómo reportar una vulnerabilidad

**No abras un issue ni un PR públicos.** Usa uno de estos canales privados:

1. **GitHub Security Advisories** (preferido): pestaña *Security* del repositorio, "Report a vulnerability".
2. Correo: `[correo-de-seguridad]` <!-- CONFIRMAR: definir el buzón del proyecto antes de publicar -->

Incluye, si puedes: descripción e impacto, pasos para reproducir, versión o commit afectado y una propuesta de solución. **No incluyas** claves reales, datos de clientes ni CLABEs.

## Qué esperar

- Acuse de recibo en un plazo objetivo de 3 días hábiles.
- Evaluación y plan de corrección; te mantendremos informado.
- Divulgación coordinada: publicamos la corrección y un aviso, y te damos crédito si lo deseas.

Estos plazos son objetivos de un proyecto comunitario, no un compromiso contractual.

## Alcance

En alcance: el código de este repositorio (API, proxy PHP, instalador `khee.sh`, configuración Docker/Cloudflare de ejemplo). Ejemplos relevantes: evasión de autenticación o aislamiento entre negocios, falsificación de webhooks, fuga de secretos, inyección, CSRF, SSRF.

Fuera de alcance: vulnerabilidades de pey, Banxico, Cloudflare u otros terceros (repórtalas a ellos); ataques que requieran acceso físico o a un servidor ya comprometido; denegación de servicio por volumen.

## Si operas tu propia instancia

- Mantén `ENV=production`: la API se niega a arrancar con configuración insegura.
- Respalda y protege `CLABE_ENCRYPTION_KEY`; sin ella no se pueden descifrar los secretos de los negocios.
- Si sospechas que una API key de pey o un `whsec_` se filtró, **rótalo** en el portal de pey y vuelve a conectarlo.
- Actualiza con `./khee.sh update` con regularidad.

## Versiones soportadas

Solo la última versión de la rama principal recibe correcciones de seguridad.
