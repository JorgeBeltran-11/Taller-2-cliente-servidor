---
status: accepted
date: 2026-12-16
decision-makers: Jorge Beltran, Julio Maldonado
consulted: Equipo del proyecto Gimnasio UTPL
informed: Mgtr. Wayner Xavier Bustamante Granda
---

# 0002: Comunicación HTTP petición-respuesta con HTML en formularios, sin API REST/SSE

## Contexto y problema

Cliente y servidor se comunican por la red y hay que fijar el conector:
¿REST/JSON con contrato OpenAPI y eventos SSE (CS-002 del PDF), gRPC,
GraphQL, WebSocket, o el clásico HTTP petición-respuesta con formularios
HTML? Los clientes reales de este sistema son navegadores (PC y celular)
de un solo gimnasio, dentro de una red local; no hay socios externos ni
actualizaciones en tiempo real.

## Impulsores de la decisión

- Compatibilidad: cualquier navegador habla HTTP/HTML sin instalar nada (ISO 25010, compatibilidad).
- Simplicidad de depuración: peticiones y respuestas visibles en logs del servidor y en el navegador.
- Alcance actual: un único tipo de cliente (navegador) y operaciones CRUD de petición-respuesta.
- Seguridad: mantener en el servidor datos, reglas y credenciales (detalle en 0004).

## Opciones consideradas

1. **REST/JSON con OpenAPI + SSE (CS-002):** contrato formal, API reutilizable y notificaciones push.
2. **HTTP clásico con formularios HTML (MPA):** GET para leer y POST para crear/editar/eliminar, respuestas HTML.
3. **WebSocket/SSE como canal único:** conexión permanente para todo, incluidas las operaciones CRUD.

## Resultado de la decisión

Opción elegida: **2**. Cada operación es una petición HTTP
(`GET index.php?controller=X&action=Y`) o un envío de formulario `POST`
que el servidor responde con HTML completo o con una redirección al
listado. No se expone API JSON porque no hay otros clientes que la
consuman; crearla solo para “cumplir el estilo” añadiría una superficie
que nadie usa. SSE/WebSocket se descartan porque ningún requisito pide
datos en vivo sin recargar.

## Consecuencias

- Buena: estándar HTTP, transparente y fácil de auditar (logs de acceso del servidor).
- Buena: cero contratos que versionar; el navegador es el único cliente.
- Mala: sin API, una futura app móvil nativa o un socio externo no tendrían contrato reutilizable.
- Mala: sin push, los cambios hechos desde otro cliente se ven al recargar.
- Neutra: la evolución natural, si aparecen clientes móviles, es añadir una API REST/OpenAPI (CS-002) sin cambiar la base de datos.

## Confirmación

- Evidencia: los logs de `docker compose logs servidor` muestran las peticiones `GET/POST /index.php?controller=…&action=…` y el código 200 (ver `docs/auditoria/evidencias/`).
- Revisión: el router (`public/index.php`) solo despacha controladores que devuelven vistas; no existen rutas `/api`.
- Condición de revisión: si se requiere app móvil, integración externa o datos en vivo, se crea un ADR nuevo tipo CS-002.

## Pros y contras de las opciones

- REST/OpenAPI+SSE: interoperable y preparada para varios clientes, pero sobredimensionada para un único navegador interno.
- HTTP/HTML: simple y suficiente hoy; acopla la presentación al contrato (no hay API independiente).
- WebSocket único: bidireccional, pero pierde la semántica cacheable de HTTP y obliga a reinventar errores y autorización por mensaje.

## Más información

- Relacionado con CS-001 (reparto cliente/servidor) y CS-002 (decisión que aquí **no** se adopta, con su justificación de alcance).
- Vistas afectadas (4+1): procesos (conector HTTP) y física (red local entre nodos).
- Y-statement: En el contexto de un único cliente navegable en red local y sin necesidad de tiempo real, frente a la interoperabilidad futura, decidimos HTTP clásico con formularios HTML y descartamos REST/OpenAPI/SSE y WebSocket, para lograr simplicidad y auditabilidad, aceptando que una futura app móvil exigiría crear la API entonces.
