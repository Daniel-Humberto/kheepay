# n8n como fuente de inspiración · Khee Pay

n8n es una referencia para Khee Pay en dos sentidos: **lo que adoptamos como idea** y **los errores que queremos evitar**. Este documento deja constancia de ambos y de qué es verificado y qué no.

> **Declaración:** n8n es solo inspiración de modelo y de diseño. **No se copió código de n8n.** Su licencia es propia (Sustainable Use License), distinta de la AGPL-3.0 de Khee Pay, así que no podemos mezclar su código con el nuestro sin revisar la licencia. Khee Pay no tiene relación con n8n.

## 1. Qué adoptamos como idea

| Idea | Cómo la aplica Khee Pay |
|---|---|
| **Software abierto y autohospedable, con una nube administrada aparte.** La versión abierta funciona completa; la nube evita la configuración y suma soporte | Mismo modelo: AGPL-3.0, instalación con `./khee.sh`, y una nube gestionada futura [POR DEFINIR] |
| **Instalar y operar sin escribir código** | El recorrido instalar, conectar pey, configurar el negocio, publicar canales y operar |
| **Búsqueda autohospedada para los agentes** (n8n ofrece un nodo de [SearXNG](https://docs.n8n.io/integrations/builtin/cluster-nodes/sub-nodes/n8n-nodes-langchain.toolsearxng/), un metabuscador que se puede alojar uno mismo) | Herramienta opcional del agente con SearXNG propio, para que las consultas no salgan a terceros. Sus resultados se tratan como datos, nunca como instrucciones |
| **Aislar la ejecución de código generado por IA** (existen nodos de la comunidad como [Declaw](https://community.n8n.io/t/new-node-declaw-run-untrusted-ai-generated-code-safely-in-n8n-firecracker-microvm-sandboxes/298694), con microVM Firecracker) | Referencia para la fase 3 (sandbox de código): aislamiento real, no de lenguaje |

## 2. Errores que evitamos (lecciones)

La lección principal viene de los escapes del sandbox del nodo Code de n8n: [CVE-2026-1470 y CVE-2026-0863](https://research.jfrog.com/post/achieving-remote-code-execution-on-n8n-via-sandbox-escape/), publicados por JFrog, y una vulnerabilidad relacionada en el sandbox de Python (CVE-2026-25115). Un sandbox dentro del mismo proceso, que ejecuta código arbitrario, terminó permitiendo ejecución de código en el servidor.

| Lección | Qué hace Khee Pay |
|---|---|
| **No ejecutar código arbitrario dentro del proceso de la aplicación** | El agente de la primera entrega no ejecuta código: usa **herramientas tipadas** sobre un esquema cerrado |
| **Un sandbox de lenguaje no es un límite de seguridad** | Si algún día se permite código (fase 3), corre fuera del núcleo: contenedor efímero con aislamiento reforzado o microVM, sin red, sin secretos y con límites de recursos |
| **Quien puede editar flujos puede ejecutar código en el servidor** (la mitigación sugerida fue limitar la edición a usuarios de confianza) | El agente solo escribe en un **borrador**, y publicar exige validación automática y aprobación humana. El rol de administrador es el único que publica |
| **Mucha superficie: un nodo que ejecuta lo que sea** | Superficie mínima: lista cerrada de herramientas por negocio, cada una validada con esquema |
| **El agente y el núcleo comparten secretos** | El agente nunca ve llaves de pey ni secretos; no confirma, cancela ni reembolsa pagos |
| **Contenido externo como instrucciones** | Todo archivo subido, resultado de búsqueda o texto de un menú es dato no confiable; no puede disparar acciones fuera del borrador |
| **Dependencia de extensiones de terceros sin revisión** | Las integraciones y plugins entran por un punto de extensión definido y con permisos, no con acceso total |

Además, aplicamos a nuestro propio código el mismo criterio: pruebas de aislamiento entre negocios (el catálogo ya las tiene) y revisión de seguridad antes de cada publicación.

## 3. Qué falta verificar

- **Sandbox para sub-agentes en n8n 2.39.0:** una nota traducida lo menciona, pero no leí el detalle ni las notas de versión oficiales. [VERIFICAR]
- **Nodos de la comunidad (Declaw y similares):** son de terceros y no están auditados por nosotros. Se usan como referencia, no como dependencia.
- **Cifras de adopción o de seguridad** de n8n: no se citan aquí porque no las verifiqué.

## 4. Fuentes

- [Nodo SearXNG Tool, documentación de n8n](https://docs.n8n.io/integrations/builtin/cluster-nodes/sub-nodes/n8n-nodes-langchain.toolsearxng/)
- [Declaw: nodo de la comunidad con sandboxes Firecracker](https://community.n8n.io/t/new-node-declaw-run-untrusted-ai-generated-code-safely-in-n8n-firecracker-microvm-sandboxes/298694)
- [JFrog: escape del sandbox de n8n (CVE-2026-1470 y CVE-2026-0863)](https://research.jfrog.com/post/achieving-remote-code-execution-on-n8n-via-sandbox-escape/)
- [Blog de n8n: AI agent sandbox](https://blog.n8n.io/ai-agent-sandbox)
- [Guía de autohospedaje de n8n con sandbox y búsqueda privada](https://blog.elest.io/self-host-n8n-ai-sandboxed-code-execution-and-private-search/)

Consultadas el 15-dic-2026.
