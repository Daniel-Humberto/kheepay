# Arquitectura de Khee Pay

## Componentes

```mermaid
flowchart LR
    B[Navegador] --> T[Cloudflare Tunnel]
    T -->|/ panel, pago| W[PHP + Apache]
    T -->|/api/webhooks/pey/token, /v1/*, /api/health| A[FastAPI]
    W -->|api.php: sesion + CSRF + lista blanca| A
    A --> D[(PostgreSQL)]
    A -->|API key del negocio| P[api.pey.mx]
    P -->|webhook firmado| T
```

- **PHP/Apache** (`*.php`, `assets/`): presentación. La sesión PHP guarda el JWT; el navegador nunca lo ve.
- **`api.php`** (proxy): reenvía a la API solo rutas permitidas y exige `X-CSRF-Token` en peticiones que modifican datos.
- **FastAPI** (`backend/app/`): reglas de negocio, autenticación (bcrypt + JWT), cifrado, cliente de pey y webhooks.
- **PostgreSQL**: `business`, `users`, `charges`, `payments`, `charge_events`, `webhook_events`, `api_keys`, `outbound_notifications`, `audit_log`.
- **Cloudflare Tunnel**: HTTPS sin puertos abiertos. Enruta por ruta: webhooks, `/v1` y salud van directo a la API; todo lo demás a PHP. Se usa HTTP/2 en lugar de QUIC por estabilidad en redes caseras.
- **Despachador de avisos** (`notifier.py`): hilo dentro de la API que entrega notificaciones salientes firmadas al webhook del propio negocio, con reintentos. Por eso la API corre con **un solo worker**.

## Flujo de cobro

1. Una persona de caja (o la tienda vía `POST /v1/charges` con llave `sk_live_`) crea un cobro. La API valida monto y datos, asigna folio y un `public_id`/token de link, y pide a pey generar el QR CoDi con la API key **del negocio** (descifrada solo en memoria).
2. El cliente paga de tres formas: escanea el **QR** en pantalla; abre el **link de pago** (`pagar.php`, con el QR y estado en vivo); o pide una **notificación push** a su celular (acción pública limitada por IP).
3. El cobro queda `PENDING` hasta recibir el evento de pago. Mientras tanto, la pantalla consulta `/status`. Existe además `verify` (consulta activa a pey) y la conciliación manual como red de seguridad.
4. Al llegar el pago se registra un `Payment`, el cobro pasa a pagado y se anota un `ChargeEvent`. En `PEY_MODE=mock` existe "simular pago" para pruebas (deshabilitado en `live`).

## Flujo de webhook

```mermaid
sequenceDiagram
    participant P as pey
    participant A as API
    participant D as BD
    P->>A: POST /api/webhooks/pey/{token} + webhook-id/timestamp/signature
    A->>D: busca negocio por token
    A->>A: verifica firma HMAC sobre el cuerpo crudo
    alt firma invalida
        A-->>P: 401 (no se guarda nada)
    else valida
        A->>D: WebhookEvent unico por webhook-id (idempotente)
        A->>D: aplica pago (codi.qr / codi.pn payment_received)
        A-->>P: 200 (o 500 para que pey reintente)
    end
```

Puntos clave: token desconocido, 404; negocio sin secreto aún, 503 (pey reintenta); **la firma se verifica antes de persistir**; duplicados por `webhook-id` devuelven éxito sin reprocesar; errores de procesamiento se registran y devuelven 500 para reintento. El primer evento firmado marca la conexión como verificada. El evento `bank.account.updated` actualiza el estado CoDi de la cuenta.

## Modelo multi-negocio

- Un **negocio** (`business`) posee usuarios, cobros, llaves de API, cuenta/CLABE y su configuración de pey.
- Todas las consultas se filtran por `business_id` del usuario autenticado (`tenancy.business_of`); hay pruebas de aislamiento en `backend/tests/test_multitenant.py`.
- Secretos por negocio (API key de pey, `whsec_`, CLABE) se cifran con **Fernet** (`CLABE_ENCRYPTION_KEY`); de la CLABE solo se muestran los últimos 4 dígitos.
- pey permite **un webhook por API key**, por eso cada negocio recibe un token único en su URL (`/api/webhooks/pey/{token}`) que identifica a quién pertenece el evento y con qué secreto verificarlo.
- El registro de negocios nuevo se controla con `SIGNUP_MODE`; hay una guía de "Conectar pey" paso a paso.

## RBAC y sucursales

| Rol | Puede |
|---|---|
| `admin` | Configurar el negocio, conectar pey, llaves de API, usuarios, webhooks, bitácora, conciliación; ver todos los cobros |
| `operator` (caja) | Crear cobros y consultar los suyos; su **sucursal** (`branch`) se copia a cada cobro que crea |

`require_admin` protege los endpoints administrativos; un usuario inactivo pierde acceso al instante (se revisa en cada petición). Las acciones sensibles se registran en `audit_log`.

## Webhook compartido de plug and play

En el camino *plug and play* los negocios no traen cuenta propia de pey: el servidor usa **una** API key y **una** CLABE de prueba de pey (`PLUG_PLAY_*`). Como pey permite un solo webhook por API key, todos los negocios plug and play comparten un endpoint y un secreto (`PLUG_PLAY_WEBHOOK_SECRET`); la API verifica la firma con el secreto compartido y **atribuye el pago al negocio correcto por la referencia del cobro**, no por el token. Para limitar riesgo se aplica un tope por cobro (`PLUG_PLAY_MAX_AMOUNT`) y los pagos son de centavos, no reembolsables. <!-- CONFIRMAR: ajustar al diseño final implementado por el backend (ruta exacta y forma de atribución) -->

## Decisiones de diseño

- **PHP + FastAPI separados**: el frontend es sencillo de hospedar y la API aísla la lógica sensible; el JWT jamás llega al navegador.
- **Un worker de API**: simplifica el despachador de avisos y el limitador de peticiones en memoria. Escalar horizontalmente requeriría un almacén compartido (en la hoja de ruta).
- **Fallar al arrancar** (`config.py`): en producción la API se niega a iniciar con `JWT_SECRET` débil, BD por defecto, sin llave de cifrado o sin `https://`.
- **Verificar antes de guardar** webhooks e idempotencia por `webhook-id`: nada falsificado entra a la base.
- **Cloudflare Tunnel en vez de proxy con certificados**: sin puertos abiertos ni gestión de TLS.
- **Credenciales por negocio, no globales**: una filtración de un negocio no compromete a otros.
- **Modo `mock`**: desarrollo y pruebas sin dinero real; `live` exige configuración completa.
- **Sin custodia**: Khee Pay nunca recibe ni retiene fondos; liquida pey directo a la CLABE del negocio.
