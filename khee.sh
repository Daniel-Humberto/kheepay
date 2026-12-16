#!/usr/bin/env bash
# Khee Pay V4 - gestor CLI (instalar, operar y diagnosticar). Licencia AGPL-3.0.
#
#   ./khee.sh                      menú interactivo
#   ./khee.sh host                 Ubuntu limpio: paquetes, Docker y UFW (SSH primero)
#   ./khee.sh install --yes ...    instalación no interactiva
#   ./khee.sh help                 todos los subcomandos y opciones
#
# Un solo archivo a propósito: se puede descargar y ejecutar sin el resto del repo.
# Requiere bash 4+, docker con compose v2, curl y openssl. Linux y macOS.
# SC2015: d_ok/d_warn/d_fail siempre devuelven 0, así que `A && d_ok || d_fail` es un if/else seguro.
# shellcheck disable=SC2015
set -euo pipefail

if [ "${BASH_VERSINFO[0]:-0}" -lt 4 ]; then
  echo "khee.sh necesita bash 4 o superior (tienes ${BASH_VERSION:-desconocido})." >&2
  echo "En macOS:  brew install bash   y ejecuta   /opt/homebrew/bin/bash ./khee.sh" >&2
  exit 1
fi

readonly KHEE_VERSION="4.0.0"
readonly KHEE_TAGLINE="Cobros CoDi y SPEI para tu negocio. Tuyo, abierto y sin intermediarios."
readonly DEFAULT_PROJECT="khee-pay-v5"
readonly CLOUDFLARED_IMAGE="cloudflare/cloudflared:2026.9.1"
readonly SUGGESTED_SUBNET="10.214.0.0/24"
readonly DEFAULT_LOCAL_PORT="8180"
readonly DEFAULT_PLUG_PLAY_MAX_AMOUNT="1"
readonly HEALTH_TIMEOUT_SECONDS=180
readonly QUICK_URL_TIMEOUT_SECONDS=90
readonly SUBNET_ERROR_PATTERN="all predefined address pools have been fully subnetted"

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
readonly ROOT_DIR
cd "$ROOT_DIR"

# El nombre de proyecto NUNCA debe ser "khee-pay" (es el de V3). COMPOSE_PROJECT_NAME (o KHEE_PROJECT) solo sirve para pruebas.
PROJECT="${COMPOSE_PROJECT_NAME:-${KHEE_PROJECT:-$DEFAULT_PROJECT}}"
# Nombres reservados: "khee-pay" (V2) y "khee-pay-v4" (V3 estable en producción en kheepay.com).
case "$PROJECT" in
  khee-pay|khee-pay-v4)
    echo "Nombre de proyecto '$PROJECT' reservado (V2/V3 en producción): no se permite desde V4." >&2
    exit 1 ;;
esac

readonly ENV_FILE=".env"
readonly API_ENV_FILE="backend/.env"
CF_DIR="$ROOT_DIR/deploy/cloudflared"
CF_STATE="$CF_DIR/.state"

# ---------- opciones globales (las rellena parse_args) ----------
ASSUME_YES=0
DRY_RUN=0
OPT_MODE=""
OPT_HOSTNAME=""
OPT_WWW=""
OPT_PEY_MODE=""
OPT_SIGNUP=""
OPT_MAX_AMOUNT=""
OPT_BANK_ID=""
OPT_SUBNET=""
OPT_PORT=""
OPT_CONFIRM=""
OPT_NO_START=0
OPT_FOLLOW=0
OPT_NO_BACKUP=0
OPT_REGEN=0
OPT_RELOGIN=0
OPT_DELETE_DATA=0
OPT_OVERWRITE_DNS=0
OPT_ACCEPT_NO_REFUND=0
ARGS=()
MODE=""

# ---------- colores y salida ----------
setup_colors() {
  if [ -t 1 ] && [ -z "${NO_COLOR:-}" ] && [ "${TERM:-dumb}" != "dumb" ]; then
    C_RESET=$'\033[0m'; C_BOLD=$'\033[1m'; C_DIM=$'\033[2m'
    C_RED=$'\033[31m'; C_GREEN=$'\033[32m'; C_YELLOW=$'\033[33m'; C_CYAN=$'\033[36m'
  else
    C_RESET=""; C_BOLD=""; C_DIM=""; C_RED=""; C_GREEN=""; C_YELLOW=""; C_CYAN=""
  fi
}
setup_colors

info() { printf '%s\n' "${C_CYAN}==>${C_RESET} $*"; }
ok()   { printf '%s\n' "${C_GREEN}[ok]${C_RESET} $*"; }
warn() { printf '%s\n' "${C_YELLOW}[aviso]${C_RESET} $*" >&2; }
err()  { printf '%s\n' "${C_RED}[error]${C_RESET} $*" >&2; }
dim()  { printf '%s\n' "${C_DIM}$*${C_RESET}"; }
die()  { err "$*"; exit 1; }
heading() { printf '\n%s\n' "${C_BOLD}$*${C_RESET}"; }

banner() {
  printf '%s' "$C_CYAN$C_BOLD"
  cat <<'EOF'
  _  ___   _ ___ ___     ___  _ __   __
 | |/ / | | | __| __|   | _ \/_\\ \ / /
 | ' <| |_| | _|| _|    |  _/ _ \\ V /
 |_|\_\\___/|___|___|   |_|/_/ \_\|_|
EOF
  printf '%s' "$C_RESET"
  printf '   %s\n   %s\n\n' "${C_BOLD}Khee Pay V4${C_RESET} v${KHEE_VERSION}  ${C_DIM}(proyecto: ${PROJECT})${C_RESET}" "$KHEE_TAGLINE"
}

# ---------- entrada del usuario ----------
# Sin tty o con --yes se usan los valores por defecto (nunca se queda esperando).
is_interactive() { [ "$ASSUME_YES" != 1 ] && [ -t 0 ]; }

ask() { # ask "pregunta" "defecto"  -> ANSWER
  local prompt="$1" def="${2:-}" ans=""
  if ! is_interactive; then ANSWER="$def"; return 0; fi
  read -r -p "${prompt}${def:+ [$def]}: " ans || ans=""
  ANSWER="${ans:-$def}"
}

ask_yn() { # ask_yn "pregunta" s|n  -> 0 si sí
  local prompt="$1" def="${2:-s}" ans hint="[S/n]"
  [ "$def" = "n" ] && hint="[s/N]"
  if ! is_interactive; then [ "$def" = "s" ]; return; fi
  read -r -p "$prompt $hint " ans || ans=""
  ans="$(printf '%s' "${ans:-$def}" | tr '[:upper:]' '[:lower:]')"
  case "$ans" in s|si|sí|y|yes) return 0 ;; *) return 1 ;; esac
}

read_secret() { # read_secret "etiqueta" NOMBRE_VAR_ENTORNO -> SECRET_VAL (entrada oculta)
  SECRET_VAL="${!2:-}"
  if [ -z "$SECRET_VAL" ] && is_interactive; then
    read -r -s -p "$1 (oculto, Enter para omitir): " SECRET_VAL || SECRET_VAL=""
    echo
  fi
}

pause() { is_interactive && { read -r -p "Enter para continuar..." _ || true; }; return 0; }

# ---------- ejecución con --dry-run ----------
run() {
  if [ "$DRY_RUN" = 1 ]; then dim "[dry-run] + $*"; return 0; fi
  "$@"
}

dc() { docker compose -p "$PROJECT" "$@"; }

# ---------- archivos .env (sin imprimir valores) ----------
get_kv() { # get_kv archivo CLAVE -> valor (último) o vacío
  if [ "$DRY_RUN" = 1 ]; then # en --dry-run lo "escrito" se recuerda en memoria
    local shadow="DRYKV_$2"
    if [ -n "${!shadow:-}" ]; then printf '%s\n' "${!shadow}"; return 0; fi
  fi
  [ -f "$1" ] || return 0
  awk -v k="$2" 'index($0, k "=") == 1 { v = substr($0, length(k) + 2) } END { print v }' "$1"
}

set_kv() { # set_kv archivo CLAVE valor  (reemplaza o añade; chmod 600; nunca muestra el valor)
  local file="$1" key="$2" value="$3" tmp
  [[ "$key" =~ ^[A-Za-z_][A-Za-z0-9_]*$ ]] || die "Nombre de variable inválido: $key"
  case "$value" in
    *$'\n'*|*$'\r'*) die "El valor de $key contiene saltos de línea (posible inyección en $file)." ;;
    =*) die "El valor de $key no puede empezar con '=' ." ;;
  esac
  if [ "$DRY_RUN" = 1 ]; then
    printf -v "DRYKV_${key}" '%s' "$value"
    case "$key" in
      *SECRET*|*PASSWORD*|*KEY*) dim "[dry-run] ${file}: ${key}=<oculto>" ;;
      *) dim "[dry-run] ${file}: ${key}=${value}" ;;
    esac
    return 0
  fi
  [ -f "$file" ] || { : > "$file"; chmod 600 "$file"; }
  tmp="$(mktemp "${file}.XXXXXX")"
  KV_KEY="$key" KV_VAL="$value" awk '
    BEGIN { k = ENVIRON["KV_KEY"]; v = ENVIRON["KV_VAL"]; done = 0 }
    index($0, k "=") == 1 { if (!done) { print k "=" v; done = 1 } ; next }
    { print }
    END { if (!done) print k "=" v }' "$file" > "$tmp"
  chmod 600 "$tmp"
  mv "$tmp" "$file"
}

is_placeholder() { # vacío o valor de ejemplo
  case "$1" in ""|cambia-esto*|*TU_PASSWORD*|CAMBIA*) return 0 ;; *) return 1 ;; esac
}

has_value() { local v; v="$(get_kv "$1" "$2")"; ! is_placeholder "$v"; }

gen_hex() { openssl rand -hex "$1"; }
# Fernet: 32 bytes aleatorios en base64 urlsafe (44 caracteres con relleno "=")
gen_fernet() { openssl rand 32 | openssl base64 -A | tr '+/' '-_'; }

# ---------- comprobaciones previas ----------
preflight() {
  heading "Comprobando requisitos"
  local missing=0
  command -v docker >/dev/null 2>&1 || { err "Falta docker. En Ubuntu limpio ejecuta ./khee.sh host; si no, instala: https://docs.docker.com/engine/install/"; missing=1; }
  if [ "$missing" = 0 ]; then
    local cv
    cv="$(docker compose version --short 2>/dev/null || true)"
    case "$cv" in
      ""|0.*|1.*) err "Falta Docker Compose v2 (docker compose). Versión detectada: ${cv:-ninguna}"; missing=1 ;;
      *) ok "docker compose ${cv}" ;;
    esac
    docker info >/dev/null 2>&1 || { err "No puedo hablar con el daemon de Docker (¿está corriendo? ¿tu usuario está en el grupo docker?)"; missing=1; }
  fi
  command -v curl >/dev/null 2>&1 || { err "Falta curl."; missing=1; }
  command -v openssl >/dev/null 2>&1 || { err "Falta openssl."; missing=1; }
  [ "$missing" = 0 ] || die "Instala lo que falta y vuelve a ejecutar."
  ok "docker, compose v2, curl y openssl disponibles"
}

# ---------- .env y secretos ----------
ensure_env_files() {
  heading "Archivos de configuración"
  local f src
  for pair in "$ENV_FILE:.env.example" "$API_ENV_FILE:backend/.env.example"; do
    f="${pair%%:*}"; src="${pair#*:}"
    if [ -f "$f" ]; then
      ok "$f ya existe (se conserva; solo se rellena lo que falte)"
    else
      [ -f "$src" ] || die "Falta la plantilla $src"
      if [ "$DRY_RUN" = 1 ]; then dim "[dry-run] cp $src $f (chmod 600)"; else
        ( umask 077; cp "$src" "$f" ); chmod 600 "$f"
        ok "$f creado desde $src (chmod 600)"
      fi
    fi
  done
  set_kv "$ENV_FILE" HOST_UID "$(id -u)"
  set_kv "$ENV_FILE" HOST_GID "$(id -g)"
}

ensure_secrets() {
  heading "Secretos"
  local regen=0
  if [ "$OPT_REGEN" = 1 ]; then
    warn "Regenerar POSTGRES_PASSWORD rompe una base de datos ya creada, y regenerar CLABE_ENCRYPTION_KEY"
    warn "deja ilegibles las CLABEs/llaves cifradas. Solo hazlo en una instalación nueva."
    ask_yn "¿Regenerar TODOS los secretos?" n && regen=1
  fi
  ensure_secret "$ENV_FILE" POSTGRES_PASSWORD "$regen" "$(gen_hex 24)"
  ensure_secret "$API_ENV_FILE" JWT_SECRET "$regen" "$(gen_hex 32)"
  ensure_secret "$API_ENV_FILE" CLABE_ENCRYPTION_KEY "$regen" "$(gen_fernet)"
}

ensure_secret() { # archivo clave regenerar nuevo_valor
  if [ "$3" = 1 ] || ! has_value "$1" "$2"; then
    set_kv "$1" "$2" "$4"
    ok "$2 generado en $1"
  else
    ok "$2 ya definido (se conserva)"
  fi
}

# ---------- archivos Compose y perfiles según el modo ----------
ensure_local_override() { # recrea docker-compose.local.yml si falta (p. ej. clon que lo ignora)
  [ -f docker-compose.local.yml ] && return 0
  [ "$DRY_RUN" != 1 ] || return 0
  cat > docker-compose.local.yml <<'EOF_LOCAL'
# Override "solo local": publica la web SOLO en loopback (127.0.0.1). Nada queda expuesto a la red.
services:
  web:
    ports:
      - "127.0.0.1:${KHEE_LOCAL_PORT:-8180}:80"
EOF_LOCAL
}

refresh_compose_env() {
  local mode files="docker-compose.yml" profiles=""
  mode="${MODE:-$(get_kv "$ENV_FILE" KHEE_MODE)}"
  case "$mode" in
    local|proxy) ensure_local_override; files="$files:docker-compose.local.yml" ;;
  esac
  [ -f docker-compose.override.yml ] && files="$files:docker-compose.override.yml"
  case "$mode" in
    tunnel) profiles="tunnel" ;;
    quick) profiles="quicktunnel" ;;
  esac
  set_kv "$ENV_FILE" COMPOSE_FILE "$files"
  set_kv "$ENV_FILE" COMPOSE_PROFILES "$profiles"
}

# ---------- subredes Docker (error "address pools fully subnetted") ----------
valid_cidr() {
  local cidr="$1" ip prefix a b c d
  [[ "$cidr" =~ ^([0-9]{1,3}\.){3}[0-9]{1,3}/[0-9]{1,2}$ ]] || return 1
  ip="${cidr%/*}"; prefix="${cidr#*/}"
  IFS=. read -r a b c d <<<"$ip"
  for o in "$a" "$b" "$c" "$d"; do [ "$o" -le 255 ] || return 1; done
  [ "$prefix" -ge 8 ] && [ "$prefix" -le 29 ]
}

ip_to_int() { local a b c d; IFS=. read -r a b c d <<<"$1"; echo $(( (a << 24) + (b << 16) + (c << 8) + d )); }

cidr_overlap() { # cidr cidr -> 0 si se solapan
  local ai bi ap bp m mask
  ai="$(ip_to_int "${1%/*}")"; bi="$(ip_to_int "${2%/*}")"
  ap="${1#*/}"; bp="${2#*/}"
  m=$(( ap < bp ? ap : bp ))
  mask=$(( (0xFFFFFFFF << (32 - m)) & 0xFFFFFFFF ))
  [ $(( ai & mask )) -eq $(( bi & mask )) ]
}

used_subnets() { # subredes IPv4 de redes Docker y rutas del host
  local id
  for id in $(docker network ls -q 2>/dev/null); do
    docker network inspect -f '{{range .IPAM.Config}}{{println .Subnet}}{{end}}' "$id" 2>/dev/null || true
  done
  if command -v ip >/dev/null 2>&1; then ip -4 route 2>/dev/null | awk '$1 ~ /^[0-9]+\.[0-9.]+\/[0-9]+$/ { print $1 }'; fi
}

subnet_conflict() { # cidr -> imprime la subred con la que choca; 0 si choca
  local cidr="$1" used
  while read -r used; do
    [[ "$used" =~ ^[0-9.]+/[0-9]+$ ]] || continue
    if cidr_overlap "$cidr" "$used"; then echo "$used"; return 0; fi
  done < <(used_subnets)
  return 1
}

suggest_free_subnet() {
  local n cand
  for n in $(seq 0 255); do
    cand="10.214.${n}.0/24"
    subnet_conflict "$cand" >/dev/null || { echo "$cand"; return 0; }
  done
  return 1
}

handle_subnet_error() { # ofrece crear docker-compose.override.yml; 0 si se creó
  warn "Docker se quedó sin subredes libres para la red del proyecto (${SUBNET_ERROR_PATTERN})."
  info "Solución: fijar una subred propia para la red 'default' en docker-compose.override.yml (ignorado por git)."
  local def="${OPT_SUBNET:-}" cidr clash
  [ -n "$def" ] || def="$(suggest_free_subnet || echo "$SUGGESTED_SUBNET")"
  ask_yn "¿Crear docker-compose.override.yml con una subred fija?" s || return 1
  ask "Subred (CIDR) libre" "$def"; cidr="$ANSWER"
  valid_cidr "$cidr" || { err "CIDR inválido: $cidr (ejemplo: ${SUGGESTED_SUBNET})"; return 1; }
  if clash="$(subnet_conflict "$cidr")"; then err "$cidr choca con una subred existente ($clash)."; return 1; fi
  write_subnet_override "$cidr"
}

write_subnet_override() {
  local cidr="$1"
  valid_cidr "$cidr" || die "CIDR inválido: $cidr"
  if [ "$DRY_RUN" = 1 ]; then dim "[dry-run] escribiría docker-compose.override.yml con subred $cidr"; return 0; fi
  if [ -f docker-compose.override.yml ] && ! ask_yn "docker-compose.override.yml ya existe. ¿Sobrescribir?" n; then return 1; fi
  cat > docker-compose.override.yml <<EOF
# Generado por khee.sh (ignorado por git). Subred fija para evitar el error
# "all predefined address pools have been fully subnetted".
networks:
  default:
    ipam:
      config:
        - subnet: ${cidr}
EOF
  ok "docker-compose.override.yml creado con la subred $cidr"
  refresh_compose_env
}

# ---------- arranque y salud ----------
compose_up() { # reintenta una vez si hay que fijar la subred
  local log rc=0 attempt
  log="$(mktemp)"
  for attempt in 1 2; do
    rc=0
    dc up -d --build 2>&1 | tee "$log" || rc=$?
    [ "$rc" -eq 0 ] && break
    if [ "$attempt" = 1 ] && grep -q "$SUBNET_ERROR_PATTERN" "$log"; then
      handle_subnet_error && continue
    fi
    break
  done
  rm -f "$log"
  return "$rc"
}

service_health() { # -> healthy|unhealthy|starting|running|missing
  local cid
  cid="$(dc ps -q "$1" 2>/dev/null | head -1)"
  [ -n "$cid" ] || { echo missing; return 0; }
  docker inspect -f '{{if .State.Health}}{{.State.Health.Status}}{{else}}{{.State.Status}}{{end}}' "$cid" 2>/dev/null || echo missing
}

wait_healthy() { # servicio [segundos]
  local svc="$1" limit="${2:-$HEALTH_TIMEOUT_SECONDS}" waited=0 st
  while [ "$waited" -lt "$limit" ]; do
    st="$(service_health "$svc")"
    case "$st" in healthy|running) ok "$svc: $st"; return 0 ;; esac
    sleep 3; waited=$(( waited + 3 ))
  done
  err "$svc no llegó a estado sano en ${limit}s (último: ${st:-?}). Revisa: ./khee.sh logs $svc"
  return 1
}

start_stack() {
  heading "Construyendo y arrancando"
  if [ "$DRY_RUN" = 1 ]; then dim "[dry-run] + docker compose -p $PROJECT up -d --build"; return 0; fi
  compose_up || die "docker compose up falló."
  wait_healthy db; wait_healthy api; wait_healthy web
}

# ---------- URL de webhook ----------
public_url() { get_kv "$ENV_FILE" PUBLIC_BASE_URL; }
webhook_url() { echo "$(public_url)/api/webhooks/plug-and-play"; }

show_webhook_url() {
  local url mode
  url="$(webhook_url)"; mode="$(get_kv "$ENV_FILE" KHEE_MODE)"
  heading "Webhook compartido de pey (plug and play)"
  printf '  Regístralo en pey: Desarrollador > engrane > Webhook\n\n'
  printf '      %s\n\n' "${C_BOLD}${url}${C_RESET}"
  case "$mode" in
    local) warn "Modo solo local: pey no puede alcanzar 127.0.0.1. Usa un túnel o tu proxy para recibir webhooks." ;;
    quick) warn "Túnel rápido: la URL cambia al reiniciar el túnel (tendrás que volver a registrarla)." ;;
  esac
}

# ---------- advertencia de modo prueba (plug and play / CLABE de prueba) ----------
NO_REFUND_TEXT="SOLO PARA VALIDAR LA PLATAFORMA. Los cobros con la CLABE de prueba de pey son REALES y el dinero NO SE REEMBOLSA. Cobra solo centavos. Para uso real configura tu propia CLABE."

red_box() { # caja roja y en negritas; sin color: prefijo "[!] ADVERTENCIA"
  if [ -n "$C_RED" ]; then
    printf '\n%s\n' "${C_RED}${C_BOLD}+------------------------------------------------------------------+${C_RESET}"
    printf '%s\n' "$NO_REFUND_TEXT" | fold -s -w 62 | while IFS= read -r line; do
      printf '%s\n' "${C_RED}${C_BOLD}| $(printf '%-64s' "$line") |${C_RESET}"
    done
    printf '%s\n\n' "${C_RED}${C_BOLD}+------------------------------------------------------------------+${C_RESET}"
  else
    printf '\n[!] ADVERTENCIA\n[!] %s\n\n' "$NO_REFUND_TEXT" >&2
  fi
}

# Hay modo prueba cuando alguna variable PLUG_PLAY_* de credenciales está definida.
pp_active() {
  has_value "$API_ENV_FILE" PLUG_PLAY_PEY_API_KEY || has_value "$API_ENV_FILE" PLUG_PLAY_WEBHOOK_SECRET \
    || has_value "$API_ENV_FILE" PLUG_PLAY_BANK_ACCOUNT_ID
}

test_mode_line() { # línea roja corta para status/doctor
  pp_active || return 0
  if [ -n "$C_RED" ]; then printf '%s\n' "${C_RED}${C_BOLD}MODO PRUEBA ACTIVO: los pagos no se reembolsan${C_RESET}"
  else printf '[!] MODO PRUEBA ACTIVO: los pagos no se reembolsan\n'; fi
}

# 0 si el usuario aceptó; 1 si se omite plug and play (sin romper la instalación)
confirm_no_refund() {
  red_box
  if [ "$OPT_ACCEPT_NO_REFUND" = 1 ]; then ok "Aceptado con --accept-no-refund"; return 0; fi
  if is_interactive; then
    local typed=""
    read -r -p "Escribe ENTIENDO para continuar con plug and play (otra cosa lo omite): " typed || typed=""
    [ "$typed" = "ENTIENDO" ] && return 0
    warn "No se escribió ENTIENDO: se omite plug and play. Puedes hacerlo luego con ./khee.sh pey"
    return 1
  fi
  warn "Plug and play omitido: sin confirmación interactiva hace falta --accept-no-refund."
  return 1
}

# ---------- IA opcional (OpenRouter) ----------
# Sin llave, Khee funciona completo: el agente de IA simplemente queda desactivado.
configure_ai() {
  heading "IA opcional (OpenRouter)"
  [ -f "$API_ENV_FILE" ] || [ "$DRY_RUN" = 1 ] || die "Falta $API_ENV_FILE (ejecuta ./khee.sh install)."
  if [ -n "$(get_kv "$API_ENV_FILE" OPENROUTER_API_KEY)" ] && [ -z "${KHEE_OPENROUTER_API_KEY:-}" ]; then
    ok "OpenRouter ya configurado (se conserva)"; return 0
  fi
  if [ -z "${KHEE_OPENROUTER_API_KEY:-}" ]; then
    is_interactive || { echo "  IA desactivada: no hay llave de OpenRouter (Khee funciona sin IA)."; return 0; }
    ask_yn "¿Activar el agente de IA con OpenRouter? (opcional)" n || { echo "  IA desactivada: Khee funciona sin IA."; return 0; }
  fi
  read_secret "Llave de OpenRouter (sk-or-v1-...)" KHEE_OPENROUTER_API_KEY
  if [ -z "$SECRET_VAL" ]; then echo "  IA desactivada: no se ingresó llave."; return 0; fi
  [[ "$SECRET_VAL" == sk-or-v1-* ]] || die "La llave de OpenRouter debe empezar con sk-or-v1-"
  set_kv "$API_ENV_FILE" OPENROUTER_API_KEY "$SECRET_VAL"
  unset SECRET_VAL
  ok "OPENROUTER_API_KEY guardada en backend/.env (no se muestra)"
}

# ---------- configuración de pey / plug and play ----------
configure_pey() {
  heading "pey"
  [ -f "$API_ENV_FILE" ] || [ "$DRY_RUN" = 1 ] || die "Falta $API_ENV_FILE (ejecuta ./khee.sh install)."
  local cur pm signup maxamt bank do_pp=0
  cur="$(get_kv "$API_ENV_FILE" PEY_MODE)"
  pm="${OPT_PEY_MODE:-}"
  if [ -z "$pm" ]; then ask "PEY_MODE (mock = simulado sin dinero, live = pey real)" "${cur:-mock}"; pm="$ANSWER"; fi
  case "$pm" in live|mock) ;; *) die "PEY_MODE debe ser live o mock (recibí '$pm')." ;; esac
  set_kv "$API_ENV_FILE" PEY_MODE "$pm"
  ok "PEY_MODE=$pm"

  signup="${OPT_SIGNUP:-}"
  if [ -z "$signup" ]; then cur="$(get_kv "$API_ENV_FILE" SIGNUP_MODE)"; ask "SIGNUP_MODE (open = cualquiera se registra, closed = solo tú)" "${cur:-open}"; signup="$ANSWER"; fi
  case "$signup" in open|closed) ;; *) die "SIGNUP_MODE debe ser open o closed (recibí '$signup')." ;; esac
  set_kv "$API_ENV_FILE" SIGNUP_MODE "$signup"
  ok "SIGNUP_MODE=$signup"

  # Cuenta compartida de pey retirada (cláusula 4.3 de los Términos del API): no se ofrece en el instalador.

  maxamt="${OPT_MAX_AMOUNT:-$(get_kv "$API_ENV_FILE" PLUG_PLAY_MAX_AMOUNT)}"
  [ -n "$maxamt" ] || maxamt="$DEFAULT_PLUG_PLAY_MAX_AMOUNT"
  if [ -z "$OPT_MAX_AMOUNT" ] && [ "$do_pp" = 1 ]; then ask "PLUG_PLAY_MAX_AMOUNT (MXN máximo por cobro)" "$maxamt"; maxamt="$ANSWER"; fi
  [[ "$maxamt" =~ ^[0-9]+(\.[0-9]{1,2})?$ ]] || die "PLUG_PLAY_MAX_AMOUNT inválido: '$maxamt' (ejemplo: 1)"
  set_kv "$API_ENV_FILE" PLUG_PLAY_MAX_AMOUNT "$maxamt"

  show_webhook_url
}

configure_plug_play() {
  local key secret bank
  read_secret "API key de pey de PRUEBA" KHEE_PEY_API_KEY; key="$SECRET_VAL"
  if [ -n "$key" ]; then
    [[ "$key" =~ ^[^[:space:]]+$ ]] || die "La API key no puede contener espacios ni saltos de línea."
    if [[ "$key" == sk_live_* ]]; then
      warn "Esa llave parece de PRODUCCIÓN (sk_live_). Plug and play debe usar una llave de PRUEBA."
      ask_yn "¿Usarla de todos modos?" n || key=""
    fi
    if [ -n "$key" ]; then set_kv "$API_ENV_FILE" PLUG_PLAY_PEY_API_KEY "$key"; ok "PLUG_PLAY_PEY_API_KEY guardada (chmod 600)"; fi
  fi
  read_secret "Secreto whsec_ del webhook compartido" KHEE_PEY_WEBHOOK_SECRET; secret="$SECRET_VAL"
  if [ -n "$secret" ]; then
    [[ "$secret" =~ ^whsec_[A-Za-z0-9+/=]{16,}$ ]] || die "El secreto del webhook debe tener la forma whsec_... (copia el valor completo de pey)."
    set_kv "$API_ENV_FILE" PLUG_PLAY_WEBHOOK_SECRET "$secret"; ok "PLUG_PLAY_WEBHOOK_SECRET guardado"
  fi
  bank="${OPT_BANK_ID:-${KHEE_PEY_BANK_ACCOUNT_ID:-}}"
  if [ -z "$bank" ]; then ask "Bank account id de pey (opcional)" ""; bank="$ANSWER"; fi
  [ -z "$bank" ] || { [[ "$bank" =~ ^[A-Za-z0-9_-]+$ ]] || die "Bank account id inválido."; set_kv "$API_ENV_FILE" PLUG_PLAY_BANK_ACCOUNT_ID "$bank"; ok "PLUG_PLAY_BANK_ACCOUNT_ID guardado"; }
}

# ---------- Cloudflare: ejecución (binario local o imagen oficial) ----------
cf_prepare() {
  if [ "$DRY_RUN" != 1 ]; then
    ( umask 077; mkdir -p "$CF_STATE/.cloudflared" )
    chmod 700 "$CF_STATE" "$CF_STATE/.cloudflared"
    [ -f "$CF_STATE/.gitignore" ] || printf '*\n!.gitignore\n' > "$CF_STATE/.gitignore"
  fi
  if command -v cloudflared >/dev/null 2>&1 && [ "${KHEE_CF_FORCE_DOCKER:-0}" != 1 ]; then
    CF_RUNNER="local"; CF_IN="$CF_STATE"
    info "Usando cloudflared local (HOME aislado en deploy/cloudflared/.state; no toca ~/.cloudflared)"
  else
    CF_RUNNER="docker"; CF_IN="/cf"
    info "Usando la imagen oficial $CLOUDFLARED_IMAGE (UID $(id -u))"
  fi
}

cf() { # cloudflared con estado propio de V4
  if [ "$CF_RUNNER" = "local" ]; then
    HOME="$CF_STATE" cloudflared "$@"
  else
    docker run --rm -u "$(id -u):$(id -g)" -e HOME=/cf -v "$CF_STATE:/cf" "$CLOUDFLARED_IMAGE" "$@"
  fi
}

cf_with_config() { # cf_with_config /ruta/config.yml args... (monta el config del repo, solo lectura)
  local cfg="$1"; shift
  if [ "$CF_RUNNER" = "local" ]; then
    cloudflared tunnel --config "$cfg" "$@"
  else
    docker run --rm -u "$(id -u):$(id -g)" -v "$cfg:/etc/cloudflared/config.yml:ro" "$CLOUDFLARED_IMAGE" \
      tunnel --config /etc/cloudflared/config.yml "$@"
  fi
}

slugify() { printf '%s' "$1" | tr '[:upper:]' '[:lower:]' | sed -e 's/[^a-z0-9]/-/g' -e 's/--*/-/g' -e 's/^-//' -e 's/-$//'; }

valid_hostname() { [[ "$1" =~ ^([a-z0-9]([a-z0-9-]*[a-z0-9])?\.)+[a-z]{2,}$ ]]; }

UUID_RE='[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}'

cf_login() {
  local cert="$CF_STATE/.cloudflared/cert.pem"
  if [ ! -f "$cert" ] && [ "${ARGS[0]:-}" = domain ] && [ "$OPT_RELOGIN" != 1 ]; then
    die "Falta el certificado de Cloudflare (se borra por seguridad tras instalar). Repite con: ./khee.sh domain --relogin"
  fi
  if [ -f "$cert" ] && [ "$OPT_RELOGIN" != 1 ]; then
    ok "Ya hay autorización de Cloudflare en deploy/cloudflared/.state (usa --relogin para repetirla)"
    return 0
  fi
  heading "Autorizar en Cloudflare"
  info "Se mostrará una URL de Cloudflare: ábrela en tu navegador, elige la ZONA (dominio) y autoriza."
  info "El certificado se guarda solo en deploy/cloudflared/.state (chmod 700)."
  cf tunnel login || die "tunnel login falló."
  [ -f "$cert" ] || die "No apareció cert.pem tras el login; repite con --relogin."
  chmod 600 "$cert"
  ok "Cloudflare autorizado"
}

cf_find_or_create_tunnel() { # nombre -> TUNNEL_ID
  local name="$1" out id
  out="$(cf tunnel list --name "$name" -o json 2>/dev/null || true)"
  id="$(printf '%s' "$out" | grep -oE "$UUID_RE" | head -1 || true)"
  if [ -n "$id" ]; then
    [ -f "$CF_STATE/.cloudflared/$id.json" ] || die "El túnel '$name' ($id) ya existe en tu cuenta pero no tengo sus credenciales aquí. Bórralo con 'cloudflared tunnel delete' o usa otro hostname."
    ok "Reutilizando el túnel existente $name ($id)"
  else
    out="$(cf tunnel create "$name" 2>&1)" || { err "$out"; die "tunnel create falló."; }
    id="$(printf '%s' "$out" | grep -oE "$UUID_RE" | head -1 || true)"
    [ -n "$id" ] || { err "$out"; die "No pude leer el ID del túnel creado."; }
    ok "Túnel creado: $name ($id)"
  fi
  [ -f "$CF_STATE/.cloudflared/$id.json" ] || die "No encuentro las credenciales $id.json en deploy/cloudflared/.state."
  TUNNEL_ID="$id"
  rm -f "$CF_STATE/credentials.json"
  cp "$CF_STATE/.cloudflared/$id.json" "$CF_STATE/credentials.json"
  chmod 400 "$CF_STATE/credentials.json"
}

# LECCIÓN V3: `route dns <nombre>` usa el `tunnel:` del config por defecto y puede apuntar al túnel
# equivocado. Aquí se usa un config temporal con el ID de ESTE túnel y se verifica la salida.
cf_route_dns() { # id host
  local id="$1" host="$2" tmp="$CF_STATE/route-$1.yml" out current
  current="$(dns_cname "$host")"
  if [ -n "$current" ] && [ "$current" != "$id.cfargotunnel.com" ]; then
    warn "$host ya tiene un CNAME que apunta a: $current"
    warn "Se sobrescribirá para apuntar a $id.cfargotunnel.com (puedes dejar fuera de línea otro servicio)."
    if [ "$ASSUME_YES" = 1 ]; then
      [ "$OPT_OVERWRITE_DNS" = 1 ] || die "Con --yes hace falta además --overwrite-dns para reemplazar un DNS existente."
    else
      ask_yn "¿Sobrescribir el registro DNS de $host?" n || die "Cancelado: no se tocó el DNS."
    fi
  fi
  printf 'tunnel: %s\ncredentials-file: %s/.cloudflared/%s.json\n' "$id" "$CF_IN" "$id" > "$tmp"
  out="$(cf tunnel --config "$CF_IN/route-$id.yml" route dns --overwrite-dns "$id" "$host" 2>&1)" \
    || { rm -f "$tmp"; err "$out"; die "route dns falló. ¿El hostname está dentro de la zona que autorizaste?"; }
  rm -f "$tmp"
  printf '%s\n' "$out" | sed 's/^/    /'
  grep -qF "$id" <<<"$out" || die "cloudflared no confirmó el ID $id en el registro DNS: NO sigas, revisa el CNAME en el panel de Cloudflare."
  ok "DNS registrado: $host -> $id.cfargotunnel.com"
}

dns_cname() { # host -> CNAME público (vacío si no hay o si dig no existe)
  command -v dig >/dev/null 2>&1 || return 0
  dig +short CNAME "$1" @1.1.1.1 2>/dev/null | head -1 | sed 's/\.$//' || true
}

# Un CNAME proxied de Cloudflare suele ocultarse tras A/AAAA; solo un CNAME a OTRO túnel es error.
cf_verify_dns() { # id host
  local id="$1" host="$2" cname
  command -v dig >/dev/null 2>&1 || { warn "dig no está instalado: omito la verificación pública de DNS."; return 0; }
  for _ in 1 2 3 4 5; do
    cname="$(dns_cname "$host")"
    [ -n "$cname" ] && break
    sleep 2
  done
  case "$cname" in
    "$id.cfargotunnel.com") ok "dig: $host -> $cname (correcto)" ;;
    "") warn "dig no muestra CNAME para $host (normal si el registro está proxied). Verifico de extremo a extremo al arrancar." ;;
    *.cfargotunnel.com) die "El CNAME de $host apunta a OTRO túnel ($cname) en vez de $id. Corrígelo en el panel DNS de Cloudflare." ;;
    *) warn "El CNAME de $host es $cname (esperado $id.cfargotunnel.com). Si el hostname quedó fuera de tu zona, revísalo." ;;
  esac
}

cf_write_config() { # id host www(0|1)
  local id="$1" host="$2" www="$3" out="$CF_DIR/config.yml"
  [ -f "$CF_DIR/config.yml.example" ] || die "Falta deploy/cloudflared/config.yml.example"
  if [ "$www" = 1 ]; then
    sed -e "s/TUNNEL_ID/$id/g" -e "s/HOSTNAME/$host/g" -e 's/ #@www$//' "$CF_DIR/config.yml.example" > "$out.tmp"
  else
    sed -e "s/TUNNEL_ID/$id/g" -e "s/HOSTNAME/$host/g" -e '/#@www$/d' "$CF_DIR/config.yml.example" > "$out.tmp"
  fi
  chmod 600 "$out.tmp"; mv "$out.tmp" "$out"
  ok "deploy/cloudflared/config.yml generado (protocol http2)"
}

cf_validate_config() { # host
  local host="$1" url rule
  cf_with_config "$CF_DIR/config.yml" ingress validate || die "ingress validate falló: revisa deploy/cloudflared/config.yml"
  ok "ingress validate correcto"
  for url in "https://$host/api/webhooks/plug-and-play" "https://$host/api/health" "https://$host/v1/charges" "https://$host/login.php"; do
    rule="$(cf_with_config "$CF_DIR/config.yml" ingress rule "$url" 2>&1 || true)"
    printf '    %-52s -> %s\n' "$url" "$(printf '%s' "$rule" | grep -oE 'http://(api:8000|web:80)' | head -1)"
  done
}

setup_tunnel() { # host www(0|1)
  local host="$1" www="$2" name
  heading "Cloudflare Tunnel para $host"
  if [ "$DRY_RUN" = 1 ]; then
    cf_prepare
    dim "[dry-run] cloudflared tunnel login -> cert en deploy/cloudflared/.state"
    dim "[dry-run] tunnel create khee-pay-$(slugify "$host")"
    dim "[dry-run] cloudflared tunnel --config <tmp con tunnel: ID> route dns --overwrite-dns <ID> $host"
    dim "[dry-run] generar deploy/cloudflared/config.yml (www=$www) y ingress validate"
    TUNNEL_ID="<TUNNEL_ID>"
    return 0
  fi
  cf_prepare
  cf_login
  name="khee-pay-$(slugify "$host")"
  cf_find_or_create_tunnel "$name"
  cf_route_dns "$TUNNEL_ID" "$host"
  cf_verify_dns "$TUNNEL_ID" "$host"
  if [ "$www" = 1 ]; then cf_route_dns "$TUNNEL_ID" "www.$host"; fi
  cf_write_config "$TUNNEL_ID" "$host" "$www"
  cf_validate_config "$host"
  cf_offer_cert_removal
}

cf_offer_cert_removal() {
  local cert="$CF_STATE/.cloudflared/cert.pem"
  [ -f "$cert" ] || return 0
  warn "cert.pem da control DNS y de túneles sobre TODA la zona de Cloudflare. Ya no se necesita para operar el túnel."
  if ask_yn "¿Borrar cert.pem ahora? (para cambiar de dominio después usarás --relogin)" s; then
    rm -f "$cert"; ok "cert.pem eliminado de deploy/cloudflared/.state"
  else
    warn "cert.pem conservado (chmod 600). Bórralo cuando termines: rm deploy/cloudflared/.state/.cloudflared/cert.pem"
  fi
}

# ---------- túnel rápido ----------
quick_url_from_logs() {
  dc logs --no-log-prefix quicktunnel 2>&1 | grep -oE 'https://[a-z0-9-]+\.trycloudflare\.com' | grep -v '^https://api\.' | tail -1 || true
}

capture_quick_url() {
  heading "Túnel rápido (trycloudflare)"
  if [ "$DRY_RUN" = 1 ]; then dim "[dry-run] leería la URL https://*.trycloudflare.com del log de quicktunnel"; return 0; fi
  local waited=0 url=""
  while [ "$waited" -lt "$QUICK_URL_TIMEOUT_SECONDS" ]; do
    url="$(quick_url_from_logs)"
    [ -n "$url" ] && break
    sleep 3; waited=$(( waited + 3 ))
  done
  [ -n "$url" ] || die "No encontré la URL del túnel rápido en ${QUICK_URL_TIMEOUT_SECONDS}s. Revisa: ./khee.sh logs quicktunnel"
  set_kv "$ENV_FILE" PUBLIC_BASE_URL "$url"
  ok "PUBLIC_BASE_URL=$url"
  warn "Esta URL CAMBIA cada vez que se reinicie el contenedor quicktunnel; repite './khee.sh install --mode quick' para refrescarla."
  info "Recreando la API con la nueva URL..."
  dc up -d api >/dev/null
  wait_healthy api
}

# ---------- elección del modo de acceso ----------
normalize_mode() {
  case "$(printf '%s' "$1" | tr '[:upper:]' '[:lower:]')" in
    a|local|1) echo local ;;
    b|tunnel|dominio|2) echo tunnel ;;
    c|proxy|sin-tunel|3) echo proxy ;;
    d|quick|rapido|4) echo quick ;;
    *) echo "" ;;
  esac
}

pick_mode() { # -> MODE
  local cur choice
  cur="$(get_kv "$ENV_FILE" KHEE_MODE)"
  MODE="$(normalize_mode "${OPT_MODE:-}")"
  [ -z "${OPT_MODE:-}" ] || [ -n "$MODE" ] || die "--mode inválido: '$OPT_MODE' (local|tunnel|proxy|quick)"
  [ -z "$MODE" ] || return 0
  if [ -n "$cur" ] && ask_yn "Modo de acceso actual: $cur. ¿Conservarlo?" s; then MODE="$cur"; return 0; fi
  if ! is_interactive; then MODE="${cur:-local}"; return 0; fi
  heading "¿Cómo quieres acceder a Khee Pay?"
  cat <<'EOF'
  a) Solo local            web en 127.0.0.1:8180 (nada expuesto a la red)
  b) Dominio propio        con Cloudflare Tunnel (HTTPS, cuenta Cloudflare gratis)
  c) Sin túnel             lo pongo yo detrás de mi proxy (nginx, Caddy, Traefik...)
  d) Túnel rápido          gratis, sin cuenta, URL https://*.trycloudflare.com que cambia
EOF
  ask "Elige a/b/c/d" "a"; choice="$ANSWER"
  MODE="$(normalize_mode "$choice")"
  [ -n "$MODE" ] || die "Opción inválida: $choice"
}

apply_mode() {
  local port host www=0 url
  port="${OPT_PORT:-$(get_kv "$ENV_FILE" KHEE_LOCAL_PORT)}"; port="${port:-$DEFAULT_LOCAL_PORT}"
  [[ "$port" =~ ^[0-9]{2,5}$ ]] || die "Puerto inválido: $port"
  set_kv "$ENV_FILE" KHEE_MODE "$MODE"
  set_kv "$ENV_FILE" KHEE_LOCAL_PORT "$port"
  case "$MODE" in
    local)
      set_kv "$ENV_FILE" KHEE_ENV development
      set_kv "$ENV_FILE" KHEE_BEHIND_PROXY 0
      set_kv "$ENV_FILE" DOMAIN ""
      set_kv "$ENV_FILE" PUBLIC_BASE_URL "http://127.0.0.1:$port"
      ;;
    tunnel)
      ask_hostname; host="$HOSTNAME_VAL"
      case "${OPT_WWW:-}" in 1|yes|si) www=1 ;; 0|no|"") [ -n "${OPT_WWW:-}" ] || { ask_yn "¿Añadir también www.$host?" n && www=1; } ;; esac
      setup_tunnel "$host" "$www"
      set_kv "$ENV_FILE" KHEE_ENV production
      set_kv "$ENV_FILE" KHEE_BEHIND_PROXY 1
      set_kv "$ENV_FILE" DOMAIN "$host"
      set_kv "$ENV_FILE" PUBLIC_BASE_URL "https://$host"
      ;;
    proxy)
      url="${OPT_HOSTNAME:-}"
      if [ -z "$url" ]; then ask "Hostname público que servirá tu proxy (ej. pay.midominio.com)" ""; url="$ANSWER"; fi
      url="${url#https://}"; url="${url%/}"
      valid_hostname "$url" || die "Hostname inválido: '$url'"
      set_kv "$ENV_FILE" KHEE_ENV production
      set_kv "$ENV_FILE" KHEE_BEHIND_PROXY 1
      set_kv "$ENV_FILE" DOMAIN "$url"
      set_kv "$ENV_FILE" PUBLIC_BASE_URL "https://$url"
      info "Tu proxy debe apuntar a http://127.0.0.1:$port (web). Enruta además /api/webhooks/pey/*,"
      info "/api/webhooks/plug-and-play, /api/health y /v1/* a la API (contenedor api:8000)."
      ;;
    quick)
      set_kv "$ENV_FILE" KHEE_ENV production
      set_kv "$ENV_FILE" KHEE_BEHIND_PROXY 1
      set_kv "$ENV_FILE" DOMAIN ""
      set_kv "$ENV_FILE" PUBLIC_BASE_URL "https://pendiente.trycloudflare.com"
      ;;
  esac
  refresh_compose_env
  ok "Modo de acceso: $MODE"
}

ask_hostname() { # -> HOSTNAME_VAL
  local h="${OPT_HOSTNAME:-}"
  if [ -z "$h" ]; then ask "Hostname (subdominio dentro de la zona que vas a autorizar, ej. pay.midominio.com)" ""; h="$ANSWER"; fi
  h="$(printf '%s' "$h" | tr '[:upper:]' '[:lower:]')"; h="${h#https://}"; h="${h%/}"
  valid_hostname "$h" || die "Hostname inválido o vacío: '$h' (usa --hostname pay.midominio.com)"
  HOSTNAME_VAL="$h"
}

# ---------- servidor Ubuntu desde cero (paquetes, Docker, UFW) ----------
# Idempotente: cada paso comprueba antes si ya está hecho. Todo pasa por `run`, así que --dry-run no toca nada.
HOST_PACKAGES=(ca-certificates curl openssl dnsutils ufw docker.io docker-compose-v2)
readonly HOST_HTTP_PORTS=(80 443) # solo en modo proxy (tu propio nginx/Caddy en el host)

is_ubuntu() { [ -r /etc/os-release ] && grep -qx 'ID=ubuntu' /etc/os-release; }

as_root() { # ejecuta con privilegios de administrador (sudo si no eres root)
  if [ "$(id -u)" = 0 ]; then run "$@"; else run sudo "$@"; fi
}

install_host_packages() {
  heading "Paquetes del sistema"
  local pkg missing=()
  for pkg in "${HOST_PACKAGES[@]}"; do
    dpkg -s "$pkg" >/dev/null 2>&1 || missing+=("$pkg")
  done
  if [ "${#missing[@]}" -eq 0 ]; then ok "Paquetes ya instalados (${HOST_PACKAGES[*]})"; return 0; fi
  info "Instalando: ${missing[*]}"
  as_root env DEBIAN_FRONTEND=noninteractive apt-get update -qq
  as_root env DEBIAN_FRONTEND=noninteractive apt-get install -y -qq "${missing[@]}"
  ok "Paquetes instalados"
}

ensure_docker_service() {
  as_root systemctl enable --now docker
  ok "Docker activo y habilitado al arrancar"
}

ensure_docker_group() { # el operador usa khee.sh sin sudo; el grupo docker equivale a root
  local user="${SUDO_USER:-$(id -un)}"
  if [ "$user" = root ]; then ok "Ejecutando como root: no hace falta el grupo docker"; return 0; fi
  case " $(id -nG "$user") " in
    *" docker "*) ok "$user ya está en el grupo docker" ;;
    *) as_root usermod -aG docker "$user"; warn "$user añadido a docker: cierra sesión para aplicarlo." ;;
  esac
  warn "El grupo docker equivale a root. Incluye solo a quien administra este servidor."
}

ssh_ports() { # puertos SSH que deben quedar abiertos antes de activar UFW
  local out="" ports
  if [ -x /usr/sbin/sshd ]; then
    if [ "$(id -u)" = 0 ]; then out="$(/usr/sbin/sshd -T 2>/dev/null || true)"
    else out="$(sudo /usr/sbin/sshd -T 2>/dev/null || true)"; fi
  fi
  ports="$(printf '%s\n' "$out" | awk '$1 == "port" { print $2 }')"
  # SSH_CONNECTION = "ip_cliente puerto_cliente ip_servidor puerto_servidor": el puerto del servidor es el 4.º campo
  if [ -n "${SSH_CONNECTION:-}" ]; then ports="$ports"$'\n'"$(printf '%s' "$SSH_CONNECTION" | awk '{ print $4 }')"; fi
  ports="$(printf '%s\n' "$ports" | grep -E '^[0-9]+$' | sort -un || true)"
  if [ -z "$ports" ] && [ -x /usr/sbin/sshd ]; then
    warn "No pude leer el puerto de sshd: uso 22 para no cortar el acceso remoto."
    ports=22
  fi
  printf '%s\n' "$ports"
}

configure_firewall() {
  heading "Cortafuegos (UFW)"
  local port mode
  mode="$(get_kv "$ENV_FILE" KHEE_MODE)"
  # 1) SSH antes que nada: activar UFW sin esta regla corta el acceso remoto. `limit` frena fuerza bruta.
  while read -r port; do
    [ -n "$port" ] || continue
    as_root ufw limit "${port}/tcp" comment "khee: SSH"
  done < <(ssh_ports)
  # 2) Política por defecto: nada entra; sale todo (los túneles de Cloudflare salen hacia afuera).
  as_root ufw default deny incoming
  as_root ufw default allow outgoing
  # 3) Entrada HTTP(S) solo si tu propio proxy vive en este servidor (modo proxy).
  if [ "$mode" = proxy ]; then
    for port in "${HOST_HTTP_PORTS[@]}"; do as_root ufw allow "${port}/tcp" comment "khee: proxy"; done
  fi
  # 4) Activar (idempotente: si ya está activo no cambia nada).
  as_root ufw --force enable
  ok "UFW activo: entrada denegada por defecto, SSH limitado, salida permitida"
  warn "Docker publica puertos saltándose UFW: publica solo en 127.0.0.1 (ver ./khee.sh doctor)."
}

cmd_host() {
  banner
  if ! is_ubuntu; then
    [ "$DRY_RUN" = 1 ] || die "./khee.sh host está pensado para Ubuntu (usa --dry-run para ver los pasos)."
    warn "Este sistema no es Ubuntu: solo se muestran los pasos."
  fi
  if [ "$DRY_RUN" != 1 ] && [ "$(id -u)" != 0 ] && ! command -v sudo >/dev/null 2>&1; then
    die "Hace falta root o sudo para instalar paquetes y configurar UFW."
  fi
  install_host_packages
  ensure_docker_service
  ensure_docker_group
  configure_firewall
  ok "Servidor preparado. Siguiente: ./khee.sh install"
}

# ---------- resumen ----------
summary() {
  local mode url port
  mode="$(get_kv "$ENV_FILE" KHEE_MODE)"; url="$(public_url)"; port="$(get_kv "$ENV_FILE" KHEE_LOCAL_PORT)"
  heading "Listo"
  printf '  Modo:       %s\n  URL:        %s\n' "$mode" "$url"
  case "$mode" in local|proxy) printf '  Local:      http://127.0.0.1:%s\n' "${port:-$DEFAULT_LOCAL_PORT}" ;; esac
  test_mode_line
  if pp_active; then red_box; fi
  printf '  Siguiente:  ./khee.sh admin     (crear el administrador)\n              ./khee.sh doctor    (diagnóstico)\n'
}

# ---------- comandos ----------
cmd_install() {
  local started=$SECONDS
  banner; [ "$DRY_RUN" != 1 ] || warn "Modo --dry-run: no se escribe ni se ejecuta nada."
  preflight
  ensure_env_files
  ensure_secrets
  pick_mode
  apply_mode
  configure_pey
  configure_ai
  [ "$OPT_NO_START" = 1 ] || start_stack
  if [ "$MODE" = quick ] && [ "$OPT_NO_START" != 1 ]; then capture_quick_url; fi
  if [ "$MODE" = tunnel ] && [ "$OPT_NO_START" != 1 ] && [ "$DRY_RUN" != 1 ]; then check_public_health || true; fi
  summary
  ok "Tiempo de instalación: $(( (SECONDS - started) / 60 )) min $(( (SECONDS - started) % 60 )) s (meta: 5 a 15 min)"
}

check_public_health() {
  local url
  url="$(public_url)/api/health"
  for _ in 1 2 3 4 5 6; do
    if curl -fsS --max-time 8 "$url" >/dev/null 2>&1; then ok "Salud pública correcta: $url"; return 0; fi
    sleep 5
  done
  warn "No responde $url todavía (el DNS o el túnel pueden tardar). Prueba './khee.sh doctor' en un minuto."
  return 1
}

cmd_start()   { run dc up -d; }
cmd_stop()    { run dc stop; }
cmd_restart() { run dc restart; }
cmd_status() {
  banner
  printf '  Modo: %s   URL: %s\n' "$(get_kv "$ENV_FILE" KHEE_MODE)" "$(public_url)"
  test_mode_line
  echo
  dc ps
}
cmd_logs() {
  local svc="${ARGS[1]:-}" follow=()
  [ "$OPT_FOLLOW" = 1 ] && follow=(-f)
  # shellcheck disable=SC2086
  dc logs --tail 200 ${follow[@]+"${follow[@]}"} ${svc:+$svc}
}

cmd_update() {
  banner
  [ -d .git ] || die "Esto no es un clon de git: no puedo actualizar con git pull."
  if [ "$OPT_NO_BACKUP" != 1 ] && [ "$(service_health db)" = "healthy" ]; then cmd_backup; fi
  info "git pull --ff-only"
  run git pull --ff-only
  info "Reconstruyendo y reiniciando (las migraciones corren solas al arrancar la API)"
  if [ "$DRY_RUN" = 1 ]; then dim "[dry-run] + docker compose up -d --build"; return 0; fi
  compose_up || die "docker compose up falló."
  wait_healthy api; wait_healthy web
  ok "Actualizado a $(git rev-parse --short HEAD)"
}

BACKUP_DIR="$ROOT_DIR/backups"
cmd_backup() {
  local file
  [ "$(service_health db)" = "healthy" ] || die "La base de datos no está corriendo (./khee.sh start)."
  file="$BACKUP_DIR/khee-pay-$(date +%Y%m%d-%H%M%S).sql.gz"
  if [ "$DRY_RUN" = 1 ]; then dim "[dry-run] pg_dump khee_pay | gzip > $file"; return 0; fi
  ( umask 077; mkdir -p "$BACKUP_DIR"; [ -f "$BACKUP_DIR/.gitignore" ] || printf '*\n' > "$BACKUP_DIR/.gitignore" )
  if ! ( umask 077; dc exec -T db pg_dump -U khee -d khee_pay | gzip > "$file" ); then
    rm -f "$file"; die "pg_dump falló."
  fi
  gzip -t "$file" || { rm -f "$file"; die "El respaldo quedó corrupto y se eliminó."; }
  chmod 600 "$file"
  ok "Respaldo: ${file#"$ROOT_DIR"/} ($(du -h "$file" | cut -f1))"
}

cmd_restore() {
  local file="${ARGS[1]:-}"
  [ -n "$file" ] || die "Uso: ./khee.sh restore backups/archivo.sql.gz"
  [ -f "$file" ] || die "No existe $file"
  gzip -t "$file" || die "$file no es un gzip válido."
  [ "$(service_health db)" = "healthy" ] || die "La base de datos no está corriendo (./khee.sh start)."
  warn "Esto REEMPLAZA toda la base de datos actual por el contenido de $file."
  if [ "$ASSUME_YES" != 1 ]; then ask_yn "¿Continuar?" n || { info "Cancelado."; return 0; }; fi
  [ "$OPT_NO_BACKUP" = 1 ] || cmd_backup
  [ "$DRY_RUN" != 1 ] || { dim "[dry-run] recrear khee_pay y restaurar $file"; return 0; }
  dc stop api >/dev/null 2>&1 || true
  dc exec -T db psql -U khee -d postgres -v ON_ERROR_STOP=1 -q \
    -c "DROP DATABASE IF EXISTS khee_pay WITH (FORCE)" -c "CREATE DATABASE khee_pay OWNER khee"
  gzip -dc "$file" | dc exec -T db psql -U khee -d khee_pay -v ON_ERROR_STOP=1 -q >/dev/null
  dc up -d api >/dev/null
  wait_healthy api
  ok "Restauración completa desde $file"
}

cmd_domain() {
  banner
  [ -f "$ENV_FILE" ] || die "Primero ejecuta ./khee.sh install"
  preflight
  local host www=0
  MODE="tunnel"; OPT_MODE="tunnel"
  if [ "$(get_kv "$ENV_FILE" KHEE_MODE)" != tunnel ] && ! ask_yn "El modo actual no es 'tunnel'. ¿Cambiar a dominio propio con Cloudflare Tunnel?" s; then return 0; fi
  ask_hostname; host="$HOSTNAME_VAL"
  case "${OPT_WWW:-}" in 1|yes|si) www=1 ;; *) [ -n "${OPT_WWW:-}" ] || { ask_yn "¿Añadir también www.$host?" n && www=1; } ;; esac
  setup_tunnel "$host" "$www"
  set_kv "$ENV_FILE" KHEE_MODE tunnel
  set_kv "$ENV_FILE" KHEE_ENV production
  set_kv "$ENV_FILE" KHEE_BEHIND_PROXY 1
  set_kv "$ENV_FILE" DOMAIN "$host"
  set_kv "$ENV_FILE" PUBLIC_BASE_URL "https://$host"
  refresh_compose_env
  [ "$DRY_RUN" = 1 ] || { compose_up || die "docker compose up falló."; check_public_health || true; }
  show_webhook_url
}

# Tiendas en <slug>.dominio: solo imprime el registro DNS comodín. No cambia nada en Cloudflare.
cmd_subdomains() {
  banner
  [ -f "$ENV_FILE" ] || die "Primero ejecuta ./khee.sh install"
  local host tunnel_id config="$CF_DIR/config.yml"
  host="$(get_kv "$ENV_FILE" DOMAIN)"
  [ -n "$host" ] || die "Las tiendas por subdominio necesitan un dominio propio: ejecuta ./khee.sh domain primero."
  [ -f "$config" ] || die "Falta deploy/cloudflared/config.yml (ejecuta ./khee.sh domain)."
  tunnel_id="$(sed -n 's/^tunnel: //p' "$config" | head -1)"
  [ -n "$tunnel_id" ] || die "No encuentro el TUNNEL_ID en deploy/cloudflared/config.yml."
  if ! grep -qF "hostname: \"*.$host\"" "$config"; then
    warn "deploy/cloudflared/config.yml no tiene la regla comodín *.$host: ejecuta ./khee.sh domain para regenerarlo."
  else
    ok "Regla comodín *.$host presente en config.yml"
  fi
  heading "Registro DNS comodín para las tiendas (panel DNS de Cloudflare, zona $host)"
  printf '  Tipo:     CNAME\n  Nombre:   *\n  Destino:  %s.cfargotunnel.com\n  Proxy:    activado (nube naranja)\n' "$tunnel_id"
  dim "Un registro * no sustituye a los existentes (www, api, etc.), que siguen mandando sus propias reglas."
  dim "Tienda de un negocio con slug 'flor-uno': https://flor-uno.$host (el slug se elige en el panel)."
}

cmd_pey() {
  [ -f "$API_ENV_FILE" ] || die "Primero ejecuta ./khee.sh install"
  configure_pey
  configure_ai
  if [ "$DRY_RUN" != 1 ] && [ "$(service_health api)" != missing ]; then
    info "Reiniciando la API para aplicar los cambios"
    dc up -d --force-recreate api >/dev/null; wait_healthy api
  fi
}

cmd_admin() {
  # La contraseña NUNCA va en argv (se vería en `ps` y en el historial): entra por entorno.
  local email="${ARGS[1]:-}" name="${ARGS[2]:-}" biz="${ARGS[3]:-}" pass
  [ "$(service_health api)" != missing ] || die "La API no está corriendo (./khee.sh start)."
  if [ -z "$email" ]; then ask "Correo del administrador" ""; email="$ANSWER"; fi
  if [ -z "$name" ]; then ask "Nombre completo" ""; name="$ANSWER"; fi
  read_secret "Contraseña (mínimo 10 caracteres)" KHEE_ADMIN_PASSWORD; pass="$SECRET_VAL"
  { [ -n "$email" ] && [ -n "$name" ] && [ -n "$pass" ]; } || die "Uso: ./khee.sh admin correo \"Nombre\" [\"Negocio\"]  (contraseña oculta o en KHEE_ADMIN_PASSWORD)"
  [[ "$pass" != *$'\n'* ]] || die "La contraseña no puede contener saltos de línea."
  if [ -z "$biz" ] && is_interactive; then ask "Nombre del negocio" "Mi negocio"; biz="$ANSWER"; fi
  if [ "$DRY_RUN" = 1 ]; then dim "[dry-run] docker compose exec -T -e KHEE_ADMIN_PASSWORD api python create_admin.py $email \"$name\" ${biz:+\"$biz\"}"; return 0; fi
  # `-e NOMBRE` sin valor: docker toma el valor del entorno de este proceso; no aparece en ningún argv.
  KHEE_ADMIN_PASSWORD="$pass" dc exec -T -e KHEE_ADMIN_PASSWORD api python create_admin.py "$email" "$name" ${biz:+"$biz"}
}

cmd_uninstall() {
  banner
  local typed="$OPT_CONFIRM" down_args=(down --remove-orphans)
  if [ -z "$typed" ]; then
    is_interactive || die "Sin tty hace falta --confirm $PROJECT para desinstalar."
    read -r -p "Escribe el nombre del proyecto (${PROJECT}) para confirmar: " typed || typed=""
  fi
  [ "$typed" = "$PROJECT" ] || die "Confirmación incorrecta. No se hizo nada."
  if [ "$OPT_DELETE_DATA" = 1 ]; then
    warn "Se BORRARÁN los volúmenes: la base de datos de ${PROJECT} se perderá."
    if [ "$ASSUME_YES" = 1 ] || ask_yn "¿Seguro que quieres borrar los datos? (haz ./khee.sh backup antes)" n; then down_args+=(--volumes); fi
  else
    info "Los volúmenes (base de datos) se conservan. Para borrarlos usa --delete-data."
  fi
  run dc "${down_args[@]}"
  if [ "$DRY_RUN" != 1 ]; then ok "Contenedores y red de ${PROJECT} eliminados."; fi
  info "Se conservan .env, backend/.env, backups/ y deploy/cloudflared/.state (bórralos a mano si quieres)."
}

# ---------- doctor ----------
DOCTOR_FAILS=0
d_ok()   { printf '  %s %s\n' "${C_GREEN}[ok]${C_RESET}" "$*"; }
d_warn() { printf '  %s %s\n' "${C_YELLOW}[aviso]${C_RESET}" "$*"; }
d_fail() { printf '  %s %s\n' "${C_RED}[falla]${C_RESET}" "$*"; DOCTOR_FAILS=$(( DOCTOR_FAILS + 1 )); }

port_in_use() { (exec 3<>"/dev/tcp/127.0.0.1/$1") 2>/dev/null; }

doctor_env_key() { # archivo clave obligatoria(1|0)
  if has_value "$1" "$2"; then d_ok "$1: $2 definida"
  elif [ "$3" = 1 ]; then d_fail "$1: $2 vacía o de ejemplo"
  else d_warn "$1: $2 sin definir (opcional)"; fi
}

doctor_tools() {
  heading "Herramientas"
  command -v docker >/dev/null 2>&1 && d_ok "docker $(docker --version | awk '{print $3}' | tr -d ,)" || d_fail "docker no instalado"
  docker info >/dev/null 2>&1 && d_ok "daemon de Docker accesible" || d_fail "daemon de Docker inaccesible"
  case "$(docker compose version --short 2>/dev/null || true)" in
    ""|0.*|1.*) d_fail "docker compose v2 ausente" ;; *) d_ok "docker compose $(docker compose version --short)" ;;
  esac
  command -v curl >/dev/null 2>&1 && d_ok "curl" || d_fail "curl ausente"
  command -v openssl >/dev/null 2>&1 && d_ok "openssl" || d_fail "openssl ausente"
  command -v dig >/dev/null 2>&1 && d_ok "dig" || d_warn "dig ausente (no se verificará DNS)"
}

doctor_config() {
  heading "Configuración (solo se indica si está definida; no se muestran valores)"
  [ -f "$ENV_FILE" ] && d_ok ".env existe" || { d_fail ".env no existe (./khee.sh install)"; return 0; }
  [ -f "$API_ENV_FILE" ] && d_ok "backend/.env existe" || { d_fail "backend/.env no existe"; return 0; }
  local perm f
  for f in "$ENV_FILE" "$API_ENV_FILE"; do
    # shellcheck disable=SC2012
    perm="$(ls -ld "$f" | cut -c1-10)"
    [ "$perm" = "-rw-------" ] && d_ok "$f con permisos 600" || d_warn "$f tiene permisos $perm (recomendado: chmod 600 $f)"
  done
  doctor_env_key "$ENV_FILE" POSTGRES_PASSWORD 1
  doctor_env_key "$ENV_FILE" PUBLIC_BASE_URL 1
  doctor_env_key "$API_ENV_FILE" JWT_SECRET 1
  [ "$(get_kv "$API_ENV_FILE" JWT_SECRET | wc -c)" -ge 33 ] && d_ok "JWT_SECRET con 32+ caracteres" || d_fail "JWT_SECRET demasiado corto"
  doctor_env_key "$API_ENV_FILE" CLABE_ENCRYPTION_KEY 1
  doctor_env_key "$API_ENV_FILE" PEY_MODE 1
  doctor_env_key "$API_ENV_FILE" SIGNUP_MODE 0
  doctor_env_key "$API_ENV_FILE" PLUG_PLAY_PEY_API_KEY 0
  doctor_env_key "$API_ENV_FILE" PLUG_PLAY_WEBHOOK_SECRET 0
  doctor_env_key "$API_ENV_FILE" PLUG_PLAY_MAX_AMOUNT 0
  test_mode_line
}

doctor_services() {
  heading "Servicios ($PROJECT)"
  local svc st
  for svc in db api web; do
    st="$(service_health "$svc")"
    case "$st" in healthy|running) d_ok "$svc: $st" ;; missing) d_fail "$svc: no existe (./khee.sh start)" ;; *) d_fail "$svc: $st" ;; esac
  done
  local mode port
  mode="$(get_kv "$ENV_FILE" KHEE_MODE)"; port="$(get_kv "$ENV_FILE" KHEE_LOCAL_PORT)"; port="${port:-$DEFAULT_LOCAL_PORT}"
  case "$mode" in
    local|proxy)
      if curl -fsS --max-time 6 -o /dev/null "http://127.0.0.1:$port/login.php"; then d_ok "web responde en 127.0.0.1:$port"
      elif port_in_use "$port"; then d_fail "el puerto $port está ocupado pero web no responde (¿otro servicio?)"
      else d_fail "nada escucha en 127.0.0.1:$port"; fi ;;
  esac
  local cid
  cid="$(dc ps -q api 2>/dev/null | head -1)"
  if [ -n "$cid" ]; then
    dc exec -T api python -c "import urllib.request,sys;sys.exit(0 if urllib.request.urlopen('http://127.0.0.1:8000/api/health',timeout=4).status==200 else 1)" >/dev/null 2>&1 \
      && d_ok "api /api/health responde" || d_fail "api /api/health no responde"
  fi
}

doctor_tunnel() {
  local mode host id cname n
  mode="$(get_kv "$ENV_FILE" KHEE_MODE)"
  case "$mode" in tunnel|quick) ;; *) return 0 ;; esac
  heading "Túnel ($mode)"
  if [ "$mode" = quick ]; then
    [ "$(service_health quicktunnel)" = running ] && d_ok "quicktunnel corriendo: $(quick_url_from_logs)" || d_fail "quicktunnel no corre"
    return 0
  fi
  host="$(get_kv "$ENV_FILE" DOMAIN)"
  [ -f "$CF_DIR/config.yml" ] && d_ok "deploy/cloudflared/config.yml existe" || d_fail "falta deploy/cloudflared/config.yml"
  [ -f "$CF_STATE/credentials.json" ] && d_ok "credenciales del túnel presentes" || d_fail "faltan credenciales del túnel"
  [ "$(service_health tunnel)" = running ] && d_ok "contenedor tunnel corriendo" || d_fail "contenedor tunnel no corre"
  n="$(dc logs tunnel 2>&1 | grep -c 'Registered tunnel connection' || true)"
  [ "${n:-0}" -ge 1 ] && d_ok "$n conexiones registradas con Cloudflare" || d_warn "sin conexiones registradas en el log"
  id="$(grep -E '^tunnel:' "$CF_DIR/config.yml" 2>/dev/null | awk '{print $2}')"
  if [ -n "$host" ] && [ -n "$id" ] && command -v dig >/dev/null 2>&1; then
    cname="$(dns_cname "$host")"
    case "$cname" in
      "$id.cfargotunnel.com") d_ok "DNS: $host -> $cname" ;;
      "") d_warn "DNS: sin CNAME visible para $host (normal si está proxied)" ;;
      *) d_fail "DNS: $host apunta a $cname (esperado $id.cfargotunnel.com)" ;;
    esac
  fi
  [ -n "$host" ] && { curl -fsS --max-time 8 -o /dev/null "https://$host/api/health" && d_ok "https://$host/api/health responde" || d_fail "https://$host/api/health no responde"; }
}

ufw_state() { # salida de `ufw status`; con sudo sin contraseña si hace falta
  command -v ufw >/dev/null 2>&1 || return 0
  ufw status 2>/dev/null || sudo -n ufw status 2>/dev/null || true
}

doctor_host() {
  heading "Servidor (UFW y socket de Docker)"
  local state id name mounts ports
  state="$(ufw_state)"
  case "$state" in
    *"Status: active"*) d_ok "UFW activo" ;;
    *"Status: inactive"*) d_warn "UFW inactivo (./khee.sh host lo activa)" ;;
    *) d_warn "No pude leer UFW (ejecuta el diagnóstico con sudo o revisa ufw)" ;;
  esac
  if grep -q 'docker\.sock' "$ROOT_DIR"/docker-compose*.yml 2>/dev/null; then
    d_fail "un docker-compose*.yml monta docker.sock: ningún servicio debe tenerlo"
  else d_ok "ningún docker-compose monta docker.sock"; fi
  for id in $(docker ps -q 2>/dev/null); do
    name="$(docker inspect -f '{{.Name}}' "$id" 2>/dev/null || true)"
    mounts="$(docker inspect -f '{{range .Mounts}}{{.Source}} {{end}}' "$id" 2>/dev/null || true)"
    case "$mounts" in *docker.sock*) d_fail "${name#/} monta docker.sock" ;; esac
  done
  ports="$(docker ps --format '{{.Names}} {{.Ports}}' 2>/dev/null || true)"
  case "$ports" in
    *'0.0.0.0:'*|*'[::]:'*) d_fail "algún contenedor publica puertos en todas las interfaces (debe ser 127.0.0.1:...)" ;;
    *) d_ok "ningún puerto publicado en todas las interfaces" ;;
  esac
}

cmd_doctor() {
  banner
  doctor_tools
  doctor_config
  doctor_services
  doctor_tunnel
  doctor_host
  echo
  if [ "$DOCTOR_FAILS" -eq 0 ]; then ok "Diagnóstico sin fallas."; else err "$DOCTOR_FAILS falla(s) detectada(s)."; return 1; fi
}

# ---------- ayuda y menú ----------
usage() {
  cat <<EOF
Khee Pay V4 - gestor (v${KHEE_VERSION})

Uso: ./khee.sh [comando] [opciones]      (sin comando: menú interactivo)

Comandos:
  install              Instala/configura (secretos, modo de acceso, pey, arranque)
  start | stop | restart | status
  logs [servicio] [-f] Ver registros
  update               git pull --ff-only + rebuild (respalda antes; migra al arrancar)
  backup               pg_dump a ./backups/*.sql.gz (chmod 600)
  restore ARCHIVO      Restaura un respaldo (reemplaza la base de datos)
  domain               Configura/cambia el dominio con Cloudflare Tunnel
  subdomains           Imprime el registro DNS comodín (*) para las tiendas <slug>.dominio
  pey                  Reconfigura PEY_MODE, llave de pey y SIGNUP_MODE
  admin [correo nombre [negocio]]   (contraseña: oculta o KHEE_ADMIN_PASSWORD)
  uninstall            Elimina contenedores (volúmenes solo con --delete-data)
  host                 Ubuntu limpio: paquetes, Docker, grupo docker y UFW (SSH primero)
  doctor               Diagnóstico
  help | version

Opciones:
  -y, --yes            No preguntar: usar valores por defecto/indicados
  --dry-run            Mostrar lo que haría sin escribir ni ejecutar
  --no-color           Sin colores (también NO_COLOR=1)
  install/domain:  --mode local|tunnel|proxy|quick   --hostname H   --www   --port N
                   --pey-mode live|mock   --signup open|closed   --max-amount N
                   --bank-account-id ID   --subnet CIDR   --no-start   --relogin   --overwrite-dns   --accept-no-refund   --regenerate-secrets
  update/restore:  --no-backup
  uninstall:       --confirm ${PROJECT}   --delete-data
  logs:            -f

Secretos no interactivos (variables de entorno, nunca por argumento):
  KHEE_PEY_API_KEY  KHEE_PEY_WEBHOOK_SECRET  KHEE_PEY_BANK_ACCOUNT_ID  KHEE_ADMIN_PASSWORD
Pruebas: COMPOSE_PROJECT_NAME=nombre (o KHEE_PROJECT) usa otro proyecto Compose (nunca 'khee-pay', que es V3).
EOF
}

menu() {
  local choice
  while true; do
    banner
    cat <<EOF
  ${C_BOLD}1${C_RESET}) Instalar / configurar        ${C_BOLD}8${C_RESET}) Respaldar base de datos
  ${C_BOLD}2${C_RESET}) Iniciar                       ${C_BOLD}9${C_RESET}) Restaurar respaldo
  ${C_BOLD}3${C_RESET}) Detener                      ${C_BOLD}10${C_RESET}) Dominio / túnel Cloudflare
  ${C_BOLD}4${C_RESET}) Reiniciar                    ${C_BOLD}11${C_RESET}) pey
  ${C_BOLD}5${C_RESET}) Estado                       ${C_BOLD}12${C_RESET}) Crear administrador
  ${C_BOLD}6${C_RESET}) Ver logs                     ${C_BOLD}13${C_RESET}) Diagnóstico (doctor)
  ${C_BOLD}7${C_RESET}) Actualizar                   ${C_BOLD}14${C_RESET}) Desinstalar
  ${C_BOLD}15${C_RESET}) Preparar servidor Ubuntu     ${C_BOLD}0${C_RESET}) Salir
EOF
    read -r -p "> " choice || return 0
    case "$choice" in
      1) ( cmd_install ) || true ;;
      2) ( cmd_start ) || true ;;
      3) ( cmd_stop ) || true ;;
      4) ( cmd_restart ) || true ;;
      5) ( cmd_status ) || true ;;
      6) ( ARGS=(logs); cmd_logs ) || true ;;
      7) ( cmd_update ) || true ;;
      8) ( cmd_backup ) || true ;;
      9) ( ask "Archivo de respaldo (ruta)" ""; ARGS=(restore "$ANSWER"); cmd_restore ) || true ;;
      10) ( cmd_domain ) || true ;;
      11) ( cmd_pey ) || true ;;
      12) ( ARGS=(admin); cmd_admin ) || true ;;
      13) ( cmd_doctor ) || true ;;
      14) ( cmd_uninstall ) || true ;;
      15) ( cmd_host ) || true ;;
      0|q|salir) return 0 ;;
      *) warn "Opción no válida" ;;
    esac
    pause
  done
}

# ---------- parseo de argumentos ----------
need_val() { [ "$#" -ge 2 ] && [ -n "$2" ] || die "La opción $1 necesita un valor."; }

parse_args() {
  while [ "$#" -gt 0 ]; do
    # shellcheck disable=SC2034  # NO_COLOR lo lee setup_colors
    case "$1" in
      -y|--yes) ASSUME_YES=1 ;;
      --dry-run) DRY_RUN=1 ;;
      --no-color) NO_COLOR=1; setup_colors ;;
      --mode) need_val "$@"; OPT_MODE="$2"; shift ;;
      --hostname) need_val "$@"; OPT_HOSTNAME="$2"; shift ;;
      --www) OPT_WWW=1 ;;
      --no-www) OPT_WWW=0 ;;
      --port) need_val "$@"; OPT_PORT="$2"; shift ;;
      --pey-mode) need_val "$@"; OPT_PEY_MODE="$2"; shift ;;
      --signup) need_val "$@"; OPT_SIGNUP="$2"; shift ;;
      --max-amount) need_val "$@"; OPT_MAX_AMOUNT="$2"; shift ;;
      --bank-account-id) need_val "$@"; OPT_BANK_ID="$2"; shift ;;
      --subnet) need_val "$@"; OPT_SUBNET="$2"; shift ;;
      --confirm) need_val "$@"; OPT_CONFIRM="$2"; shift ;;
      --no-start) OPT_NO_START=1 ;;
      --no-backup) OPT_NO_BACKUP=1 ;;
      --regenerate-secrets) OPT_REGEN=1 ;;
      --relogin) OPT_RELOGIN=1 ;;
      --overwrite-dns) OPT_OVERWRITE_DNS=1 ;;
      --accept-no-refund) OPT_ACCEPT_NO_REFUND=1 ;;
      --delete-data) OPT_DELETE_DATA=1 ;;
      -f|--follow) OPT_FOLLOW=1 ;;
      -h|--help) ARGS=(help "${ARGS[@]:1}") ;;
      -V|--version) ARGS=(version) ;;
      -*) die "Opción desconocida: $1 (./khee.sh help)" ;;
      *) ARGS+=("$1") ;;
    esac
    shift
  done
}

main() {
  parse_args "$@"
  local cmd="${ARGS[0]:-}"
  if [ -z "$cmd" ]; then
    if [ -t 0 ] && [ -t 1 ]; then menu; exit 0; fi
    usage; exit 0
  fi
  case "$cmd" in
    install) cmd_install ;;
    start) cmd_start ;;
    stop) cmd_stop ;;
    restart) cmd_restart ;;
    status) cmd_status ;;
    logs) cmd_logs ;;
    update) cmd_update ;;
    backup) cmd_backup ;;
    restore) cmd_restore ;;
    domain) cmd_domain ;;
    subdomains) cmd_subdomains ;;
    pey) cmd_pey ;;
    admin) cmd_admin ;;
    uninstall) cmd_uninstall ;;
    host) cmd_host ;;
    doctor) cmd_doctor ;;
    help) usage ;;
    version) echo "khee.sh ${KHEE_VERSION}" ;;
    *) err "Comando desconocido: $cmd"; usage; exit 1 ;;
  esac
}

# KHEE_LIB=1 permite cargar las funciones sin ejecutar el gestor (pruebas: source khee.sh).
if [ "${KHEE_LIB:-0}" != 1 ]; then
  main "$@"
fi
