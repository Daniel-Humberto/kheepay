# SDD · Mejoras de UI/UX responsive y riesgos del agente de IA

**Estado:** en ejecución · **Fecha:** 2026-12-15 · **Rama:** `v4-dev`

## 1. Contexto
Khee Pay busca que la mayoría de usuarios, no técnicos, cobre con CoDi sin fricción. La navegación diaria va arriba; lo técnico queda plegado en «Para desarrolladores». El agente de IA propone y el usuario confirma.

## 2. Requisitos y criterios de aceptación

| ID | Requisito | Criterio verificable |
|---|---|---|
| R1 | Responsive del panel | Sin scroll horizontal del body en 360 px; las tablas se adaptan (tarjetas apiladas o scroll contenido con encabezado visible) |
| R2 | Tienda pública | Responsive en 360, 768 y 1280 px; contraste AA con el color de marca |
| R3 | UX sin interrupciones | Cero `prompt()`, `confirm()` o `alert()` en `assets/js/pages/*.js`; modales con foco, Escape y `aria` |
| R4 | Estados uniformes | Cargando, vacío y error con el mismo patrón en todas las páginas |
| R5 | IA: respuestas cortadas | Si el modelo corta por tope de tokens (`finish_reason == "length"`), se devuelve error controlado; nunca 500 |
| R6 | IA: concurrencia real | La creación concurrente de `ai_usage` se prueba contra PostgreSQL 16 en un contenedor temporal, nunca contra producción |
| R7 | Pruebas | `pytest` en verde; `node --check` y `php -l` sin errores |

## 3. Riesgos (registro)

| ID | Riesgo | Probabilidad | Impacto | Mitigación | Estado |
|---|---|---|---|---|---|
| RK1 | Respuesta cortada por `AI_MAX_TOKENS=1024` produce JSON incompleto y 500 en routers (`qr_cards`, `store_settings`, `catalog_drafts`) | Media | Alto | R5: detectar `finish_reason == "length"` y responder error controlado; evaluar subir el tope | En curso |
| RK2 | La carrera de `ai_usage` se probó solo en SQLite; la rama PostgreSQL y el `FOR UPDATE` no se ejercen | Media | Medio | R6: prueba de concurrencia contra PostgreSQL 16 temporal | En curso |
| RK3 | Respuestas solo con `tool_calls` que algún router lea como texto | Baja | Medio | Revisar routers sin herramientas; documentar | Abierto |
| RK4 | Tope diario bajo (0.50 USD) agota el agente en la demo | Alta | Medio | Subir `AI_DAILY_BUDGET_USD` en `.env` antes de la demo | Decisión pendiente |
| RK5 | Flujos con sesión sin validar en navegador | Alta | Alto | Cuenta de prueba creada por el usuario; guion E2E en 360/768/1280 px | Bloqueado por cuenta |

## 4. Plan de ejecución (multiagente)

- **Oleada A (paralela):**
  - W-IA: RK1 y RK2 (pruebas y código en `backend/app/ai/`, `routers` de IA).
  - W-UX: R1, R3 y R4 en `assets/js/pages/*.js` y `assets/css/app.css`.
- **Oleada B:** R2 de tienda, revisión de seguridad y de código sobre el diff.
- **Cierre:** suite completa, commits por tema, despliegue solo con respaldo previo y aprobación.

## 5. Restricciones
- No tocar `.env` ni imprimir llaves.
- No desplegar mientras se graba el video.
- Nunca `docker compose down -v`.
- Las pruebas de PostgreSQL usan un contenedor temporal, nunca la base de producción.
