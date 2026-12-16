---
status: accepted
date: 2026-12-16
decision-makers: Jorge Beltran, Julio Maldonado
consulted: Equipo del proyecto Gimnasio UTPL
informed: Mgtr. Wayner Xavier Bustamante Granda
---

# 0004: El servidor es la autoridad de validación; el cliente solo ayuda en UX

## Contexto y problema

Las reglas del gimnasio (precios no negativos, stock ≥ 0, casillero ocupado
con miembro asignado, salida no anterior a la entrada, nombres únicos,
miembro válido en rutinas/dieta/accesos) deben cumplirse siempre, pero el
formulario del navegador puede manipularse o fallar. Hay que decidir
dónde se valida cada regla. Es la decisión CS-005 del PDF, adaptada a una
MPA sin API.

## Impulsores de la decisión

- Seguridad e integridad (ISO 25010): ninguna petición directa debe saltarse una regla; el cliente no es confiable.
- Experiencia: los errores obvios se señalan enseguida (campos requeridos en el navegador).
- Mantenibilidad: una sola fuente de verdad para las reglas de negocio, en el servidor.
- Defensa en profundidad: restricciones `CHECK`/`UNIQUE`/FK en PostgreSQL como última barrera.

## Opciones consideradas

1. **Validar solo en el cliente:** inmediata, pero insegura; una petición directa se salta todo.
2. **Validar solo en el servidor:** segura, pero el usuario descubre errores triviales recién al enviar.
3. **Servidor autoritativo + ayudas de UX en el cliente (elegida):** el servidor valida todo en cada petición (controladores `validate()` + restricciones de BD); el cliente solo repite lo sintáctico con atributos HTML5 (`required`, `min`, `type`) y un JavaScript mínimo de experiencia. *Adaptación consciente de CS-005:* aquí no hay un JSON Schema/OpenAPI compartido del que deriven ambos lados, porque no existe API (ver 0002); las reglas sintácticas se declaran en el HTML y se revalidan en el servidor.

## Resultado de la decisión

Opción elegida: **3 en su variante adaptada**. Cada controlador del
servidor valida antes de escribir (formatos, rangos, listas cerradas,
unicidad y existencia del miembro) usando sentencias preparadas; la base
además impone `CHECK`, `UNIQUE` y FK. El JavaScript del cliente
(`public/assets/js/main.js`) solo marca campos vacíos y oculta alertas;
si se desactiva, el servidor sigue rechazando datos inválidos.

## Consecuencias

- Buena: la integridad no depende del navegador.
- Buena: una petición hostil por fuera de la interfaz recibe el formulario con errores y no escribe datos.
- Mala: algunas reglas se escriben dos veces (atributos HTML + validación PHP) y pueden divergir si no se cuidan.
- Mala: sin CSRF tokens ni autenticación (ver 0003), la autoridad de validación no sustituye controles de acceso.
- Neutra: los errores se muestran en el mismo formulario, campo por campo.

## Confirmación

- Prueba de “cliente hostil” en la auditoría: se enviaron POST directos (sin navegador) con nombre de servicio duplicado y con casillero ocupado sin miembro; el servidor devolvió el error y no creó registros (`docs/auditoria/evidencias/03-pruebas-cliente-hostil.txt`).
- Revisión: todos los modelos usan `prepare()`; no quedan `->query()` con datos; las vistas escapan con `htmlspecialchars()`.
- Verificación en pipeline: el job de seguridad busca funciones peligrosas y patrones de consulta (0006).

## Pros y contras de las opciones

- Solo cliente: retroalimentación inmediata, pero es una vulnerabilidad, no una opción válida.
- Solo servidor: una única implementación segura; experiencia más lenta ante errores triviales.
- Servidor autoritativo + UX en cliente: seguridad con buena experiencia; exige mantener ambas validaciones alineadas.

## Más información

- Relacionado con CS-005 del PDF (autoridad en el servidor) y con 0002/0003 de este registro.
- Si el sistema adopta API (futura CS-002), la forma completa de CS-005 sería derivar la validación del cliente desde el esquema OpenAPI compartido.
- Vistas afectadas (4+1): lógica (reglas en controladores/modelos) y escenarios (crear desde PC o celular con las mismas reglas).
- Y-statement: En el contexto de formularios manipulables desde cualquier navegador, frente a reglas que no deben saltarse, decidimos que el servidor valide todo en cada petición y que el cliente solo ayude en UX, descartando validar solo en el cliente, para lograr integridad sin depender del navegador, aceptando duplicar lo sintáctico en HTML y PHP hasta que exista un esquema compartido.
