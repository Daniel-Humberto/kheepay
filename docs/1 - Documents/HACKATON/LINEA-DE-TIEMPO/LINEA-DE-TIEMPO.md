# Línea de tiempo de Khee Pay: de la idea a la versión definitiva

**Período:** 14 de diciembre de 2026 (16:46) a 15 de diciembre de 2026 (23:21), hora de CDMX.
**Fuentes:** informes de V0 (PDF), código y README de V1, y commits de git de V2 a V5.

---

## 1. Resumen

- **De la idea al código:** de V0 (informes) a V5 (versión definitiva) hay unas **30 horas**.
- **Versión en vivo:** V5 sirve kheepay.com desde el 15 de diciembre a las 23:21.
- **Cambio de alcance:** la idea inicial era un solo negocio; el producto final es multi-negocio con roles, tienda y tarjeta con IA.

## 2. Línea de tiempo

```
14-dic 16:46  V0  ── Informes de diseño (ejecutivo, flujo de usuario, lógica de negocio)
14-dic 17:58  V1  ── Primer código: panel, QR CoDi, cobros, webhooks
14-dic 22:23  V1  ── Instalación documentada para Windows
15-dic 00:56  V3  ── Base V2 (v1.1) importada como punto de partida
15-dic 01:03  V3  ── Docker, HTTPS, configuración segura
15-dic 01:08  V3  ── Cloudflare Tunnel en lugar de Caddy
15-dic 02:18  V2  ── Mensaje claro si la llave de pey no tiene CoDi
15-dic 06:16  V3  ── V3 estable con documentación consolidada
15-dic 18:56  V5  ── Bifurcación desde v4-dev
15-dic 19:21  V5  ── Integración de V4 validado
15-dic 22:51  V4  ── Último cambio de v4-dev (correcciones de QA)
15-dic 22:57  V5  ── V4 validado y reintegrado (QA, seguridad, tienda, tarjeta IA)
15-dic 23:21  V5  ── Versión definitiva y documentación de estado
```

| Fecha y hora | Versión | Hito | Fuente |
|---|---|---|---|
| 14-dic 16:46 | V0 | Informes de diseño: ejecutivo, flujo de usuario y lógica de negocio | `V0/*.pdf` |
| 14-dic 17:58 a 22:23 | V1 | Primer código: panel web, QR CoDi, cobros, webhooks, auditoría | Archivos de `V1/` |
| 15-dic 00:56 | V2 y V3 | Base V2 (v1.1) importada como punto de partida de V3 | `f5eb46a` |
| 15-dic 01:03 a 01:08 | V3 | Docker, HTTPS, configuración segura y Cloudflare Tunnel | `4a9d67b`, `bdd4e1a` |
| 15-dic 02:18 | V2 | Mensaje claro cuando la llave de pey no tiene CoDi habilitado | `576951f` |
| 15-dic 06:16 | V3 | V3 estable con documentación consolidada | `6b7f58f` |
| 15-dic 18:56 | V5 | Bifurcación desde v4-dev | `285c6f3` |
| 15-dic 19:21 | V5 | Integración de V4 validado, con el diálogo de Hackatón México | `1856620` |
| 15-dic 22:51 | V4 | Último cambio de v4-dev: correcciones de interfaz (QA) | `15a7a35` |
| 15-dic 22:57 | V5 | V4 validado y reintegrado: QA, seguridad, tienda, tarjeta con IA | `f037264` |
| 15-dic 23:21 | V5 | Versión definitiva y documentación de estado | `8a4d997` |

## 3. Evolución de la idea

### V0: diseño (14-dic)

Una plataforma abierta para que un negocio cobre con CoDi, sin comisión de CoDi. El dinero viaja por SPEI directo a la CLABE del negocio; la plataforma no custodia fondos.

```
Cliente ──paga CoDi/SPEI──► Banco del cliente ──► CLABE del negocio
                                                        ▲
Negocio ──crea cobro──► Plataforma ──► API de pey ──────┘
                            ▲
                            └── webhook firmado (pago recibido)
```

**Flujo de un cobro (según el informe de lógica de negocio):**

1. El negocio crea el cobro en el portal o en la API (`POST /v1/charges`).
2. La plataforma pide el QR o la notificación push a pey.
3. El cliente paga desde su app bancaria.
4. pey avisa por webhook firmado; la plataforma marca el cobro como pagado.
5. Si el pago llega tarde, se registra como `pago_tardio` y se avisa al negocio.

**Reglas de negocio que se mantienen hasta V5:**

| # | Regla |
|---|---|
| R1 | Un cobro por referencia: si hay uno pendiente, se devuelve ese. |
| R2 | Solo un webhook verificado, o una consulta a pey, marca un cobro como pagado. |
| R3 | Los webhooks son idempotentes: se deduplican por `webhook-id`. |
| R4 | Si el monto pagado no coincide con el cobrado, pasa a `en_revision`. |
| R6 | Un cobro expirado no se reactiva; se crea uno nuevo. |
| R7 | Un pago tardío se registra como `pago_tardio` y se avisa. |
| R12 | Conciliación diaria contra pey; lo que no cuadra se revisa. |
| R13 | La llave de pey vive solo en el servidor. |

**Riesgos que señaló V0:** acceso productivo a pey, alcance (presentar multi-negocio como hoja de ruta) y validación legal y fiscal antes de ofrecerla como servicio.

### V1: primer prototipo (14-dic)

Panel web para generar **códigos QR CoDi** y cobros por notificación al celular, con liquidación por SPEI a través de la API de pey.

```
Navegador ──► PHP (Apache) ──► FastAPI (Python) ──► api.pey.mx (CoDi/Banxico)
              login, vistas,    JWT, reglas, QR          ▲
              proxy             PostgreSQL               └── webhooks firmados
```

| Capa | Ubicación | Qué hace |
|---|---|---|
| Frontend | `*.php`, `assets/` | Login, panel, generar cobro, detalle con QR en vivo, usuarios, webhooks, auditoría |
| Proxy | `api.php` | Guarda el JWT solo en la sesión PHP; protege con CSRF y lista blanca de rutas |
| API | `backend/app/` | Autenticación (bcrypt, JWT, bloqueo por intentos), cobros, dashboard, webhooks de pey |
| Base de datos | PostgreSQL | `users`, `charges`, `payments`, `webhook_events`, `audit_log` |

**Entorno:** PostgreSQL 18 como servicio de Windows, con PHP y Apache (XAMPP). Esta versión era para un solo negocio.

### V2 y V3: despliegue (15-dic, madrugada)

- **V2 (v1.1):** la base que V3 toma como punto de partida.
- **V3:** Docker Compose, HTTPS, configuración segura por defecto y Cloudflare Tunnel en lugar de Caddy.
- **Resultado:** V3 queda como base estable para V4.

### V4: producto (15-dic)

| Área | Qué se agregó |
|---|---|
| Negocio | Multi-negocio con roles de administrador y caja, y sucursales |
| Cobros | Catálogo de productos, tienda en línea con cobros CoDi, página pública del negocio |
| IA | Tarjeta de cobro con IA y agente para el portal |
| Instalación | Instalador `./khee.sh` con menú, configuración de pey y Cloudflare |
| Calidad | Pruebas automatizadas en contenedor, revisión de QA y de seguridad |
| Documentación | README ejecutivo y documentos por tema, con sus PDF |

### V5: versión definitiva (15-dic, noche)

- Contiene **todo V4**: ningún commit de V4 falta en V5.
- Agrega **61 commits propios**: correcciones de QA, seguridad y propuesta de IA.
- **Cuenta compartida de pey (plug and play)** desactivada por defecto (`PLUG_PLAY_ENABLED=false`), conforme a la cláusula 4.3 de los Términos del API.
- Se retiró la opción "Hackatón México" del registro, de Conectar pey y del instalador.

## 4. Comparativa de versiones

| Característica | V0 | V1 | V3 | V4 | V5 |
|---|---|---|---|---|---|
| Fecha | 14-dic | 14-dic | 15-dic | 15-dic | 15-dic |
| Negocios | Uno (diseño) | Uno | Uno | Varios, con roles | Varios, con roles |
| QR CoDi | Diseñado | Sí | Sí | Sí | Sí |
| Push y link de pago | Diseñado | Push | Sí | Sí | Sí |
| Webhooks firmados | Diseñado | Sí | Sí | Sí | Sí |
| Despliegue con Docker y túnel | No | No | Sí | Sí | Sí |
| Tienda en línea | No | No | No | Sí | Sí |
| Cuenta compartida de pey | No | No | No | Sí | Desactivada |

## 5. Notas

- La hora de inicio oficial del hackatón no está confirmada en este documento. Hasta tenerla, no se afirma una duración total.
- Los informes de V0 fijaron el cierre el 15 de diciembre a las 23:59 CDMX.
