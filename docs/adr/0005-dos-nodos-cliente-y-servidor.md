---
status: accepted
date: 2026-12-16
decision-makers: Jorge Beltran, Julio Maldonado
consulted: Equipo del proyecto Gimnasio UTPL
informed: Mgtr. Wayner Xavier Bustamante Granda
---

# 0005: Despliegue en dos nodos: cliente en su dispositivo y servidor PHP + PostgreSQL

## Contexto y problema

La validación pedida exige demostrar el estilo con **dos nodos** (cliente
y servidor) en direcciones IP distintas. Hay que decidir la topología:
¿todo en una sola máquina con `localhost`, dos dispositivos en una LAN,
o tres niveles en la nube (web / aplicación / datos separados)?

## Impulsores de la decisión

- Evidencia académica: deben verse dos IPs y tráfico real entre nodos.
- Costo y alcance: un gimnasio con dos equipos en práctica, sin nube.
- Seguridad: no exponer la base de datos fuera del nodo servidor.
- Reproducibilidad: que cualquier compañero arranque el sistema con Docker.

## Opciones consideradas

1. **Mono-nodo:** navegador y servidor en la misma máquina vía `localhost`; simple, pero no demuestra dos nodos.
2. **Dos nodos en LAN (elegida):** Nodo 1 = navegador del cliente (PC o celular) en su propio dispositivo; Nodo 2 = servidor con PHP (puerto 8000) y PostgreSQL en la IP de la PC, en contenedores Docker. El cliente abre `http://<IP-del-servidor>:8000`.
3. **Tres niveles en nube:** presentación, aplicación y datos en redes separadas con balanceador (NC-001/NC-002 del PDF): sobredimensionado para el alcance.

## Resultado de la decisión

Opción elegida: **2**. El servidor expone solo el puerto web (8000) hacia
la LAN; PostgreSQL vive en la red interna de Docker del nodo servidor y
solo el proceso PHP lo consulta. La simulación de dos nodos se valida
con un segundo dispositivo cliente (celular) y/o con peticiones a la IP
LAN desde otro proceso navegador.

## Consecuencias

- Buena: se observa el flujo completo cliente → HTTP → servidor → BD → respuesta HTML.
- Buena: la IP del servidor es independiente del cliente; cambiar de red solo cambia la dirección, no el diseño.
- Mala: un único servidor es punto único de fallo (aceptable en la práctica académica).
- Mala: HTTP plano en LAN; sin HTTPS ni autenticación (ver 0003), no debe exponerse a Internet.
- Neutra: Docker traduce puertos, por lo que en los logs del contenedor la IP origen del cliente se ve como la puerta de enlace de Docker; la evidencia de los dos nodos se apoya en `ipconfig`, la URL por IP LAN y las líneas GET/POST.

## Confirmación

- `ipconfig`: la IPv4 del Wi-Fi de la PC-servidor; `docker compose ps`: contenedores `gimnasio-servidor` y `gimnasio-db` en Up/healthy.
- Peticiones HTTP 200 a la misma ruta por `localhost` y por la IP LAN, y líneas `GET/POST /index.php?...` en `docker compose logs servidor` (ver `docs/auditoria/evidencias/`).
- Prueba con dispositivo cliente separado (celular) creando un registro visible luego en la PC.

## Pros y contras de las opciones

- Mono-nodo: cero red, pero no demuestra el estilo ni dos IPs.
- Dos nodos LAN: evidencia real y barata; sigue siendo un solo servidor físico.
- Tres niveles en nube: aislamiento y escala por nivel, pero costo y complejidad fuera del alcance del taller.

## Más información

- Relacionado con NC-001/NC-002 del PDF (tres niveles y balanceador: no adoptados por alcance) y con 0001/0002.
- Vistas afectadas (4+1): física (dos nodos) y procesos (HTTP entre ellos).
- Y-statement: En el contexto de una validación académica en red local, frente a la necesidad de mostrar dos nodos con IPs reales, decidimos cliente en su dispositivo y servidor PHP+PostgreSQL en la IP de la PC, descartando el mono-nodo y la nube de tres niveles, para lograr evidencia real a bajo costo, aceptando un único servidor y HTTP solo en LAN.
