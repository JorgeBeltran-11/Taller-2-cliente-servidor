---
status: accepted
date: 2026-12-16
decision-makers: Jorge Beltran, Julio Maldonado
consulted: Equipo del proyecto Gimnasio UTPL
informed: Mgtr. Wayner Xavier Bustamante Granda
---

# 0003: Servidor sin estado de sesión (sin autenticación en esta versión)

## Contexto y problema

En Cliente-Servidor hay que decidir dónde vive el estado de la
conversación: sesión en memoria del servidor con afinidad (CS-003 del
PDF, ya reemplazada), sesión compartida en Redis, o servidor sin estado
con tokens (CS-004). Este sistema, en su alcance académico actual, **no
tiene inicio de sesión**: no hay usuarios autenticados ni roles.

## Impulsores de la decisión

- Escalabilidad del servidor: cualquier petición la puede atender cualquier proceso sin afinidad (ISO 25010, flexibilidad).
- Simplicidad: sin identidad de usuario no hay sesión que guardar.
- Seguridad (límite aceptado): al no haber autenticación, cualquier cliente de la red puede usar las rutas; esto se acepta solo porque el despliegue es en red local del gimnasio y se revisará antes de exponerlo.

## Opciones consideradas

1. **Sesión en memoria + afinidad (CS-003):** simple, pero acopla al cliente a una instancia y pierde sesiones al reiniciar.
2. **Sesión en almacén compartido (Redis):** cualquier instancia atiende cualquier petición, con un componente crítico más que operar.
3. **Sin estado de sesión (decisión actual):** ninguna sesión ni tokens, porque no hay autenticación; el único estado persistente son los datos en PostgreSQL. Si se agrega login, se adoptará CS-004 (JWT de vida corta + refresh rotativo), no la opción 1.

## Resultado de la decisión

Opción elegida: **3, en su forma actual de “sin autenticación”**.
Cada petición HTTP es independiente: el router despacha al controlador,
este lee/escribe en la base y responde. No hay cookies de sesión ni
tokens en el código. Esto hace al servidor replicable sin afinidad,
aunque hoy corre una sola instancia.

## Consecuencias

- Buena: sin afinidad ni almacén de sesión; reiniciar el servidor no pierde “sesiones” porque no existen.
- Buena: dos clientes distintos (PC y celular) ven los mismos datos sin interferirse.
- Mala: **no hay control de acceso**: quien alcance la IP del servidor en la red puede crear/editar/eliminar. Riesgo aceptado solo en LAN de práctica.
- Mala: si mañana se pide login, habrá que diseñar tokens (CS-004) y proteger todas las rutas.
- Neutra: el estado del negocio (miembros, servicios, accesos…) vive solo en PostgreSQL.

## Confirmación

- Búsqueda en el código: no existen `session_start`, `$_SESSION`, cookies de autenticación ni tokens (ver evidencia de auditoría `02-auditoria-de-codigo.txt`).
- Prueba: dos clientes (navegador en PC y celular) alternan peticiones sin iniciar sesión y ven los mismos datos.
- Condición de revisión: en cuanto se requiera autenticación/autorización, este ADR se reemplaza por uno tipo CS-004 antes de exponer el sistema fuera de la LAN.

## Pros y contras de las opciones

- Memoria + afinidad (CS-003): implementación inmediata y revocación instantánea, pero rompe el escalado horizontal.
- Redis compartido: escala sin afinidad, pero suma un componente crítico para un problema que hoy no existe.
- Sin estado actual: cero infraestructura extra y servidor replicable; a cambio, sin autenticación todavía.

## Más información

- Relacionado con CS-003 (reemplazado en el PDF) y CS-004 (elegido como camino futuro si hay login).
- Vistas afectadas (4+1): procesos (sin afinidad entre peticiones) y física (una instancia basta hoy).
- Y-statement: En el contexto de una aplicación interna sin autenticación, frente a la necesidad de atender peticiones independientes desde cualquier cliente, decidimos no mantener sesión en el servidor y descartamos la afinidad y Redis, para lograr simplicidad y replicabilidad, aceptando que no existe control de acceso hasta que un ADR futuro tipo CS-004 lo agregue.
