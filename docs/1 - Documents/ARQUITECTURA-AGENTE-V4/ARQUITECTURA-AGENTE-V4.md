# Arquitectura del agente de V4 · Khee Pay

> **Promesa:** de una integración técnica que requiere desarrollo, a una plataforma de cobro que un negocio puede instalar, configurar y operar.
>
> V4 cierra los pasos 3 a 5 del recorrido (configurar el negocio, publicar canales, operar) con un **agente de IA generativa encapsulado**: el negocio pide en lenguaje natural su sitio, su catálogo o sus QR, y el agente los construye dentro de un **sandbox aislado**, sobre un **chasis base** (front, back y base de datos), **sin acceso a las credenciales ni a la confirmación de pagos del núcleo de Khee**. La IA hace la *talacha* (personalizar el sitio, llenar productos, crear QR); no cobra ni mueve dinero.

Estado: propuesta de diseño. Nada de esto está implementado todavía.

## 1. Principios

1. **El agente hace la talacha, no mueve dinero.** Personaliza el sitio, llena productos y crea QR, pero nunca ve llaves de pey ni secretos y no puede confirmar, cancelar ni reembolsar pagos. **El QR lo genera pey; el monto y el concepto los fija Khee desde el catálogo.** El agente no crea cobros ni QR: solo personaliza el fondo y el marco de la tarjeta del QR cuando el negocio se lo pide.
2. **El agente propone; el negocio publica.** Todo cambio vive en un borrador (sandbox) con vista previa. Pasa a producción solo con aprobación humana y validación automática.
3. **Datos estructurados antes que código libre.** El chasis define qué se puede cambiar (tema, secciones, textos, productos, precios). El agente llena y ajusta ese esquema; no escribe código arbitrario en la primera fase.
4. **Mínimo privilegio y defensa en profundidad.** Herramientas tipadas, validación de esquema, límites de costo y de tasa, red cerrada y bitácora de cada acción.
5. **Soberanía de datos.** OpenRouter es la opción por defecto, pero el negocio puede usar un modelo local para que sus datos no salgan de su equipo.

## 2. Vista general

```
                    ┌──────────────── Núcleo Khee (edge) ────────────────┐
 Negocio ──panel──▶ │ Web PHP · API FastAPI · PostgreSQL · cliente pey    │ ◀── pey (CoDi)
                    │  cobros, QR, órdenes, conciliación, auditoría        │
                    └───────────▲───────────────────────────▲────────────┘
                                │ API interna acotada         │ publicar (con aprobación)
                                │ (solo lectura de catálogo,   │
                                │  crear cobro por producto)   │
 Negocio ──chat──▶  ┌───────────┴─────── Agente (orquestador) ┴────────────┐
 (lenguaje natural) │ herramientas tipadas · presupuesto · guardrails       │ ──▶ OpenRouter
                    │ bitácora y trazas                                     │     (o modelo local)
                    └───────────┬───────────────────────────────────────────┘
                                │ solo escribe en el borrador
                    ┌───────────▼──────────── Sandbox ─────────────────────┐
                    │ chasis: front + back + base de borrador              │
                    │ sin secretos · red cerrada · CPU/RAM/tiempo limitados │
                    │ vista previa privada                                  │
                    └──────────────────────────────────────────────────────┘
```

## 3. Componentes

### 3.1 Chasis base

Plantilla de sitio o tienda con front, back y base de datos propios, separada del panel de Khee.

- **Datos editables (esquema cerrado):** tema (colores, tipografía, logo), secciones (portada, catálogo, producto, contacto), textos, productos (nombre, descripción, precio, imagen, existencias) y canales de cobro (botón, QR por producto, enlace).
- **Cobro:** el chasis no cobra por sí mismo. Pide al núcleo un cobro o un QR para un producto con una llave de alcance reducido (solo crear cobros de ese negocio).
- **Sin reseñas ni calificaciones inventadas:** el chasis no las muestra si no vienen de datos reales.

### 3.2 Agente (orquestador)

Recibe la petición en lenguaje natural y la convierte en llamadas a **herramientas tipadas**. Ejemplos:

| Herramienta | Qué hace | Dónde escribe |
|---|---|---|
| `set_theme` | Colores, tipografía, logo | Borrador |
| `upsert_section` | Crea o edita una sección del sitio | Borrador |
| `upsert_product` | Crea o edita un producto | Borrador |
| `bulk_import_products` | Llena el catálogo desde texto, CSV o una foto de menú | Borrador |
| `write_copy` | Redacta textos (descripción, portada) | Borrador |
| `attach_payment_channel` | Asocia un botón, QR o enlace de cobro a un producto o al catálogo | Borrador |
| `style_qr_card` | Genera o ajusta el **fondo y el marco** de la tarjeta de un QR (por producto, mesa, evento o QR individual), solo bajo petición. El QR de pey se superpone sin modificarse | Borrador de la tarjeta |
| `preview` | Genera la vista previa privada | Sandbox |
| `request_publish` | Pide al negocio aprobar la publicación | Ninguno hasta aprobar |

Cada herramienta valida su entrada con un esquema y rechaza lo que no cumple (por ejemplo, precios negativos o HTML no permitido).

### 3.3 Sandbox

Entorno aislado donde vive el borrador.

- **Fase 1 (datos):** el borrador es un esquema o base separada del chasis; el agente solo escribe ahí mediante las herramientas. No ejecuta código.
- **Fase 3 (componentes a medida, opcional):** si se permite generar código, corre en un contenedor efímero con aislamiento reforzado (por ejemplo gVisor), sin red salvo la estrictamente necesaria, sin secretos, con límites de CPU, memoria y tiempo, y sistema de archivos de solo lectura salvo el directorio de trabajo.
- **Publicación:** validación automática (esquema, enlaces, que cada producto con precio tenga canal de cobro) y aprobación del negocio. Solo entonces el núcleo copia el borrador a producción y activa los QR.

### 3.4 Proveedor de modelos

- **OpenRouter** por defecto: API compatible con OpenAI, llamadas a herramientas y elección de modelo por tarea. [Verificar en la documentación oficial de OpenRouter al implementar: endpoints, encabezados y soporte de herramientas por modelo.]
- **Modelo local** opcional (por ejemplo vía Ollama) para soberanía de datos.
- La llave de OpenRouter es **por instalación** y vive en el entorno (`.env`), nunca en el repositorio. En la nube gestionada la pone el operador.

## 4. Seguridad y guardrails

| Riesgo | Control |
|---|---|
| Inyección de instrucciones (por ejemplo, desde un CSV o una foto de menú) | El contenido del negocio se trata como datos; las herramientas no permiten acciones fuera del borrador |
| El agente intenta confirmar, cancelar o reembolsar pagos, o leer llaves | No tiene herramientas ni credenciales para hacerlo; solo puede pedir QR acotados |
| Un QR con diseño que impida pagar | El QR de pey nunca se redibuja: se superpone con margen y contraste mínimos y se verifica que se lea antes de publicar la tarjeta |
| Monto o concepto equivocados | Los fija solo el núcleo, desde el catálogo; el agente no tiene herramienta para crear cobros |
| Contenido dañino o engañoso | Validación de esquema, lista de HTML permitido, revisión antes de publicar |
| Costo descontrolado | Presupuesto por negocio (tokens y monto por día), límite de tasa y corte automático |
| Fuga de datos | Sin secretos en el sandbox; opción de modelo local; registro de qué se envía al proveedor |
| Escape del sandbox (fase 3) | Contenedor efímero, aislamiento reforzado, sin red y con límites de recursos |

## 5. Operación del agente (Agent Ops y LLMOps)

- **Trazas:** cada conversación guarda petición, herramientas llamadas, resultado, modelo, tokens, costo y latencia.
- **Bitácora de auditoría:** cada cambio al borrador y cada publicación quedan registrados con su autor (persona o agente).
- **Evaluaciones:** un conjunto fijo de peticiones de referencia («crea una tienda de flores con 5 productos») que se corre al cambiar el modelo o los prompts.
- **Versionado de prompts y herramientas.**
- **Interruptor de apagado** por negocio y global.

## 5.1 Gobernanza de agentes

El agente se gobierna como cualquier otro actor del sistema: con identidad, permisos, límites y rastro.

| Control | Qué impone |
|---|---|
| **Identidad y permisos** | Cada agente tiene un rol y una lista blanca de herramientas, limitada a un solo negocio |
| **Presupuesto** | Tope diario y mensual por negocio (tokens y costo); al llegar al tope, el agente se detiene y avisa |
| **Límites de acción** | Máximo de pasos por petición, de productos por importación, de QR por lote y por día, y tiempo máximo por tarea |
| **Concurrencia** | Una tarea de agente a la vez por negocio, con cola |
| **Aprobación humana** | Obligatoria para publicar y para lotes de QR sobre un umbral; el borrador no la necesita |
| **Auditoría** | Cada herramienta llamada queda en la bitácora con su autor (agente o persona) |
| **Interruptor** | Apagado por negocio y global, sin afectar el cobro |

Los valores concretos (topes, umbrales, tiempos) son propuestas iniciales por validar con uso real.

## 5.2 Ahorro de recursos

Objetivo: que el agente quepa en un equipo modesto sin quitarle recursos al cobro, y que el costo de IA sea predecible.

- **Bajo demanda.** El agente no es un servicio siempre encendido: se activa con la petición y el sandbox es efímero, así que en reposo no consume.
- **El cobro tiene prioridad.** Límites de CPU, memoria y disco para el agente y el sandbox, con un tope global que reserva recursos al núcleo.
- **Cola con concurrencia baja** (una o dos tareas) para no saturar el equipo.
- **Modelo según la tarea.** Un modelo pequeño y barato para la talacha (llenar campos, dar formato) y uno mayor solo para redacción o casos ambiguos; OpenRouter permite elegirlo por tarea. [Verificar al implementar.]
- **Economía de tokens.** Contexto mínimo (solo el esquema y los datos relevantes), salidas estructuradas, importaciones por lotes y caché de resultados idénticos.
- **Lo determinista, sin IA.** Validación, formato y procesamiento de imágenes se hacen con código, no con el modelo.
- **Transparencia.** El negocio ve el costo y los tokens de cada tarea.
- **IA opcional.** El sistema funciona completo sin agente (fase 0); quien no quiera gastar en IA no paga nada.

## 6. Plan por fases

| Fase | Entrega | Paso del recorrido |
|---|---|---|
| **0. Base sin IA** | Productos y precios por negocio en base de datos; chasis de tienda que se dibuja desde esos datos; QR y enlace por producto | 3 y 4 |
| **1. Agente de datos** | Cliente de OpenRouter con presupuesto; herramientas tipadas; borrador con vista previa; publicar con aprobación | 3 y 4 |
| **2. Órdenes** | Orden = productos + cliente + cobro; estados y conciliación por orden | 5 |
| **3. Sandbox de código** | Componentes a medida en contenedor aislado | 4 |
| **4. Ops, gobernanza y ahorro de recursos** | Evaluaciones, trazas, modelo local, presupuestos, cola y enrutamiento de modelos | Todos |

La fase 0 va primero: sin catálogo en la base de datos el agente no tiene nada que llenar.

Las lecciones de seguridad tomadas de n8n y las ideas adoptadas están en [INSPIRACION-N8N.md](../../archivo/INSPIRACION-N8N/INSPIRACION-N8N.md). Herramienta opcional a evaluar: búsqueda autohospedada con SearXNG.

## 7. Decisiones abiertas

1. En la primera entrega, ¿el agente solo edita datos del chasis (recomendado) o también genera código?
2. Modelo por defecto en OpenRouter y presupuesto diario por negocio.
3. ¿El modelo local entra desde la fase 1 o en la fase 4?
4. Tecnología del sandbox de código (fase 3): contenedor con gVisor, microVM u otra.
5. ¿Se incluye SearXNG como herramienta de búsqueda del agente? Añade un contenedor y contenido externo no confiable.
