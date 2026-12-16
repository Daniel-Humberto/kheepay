# Visión V4 · Khee Pay

> **Khee Pay no busca competir con pey. Busca democratizar el acceso y la adopción de CoDi mediante una plataforma de software abierta, sencilla, extensible y autohospedable.**
>
> **No debe limitarse a facilitar la generación de cobros CoDi: debe facilitar todo lo que sucede antes, durante y después de un cobro.**

| Momento | Qué necesita el negocio | Pilar principal |
|---|---|---|
| **Antes** | Poder empezar: instalar, conectar pey, publicar lo que vende | Accesibilidad · Simplicidad |
| **Durante** | Cobrar sin fricción por el canal que use su cliente | Simplicidad |
| **Después** | Saber qué se pagó, conciliar, reportar y auditar | Operabilidad |
| **Siempre** | Que otros construyan encima y que el negocio decida dónde corre | Extensibilidad · Autonomía |

Estado: ✅ existe en V3 (estable) · ⚠️ parcial · ❌ por construir.

## 1. Accesibilidad: que cualquier negocio pueda comenzar

Reducir las barreras técnicas y económicas para incorporar CoDi.

| Capacidad | Estado | Notas |
|---|---|---|
| Instalación sencilla | ✅ | `./khee.sh install` |
| Despliegue local o VPS | ✅ | Modos local, Cloudflare Tunnel, proxy propio y túnel rápido |
| Configuración guiada de pey | ✅ | Registro en tres caminos y asistente de 4 pasos |
| Sin integración propia | ✅ | Cobros desde el panel, sin escribir código |
| Documentación para usuarios no técnicos | ⚠️ | `INSTALL.md` es técnico; falta una guía de uso paso a paso con capturas |

**Resultado:** pasar de no saber cómo implementar CoDi a poder cobrar con él.

## 2. Simplicidad: que cobrar sea intuitivo

Convertir las capacidades técnicas de CoDi en experiencias que un negocio pueda entender.

| Capacidad | Estado | Notas |
|---|---|---|
| Generación de QR | ✅ | QR CoDi único por cobro |
| Enlaces de cobro | ✅ | Página de pago para celular |
| Widgets integrables | ⚠️ | Existe API pública `/v1` y tienda demo; falta un widget documentado y empaquetado |
| Catálogos y tiendas digitales | ❌ | La tienda demo tiene productos fijos en `demo-tienda.php` y reseñas de ejemplo; hace falta catálogo por negocio en base de datos |
| Flujos de cobro reutilizables | ❌ | Plantillas de cobro (monto, concepto, vigencia) para repetir con un clic |

**Resultado:** el comercio no necesita entender APIs, webhooks ni integraciones.

## 3. Operabilidad: que el negocio pueda administrar sus cobros

Una de las mayores oportunidades de diferenciación.

| Capacidad | Estado | Notas |
|---|---|---|
| Historial de operaciones | ✅ | Transacciones con línea de tiempo por cobro |
| Estados de pago verificables | ✅ | Webhook firmado y «Verificar con pey» |
| Gestión de órdenes | ❌ | Hoy solo hay cobros; falta la orden (productos, cliente, entrega) |
| Conciliación | ✅ | Pantalla de conciliación contra pey |
| Reportes y exportaciones | ⚠️ | Verificar la exportación actual; faltan reportes por periodo y sucursal |
| Sucursales y usuarios | ✅ | Roles administrador y caja con sucursales |
| Auditoría y trazabilidad | ✅ | Bitácora de auditoría |

**Resultado:** CoDi deja de ser una función aislada y se convierte en parte del funcionamiento cotidiano del negocio.

## 4. Extensibilidad: que otros puedan construir sobre Khee

Khee Pay no debe resolver todos los casos de uso por sí mismo: debe permitir que otros los resuelvan.

| Capacidad | Estado | Notas |
|---|---|---|
| API propia | ✅ | `POST /v1/charges` con llaves de API |
| Webhooks documentados | ⚠️ | Hay notificaciones salientes; falta documentarlas con ejemplos y firma |
| SDKs y ejemplos | ❌ | Empezar por ejemplos en JavaScript y Python |
| Plugins e integraciones | ❌ | Definir el punto de extensión antes de escribir plugins |
| Arquitectura modular | ⚠️ | Capas separadas (web, API, cliente de pey); falta una interfaz formal para módulos |
| Adaptadores para plataformas comerciales | ❌ | Por ejemplo, tiendas en línea existentes |

**Resultado:** desarrolladores y empresas crean soluciones sin volver a implementar la integración con CoDi.

## 5. Autonomía: que el negocio tenga el control

La apertura debe ser una característica técnica real, no solo una licencia en GitHub.

| Capacidad | Estado | Notas |
|---|---|---|
| Código abierto, AGPL-3.0 | ✅ | |
| Autohospedaje y control de datos | ✅ | Base de datos propia del negocio |
| Despliegue en hardware accesible | ⚠️ | En reposo usa ~100 MB de RAM (medido el 15-dic-2026); falta medir bajo carga y en un equipo modesto real |
| Docker Compose y documentación de instalación | ✅ | |
| Alternativa cloud administrada | ❌ | Modelo tipo n8n, después del hackatón |

**Resultado:** el usuario decide dónde ejecutar Khee y cómo administrar su infraestructura.

## Prioridades propuestas para V4

El alcance definitivo, con funcionalidades, cambios y orden de construcción, está en [ALCANCE-V4.md](../ALCANCE-V4/ALCANCE-V4.md).

El diseño del agente de IA generativa (OpenRouter, sandbox y chasis base) está en [ARQUITECTURA-AGENTE-V4.md](../ARQUITECTURA-AGENTE-V4/ARQUITECTURA-AGENTE-V4.md).

Los huecos (❌ y ⚠️) ordenados por impacto en «antes, durante y después»:

1. **Catálogo y tienda por negocio** (Simplicidad): productos y precios en base de datos, plantillas cerradas y, después, ajuste asistido por IA. Quitar las reseñas de ejemplo.
2. **Órdenes** (Operabilidad): unir productos, cliente y cobro; base para la tienda y los reportes.
3. **Flujos de cobro reutilizables** (Simplicidad).
4. **Reportes y exportaciones** por periodo y sucursal (Operabilidad).
5. **Webhooks salientes documentados y ejemplos de SDK** (Extensibilidad).
6. **Guía para usuarios no técnicos** y **medición en hardware modesto** (Accesibilidad y Autonomía).

Contexto de mercado (políticas para reducir el efectivo con pagos QR, usabilidad de apps bancarias): [VERIFICAR fuentes antes de citarlas en documentos públicos].
