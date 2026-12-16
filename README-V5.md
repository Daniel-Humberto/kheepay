# Khee Pay V5 (fork de trabajo)

**Esto es un fork de trabajo, no producción.** La producción sigue siendo V4 (proyecto `khee-pay-v4`).

- **Origen:** clon local de `V4` (rama `v4-dev`), commit `e0f9fc9038f864580b12da80bec22aeeada48a60`. Rama de trabajo: `v5-dev`. Sin remoto configurado.
- **Antes de correrla:**
  - Proyecto Compose: `khee-pay-v5` (no usar `khee-pay` ni `khee-pay-v4`).
  - Puerto local: `8180` (V4 usa 8080). Cambia `KHEE_LOCAL_PORT` y `PUBLIC_BASE_URL` si lo necesitas.
  - Secretos propios: crea `.env` y `backend/.env` desde los `.example` (o con `./khee.sh install`). No reutilices los de V4 ni su base de datos.
  - Túnel Cloudflare: genera tu propia configuración; no compartas credenciales ni el dominio de V4.
- Valores por defecto cambiados en `khee.sh`, `docker-compose.yml` y `docker-compose.local.yml`.
