---
status: accepted
date: 2026-12-16
decision-makers: Jorge Beltran, Julio Maldonado
consulted: Equipo del proyecto Gimnasio UTPL
informed: Mgtr. Wayner Xavier Bustamante Granda
---

# 0001: Cliente delgado con renderizado en el servidor (MPA)

## Contexto y problema

Hay que repartir la lógica de presentación entre el navegador y el servidor
PHP: ¿un cliente grueso tipo SPA que renderiza todo en el navegador, un
cliente delgado multipágina (MPA) donde el servidor genera todo el HTML,
o SSR con hidratación selectiva? Es la decisión CS-001 del PDF, adaptada
a este sistema: una aplicación interna de CRUD del gimnasio, sin requisito
de indexación en buscadores ni de interactividad compleja tipo carrito.

## Impulsores de la decisión

- Adecuación funcional (ISO 25010): los CRUD deben funcionar incluso con JavaScript desactivado o limitado.
- Capacidad de interacción: formularios simples y listados en PC y celular.
- Mantenibilidad: el equipo ya trabaja con PHP y plantillas del repositorio base (modelos/controladores/vistas).
- Costo: evitar un framework JS nuevo y un proceso de build adicional.
- Desempeño percibido razonable en redes locales (escenario: listar Servicios desde el celular en la LAN debe responder en < 2 s en la red local de la vivienda; meta ilustrativa).

## Opciones consideradas

1. **SPA pura (cliente grueso):** HTML casi vacío + JavaScript que consume una API JSON.
2. **MPA clásica (cliente delgado):** el servidor PHP genera todo el HTML con plantillas; JavaScript mínimo, solo UX.
3. **SSR con hidratación selectiva:** framework híbrido que genera HTML en servidor e hidrata componentes interactivos.

## Resultado de la decisión

Opción elegida: **2 (MPA clásica, servidor genera el HTML)**. Es la
opción que mejor encaja con el stack y el repositorio base (PHP +
plantillas en `views/`): el navegador solo presenta y captura datos,
y todo el procesamiento ocurre en el servidor. La opción 3 se descartaría
por complejidad innecesaria: no hay requisito de SEO ni de interactividad
rica que la justifique. La SPA se descarta porque obligaría a crear una
API JSON nueva y a reescribir la presentación en JavaScript.

## Consecuencias

- Buena: las páginas llegan completas; funcionan sin JavaScript y en dispositivos modestos.
- Buena: el cliente es delgado y sin estado de aplicación; cualquier navegador sirve como cliente.
- Mala: cada acción recarga la página completa (sin navegación fluida de SPA).
- Mala: el servidor paga CPU de renderizado en cada petición.
- Neutra: sin SEO ni vistas previas en redes sociales, el beneficio central de SSR de CS-001 no aplica aquí.

## Confirmación

- Evidencia: la respuesta HTTP a `GET /index.php?controller=service&action=index` contiene la tabla completa en el HTML (ver `docs/auditoria/evidencias/`).
- Revisión de código: `public/assets/js/main.js` solo mejora UX (ocultar alertas, marcar requeridos); ninguna regla de negocio vive solo en el cliente.
- Si en el futuro se exige interactividad rica o SEO, revisar esta decisión (condición de revisión heredada de CS-001).

## Pros y contras de las opciones

- SPA pura: fluida tras la carga y servidor solo-API, pero primer contenido lento en móviles modestos y exige API nueva.
- MPA clásica: simple, robusta y rápida en el primer contenido; interactividad limitada a recargas de página.
- SSR con hidratación: combina HTML completo e interactividad, pero es la opción más compleja de operar y el equipo no la necesita.

## Más información

- Relacionado con CS-001 del PDF (esta es su opción 2, MPA clásica, elegida por el contexto de una aplicación interna PHP).
- Relacionado con 0002 (protocolo) y 0005 (dos nodos).
- Vistas afectadas (4+1): procesos (el renderizado ocurre en el nodo servidor) y escenarios (listar/crear desde PC o celular).
- Y-statement: En el contexto de una aplicación interna de CRUD sin requisito de SEO ni de interactividad rica, frente a la necesidad de servirla desde navegadores y celular con el stack PHP existente, decidimos una MPA con cliente delgado y descartamos la SPA y la hidratación selectiva, para lograr simplicidad y funcionamiento sin JavaScript, aceptando recargar la página en cada acción.
