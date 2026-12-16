# Khee Pay en el Hackatón México

Borradores para el formulario de envío. Criterios de evaluación: **CoDi/pey 30 %**, **impacto 25 %**, **técnica 15 %**, **UX 15 %**, **originalidad 15 %**.

## Descripción del proyecto (borrador, máx. 500 palabras)

**Khee Pay: cobra con CoDi en minutos, sin terminal y sin capturas de pantalla.**

Khee Pay no busca competir con pey. Busca democratizar el acceso y la adopción de CoDi mediante una plataforma de software abierta, sencilla, extensible y autohospedable.

En México, miles de negocios pequeños cobran por transferencia con un "ya te pagué" y una captura de pantalla. Revisar el banco, esperar el comprobante y conciliar a mano cuesta tiempo y abre la puerta a fraudes. CoDi resuelve el problema de fondo, pero integrarlo exige consumir una API bancaria, verificar webhooks firmados, cifrar credenciales y operar infraestructura: algo fuera del alcance de una cafetería o un taller.

Khee Pay es una plataforma **de código abierto (AGPL-3.0)** que convierte a pey, la API de CoDi, en una caja de cobro lista para usar. El negocio genera un cobro y el cliente paga como prefiera: **escaneando un QR CoDi**, **abriendo un link de pago** en su celular o **recibiendo una notificación push** en su app bancaria. Cuando el dinero llega, pey avisa por **webhook firmado** y el cobro cambia a "pagado" en segundos, con su clave de rastreo, sin que nadie revise el banco.

**Qué lo hace diferente**

- **Instalación de un comando**: `git clone` y `./khee.sh`. Un instalador interactivo prepara base de datos, secretos y HTTPS con Cloudflare Tunnel, o un túnel rápido para demos.
- **Conexión con cuenta propia**: cada negocio conecta su propia cuenta de pey con su API key y cobra a su propia CLABE. Khee Pay no ofrece acceso a su cuenta de pey a terceros.
- **Multi-negocio y RBAC**: cada negocio queda aislado; roles de administrador y de caja con sucursales.
- **Seguridad desde el diseño**: secretos cifrados con Fernet por negocio, firma de webhooks verificada antes de guardar, límites de peticiones y una API que se niega a arrancar en producción con configuración insegura.
- **Sin custodia**: Khee Pay nunca retiene fondos; pey liquida directo al negocio.
- **Integrable**: API pública `POST /v1/charges` y widget para tiendas en línea; incluye una tienda demo.

**Técnica**: PHP/Apache con proxy CSRF, FastAPI, PostgreSQL, Docker Compose, Cloudflare Tunnel, pruebas automatizadas en contenedor y CI.

**Impacto**: un negocio puede dejar de depender de capturas de pantalla, reducir fraude y conciliar automáticamente, y hospedar la solución por su cuenta.

**Antes y durante el hackatón**: partíamos de un diseño (V0) y de un panel de un solo negocio (V1). Durante el hackatón construimos (V2 y V3) el despliegue con Docker y Cloudflare Tunnel, el modelo multi-negocio con RBAC, el registro y la conexión guiada con pey, el webhook por negocio, el modo oscuro, el plug and play, el instalador CLI y la suite de pruebas. Ver [PRIOR_CODE.md](../PRIOR_CODE/PRIOR_CODE.md).

Aviso: CoDi® es marca de Banxico. Khee Pay es software independiente, no producto de pey ni de Banxico.

## Instrucciones de prueba para el jurado (borrador, máx. 1,000 palabras)

### Enlaces y accesos

- Demo en línea: `[URL-DE-LA-DEMO]`
- Repositorio: `https://github.com/Daniel-Humberto/kheepay`
- Usuario administrador de prueba: `[correo-admin-de-prueba]` / `[contraseña-admin-de-prueba]`
- Usuario de caja de prueba: `[correo-caja-de-prueba]` / `[contraseña-caja-de-prueba]`
- Tienda demo: `[URL-DE-LA-DEMO]/demo-tienda.php`
- Video (opcional): `[URL-DEL-VIDEO]`

Las credenciales son solo para el jurado y se desactivarán al terminar la evaluación.

### Prueba rápida (5 minutos)

1. Entra a la demo e inicia sesión como administrador.
2. En el **panel** revisa los cobros del día y los indicadores.
3. Ve a **Nuevo cobro**, captura un monto pequeño (por ejemplo `$1.00`) y un concepto, y crea el cobro. Verás el **QR CoDi**, el link de pago y el estado "pendiente".
4. Paga de una de estas formas:
   - Escanea el QR con tu app bancaria compatible con CoDi.
   - Abre el **link de pago** desde tu celular y pulsa **Notificación a mi celular** para recibir la solicitud en tu app bancaria.
5. Al pagar, la pantalla del cobro cambia sola a **Pagado**, sin recargar. Abre **Webhooks** para ver el evento firmado recibido, validado y procesado.
6. Prueba el **modo oscuro** con el interruptor del encabezado.

> Para la demo, cada persona usa su propia cuenta de pey. Como pey no tiene ambiente de pruebas, los cobros con una CLABE real son reales. Si prefieres no mover dinero, usa el modo `mock` de la instancia `[CONFIRMAR: URL de instancia mock, si se ofrece]`.

### Qué revisar según los criterios

- **CoDi/pey (30 %)**: cobro por QR, link y push; confirmación por webhook firmado; conexión guiada con pey con cuenta propia.
- **Impacto (25 %)**: registra un negocio nuevo en `/registro.php` y cobra en minutos; el cobro se concilia solo; exporta CSV desde Cobros.
- **Técnica (15 %)**: en el repositorio, `docs/1 - Documents/ARCHITECTURE.md`; ejecuta las pruebas con `docker build --target test -t khee-api-test backend && docker run --rm khee-api-test`; el CI en GitHub Actions.
- **UX (15 %)**: flujo de cobro en pocos pasos, link de pago pensado para celular, modo oscuro, mensajes de error accionables.
- **Originalidad (15 %)**: instalador `./khee.sh` con tres modos, aislamiento multi-negocio y arranque que se niega a operar con configuración insegura.

### Probar RBAC y multi-negocio

1. Inicia sesión como **caja**: solo puede crear y ver cobros; no ve configuración ni usuarios.
2. Como **administrador**: crea un usuario de caja con una sucursal; los cobros de ese usuario heredan la sucursal.
3. Registra un segundo negocio y confirma que no ve datos del primero.

### Instalar tu propia instancia

```bash
git clone https://github.com/Daniel-Humberto/kheepay khee-pay
cd khee-pay
./khee.sh            # elige "Local" o "Túnel rápido"
./khee.sh doctor     # diagnóstico si algo falla
```

Requisitos: Docker y Docker Compose v2.

### Si algo falla

- Un cobro no se marca como pagado: revisa **Webhooks**; si el evento no llegó, usa **Verificar** en el cobro (consulta directa a pey).
- Error de CoDi no habilitado en la API key: la cuenta propia de pey necesita activación de Banxico (hasta 5 días hábiles); usa el modo `mock` para la demo mientras tanto.
- Contacto del equipo durante la evaluación: `[contacto-del-equipo]`.

## Justificación del stack tecnológico

**Por qué este stack.** Khee Pay necesita tres cosas a la vez: integrarse con la API de pey.mx para cobros CoDi y SPEI, mostrar un panel administrativo sencillo para comercios pequeños, y ser autohospedable con un solo comando. Cada pieza se eligió para cubrir una de esas necesidades sin dependencias pesadas.

- **FastAPI (Python 3.12) y Pydantic v2.** Validan cada entrada contra un esquema antes de tocar la lógica de cobro, y generan la documentación de la API. Esto permitió escribir y probar la API completa en pocas horas.
- **SQLAlchemy 2 y PostgreSQL 16.** Transacciones reales para los cobros y los inventarios de productos, con migraciones aditivas e idempotentes que se pueden aplicar sobre producción sin borrar datos.
- **PHP 8.3 y Apache para el panel.** Es el hosting más común para negocios pequeños en México, se despliega sin herramientas de compilación y el proxy `api.php` concentra la sesión, el token CSRF y una lista blanca de rutas. El navegador nunca habla directamente con la API interna.
- **Docker Compose y cloudflared.** Un solo `docker compose up -d` levanta API, panel, base de datos y túnel HTTPS. Esto hace que la instalación sea repetible y que el jurado pueda levantar su propia instancia.
- **OpenRouter para el agente de IA.** Un solo punto de acceso a modelos económicos, con tope de gasto diario por negocio. La IA solo propone; nunca mueve dinero ni publica cambios sin aprobación humana.
- **Pillow y zxing-cpp para imágenes.** Las fotos de producto se verifican, se reprocesan a JPEG y se descargan solo de fuentes con licencia libre (Openverse).

**Optimización.** La tienda pública usa caché de 60 segundos, las fotos se sirven con caché de una hora y se reducen a 1000 píxeles, y el catálogo se consulta una sola vez por carga. Los límites por IP (`store_limiter`, `public_push_limiter`) protegen las rutas públicas.

**Desarrollo en 24 horas.** Se priorizaron librerías maduras y configuraciones por defecto sobre frameworks nuevos. La suite de pruebas (187 pruebas, SQLite en memoria) corre en cada cambio en menos de dos minutos dentro de un contenedor, lo que permitió iterar sin romper el flujo de cobro. El código y la configuración están en un solo repositorio, con un instalador (`khee.sh`) y documentación de instalación (`INSTALL.md`).

## Principios de producto

Khee Pay no busca competir con pey. Busca **democratizar CoDi**: que cualquier negocio pequeño pueda cobrar con CoDi sin depender de un desarrollador ni de un proveedor cerrado.

- **Comunidad antes que producto.** Como n8n, el proyecto crece si otros pueden instalarlo, extenderlo y mejorarlo. Por eso es software abierto, autohospedable y con un instalador de un comando.
- **Fácil para la mayoría.** La persona que vende flores o arregla bicicletas no es técnica. El panel muestra lo que usa todos los días: cobrar, ver sus cobros, su catálogo y su negocio. Lo técnico (webhooks, auditoría, conciliación) existe, pero queda en el bloque plegable **"Para desarrolladores"**, que no estorba a quien no lo necesita.
- **El agente ayuda, la persona decide.** El agente de IA consulta datos y propone cobros; nunca crea uno sin que el usuario pulse "Crear QR". La elegancia está en la sugerencia; el control, en la confirmación.
- **Sencillez como promesa.** Del registro al primer cobro en cinco pasos, sin código. Lo que se mide es el tiempo desde la instalación hasta el primer cobro confirmado.

## Narrativa

Un taller de bicicletas en la colonia quiere cobrar sin pagar comisiones altas ni aprender un sistema complicado. Con Khee Pay instala la aplicación en su propio equipo, conecta su cuenta de pey, escribe lo que vende y el agente le propone el catálogo. Cuando un cliente llega, elige el producto, el monto sale del catálogo y aparece un código QR de CoDi. El cliente paga desde su banco y el taller lo ve confirmado en segundos.

Ese taller no necesita saber qué es una API. Quien sí la necesita (un desarrollador de la comunidad) encuentra webhooks, conciliación y auditoría en su sección, y puede extender el proyecto. Así la tecnología sirve a los dos, sin que uno tenga que aprender lo del otro.

## Retórica

La pregunta que guía cada pantalla no es "¿qué puede hacer el sistema?", sino **"¿qué necesita hacer la persona que vende, en su siguiente minuto?"**. Si la respuesta cabe en un botón, el botón va arriba; si solo la necesita un desarrollador, va plegado. La tecnología se justifica por lo que deja hacer a un negocio pequeño, no por su sofisticación.

## Contexto de desarrollo

Khee Pay se construyó en poco más de 24 horas, sin un proyecto previo sobre el que apoyarse para esta versión. El dominio kheepay.com se compró el mismo día del desarrollo. La base técnica (V3) ya existía; lo que se construyó durante el hackatón está declarado en la sección de componentes previos.
