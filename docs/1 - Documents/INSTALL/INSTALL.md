# Instalación de Khee Pay V3 con `khee.sh`

`khee.sh` es el gestor de línea de comandos de Khee Pay V3: instala, configura, opera y diagnostica el stack
(PostgreSQL + API FastAPI + web PHP, y opcionalmente Cloudflare Tunnel). Un solo archivo bash, sin dependencias
más allá de Docker.

## Requisitos

| Requisito | Notas |
|---|---|
| bash 4+ | Linux. En macOS el bash del sistema es 3.2: `brew install bash` y ejecuta `/opt/homebrew/bin/bash ./khee.sh` |
| Docker + Compose v2 | `docker compose version` debe mostrar 2.x o superior |
| curl y openssl | Para comprobaciones de salud y para generar secretos |
| dig (opcional) | Solo para verificar DNS en modo túnel |

## Inicio rápido

```bash
git clone <este repo> khee-pay-v4 && cd khee-pay-v4
./khee.sh            # menú interactivo
# o, sin preguntas, solo local:
./khee.sh install --yes --mode local
./khee.sh admin      # crea tu usuario administrador
```

Con `NO_COLOR=1` (o sin terminal) la salida no usa colores. Sin comando y sin terminal imprime la ayuda.

```
  _  ___   _ ___ ___     ___  _ __   __
 | |/ / | | | __| __|   | _ \/_\\ \ / /
 | ' <| |_| | _|| _|    |  _/ _ \\ V /
 |_|\_\\___/|___|___|   |_|/_/ \_\|_|
   Khee Pay V4 v4.0.0  (proyecto: khee-pay-v4)
   Cobros CoDi y SPEI para tu negocio. Tuyo, abierto y sin intermediarios.

  1) Instalar / configurar        8) Respaldar base de datos
  2) Iniciar                       9) Restaurar respaldo
  3) Detener                      10) Dominio / túnel Cloudflare
  4) Reiniciar                    11) pey / plug and play
  5) Estado                       12) Crear administrador
  6) Ver logs                     13) Diagnóstico (doctor)
  7) Actualizar                   14) Desinstalar
  0) Salir
```

## Comandos

```
./khee.sh install [opciones]     instala/configura y arranca
./khee.sh start | stop | restart | status
./khee.sh logs [servicio] [-f]
./khee.sh update [--no-backup]   git pull --ff-only + rebuild (respalda antes)
./khee.sh backup                 ./backups/khee-pay-AAAAMMDD-HHMMSS.sql.gz (chmod 600)
./khee.sh restore ARCHIVO [--yes] [--no-backup]
./khee.sh domain [--hostname H] [--www] [--relogin] [--overwrite-dns]
./khee.sh pey [--pey-mode live|mock] [--signup open|closed] [--max-amount N] [--bank-account-id ID]
./khee.sh admin [correo "Nombre" ["Negocio"]]   # contraseña oculta o en KHEE_ADMIN_PASSWORD
./khee.sh uninstall [--confirm khee-pay-v4] [--delete-data]
./khee.sh doctor
./khee.sh help | version
```

Opciones globales: `-y/--yes` (no preguntar; usa defaults y lo indicado por flags), `--dry-run` (muestra qué haría sin
escribir ni ejecutar), `--no-color`.
Opciones de `install`: `--mode local|tunnel|proxy|quick`, `--hostname H`, `--www`, `--port N`, `--pey-mode`, `--signup`,
`--max-amount`, `--bank-account-id`, `--subnet CIDR`, `--no-start`, `--relogin`, `--overwrite-dns`, `--accept-no-refund`, `--regenerate-secrets`.

Los secretos nunca van por argumento (se verían en `ps`). En modo no interactivo se pasan por variables de entorno:
`KHEE_PEY_API_KEY`, `KHEE_PEY_WEBHOOK_SECRET`, `KHEE_PEY_BANK_ACCOUNT_ID`, `KHEE_ADMIN_PASSWORD`.

## Qué hace `install`

1. **Requisitos**: docker, compose v2, curl, openssl y acceso al daemon.
2. **Archivos**: crea `.env` y `backend/.env` desde sus `.env.example` (chmod 600). Si ya existen se conservan.
3. **Secretos** (solo los que falten): `POSTGRES_PASSWORD`, `JWT_SECRET` (64 caracteres hex) y `CLABE_ENCRYPTION_KEY`
   (clave Fernet válida: 32 bytes en base64 urlsafe). Nunca se imprimen. `--regenerate-secrets` pide confirmación y
   avisa que invalida la base de datos y los datos cifrados existentes.
4. **Modo de acceso** (ver abajo).
5. **pey**: `PEY_MODE` (`mock` simula sin dinero; `live` usa pey real), `SIGNUP_MODE` (`open|closed`) y, opcionalmente,
   plug and play.
6. **Arranque**: `docker compose up -d --build` y espera a que db, api y web estén sanos.

### Modos de acceso

| Modo | `--mode` | Qué hace |
|---|---|---|
| a) Solo local | `local` | Web en `http://127.0.0.1:8080` (loopback; puerto con `--port`) mediante `docker-compose.local.yml`. `KHEE_ENV=development`. |
| b) Dominio propio | `tunnel` | Cloudflare Tunnel con tu dominio, HTTPS automático. Perfil Compose `tunnel`. |
| c) Sin túnel | `proxy` | Tú pones tu nginx/Caddy/Traefik. Se publica la web solo en `127.0.0.1:PUERTO` para tu proxy. |
| d) Túnel rápido | `quick` | Gratis y sin cuenta: URL `https://*.trycloudflare.com`. Perfil `quicktunnel`. La URL **cambia al reiniciar**. |

El modo se guarda en `.env` (`KHEE_MODE`) junto con `COMPOSE_FILE` y `COMPOSE_PROFILES`, así `docker compose` a secas
se comporta igual que `khee.sh`. El nombre del proyecto Compose es `khee-pay-v4`; **no** lo cambies a `khee-pay`
(es el de V2 y recrearía su base de datos). `khee.sh` se niega a usar ese nombre.

Salida real de una instalación local:

```
$ ./khee.sh install --yes --mode local --port 18480 --pey-mode mock
Comprobando requisitos
[ok] docker compose 5.4.0
[ok] docker, compose v2, curl y openssl disponibles

Secretos
[ok] POSTGRES_PASSWORD generado en .env
[ok] JWT_SECRET generado en backend/.env
[ok] CLABE_ENCRYPTION_KEY generado en backend/.env
[ok] Modo de acceso: local
...
[ok] db: healthy
[ok] api: healthy
[ok] web: healthy

Listo
  Modo:       local
  URL:        http://127.0.0.1:18480
  Siguiente:  ./khee.sh admin     (crear el administrador)
              ./khee.sh doctor    (diagnóstico)
```

### Dominio propio con Cloudflare Tunnel (modo b)

```bash
./khee.sh install --mode tunnel --hostname pay.midominio.com --www
```

Lo que ocurre:

1. Si no tienes `cloudflared`, usa la imagen oficial `cloudflare/cloudflared:2026.9.1` con tu UID. Todo el estado
   (certificado, credenciales) vive en `deploy/cloudflared/.state/` (chmod 700, ignorado por git). **No** se usa tu
   `~/.cloudflared`, así que no pisa otros túneles.
2. `cloudflared tunnel login` imprime una URL de Cloudflare: ábrela, elige la zona (dominio) y autoriza.
3. Crea el túnel `khee-pay-<hostname-con-guiones>` (o reutiliza uno existente con ese nombre).
4. **Registra el DNS de forma segura** (si el hostname ya tiene un CNAME hacia otro destino, te muestra a dónde
   apunta y pide confirmación explícita; con `--yes` exige además `--overwrite-dns`): `cloudflared tunnel route dns <nombre> <host>` usa el `tunnel:` del config por
   defecto y puede apuntar el CNAME a **otro túnel**. Por eso `khee.sh` ejecuta siempre
   `cloudflared tunnel --config <config temporal con tunnel: ID> route dns --overwrite-dns <ID> <host>`, exige que la
   salida confirme ese ID y después verifica con `dig` que el CNAME no apunte a otro `*.cfargotunnel.com`.
   (Un registro con proxy de Cloudflare a veces no muestra el CNAME públicamente; en ese caso avisa y la comprobación
   final es la salud de extremo a extremo.)
5. Genera `deploy/cloudflared/config.yml` desde `config.yml.example` con `protocol: http2` y este ingress:

   | Ruta | Destino |
   |---|---|
   | `^/api/webhooks/(pey/[A-Za-z0-9_-]+\|plug-and-play)$` | `api:8000` |
   | `^/api/health$` | `api:8000` |
   | `^/v1/.*` | `api:8000` |
   | todo lo demás (y `www.` si lo pediste) | `web:80` |

6. Ejecuta `cloudflared tunnel ingress validate` y prueba las reglas:

```
Validating rules from /etc/cloudflared/config.yml
OK
[ok] ingress validate correcto
    https://pay.midominio.com/api/webhooks/plug-and-play -> http://api:8000
    https://pay.midominio.com/api/health                 -> http://api:8000
    https://pay.midominio.com/v1/charges                 -> http://api:8000
    https://pay.midominio.com/login.php                  -> http://web:80
```

7. Ofrece **borrar `cert.pem`** (por defecto sí): ese certificado da control de DNS y túneles sobre toda la zona de
   Cloudflare y ya no hace falta para operar. Si se borró, `./khee.sh domain` pedirá `--relogin`.
8. Arranca el perfil `tunnel` y comprueba `https://<host>/api/health`.

El hostname debe estar **dentro de la zona que autorizaste**; si no, Cloudflare crea un registro absurdo
(`host.zona1.com.zona2.com`) y `dig`/`doctor` lo delatarán. Para cambiar de dominio más tarde: `./khee.sh domain`.

### Túnel rápido (modo d)

```bash
./khee.sh install --mode quick
```

Corre `cloudflared tunnel --url http://web:80` (perfil `quicktunnel`), lee la URL del log, la guarda como
`PUBLIC_BASE_URL` y recrea la API. Limitaciones: la URL cambia cada vez que el contenedor se reinicia (repite
`install --mode quick` para refrescarla y vuelve a registrar el webhook en pey) y no tiene SLA. Úsalo para pruebas y
demos. Los webhooks sí llegan: el contenedor `web` reenvía a la API solo `/api/webhooks/pey/<token>`,
`/api/webhooks/plug-and-play`, `/api/health` y `/v1/*`. Comprobado con un POST a
`https://<url>.trycloudflare.com/api/webhooks/pey/inexistente`, que responde 404 JSON de la API
(`{"error":"Webhook desconocido"}`).

### Modo plug and play (llave de pey de PRUEBA compartida)


> **ADVERTENCIA (en rojo y negritas al instalar): SOLO PARA VALIDAR LA PLATAFORMA.** Los cobros con la CLABE de prueba
> de pey son REALES y el dinero **NO SE REEMBOLSA**. Cobra solo centavos. Para uso real configura tu propia CLABE.
>
> Cada vez que eliges plug and play, `khee.sh` muestra la caja de advertencia (sin color, o sin terminal, usa el
> prefijo `[!] ADVERTENCIA`) y exige escribir `ENTIENDO`; cualquier otra respuesta omite plug and play sin romper la
> instalación. En modo no interactivo (`--yes`) hay que pasar `--accept-no-refund`; sin él se omite con un aviso.
> Mientras `PLUG_PLAY_*` esté configurado, `status`, `doctor` y el resumen final de `install` muestran
> `MODO PRUEBA ACTIVO: los pagos no se reembolsan`.

```bash
KHEE_PEY_API_KEY=... KHEE_PEY_WEBHOOK_SECRET=... ./khee.sh install --yes --accept-no-refund
```

`./khee.sh pey` (o durante `install`) pide, con entrada oculta, la API key de pey de **prueba**, el secreto `whsec_`
del webhook compartido y, opcionalmente, el bank account id, y escribe en `backend/.env`:

```
PLUG_PLAY_PEY_API_KEY=...      PLUG_PLAY_WEBHOOK_SECRET=...
PLUG_PLAY_BANK_ACCOUNT_ID=...  PLUG_PLAY_MAX_AMOUNT=1    SIGNUP_MODE=open
```

El secreto debe cumplir `^whsec_[A-Za-z0-9+/=]{16,}$` y la llave no puede llevar espacios ni saltos de línea. Si pegas una llave `sk_live_` te avisa y pide confirmación. Ninguna llave se guarda en el repo. Al terminar muestra la
URL que debes registrar en pey (Desarrollador, engrane, Webhook):

```
Webhook compartido de pey (plug and play)
  Regístralo en pey: Desarrollador > engrane > Webhook

      https://pay.midominio.com/api/webhooks/plug-and-play
```

### Error "all predefined address pools have been fully subnetted"

Si Docker ya no tiene subredes libres, `khee.sh` lo detecta, sugiere una libre (por defecto `10.214.0.0/24`), la valida
contra `docker network ls/inspect` y las rutas del host, y crea `docker-compose.override.yml` (ignorado por git):

```
[aviso] Docker se quedó sin subredes libres para la red del proyecto (all predefined address pools have been fully subnetted).
==> Solución: fijar una subred propia para la red 'default' en docker-compose.override.yml (ignorado por git).
[ok] docker-compose.override.yml creado con la subred 10.214.0.0/24
```

Luego reintenta el arranque solo. En no interactivo se acepta la subred sugerida; fuerza otra con `--subnet CIDR`.
(V2 necesitó `10.213.0.0/24`; V3 sugiere `10.214.0.0/24` para no chocar.)

## Operación diaria

| Tarea | Comando |
|---|---|
| Ver estado y URL | `./khee.sh status` |
| Logs en vivo de la API | `./khee.sh logs api -f` |
| Actualizar | `./khee.sh update` (respalda, `git pull --ff-only`, rebuild; las migraciones corren al arrancar la API) |
| Respaldar | `./khee.sh backup` y `./khee.sh restore backups/ARCHIVO.sql.gz` |
| Crear admin | `./khee.sh admin correo@x.com "Nombre" "Mi negocio"` (la contraseña se pide oculta) |
| Cambiar llaves de pey | `./khee.sh pey` |

`restore` reemplaza la base de datos completa (hace antes un respaldo automático salvo `--no-backup`).
`admin` envuelve `backend/create_admin.py` con `docker compose exec -T -e KHEE_ADMIN_PASSWORD`: la contraseña se pide
oculta (o se toma de la variable de entorno) y viaja por entorno, nunca como argumento, así no aparece en `ps` ni en
el historial. No la escribas inline en tu shell (`KHEE_ADMIN_PASSWORD=... ./khee.sh admin` queda en el historial):
usa el prompt o expórtala desde un archivo.

## `doctor`

```
Herramientas
  [ok] docker 29.7.2   [ok] docker compose 5.4.0   [ok] curl   [ok] openssl   [ok] dig
Configuración (solo se indica si está definida; no se muestran valores)
  [ok] .env con permisos 600
  [ok] backend/.env: JWT_SECRET definida
  [aviso] backend/.env: PLUG_PLAY_PEY_API_KEY sin definir (opcional)
Servicios (khee-pay-v4)
  [ok] db: healthy   [ok] api: healthy   [ok] web: healthy
  [ok] web responde en 127.0.0.1:8080
Túnel (tunnel)
  [ok] contenedor tunnel corriendo
  [ok] 4 conexiones registradas con Cloudflare
  [ok] DNS: pay.midominio.com -> <ID>.cfargotunnel.com
  [ok] https://pay.midominio.com/api/health responde
```

Termina con código distinto de cero si hay fallas.

## Desinstalar

```bash
./khee.sh uninstall                      # pide escribir "khee-pay-v4"; conserva la base de datos
./khee.sh uninstall --confirm khee-pay-v4 --delete-data   # borra también los volúmenes (¡respalda antes!)
```

Se conservan `.env`, `backend/.env`, `backups/` y `deploy/cloudflared/.state/`; bórralos a mano si quieres.

## Pruebas con otro proyecto Compose

`COMPOSE_PROJECT_NAME=mi-prueba ./khee.sh ...` (o `KHEE_PROJECT`) usa otro proyecto, volúmenes y red. Nunca se acepta
`khee-pay` (es el de V2).

## Seguridad y archivos generados

Todos ignorados por git: `.env`, `backend/.env`, `docker-compose.override.yml`, `deploy/cloudflared/config.yml`,
`deploy/cloudflared/.state/` y `backups/`. Los `.env` y los respaldos se crean con permisos 600. `khee.sh` rechaza valores con saltos de línea o que empiecen
con `=` al escribir `.env` (evita inyectar variables). No se publica ningún
puerto en el host salvo el loopback `127.0.0.1` de los modos `local` y `proxy`. Los contenedores corren sin root y
conservan sus healthchecks.

## Solución de problemas

| Síntoma | Qué hacer |
|---|---|
| `Define POSTGRES_PASSWORD en .env` | Ejecuta `./khee.sh install` (genera los secretos) |
| Puerto 8080 ocupado | `./khee.sh install --port 8181` |
| `ya existe pero no tengo sus credenciales` | Ese nombre de túnel existe en tu cuenta sin credenciales locales: bórralo (`cloudflared tunnel delete`) o usa otro hostname |
| `dig` muestra otro túnel | Corrige el CNAME en Cloudflare a `<ID>.cfargotunnel.com` (el ID está en `deploy/cloudflared/config.yml`) |
| Cualquier duda | `./khee.sh doctor` |
