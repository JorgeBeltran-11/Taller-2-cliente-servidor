---
status: accepted
date: 2026-12-16
decision-makers: Jorge Beltran, Julio Maldonado
consulted: Equipo del proyecto Gimnasio UTPL
informed: Mgtr. Wayner Xavier Bustamante Granda
---

# 0000: Registrar las decisiones de arquitectura con ADR

## Contexto y problema

El sistema del Gimnasio UTPL se construyó sobre el repositorio base del
docente, que ya separaba cliente y servidor, pero las razones de las
decisiones importantes (renderizado en servidor, validación en servidor,
despliegue en dos nodos) no estaban escritas. Sin ese registro, el porqué
se pierde cuando cambia el equipo (conocimiento arquitectónico, PDF §1.3).

## Impulsores de la decisión

- Trazabilidad: requisito → decisión → arquitectura resultante (ISO/IEC/IEEE 42010, PDF §2.1).
- Evaluación del curso: validar que el desarrollo cumple los ADR del estilo Cliente-Servidor (CS-001…CS-006 del PDF).
- Mantenibilidad: que un compañero nuevo entienda las decisiones sin releer todo el código.

## Opciones consideradas

1. Sin registro: dejar solo el código y los comentarios.
2. Un único documento de arquitectura en prosa (wiki o Word fuera del repo).
3. ADR individuales en Markdown dentro del repo (`docs/adr/`), numerados y versionados (docs as code, PDF §6.4).

## Resultado de la decisión

Opción elegida: **3**. Cada decisión significativa se registra en un
archivo `0001-…`, `0002-…`, etc., con plantilla MADR 4.0.0 en español,
estado, fecha y responsables. El índice vive en `docs/adr/README.md`.

## Consecuencias

- Buena: el rationale queda junto al código y sobrevive a cambios de equipo.
- Buena: la auditoría puede comprobar cumplimiento ADR por ADR.
- Mala: hay que mantener el registro; un ADR aceptado no se edita, se reemplaza.
- Neutra: el formato es Markdown, legible en GitHub sin herramientas extra.

## Confirmación

- Existen estos archivos en el repositorio y están enlazados desde el índice.
- El informe de auditoría cita cada ADR y su evidencia (`docs/auditoria/`).

## Pros y contras de las opciones

- Sin registro: simple, pero el conocimiento se evapora (PDF §1.3).
- Documento único: fácil de leer, pero mezcla varias decisiones y envejece mal.
- ADR en el repo: trazable y revisable en PR; cuesta disciplina de mantenimiento.

## Más información

- PDF del curso: §1.3 (arquitectura como conjunto de decisiones), §6.3 (numeración), §6.4 (docs as code).
- Vistas afectadas (4+1): desarrollo y escenarios.
- Y-statement: En el contexto de un trabajo en pareja evaluado por auditoría, frente a la pérdida del rationale, decidimos registrar cada decisión significativa como ADR en el repositorio y descartamos el documento único externo, para lograr trazabilidad, aceptando mantener el registro actualizado.
- Revisar si el registro supera ~100 entradas o si el equipo adopta otra herramienta (PDF §6.3, §6.5).
