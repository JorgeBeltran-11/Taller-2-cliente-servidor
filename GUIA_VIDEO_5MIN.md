# Guion para el video de 5 minutos + checklist de entrega

Entrega pedida:

1. Repositorio en GitHub con el código funcionando y los módulos implementados.
2. Video de 5 min demostrando Cliente-Servidor con **2 nodos (IPs)** simulados.
3. Dentro del mismo video, explicar los **resultados de seguridad del pipeline DevSecOps**.

## Preparación (antes de grabar)

```powershell
cd ClienteServidor
docker compose up -d db servidor
# Si la BD es nueva, cargar el esquema (solo la primera vez):
docker compose exec db psql -U postgres -d gimnasio_db -f /docker-entrypoint-initdb.d/schema.sql
ipconfig   # anota la IPv4 de tu WiFi, ej: 192.168.1.50
```

Sin Docker (PHP + PostgreSQL locales):

```powershell
psql -U postgres -d gimnasio_db -f database/schema.sql
.\run-windows.ps1
```

Deja abiertas 3 cosas:

- Terminal 1: el servidor corriendo (se verán los logs `GET/POST` = evidencia del SERVIDOR).
- Navegador: `http://localhost:8000/index.php?controller=member&action=index`
- Pestaña de GitHub Actions del repositorio (pipeline en verde).

## Guion minuto a minuto

### 0:00-1:00 — Arquitectura y los 2 nodos

Di algo como:

> "Este es el estilo Cliente-Servidor. El **NODO SERVIDOR** es esta terminal/PHP
> escuchando en `0.0.0.0:8000`, con la IP de esta máquina `192.168.x.x`. El
> **NODO CLIENTE** es el navegador, que pide las páginas por HTTP. En el video
> también voy a abrir la misma dirección desde el celular/otra ventana usando la
> IP LAN para demostrar que son dos nodos comunicándose por red."

Muestra: `ipconfig` (IP del servidor), la terminal del servidor, y abre
`http://192.168.x.x:8000/...` en el navegador (no solo localhost).
Señala en los logs del servidor las líneas `GET /index.php?controller=...`.

### 1:00-3:15 — Demo rápida de los 6 módulos (Cliente → Servidor)

Recorre el menú superior y en cada módulo haz **un alta** (o muestra los datos
de ejemplo ya cargados) diciendo qué valida el servidor:

1. **Servicios**: crear "Clase de spinning" con precio/duración.
2. **Casilleros**: asignar el casillero A-01 a un miembro (estado Ocupado) y
   luego usar el botón **Liberar** (queda Disponible, sin miembro).
3. **Rutinas**: agregar "Press de banca, Lunes, 4x10" a un miembro.
4. **Alimentación**: agregar una comida del Martes (desayuno, calorías).
5. **Accesos**: registrar un acceso sin salida (queda "Dentro") y usar
   **Registrar salida** (queda "Fuera" con la hora actual).
6. **Productos**: crear un producto con stock bajo y mostrar la alerta "Stock bajo".

En cada POST di: *"el navegador solo manda el formulario; quien valida y guarda
es el servidor, con sentencias preparadas contra inyección SQL"*.

### 3:15-3:45 — Segundo nodo cliente por red

Abre `http://<IP LAN>:8000/index.php?controller=service&action=index` desde el
celular (misma WiFi) o desde una ventana de incógnito usando la IP LAN, y muestra
que aparecen los mismos datos. Di: *"el cliente no está en el mismo proceso que el
servidor: son dos nodos, dos IPs, comunicados por HTTP"*.

### 3:45-5:00 — Pipeline DevSecOps y criterios de seguridad

Ve a la pestaña **Actions** del repo en GitHub y explica, job por job:

- **Code Quality**: `php -l` (sintaxis de todos los .php),
  PHP_CodeSniffer PSR-12 y PHPStan nivel 5.
- **Security Analysis** (el criterio de seguridad):
  - `composer audit` sin vulnerabilidades en dependencias.
  - Búsqueda de funciones peligrosas (`eval`, `exec`, `system`, ...): **ninguna**.
  - Verificación de **sentencias preparadas**: todos los modelos nuevos y
    existentes usan `prepare()` (sin consultas con datos del usuario concatenados).
  - Verificación de **sanitización**: todas las vistas nuevas usan
    `htmlspecialchars()` en cada salida (anti-XSS).
  - Búsqueda de **secretos**: TruffleHog; además `config/database.php` ya lee
    `DB_HOST/DB_PASS/...` de variables de entorno, sin credenciales fijas.
- **Database Tests**: GitHub levanta PostgreSQL 14, ejecuta `database/schema.sql`
  y verifica que se creen las tablas (ahora son 10+: members, classes, payments,
  **services, lockers, exercise_routines, meal_plans, access_logs, products**).
  Este job es el que prueba que el esquema de los 6 módulos es válido.
- **Security Scan** (workflow diario): Snyk + TruffleHog + reporte en artifacts.

Cierra diciendo el resultado concreto que obtuviste, por ejemplo:
*"El pipeline terminó en verde: sintaxis OK, sin funciones peligrosas, sin
secretos, esquema SQL ejecutado sin errores con N tablas, y reportes
build-report/security-report en artifacts."*
(Léelo de tu corrida real en Actions; si un job quedó en amarillo por
`continue-on-error`, dilo tal cual: son warnings no bloqueantes, y explica por qué.)

## Checklist de entrega

- [ ] Rama `modulos-grupo1-6` subida a GitHub (ver `README` del repo) y
      pipeline **verde** en Actions (push a `main`/`develop` o PR).
- [ ] BD creada con `database/schema.sql` (incluye los 6 módulos + ejemplos).
- [ ] Video de 5 min: 2 nodos/IPs visibles, demo de módulos, explicación DevSecOps.
- [ ] Si el profesor revisa otro grupo: cada módulo está independiente
      (su Modelo + Controlador + Vistas + tabla), se puede mostrar solo el suyo.
