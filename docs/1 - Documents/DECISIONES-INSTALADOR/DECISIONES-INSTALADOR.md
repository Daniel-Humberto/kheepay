# Decisiones de diseño y pendientes: instalador (`khee.sh`)

Estado al 2026-12-15. Todo lo de esta lista está **pendiente de confirmación**; nada se ha implementado todavía.

## Decisiones propuestas

1. **Firewall (UFW) con opciones en el menú.**
   - Opción A: solo SSH.
   - Opción B (recomendada): SSH + HTTP/HTTPS.
   - Opción C: no tocar UFW.
   - Regla fija: SSH siempre queda abierto, en el puerto que lee de `sshd`. "Cerrar todos los puertos" nunca deja sin acceso remoto.
   - Se prueba primero con `--dry-run`.

2. **Versiones de Ubuntu soportadas.** Propuesta: 24.04 LTS y 26.04 LTS. Hoy `host` solo exige Ubuntu sin fijar versión. Falta confirmar.

3. **Cloudflare con token de API.** Hoy el túnel se autoriza con el inicio de sesión del navegador. Un token de API permitiría automatizarlo. Requisitos: permisos mínimos (túnel y DNS de la zona), guardado cifrado, nunca en argumentos de línea de comandos.

4. **OpenRouter.** Fuente de verdad: el instalador (`backend/.env`). El portal solo muestra el estado ("configurada" o "no configurada"), nunca la llave.

## Configuración: qué vive dónde

- **Portal web:** datos del negocio, CLABE, webhook, llaves de API de cliente, logo, conexión con pey, widget.
- **Instalador / `.env`:** servidor (Docker, UFW, SSH), dominio y túnel, modo de pey, llaves de plug and play, llave de OpenRouter.

## Pendientes futuros

- Mejoras visuales del instalador: banner ASCII, pantalla limpia y menú con navegación más clara. Son cosmético y van después de las decisiones 1 a 4.
- Pruebas del instalador en 24.04 y 26.04, con `--dry-run` y en una máquina de prueba antes de tocar producción.
- Si se decide, campo de estado de OpenRouter en el portal (solo lectura).
