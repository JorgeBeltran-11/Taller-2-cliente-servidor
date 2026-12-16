# Decision log — Arquitectura Cliente-Servidor (Gimnasio UTPL)

Registro de decisiones de arquitectura (ADR) del proyecto, en formato
MADR 4.0.0 (títulos en español), elaboradas en pareja:

- **Jorge Beltran**
- **Julio Maldonado**

| N.º | Título | Estado | Fecha |
|---|---|---|---|
| [0000](0000-registrar-decisiones-con-adr.md) | Registrar las decisiones de arquitectura con ADR | accepted | 2026-12-16 |
| [0001](0001-cliente-delgado-renderizado-en-servidor.md) | Cliente delgado con renderizado en el servidor (MPA) | accepted | 2026-12-16 |
| [0002](0002-http-peticion-respuesta-html.md) | Comunicación HTTP petición-respuesta con HTML en formularios, sin API REST/SSE | accepted | 2026-12-16 |
| [0003](0003-servidor-sin-estado-de-sesion.md) | Servidor sin estado de sesión (sin autenticación en esta versión) | accepted | 2026-12-16 |
| [0004](0004-servidor-autoridad-de-validacion.md) | El servidor es la autoridad de validación; el cliente solo ayuda en UX | accepted | 2026-12-16 |
| [0005](0005-dos-nodos-cliente-y-servidor.md) | Despliegue en dos nodos: cliente en su dispositivo y servidor PHP + PostgreSQL | accepted | 2026-12-16 |
| [0006](0006-devsecops-como-fitness-functions.md) | Pipeline DevSecOps como fitness functions de la arquitectura | accepted | 2026-12-16 |

Reglas de ciclo de vida (PDF, §6): un ADR aceptado no se edita; si una
decisión cambia, se crea un ADR nuevo que lo reemplaza
(`superseded by …`) y solo se actualiza el estado del anterior.
Numeración secuencial sin reutilizar números.
