# Informe de auditoría — Validación Cliente-Servidor (2 nodos)

**Proyecto:** Sistema de Gestión de Gimnasio UTPL (Taller #2, Arquitectura de Software)
**Equipo (pareja):** Jorge Beltran · Julio Maldonado
**Asignatura:** Arquitectura de Software (DSOF_4069) — UTPL, Carrera de Computación
**Fecha de auditoría:** 2026-12-16
**Base normativa:** PDF del curso “Decisiones arquitectónicas y ADR” (Parte I: MADR 4.0.0, ciclo de vida, fitness functions; Parte II: batería Cliente-Servidor CS-001…CS-006)

---

## 1. Resumen ejecutivo

Se validó el sistema contra el estilo arquitectónico **Cliente-Servidor**
con dos nodos y contra los ADR de ese estilo del PDF.

**Veredicto: CUMPLE el estilo Cliente-Servidor en 2 nodos**, con la
arquitectura registrada en los ADR propios `docs/adr/0000`–`0006`.
La aplicación es un cliente delgado (navegador) que pide por HTTP y un
servidor PHP + PostgreSQL que centraliza datos, reglas y validación.
El pipeline DevSecOps terminó en verde en GitHub Actions para el commit
auditado.

Además se detectaron observaciones honestas (sin autenticación, sin
API REST/SSE, eliminaciones por GET heredadas del patrón base y pasos
del pipeline no bloqueantes), documentadas en la sección 7 con su
recomendación. Ninguna invalida el estilo, pero condicionan exponer el
sistema fuera de la LAN académica.

## 2. Alcance y método aplicado

Siguiendo el flujo del PDF (QAW → ADD → ADR → evaluación ligera):

1. **Inspección de código:** router, controladores, modelos, vistas,
   configuración, Docker y workflows de GitHub Actions; conteos de
   patrones de seguridad (evidencia `02-auditoria-de-codigo.txt`).
2. **Validación en dos nodos:** ejecución real en Docker, IPs y logs
   (`01-validacion-dos-nodos.txt`), captura de pantalla (`04-…png`).
3. **Pruebas de cliente hostil:** POST directos sin interfaz que el
   servidor debe rechazar (`03-pruebas-cliente-hostil.txt`).
4. **Contraste con la batería CS-001…CS-006** del PDF y registro de las
   decisiones propias en MADR 4.0.0 (`docs/adr/`).
5. **Pipeline:** corridas de GitHub Actions del commit `d9e6ae1`
   (CI/CD DevSecOps, Security Scan y Deploy: **success**).

## 3. Arquitectura observada (2 nodos)

![Diagrama Cliente-Servidor — 2 nodos](evidencias/05-diagrama-cliente-servidor.png)

| Nodo | Qué ejecuta | Dirección / puerto |
|---|---|---|
| **Nodo 1 — Cliente** | Navegador (PC y celular) con HTML/CSS; JS solo de UX (`main.js`) | Su propia IP en la LAN; apunta a la IP del servidor |
| **Nodo 2 — Servidor** | Contenedor PHP (router → controladores → modelos) + contenedor PostgreSQL en red interna Docker | IP Wi-Fi de la PC servidor `172.17.167.126` (sesión 2026-12-16, red universitaria); puerto web `8000` |

El conector es HTTP petición-respuesta. El cliente inicia las peticiones
(`GET` listados/formularios, `POST` crear/editar/eliminar) y el servidor
responde HTML completo o redirige al listado. El navegador nunca habla
directamente con PostgreSQL.

## 4. Validación con dos nodos

Resultados de la sesión de auditoría (detalle en `01-validacion-dos-nodos.txt`):

- `docker compose ps`: `gimnasio-db` **Up (healthy)** y `gimnasio-servidor` **Up** (puerto 8000).
- Los 6 módulos (Servicios, Casilleros, Rutinas, Alimentación, Accesos,
  Productos) respondieron **HTTP 200** tanto por `localhost` como por la
  **IP LAN del servidor**, con `Content-Type: text/html` y el mismo
  tamaño de página en ambos casos: el contenido lo genera el servidor.
- Los logs del servidor muestran cada petición entrando:
  `GET /index.php?controller=service&action=index [200]`, etc.
- Antecedente en sesión anterior: la validación con un **dispositivo
  cliente separado** (celular en la misma red Wi-Fi, casa y universidad)
  abrió `http://<IP-de-la-PC-servidor>:8000` y creó datos visibles luego
  en la PC, grabado en el video del Taller #2.

Captura de la aplicación sirviendo datos desde el servidor:

![Captura de la aplicación](evidencias/04-captura-rutinas.png)

## 5. Matriz de cumplimiento con los ADR del PDF (Cliente-Servidor)

| ADR del PDF | Decisión del proyecto | Estado | Evidencia / ADR propio |
|---|---|---|---|
| CS-001 Renderizado en servidor / hidratación selectiva | **Adaptado:** MPA cliente delgado; el servidor genera todo el HTML (opción 2 de CS-001), sin hidratación porque no hay requisito de SEO ni interactividad rica | Cumple (adaptado) | ADR-0001; respuestas HTML completas; `main.js` solo UX |
| CS-002 API REST OpenAPI + SSE | **No adoptado, justificado:** un solo cliente navegador interno, sin socios ni tiempo real; se mantiene HTTP/HTML por formularios | No aplica hoy | ADR-0002 (condición de revisión si aparecen app móvil/socios) |
| CS-003 Sesión en memoria + afinidad | **No aplica:** está `superseded by CS-004` en el propio PDF y aquí no hay sesiones | No aplica | ADR-0003 |
| CS-004 Servidor sin estado con tokens | **Análogo parcial:** el servidor no guarda estado de sesión (sin sesiones ni afinidad); no hay tokens porque tampoco hay autenticación | Cumple sin estado / parcial en tokens | ADR-0003; 0 `session_start`/`$_SESSION` |
| CS-005 Servidor autoridad de validación | **Cumple adaptado:** el servidor valida todo (controladores + restricciones de BD); el cliente solo ayuda con atributos HTML/JS de UX; sin esquema compartido porque no hay API | Cumple (adaptado) | ADR-0004; pruebas de cliente hostil (sección 6) |
| CS-006 Inferencia IA cliente/servidor | **No aplica:** el sistema no incorpora IA; el ADR del PDF está además en estado `proposed` | No aplica | — |

Los ADR propios (0000–0006) son la versión aplicable de esta batería al
dominio del gimnasio, con el mismo formato MADR del PDF.

## 6. Hallazgos de cumplimiento

| ID | Hallazgo | Resultado | Evidencia |
|---|---|---|---|
| H-01 | Separación en 2 nodos por HTTP | **Cumple** | Dos IPs, `docker compose ps`, logs GET/POST 200, captura |
| H-02 | Cliente delgado, renderizado en servidor | **Cumple** | HTML completo en la respuesta; JS solo UX |
| H-03 | Autoridad de validación en el servidor | **Cumple** | Cliente hostil: servicio duplicado, casillero ocupado sin miembro y producto con precio/stock negativos fueron **rechazados** sin escribir datos |
| H-04 | Acceso a datos seguro | **Cumple** | 57 `prepare()`, 0 `->query()`; 353 `htmlspecialchars()` en vistas; credenciales por variables de entorno |
| H-05 | Estado de sesión | **Cumple sin estado** (sin auth) | 0 sesiones/cookies/tokens en el código |
| H-06 | Confirmación continua (fitness functions) | **Cumple** | GitHub Actions del commit `d9e6ae1`: los 3 workflows en success |
| H-07 | Contrato API (REST/OpenAPI/SSE) | **No adoptado** (justificado) | ADR-0002; no hay requisito de terceros ni tiempo real hoy |

## 7. Observaciones y deuda técnica (honestidad de auditoría)

| ID | Observación | Severidad en LAN académica | Recomendación |
|---|---|---|---|
| O-01 | Sin autenticación ni autorización: cualquier cliente de la red puede usar todas las rutas (ADR-0003) | Media (Alta si se expone a Internet) | Antes de salir de la LAN, adoptar CS-004 (tokens de vida corta) y proteger rutas |
| O-02 | Las eliminaciones del patrón base se disparan por enlace `GET` y los formularios no llevan token CSRF | Media | Pasar eliminaciones a POST con token CSRF |
| O-03 | HTTP plano, sin HTTPS | Baja en LAN / Alta en Internet | Servir con TLS (proxy inverso) si sale de la red local |
| O-04 | En los logs del contenedor, la IP origen del cliente se ve como la puerta de enlace de Docker (NAT), no la IP real del celular | Baja (trazabilidad) | Si se requiere correlación por IP real, registrar `X-Forwarded-For` vía proxy o ejecutar PHP fuera de Docker |
| O-05 | Varios pasos de análisis del pipeline heredado corren con `continue-on-error: true`: avisan, no bloquean | Baja | Convertir en bloqueantes los chequeos de seguridad antes de producción |
| O-06 | Un único servidor físico: punto único de fallo (propio de la simulación de 2 nodos) | Baja en laboratorio | Si escala, aplicar NC-001/NC-002 del PDF (niveles separados, balanceador) |

## 8. Conclusión

El desarrollo **cumple el estilo Cliente-Servidor con dos nodos**: cliente
delgado en su propio dispositivo, servidor que centraliza modelo de datos,
reglas y validación, conector HTTP petición-respuesta y despliegue
reproducible con Docker. Frente a la batería CS-001…CS-006 del PDF, el
cumplimiento es directo en CS-005, adaptado en CS-001/CS-004, y de no
aplicación justificada en CS-002, CS-003 y CS-006, todo registrado en
`docs/adr/` (MADR) y verificado con las evidencias adjuntas y con el
pipeline DevSecOps en verde.

**Equipo realizador:** Jorge Beltran · Julio Maldonado

## 9. Referencias

- PDF del curso: *Decisiones arquitectónicas y ADR* (UTPL, 2026-10-23) — Parte I (§1 fundamentos, §5 plantillas MADR, §6 ciclo de vida y fitness functions) y Parte II, Estilo 1 Cliente-Servidor (CS-001…CS-006).
- ADR propios: `docs/adr/0000`–`0006` e índice `docs/adr/README.md`.
- Evidencias: `docs/auditoria/evidencias/01-validacion-dos-nodos.txt`, `02-auditoria-de-codigo.txt`, `03-pruebas-cliente-hostil.txt`, `04-captura-rutinas.png`, `05-diagrama-cliente-servidor.png`.
- Repositorio: https://github.com/JorgeBeltran-11/Taller-2-cliente-servidor (commit auditado `d9e6ae1`, pipelines en success).
