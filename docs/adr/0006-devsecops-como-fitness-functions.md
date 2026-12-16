---
status: accepted
date: 2026-12-16
decision-makers: Jorge Beltran, Julio Maldonado
consulted: Equipo del proyecto Gimnasio UTPL
informed: Mgtr. Wayner Xavier Bustamante Granda
---

# 0006: Pipeline DevSecOps como fitness functions de la arquitectura

## Contexto y problema

Una decisión de arquitectura sin verificación es solo una intención
(PDF, batería CS: “Un ADR sin confirmación es solo una intención”).
El repositorio ya traía un pipeline DevSecOps con GitHub Actions; hay que
decidir si se usa como mecanismo de confirmación (fitness functions,
PDF §6.7) de las decisiones 0001–0005 o si basta una revisión manual.

## Impulsores de la decisión

- Seguridad (ISO 25010): detectar funciones peligrosas, consultas sin preparar, salidas sin escapar y secretos en cada cambio.
- Adecuación funcional: garantizar que `database/schema.sql` sigue siendo ejecutable (la base de los 10 módulos).
- Gobernanza ligera: evidencia automática por commit, sin procesos pesados (PDF §3.6).

## Opciones consideradas

1. **Solo revisión manual:** leer el diff antes de subir; barato, pero no repetible ni auditable a cada commit.
2. **Pipeline existente como fitness functions (elegida):** reutilizar los workflows `ci-cd.yml`, `security.yml` y `deploy.yml` (sintaxis PHP, PHPCS, PHPStan, búsquedas de patrones de seguridad, auditoría de dependencias, prueba del esquema en PostgreSQL y artefacto de build).
3. **Herramientas dedicadas por decisión:** ArchUnit y suites propias por invariante; potente en Java, desproporcionado en este PHP sin framework.

## Resultado de la decisión

Opción elegida: **2**. Cada push a `main` ejecuta los tres workflows y
sus resultados son la confirmación de 0001–0005: código que viola las
reglas (p. ej. `->query()` con datos, funciones peligrosas) queda
expuesto en Actions y en los reportes `build-report`/`security-report`.

## Consecuencias

- Buena: verificación automática y evidenciable de seguridad y del esquema.
- Buena: el pipeline del repositorio del docente se cumple tal cual, sin inventar infraestructura nueva.
- Mala: varios pasos de análisis están configurados con `continue-on-error: true` en los workflows existentes, así que actúan como advertencia visible más que como bloqueo duro; se deja como observación de auditoría endurecerlos antes de producción.
- Neutra: PHPCS/PHPStan ya corrían “no bloqueantes”; el valor está en la trazabilidad por commit.

## Confirmación

- Corrida real: commit `d9e6ae1` → CI/CD Pipeline - DevSecOps, Security Scan y Deploy en **success** (GitHub Actions, ver informe de auditoría).
- Búsquedas locales equivalentes: sin `->query(`, sin funciones peligrosas, vistas con `htmlspecialchars()`, credenciales por variables de entorno (ver evidencias `02-auditoria-de-codigo.txt`).
- Condición de revisión: antes de un despliegue real, convertir los pasos de seguridad en bloqueantes y agregar CSRF/autenticación (0003/0004).

## Pros y contras de las opciones

- Manual: cero costo de máquina, cero repetibilidad.
- Pipeline existente: evidencia por commit con el mecanismo ya impuesto por el curso; algunos chequeos no bloquean (deuda declarada).
- Herramientas dedicadas: máxima fuerza de gobierno, costo y curva injustificados hoy.

## Más información

- Relacionado con PDF §6.7 (fitness functions), §3.6 (evaluaciones ligeras) y la confirmación de CS-005.
- Vistas afectadas (4+1): desarrollo (pipeline) y procesos (validación en cada cambio).
- Y-statement: En el contexto de un repositorio ya gobernado por un pipeline DevSecOps, frente a la necesidad de confirmar las decisiones de forma repetible, decidimos usar los workflows existentes como fitness functions y descartamos la revisión solo manual y las herramientas dedicadas, para lograr evidencia automática por commit, aceptando que algunos análisis hoy son advertencias y no bloqueos.
