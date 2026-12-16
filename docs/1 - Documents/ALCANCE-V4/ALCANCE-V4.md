# Alcance de V4 · Khee Pay

Qué se construye en V4, por qué y en qué orden. Reúne lo decidido el 15-dic-2026; los detalles viven en los documentos enlazados.

| Documento | Para qué sirve |
|---|---|
| [VISION-V4.md](../VISION-V4/VISION-V4.md) | Los cinco pilares y qué existe ya en V3 |
| [ARQUITECTURA-AGENTE-V4.md](../ARQUITECTURA-AGENTE-V4/ARQUITECTURA-AGENTE-V4.md) | Diseño del agente de IA, sandbox, gobernanza y ahorro de recursos |
| [INSPIRACION-N8N.md](../../archivo/INSPIRACION-N8N/INSPIRACION-N8N.md) | Ideas tomadas de n8n y errores que evitamos |
| **Este documento** | Alcance, funcionalidades, cambios y orden de construcción |
| [Khee-Pay-V4-Alcance-integrador.pdf](../Khee-Pay-V4-Alcance-integrador.pdf) | Versión visual en PDF, con diagramas (12 páginas) |

## 1. Propósito

> **Khee Pay no busca competir con pey. Busca democratizar el acceso y la adopción de CoDi mediante una plataforma de software abierta, sencilla, extensible y autohospedable.**

> **Promesa de producto:** de una integración técnica que requiere desarrollo, a una plataforma de cobro que un negocio puede instalar, configurar y operar.

Khee Pay no se limita a generar cobros: facilita **todo lo que pasa antes, durante y después de un cobro**.

**Dónde está el valor:** un QR, un panel o una tienda se copian. Lo difícil de copiar es **el recorrido completo funcionando sin código** en la infraestructura del propio negocio, y que la IA haga la *talacha* con guardarrailes. V4 existe para cerrar ese recorrido.

**Métrica principal:** tiempo desde la instalación hasta el primer cobro confirmado, sin escribir código. [Aún no medida.]

## 2. Regla de prioridad

Cada funcionalidad de V4 debe **acortar o completar uno de los pasos del recorrido**. Si no lo hace, espera a una versión posterior.

## 3. El recorrido de V4

| # | Fase | Qué hace el negocio | Estado |
|---|---|---|---|
| 0 | **Instalar** | `./khee.sh install` en su equipo, servidor o VPS. El instalador pide, **opcionalmente**, la llave de OpenRouter | ✅ Instalador y pregunta de OpenRouter (`a5b8d07`) |
| 1 | **Tu negocio** | Crea su cuenta en `/registro.php` | ✅ |
| 2 | **Conectar pey** | Elige entre dos caminos: ya tiene llave, o lo guiamos para obtenerla | ✅ |
| 3 | **Tu catálogo y sitio** | Productos, precios y fotos (subir o buscar con licencia libre), carga CSV, tienda personalizada. **Aquí trabaja el agente de IA** | ✅ Desplegado; falta validación E2E con sesión |
| 4 | **Primer cobro y operación** | Cobra por QR, enlace, catálogo o tienda; verifica, concilia y opera. Chat con el agente para consultar y proponer cobros | ✅ Cobro, conciliación, cobro por producto y chat · 🟡 pantallas de órdenes y tarjeta QR (solo API) |

Ya operando, el negocio puede:
- Crear **QR con un fondo personalizado por IA** (por producto, mesa, evento o un QR individual).
- Publicar su **catálogo web** con descripción, precio y QR por producto.
- Distribuir sus cobros por **móvil y otros canales**.

Hoy `/registro.php` muestra 3 pasos (Tu negocio, Conectar pey, Primer cobro). Pasará a 4 **cuando el paso 3 funcione**, para no mostrarle al jurado ni a un negocio una fase vacía.

## 4. Reglas de diseño (no negociables)

- **Fácil para la mayoría.** La navegación diaria va arriba; lo técnico (webhooks, auditoría, conciliación) queda plegado en «Para desarrolladores». El agente sugiere y el usuario confirma.

1. **La IA hace la talacha y no mueve dinero.** Personaliza el sitio, llena productos y diseña el fondo de los QR. No cobra, no confirma, no cancela ni reembolsa, y nunca ve llaves de pey ni secretos.
2. **El QR lo genera pey; el monto y el concepto los fija Khee desde el catálogo.** El agente no crea cobros. Solo diseña el fondo y el marco de la tarjeta, y el QR se superpone sin modificarse y se verifica que se lea.
3. **El agente propone y el negocio publica.** Todo cambio vive en un borrador con vista previa; publicar exige validación automática y aprobación del administrador.
4. **Herramientas tipadas sobre un esquema cerrado, no código libre.** Lección de los escapes del sandbox de n8n.
5. **Todo contenido externo es dato, nunca instrucción:** archivos subidos, textos de un menú, resultados de búsqueda.
6. **La IA es opcional.** Sin llave de OpenRouter, Khee funciona completo y el paso 3 se hace a mano.
7. **Gobernanza y ahorro de recursos:** presupuesto por negocio (una llave de OpenRouter la comparten todos los negocios de la instalación), límites de acción, una tarea a la vez, bitácora e interruptor de apagado. El agente corre bajo demanda y el cobro tiene prioridad de recursos.
8. **Secretos solo en `.env`**, nunca en el repo ni en documentos.

## 5. Funcionalidades de V4

### 5.1 Dentro del alcance

| # | Funcionalidad | Por qué | Fase | Depende de | Hecho cuando… | Estado |
|---|---|---|---|---|---|---|
| F1 | **Catálogo de productos (API)** | Sin catálogo no hay tienda, ni QR por producto, ni nada que el agente llene | 3 | — | CRUD por negocio, precio validado, sin HTML, aislado entre negocios, caja solo lee | ✅ Desplegado (`d79fdea`) |
| F2 | **Pantalla "Tu catálogo"** en el panel y como paso 3 del registro | Hace visible F1 y permite el paso 3 sin IA | 3 | F1 | El administrador da de alta, edita y desactiva productos desde el panel | ✅ Desplegado (`15bef56`, CRUD completo en `0128716`) |
| F3 | **Registro en 4 pasos** y asistente de pey alineado | El recorrido acordado; hoy los dos indicadores se contradicen ("Primer cobro" es el paso 3 en uno y el 4 en otro) | 1–4 | F2 | Ambos indicadores muestran las mismas 4 fases | ✅ Desplegado (`6e8d8be`) |
| F4 | **Cobro desde un producto** | El monto sale del catálogo, nunca del cliente ni del modelo | 4 | F1 | Crear un cobro por `product_id` con monto y concepto del catálogo | ✅ Desplegado (`98ca533`; selector en Nuevo cobro en `0128716`) |
| F5 | **Catálogo y tienda pública por negocio** | Sustituye la tienda demo de productos fijos y reseñas de ejemplo | 4 | F1, F4 | Página pública con productos reales y botón o QR de pago; sin reseñas inventadas | ✅ Desplegado (`2a1537d`, plantilla con carrusel en `1a827ec`). Solo lectura, sin botón de pago. Responsive en `4e330f6`, pendiente de desplegar |
| F6 | **Pregunta de OpenRouter en `khee.sh`** | La IA se configura al instalar, sin editar archivos | 0 | — | El instalador la pide, la deja en `backend/.env` y permite omitirla | ✅ En el repo (`a5b8d07`); el instalador no se ha probado en una máquina limpia |
| F7 | **Cliente de OpenRouter con gobernanza** | Base de todo el agente | 3 | F6 | Presupuesto por negocio, límites, trazas de tokens y costo, corte automático | ✅ Desplegado (`238f14a`); tope 0.50 USD/negocio/día; modelo `openai/gpt-5-nano`. Ajustes de robustez en curso |
| F8 | **Agente de datos: llenar el catálogo** | La *talacha* más pesada: capturar productos | 3 | F1, F7 | Desde texto o archivo propone productos en un borrador; el administrador aprueba | ✅ Desplegado (`c2c692a`, `2914fba`); el administrador aprueba cada borrador |
| F9 | **Carga de archivos segura** | CSV, PDF y fotos son entrada no confiable | 3 | F8 | Tipos y tamaños limitados; contenido tratado como dato | ✅ Desplegado (`2914fba`, fotos en `95e61f9`); CSV y fotos. PDF fuera de esta corrida |
| F10 | **Personalización de la página demo** | El negocio tiene su sitio sin saber de diseño | 3 | F5, F7 | Tema, secciones y textos editados por el agente en borrador, publicados con aprobación | ✅ Desplegado (`7551f10`) |
| F11 | **Fondo de QR personalizado** | QR con la identidad del negocio sin riesgo de que deje de leerse | 4 | F4, F7 | El agente genera el fondo; el QR de pey se superpone y se verifica que se lea | 🟡 API desplegada (`d71559d`); falta el botón en el panel |
| F12 | **Órdenes** | Une productos, cliente y cobro; base de la operación diaria | 4 | F4 | Orden con estado ligado a su cobro y conciliable | 🟡 API desplegada (`1ffdf75`); falta la pantalla de órdenes |
| F13 | **Fotos de producto** | Un catálogo sin imágenes vende menos; la búsqueda solo trae licencias libres | 3 | F2 | Subir (JPG/PNG/WebP, 2 MB), buscar en Openverse y aprobar con «Usar esta»; crédito del autor; nada se guarda sin acción | ✅ Desplegado (`95e61f9`, `075c6bc`) |
| F14 | **Chat con el agente** | Consultar ventas y productos, y proponer cobros en lenguaje natural | 4 | F4, F7 | El agente lee datos del negocio y propone QR; solo «Crear QR» crea el cobro; límites de mensajes y de llamadas | ✅ Desplegado (`57e480a`); modelo real sin probar con herramientas |
| F15 | **Navegación para la mayoría** | La mayoría de usuarios no es técnica; lo técnico no debe estorbar | 1–4 | F2 | Menú diario arriba; «Para desarrolladores» plegado; panel dividido por página | 🟡 En git (`4e330f6`), sin desplegar |

### 5.2 Después de V4 (no entran ahora)

| Funcionalidad | Por qué espera |
|---|---|
| Sandbox de **código** (componentes a medida en contenedor o microVM) | Mayor riesgo; primero probar el agente de datos |
| **SearXNG** como buscador del agente | Decisión abierta; agrega un contenedor y contenido no confiable |
| Modelo local (soberanía total) | Después de validar el agente con OpenRouter |
| Reportes por periodo y sucursal | No cierra un paso del recorrido hoy |
| Flujos de cobro reutilizables, widget empaquetado | Dependen de F4 y F5 |
| SDKs, plugins y adaptadores para otras plataformas | Pilar de extensibilidad, posterior al recorrido |
| Nube administrada (modelo tipo n8n) | Después del hackatón |
| Guía para usuarios no técnicos y medición en hardware modesto | Se hace cuando el recorrido esté completo |

## 6. Orden de construcción

```
F1 ✅ ─▶ F2 ✅ ─▶ F3 ✅      (paso 3 sin IA, registro en 4 pasos)
  └────▶ F4 ✅ ─▶ F5 ─▶ F12  (cobro por producto, tienda, órdenes)
F6 ─▶ F7 ─▶ F8 + F9          (agente que llena el catálogo)
             └▶ F10, F11     (página demo y fondo de QR)
```

**Siguiente paso:** desplegar F5 a F12 (`api` y `web` en V4) cuando el responsable confirme que la grabación del video terminó; después, prueba de humo en kheepay.com y prueba de navegador del flujo logueado. Falta definir `AI_MODEL` antes de activar el agente.

## 7. Cambios de V4 respecto a V3

### Hechos

| Cambio | Dónde | Commit |
|---|---|---|
| V3 cerrada como estable con etiqueta `v3-stable` | Repositorio de V3 | `6b7f58f` |
| V4 creada como copia de V3; proyecto Docker `khee-pay-dev`; `khee.sh` rechaza los nombres de V2 y V3 | `docker-compose.yml`, `khee.sh` | `3a38d8e` |
| Visión de V4 con los cinco pilares | `docs/1 - Documents/VISION-V4.md` | `d3ec3bd` |
| F2 a F12 implementadas y desplegadas; correcciones del proxy y del CRUD de catálogo | `backend/`, `api.php`, paneles | `15bef56` … `d67e62d`, `0128716` |
| Fotos de producto y chat del agente | `backend/app/product_images.py`, `agente.php`, `agent_chat.py` | `95e61f9`, `075c6bc`, `57e480a` |
| Navegación para la mayoría, `app.js` dividido, tienda responsive | `includes/layout_top.php`, `assets/js/pages/`, `tienda.php` | `4e330f6` |
| Principios de producto, narrativa y retórica en la documentación de la hackatón | `docs/1 - Documents/HACKATON.md` | `e1fee6a` |
| Arquitectura del agente: talacha sin mover dinero, gobernanza y ahorro de recursos | `ARQUITECTURA-AGENTE-V4.md` | `8b5e19d`, `b9dc483`, `c77829a` |
| Catálogo de productos (API) con 9 pruebas; pruebas aisladas del `.env` local | `backend/app/routers/products.py`, `tests/` | `d79fdea` |
| n8n como fuente de inspiración | `INSPIRACION-N8N.md` | `79a98ff` |

### Operación

- **`kheepay.com` ahora sirve V4**, con base de datos nueva. V3 quedó **detenida, no borrada**, con sus datos intactos.
- La llave de OpenRouter está en `backend/.env` de V4 (fuera de git). La usa el agente (F7, F8, F10, F11, F14); el tope diario es de 0.50 USD por negocio.
- Estado al 2026-12-15: lo desplegado corresponde a `075c6bc` y `57e480a`. Pendientes de desplegar: `4e330f6` y los ajustes de IA en curso.
- Antes de cada despliegue: respaldo con `pg_dump` y verificación de `/api/health`.
- Las imágenes redundantes de Docker de versiones anteriores se borraron (unos 2.5 GB).

**Volver a V3:** detener V4 y arrancar V3, en ese orden, porque comparten el túnel.

```
cd V4 && docker compose stop
cd ../V3 && docker compose start
```

## 8. Decisiones abiertas

1. ¿El agente de la primera entrega solo edita datos (recomendado) o también genera código?
2. Modelo por defecto en OpenRouter (decidido: `openai/gpt-5-nano`, alternativa `google/gemma-4-26b-a4b-it`) y presupuesto diario por negocio (0.50 USD, configurable). Falta validar el modelo con herramientas.
3. ¿SearXNG entra como herramienta de búsqueda del agente?
4. ¿Cuándo entra el modelo local?
5. Tecnología del sandbox de código: gVisor, microVM u otra.
6. Licencia a futuro (AGPL con acuerdo de contribución u otra) si habrá nube con funciones exclusivas.

## 9. Riesgos

| Riesgo | Mitigación |
|---|---|
| Cambios en V4 se ven de inmediato en el sitio del jurado | Probar antes de desplegar; desplegar solo lo aditivo y verificado |
| Dependencia de pey (si construye su propio panel) | Presentarse como aliado que genera adopción de CoDi |
| Un QR personalizado que no se lea | El QR nunca se redibuja; verificación de lectura antes de publicar |
| Costo de IA descontrolado o un negocio que agota la llave compartida | Presupuesto por negocio y corte automático |
| La promesa ("sin código") no se cumple con usuarios reales | Probarlo con una persona no técnica y medir el tiempo al primer cobro |
| Llaves expuestas en el chat (pey y OpenRouter) | Rotarlas: pey después del hackatón, OpenRouter cuando el agente funcione |
