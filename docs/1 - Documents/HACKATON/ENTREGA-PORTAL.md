# Entregables para el portal del Hackatón México

Se entregan de uno en uno. Cada sección indica el límite y el estado.

## 1. Nombre y descripción del proyecto (máximo 500 caracteres, con enlaces)

**Nombre:** Khee Pay

**Descripción:**

Khee Pay: cobra con CoDi sin terminal ni capturas de pantalla. Plataforma de código abierto (AGPL-3.0) que convierte a pey, la API de CoDi, en caja de cobro: QR, link de pago o notificación push. Un webhook firmado marca el cobro como pagado al instante. Instalación con ./khee.sh, cuenta propia de pey sin custodia, multi-negocio con roles y secretos cifrados. Demo: https://kheepay.com | Código: https://github.com/Daniel-Humberto/kheepay

**Estado:** listo para pegar. Verificado: el texto tiene menos de 500 caracteres.

## 4. Repositorio o código fuente (opcional)

**URL:** https://github.com/Daniel-Humberto/kheepay

**Estado:** repositorio público, verificado sin autenticación (HTTP 200). Pendiente: que la rama o carpeta que se entrega coincida con la de la demo (V5, rama `v5-dev`) antes de enviar.

## 5. Declaración de componentes previos y terceros (obligatorio)

**Componentes previos:** ninguno de otro proyecto. El desarrollo se hizo durante el hackatón: los informes de diseño (V0) y el primer prototipo (V1) son del 14 de diciembre de 2026; la base V2 y V3 y las versiones V4 y V5 son del 15 de diciembre de 2026, según los commits. Detalle en LINEA-DE-TIEMPO. No se reutiliza código de otro proyecto.

**Funciones fuera del alcance del hackatón:** la cuenta compartida de pey (plug and play) existió en versiones de prueba y hoy está desactivada por defecto (`PLUG_PLAY_ENABLED=false`), conforme a la cláusula 4.3 de los Términos del API de pey. No es parte de la entrega.

**Librerías y servicios de terceros:**
- Backend (Python 3.12): FastAPI, Uvicorn, SQLAlchemy, psycopg, Pydantic, pydantic-settings, email-validator, PyJWT, bcrypt, HTTPX, qrcode, python-dotenv, tzdata, cryptography, zxing-cpp, Pillow.
- Frontend: PHP 8.3 con Apache (imagen `php:8.3-apache`).
- Base de datos: PostgreSQL 16 (imagen `postgres:16-alpine`).
- Túnel: Cloudflare Tunnel (imagen `cloudflare/cloudflared`).
- Pagos: API de pey (CoDi, SPEI). Se usa con cuenta propia de cada negocio.
- Asistente de IA: OpenRouter, con la llave que cada negocio configura.

**Estado:** verificado con `requirements.txt` y los Dockerfile del repositorio. Pendiente: confirmar la hora de inicio del hackatón antes de afirmar "24 horas" en la descripción de la historia del proyecto (HACKATON.md, línea 125).
