# Taller #2 - 6 Módulos agregados (Cliente-Servidor + MVC)

Se agregaron las funcionalidades de los **6 grupos** sin romper el estilo
arquitectónico del proyecto: el **CLIENTE** es el navegador (vistas HTML/CSS),
el **SERVIDOR** es PHP (`public/index.php` → Controlador → Modelo → PostgreSQL),
con el mismo patrón MVC y las mismas convenciones de los módulos existentes
(Miembros, Clases, Pagos).

## Mapa de módulos

| Grupo | Módulo | Ruta (controller) | Tabla | Extras |
|---|---|---|---|---|
| #1 | Servicios | `service` | `services` | Nombre único, precio >= 0, duración > 0 |
| #2 | Casilleros | `locker` | `lockers` | Asignación a miembro, acción **Liberar** (`release`) |
| #3 | Rutinas de ejercicios | `routine` | `exercise_routines` | Por miembro/día: series, repeticiones, peso |
| #4 | Alimentación - dieta semanal | `mealplan` | `meal_plans` | Por día y tipo de comida: calorías, proteína |
| #5 | Accesos | `access` | `access_logs` | Entrada/salida, acción **Registrar salida** (`checkout`) |
| #6 | Productos gym | `product` | `products` | Categoría, stock (alerta si < 5), precio >= 0 |

URL de cada módulo (ejemplo Servicios):

```
http://localhost:8000/index.php?controller=service&action=index
http://localhost:8000/index.php?controller=locker&action=index
http://localhost:8000/index.php?controller=routine&action=index
http://localhost:8000/index.php?controller=mealplan&action=index
http://localhost:8000/index.php?controller=access&action=index
http://localhost:8000/index.php?controller=product&action=index
```

## Qué se creó por módulo (exactamente el patrón del repo)

1. **Tabla + datos de ejemplo** en `database/schema.sql`
   (`CREATE TABLE IF NOT EXISTS ...` + `INSERT ... ON CONFLICT DO NOTHING`).
2. **Modelo** en `models/` (`Service.php`, `Locker.php`, `ExerciseRoutine.php`,
   `MealPlan.php`, `AccessLog.php`, `Product.php`):
   `getAll()`, `getById()`, `create()`, `update()`, `delete()` con
   **sentencias preparadas PDO** (sin SQL concatenado del usuario).
   Los módulos con miembro (`locker`, `routine`, `mealplan`, `access`) usan
   `JOIN members` para mostrar el nombre del miembro en la lista.
3. **Controlador** en `controllers/` (`ServiceController.php`, etc.):
   `index`, `create`, `store`, `edit`, `update`, `delete`, `validate()`
   en el SERVIDOR (la validación del navegador es solo UX).
   Extras servidor: `LockerController::release()` y `AccessLogController::checkout()`.
4. **Vistas** en `views/services|lockers|routines|mealplans|accesses|products/`
   (`index.php`, `create.php`, `edit.php`): toda salida con `htmlspecialchars()`.
5. **Registro en el router** `public/index.php` (array `$controllers`)
   y **enlaces en el menú** `views/layouts/header.php`.

## Flujo Cliente-Servidor (igual en los 6 módulos)

```
CLIENTE (navegador)                      SERVIDOR (PHP + PostgreSQL)
 1. GET index.php?controller=locker&action=index
        ───────────────────────────────►  public/index.php (router)
                                            LockerController::index()
                                              Locker::getAll() ──► PostgreSQL
 2. Recibe HTML con la tabla  ◄─────────  Vista views/lockers/index.php
 3. POST ...&action=store (formulario)
        ───────────────────────────────►  valida en servidor ──► INSERT
 4. Redirección a la lista con mensaje de éxito
```

## Reglas de negocio validadas en el SERVIDOR

- **Servicios**: nombre obligatorio y único; precio numérico >= 0;
  duración entera > 0; estado `active|inactive`.
- **Casilleros**: número único; si el estado es `occupied` debe tener un
  miembro válido asignado; al liberar vuelve a `available` sin miembro.
- **Rutinas**: miembro válido obligatorio; día dentro de Lunes..Domingo;
  series y repeticiones enteras > 0; peso >= 0 si se informa.
- **Alimentación**: miembro válido; día y tipo de comida de listas cerradas;
  alimento obligatorio; calorías/proteína >= 0; una comida por miembro/día/tipo/semana.
- **Accesos**: miembro válido; fecha y hora de entrada obligatorias;
  la salida no puede ser anterior a la entrada; método `manual|tarjeta|qr|huella`;
  `checkout` solo cierra accesos abiertos (salida = hora actual).
- **Productos**: nombre único; categoría de lista cerrada; precio >= 0;
  stock entero >= 0; estado `active|inactive`.

## Cómo ejecutar (Windows, 2 nodos simulados)

Ver `GUIA_VIDEO_5MIN.md`. Resumen:

```powershell
# Nodo SERVIDOR (PostgreSQL + PHP) con Docker:
docker compose up -d db
docker compose exec db psql -U postgres -d gimnasio_db -f /docker-entrypoint-initdb.d/schema.sql
docker compose up -d servidor

# Nodo CLIENTE: navegador en http://localhost:8000
# o desde el celular en la misma red WiFi usando la IP LAN del servidor.
```

O sin Docker, con XAMPP/PHP + PostgreSQL instalados:

```powershell
.\run-windows.ps1   # muestra la IP LAN y arranca php -S 0.0.0.0:8000 -t public
```

La configuración de BD se lee de variables de entorno
(`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_PORT`) en
`config/database.php`; ya no hay credenciales fijas en el código.
