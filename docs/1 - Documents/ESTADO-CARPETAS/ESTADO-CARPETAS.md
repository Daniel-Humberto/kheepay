# Carpetas del proyecto Khee Pay: cuál es la definitiva

Estado verificado el 2026-12-15 con `git`.

## Carpeta definitiva: `V5/`

- Rama `v5-dev`, commit `f037264` (merge de `v4-dev` validado: QA, seguridad, tienda, tarjeta con IA, logo y slogan).
- Contiene **todos** los commits de `v4-dev` (ninguno falta) y **61 commits propios**.
- Incluye los cambios más recientes: la cuenta compartida de pey desactivada (cláusula 4.3 de los Términos del API), la opción "Hackathon México" quitada del registro y del instalador, y la documentación por tema.
- **Todo el trabajo nuevo se hace aquí.**

## Producción: `V4/`

- Rama `v4-dev`. Es la que hoy corre en kheepay.com.
- El proyecto Docker Compose `khee-pay-dev` apunta a esta carpeta.
- Se mantiene así hasta migrar el despliegue a `V5/` y verificar que el sitio funciona igual.

## Las demás carpetas

| Carpeta | Tipo | Rama / último commit | Qué es | Estado |
|---|---|---|---|---|
| `V0/` | Solo documentos | No es repositorio | Informes en PDF (ejecutivo, flujos, lógica de negocio) | Referencia |
| `V1/` | Copia sin git | No es repositorio | Código de la primera versión con material de difusión | Referencia |
| `V2/` | Repositorio | `main`, `576951f` | Base v1.1, de la que parte V3 | Referencia |
| `V3/` | Repositorio | `v4`, `6b7f58f` | V3 estable: Docker, HTTPS y Cloudflare Tunnel | Base de V4, no se desarrolla |
| `V4/` | Repositorio | `v4-dev` | Versión en producción | Producción, pendiente de migrar a V5 |
| `V5/` | Repositorio | `v5-dev`, `f037264` | Versión definitiva: incluye todo V4 y 61 commits propios | **Definitiva y activa** |

## Acciones pendientes

1. Migrar el despliegue de producción de `V4/` a `V5/` (el proyecto Compose apunta todavía a `V4/`).
2. Verificar en vivo que kheepay.com y `/api/health` funcionan igual después de la migración.
3. Archivar `V4/` cuando la migración esté verificada, sin borrar su historial.
4. Corregir la tabla de `docs/PRIOR_CODE.md`, que describe la carpeta `V5` como la versión presentada. Lo observado es que `V5/` es la versión definitiva y `V4/` la de producción.

## Evolución de versiones

| Versión | Carpeta | Rama / commit | Fecha | Qué cambió |
|---|---|---|---|---|
| V0 | `V0/` | Solo documentos | Previo | Primeros informes: ejecutivo, flujos y lógica de negocio. |
| V1 | `V1/` | Sin git | Previo | Primer código, con material de difusión. |
| V2 | `V2/` | `main`, `576951f` | 15-dic-2026 | Base v1.1: mensajes accionables cuando la llave de pey no tiene CoDi habilitado. |
| V3 | `V3/` | `v4`, `6b7f58f` | 15-dic-2026 | V3 estable: Docker, HTTPS y Cloudflare Tunnel. Se importó como base de V4 (`f5eb46a`). |
| V4 | `V4/` | `v4-dev`, `15a7a35` | 15-dic-2026 | Versión en producción: 153 commits sobre la base de V3. Tienda en línea, catálogo, tarjeta con IA, documentación por tema. |
| V5 | `V5/` | `v5-dev`, `f037264` | 15-dic-2026 | Versión definitiva. Bifurcada de V4 a las 19:21 (`1856620`) y reintegrada después. Incluye todo V4 más correcciones de QA, seguridad y la cuenta compartida de pey desactivada. |

Notas:
- Las fechas son las de los commits en git (15-dic-2026). Antes de V2 no hay registro en este repositorio.
- V5 conserva todo el historial de V4: no hay commits de V4 ausentes en V5.
