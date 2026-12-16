# Declaración de código previo (Hackatón México)

Documento (generación V3) para la declaración de código previo del hackatón ([hackatonmexico.com](https://hackatonmexico.com)). Busca ser honesto y concreto sobre qué existía antes de la competencia y qué se construyó durante ella.

> Fechas del hackatón: [CONFIRMAR: fecha y hora oficial de inicio del hackatón y del periodo de desarrollo]. Fechas de archivos y commits abajo se obtuvieron del sistema de archivos y de `git log`.

## 1. Generaciones del proyecto

El proyecto avanzó en cuatro generaciones, cada una en su carpeta (`V0` a `V3`) y con su tipo de documentación:

| Generación | Qué es | Documentación | Cuándo |
|---|---|---|---|
| **V0** | **Diseño**: informes de flujo de usuario, lógica de negocio y resumen ejecutivo (PDF). | Diseño | Previo al hackatón |
| **V1** | **Base**: panel PHP + API FastAPI de un solo negocio, respaldo original en `zip/` y material de difusión. Licencia MIT. | Meta y objetivo | Previo al hackatón (archivos fechados 2026-12-14) |
| **V2** | **Base + túneles + RBAC**: Docker, Cloudflare Tunnel, multinegocio, roles admin/caja y conexión guiada con pey. | Estado técnico y datos duros | Durante el hackatón (tag `v3.0-hackaton`, commit `576951f`) |
| **V3** | **Funcional total**: registro guiado en tres caminos, plug and play, instalador `khee.sh`, AGPL-3.0 y cobros CoDi reales. | Definitiva y consolidada: técnica (`.md`), ejecutiva y comercial (PDF/Word), presentación e infografías | Durante el hackatón (rama `v4`) |

> Los nombres de commits, tags, ramas y del proyecto Compose (`khee-pay-v4`) conservan nombres anteriores a esta numeración; no se renombraron para no romper el historial ni recrear la base de datos.

## 2. Código previo y trabajo del hackatón

**Código previo (V0 y V1):** un proyecto de un solo negocio: panel PHP + API FastAPI para cobrar con CoDi mediante pey.

- Frontend PHP: login, panel, nuevo cobro, link de pago (`pagar.php`), cobros, conciliación, usuarios, webhooks, auditoría, configuración y tienda demo.
- Proxy `api.php` con CSRF; API FastAPI con autenticación (bcrypt + JWT + bloqueo por intentos), cobros con QR CoDi, dashboard, pagos, bitácora, API pública `/v1`, verificación de firma de webhooks (Standard Webhooks) y cliente de pey.
- Esquema PostgreSQL inicial, scripts `create_admin.py` y `seed_demo.py`, instalación manual para Windows/XAMPP y licencia MIT.
- Base importada al repositorio en el commit `f5eb46a` (su mensaje conserva el nombre antiguo "base V2 (v1.1)").

**Construido durante el hackatón (V2 y V3).** Historial completo en git (commits del `4a9d67b` en adelante; las fechas de commit son del 2026-12-15 [CONFIRMAR: comparar con las fechas oficiales del hackatón]).

| Entrega | Generación | Commit / archivo |
|---|---|---|
| Despliegue con Docker (PostgreSQL, API, PHP/Apache), imágenes sin root, healthchecks | V2 | `4a9d67b` |
| Configuración segura obligatoria en producción | V2 | `4a9d67b`, `backend/app/config.py` |
| Cloudflare Tunnel (HTTP/2) en lugar de proxy con certificados | V2 | `bdd4e1a`, `2020478` |
| **Multinegocio**: aislamiento por `business_id`, secretos cifrados con Fernet por negocio | V2 | `cc196b2` |
| **RBAC** admin/caja con sucursales | V2 | `cc196b2` |
| **Conexión guiada con pey** y **webhook por negocio** | V2 | `cc196b2`, `576951f` |
| Modo oscuro y versionado de estáticos | V2 | `39f6a91` |
| Suite de pruebas del backend (88 pruebas) y límites de peticiones | V2 y V3 | `backend/tests/`, `backend/app/ratelimit.py` |
| **Registro en dos pasos** con tres caminos (ya tengo API key, guíame, solo probar) y asistente de 4 pasos | V3 | rama `v4` |
| **Modo plug and play** (CLABE de prueba de pey, webhook compartido, tope por cobro y por día, sin push). **Desactivado en V4** (`PLUG_PLAY_ENABLED=false` por defecto): no se ofrece acceso compartido a terceros | V3 | rama `v4` |
| **Instalador CLI `khee.sh`** (local, dominio, proxy, túnel rápido; respaldo, actualización, diagnóstico) | V3 | rama `v4` |
| Endurecimiento tras revisión de seguridad independiente | V3 | rama `v4` |
| Empaquetado abierto: AGPL-3.0, README, CI, plantillas y documentación (técnica, ejecutiva, comercial, presentación e infografías) | V3 | este repositorio |

## 3. Elementos de terceros

- Servicios: pey (API CoDi), Cloudflare Tunnel. Dependencias de código abierto declaradas en `backend/requirements.txt` (FastAPI, SQLAlchemy, etc.) y la imagen `php:8.3-apache`.
- Marcas: CoDi® es marca de Banxico; Khee Pay es independiente.
- Material gráfico (logo, iconos de bancos): [CONFIRMAR: autoría y licencia de `assets/img/`].

## 4. Autoría y licencia

Equipo: [CONFIRMAR: nombres de integrantes y quién escribió qué]. El código previo era MIT; el proyecto se relicenció a AGPL-3.0 [CONFIRMAR: que todos los titulares de copyright del código previo estén de acuerdo con el cambio de licencia].

Cualquier duda sobre código previo se responde con el historial de git y los archivos fechados descritos arriba.
