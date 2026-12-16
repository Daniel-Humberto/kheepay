# Khee Pay

**Cobra con CoDi en minutos: QR, link de pago o notificación al celular, con confirmación automática por webhook.**

Khee Pay es un panel web y una API abiertos (AGPL-3.0) para cobrar con CoDi a través de pey. Cada negocio puede instalarlo, auditarlo y hospedarlo en su propio equipo, sin que un intermediario custodie su dinero.

> Khee Pay no compite con [pey](https://pey.mx). Busca democratizar el acceso a CoDi con software sencillo, extensible y autohospedable.

## Estado

- **En producción:** kheepay.com corre la versión V4 (rama `v4-dev`) con Docker Compose y Cloudflare Tunnel.
- **Verificado:** cobros por QR y link, confirmación por webhook firmado, conciliación, roles admin y caja con sucursales, catálogo con tienda en línea, tarjeta QR, agente de IA para el catálogo, instalador por línea de comandos.
- **Limitación:** pey no tiene ambiente de pruebas. Los cobros con la CLABE de prueba son reales, de centavos, y no se reembolsan.
- **Pendientes y riesgos:** en [docs/temas/07-estado-pendientes-y-riesgos.md](docs/temas/07-estado-pendientes-y-riesgos.md).

## Qué hace

- Tres formas de cobrar: QR CoDi, link de pago y notificación push.
- Confirmación automática: el cobro pasa a pagado cuando pey envía el webhook firmado.
- Varios negocios aislados entre sí, cada uno con sus llaves, CLABE y webhook.
- Roles admin y caja, con sucursales.
- API pública `POST /v1/charges` y widget para tu tienda en línea.

## Código en GitHub

Código público: https://github.com/Daniel-Humberto/kheepay

## Inicio rápido

Requisitos: Linux o macOS con Docker y Docker Compose v2.

```bash
git clone <URL-PENDIENTE-muy-pronto> khee-pay
cd khee-pay
./khee.sh
```

El instalador ofrece modo local, dominio propio con Cloudflare Tunnel o túnel rápido. Detalle en [docs/temas/05-instalacion-y-operacion.md](docs/temas/05-instalacion-y-operacion.md).

## Documentación

Este README es el resumen. Cada tema tiene su documento:

| Si te interesa | Documento |
|---|---|
| Arquitectura, seguridad, variables y pruebas | [01 · Técnica y arquitectura](docs/temas/01-tecnica-y-arquitectura.md) |
| Por qué existe el proyecto y su visión | [02 · Filosofía y visión](docs/temas/02-filosofia-y-vision.md) |
| Modelo de negocio, cobro, pey y aspectos legales | [03 · Negocio y lógica de cobro](docs/temas/03-negocio-y-logica-de-cobro.md) |
| Funciones del portal y páginas públicas | [04 · Producto y funciones](docs/temas/04-producto-y-funciones.md) |
| Instalar y operar un servidor | [05 · Instalación y operación](docs/temas/05-instalacion-y-operacion.md) |
| Hackatón, código previo y generaciones | [06 · Origen, hackatón y código previo](docs/temas/06-origen-hackaton-y-codigo-previo.md) |
| Estado, pendientes y riesgos | [07 · Estado, pendientes y riesgos](docs/temas/07-estado-pendientes-y-riesgos.md) |
| Índice completo de documentos | [docs/README-EJECUTIVO.md](docs/README-EJECUTIVO.md) |

Contribuir: [CONTRIBUTING.md](CONTRIBUTING.md) · Seguridad: [SECURITY.md](SECURITY.md) · Conducta: [CODE_OF_CONDUCT.md](CODE_OF_CONDUCT.md)

## Licencia

GNU Affero General Public License v3.0 ([LICENSE](LICENSE)). Si ofreces una versión modificada como servicio en red, debes ofrecer su código fuente a tus usuarios.

## Aviso legal

CoDi® es marca de Banco de México. Khee Pay es software independiente: no es un producto de pey ni de Banxico, y no custodia fondos. El uso de la API de pey está sujeto a sus términos y a la regulación aplicable. El software se entrega sin garantía.

---

## English summary

**Khee Pay** is an open-source (AGPL-3.0) web panel and API for accepting **CoDi** payments through the **pey** API. It supports QR codes, payment links and push notifications, confirms payments through signed webhooks, isolates businesses from each other, and offers admin and cashier roles with branches. Stack: PHP/Apache, a CSRF-protected proxy, FastAPI, PostgreSQL and Cloudflare Tunnel. Documentation is in Spanish, under [docs/](docs/README-EJECUTIVO.md).
