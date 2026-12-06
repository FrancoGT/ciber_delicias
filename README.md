# Ciber Delicias – Sistema de Pedidos

Migrado de CodeIgniter 3 a **CodeIgniter 4.7.6** con **PHP 8.4.27**, MySQL 8.4 y Docker Compose
(misma estructura que `applibrocontable`).

## Desplegar después de cada cambio

Con Docker Desktop iniciado, ejecuta en **CMD** o PowerShell, desde la carpeta del proyecto:

```cmd
docker compose up -d --build --force-recreate
```

Abre http://localhost:8081/login y recarga con **Ctrl+F5**.
(Se usa el puerto 8081 para poder correr a la vez `applibrocontable` en el 8080; cámbialo con `APP_PORT`.)

Acceso inicial (contraseña **admin** en ambos):

| Usuario | Rol |
|---|---|
| `admin` | Administrador: productos, productos inactivos y pedidos |
| `vale`  | Cliente: hacer pedido y carrito |

`esquema_db.sql` se importa solo al crear el volumen la primera vez. Para empezar de cero
(**borra los datos y las fotos subidas**): `.\rehacer-db.ps1`.

## Sin Docker (Laragon / XAMPP)

1. Crea la base `ciberdelicias` (utf8mb4) e importa `esquema_db.sql`, o usa tu base CI3 existente: es compatible.
2. Copia `env` a `.env` y ajusta `app.baseURL` y `database.default.*` (por defecto: `localhost`, `root`, sin clave).
3. Apunta el servidor web a la carpeta `public/`, o ejecuta `php spark serve --port 8081`.

## Qué cambió respecto a CI3

- Estructura CI4: `app/`, `public/` (único directorio expuesto), `writable/`, `system/`.
- Rutas explícitas en `app/Config/Routes.php` (sin auto-routing) y URLs sin `index.php`.
- Acceso por filtro `auth` (`auth:admin` = tipo 1, `auth:cliente` = tipo 2) en lugar de comprobar la sesión en cada controlador.
- CSRF en todos los POST (formularios y AJAX). Dar de baja/recuperar producto, atender pedido, confirmar compra y cerrar sesión ahora son POST.
- Contraseñas con `password_hash()`. Las MD5 de la base CI3 siguen funcionando y se convierten solas en el primer login.
- Consultas con Query Builder (se eliminaron SQL concatenados vulnerables a inyección) y salida escapada con `esc()`.
- La librería `Cart` de CI3 no existe en CI4: se reemplazó por `app/Libraries/Cart.php` (en sesión). El precio se toma de la base, no del navegador.
- La orden y sus items se guardan en una transacción.
- Las fotos se guardan con nombre aleatorio en `public/assets/images`.
- Mensajes de éxito/error con flashdata + SweetAlert (patrón POST → redirect → GET).

## Interfaz y assets

Un solo conjunto de estilos, basado en la plantilla **ALUI layout-k** (Bootstrap 5):

```
public/assets/
├── vendor/alui/   CSS/JS/fuentes de ALUI sin modificar (salvo quitar sus @import remotos)
├── css/app.css    tema de marca: paleta, componentes y profundidad
├── js/app.js      CSRF en AJAX, confirmaciones, buscador, cantidades, DataTables en español
├── img/           logo, marca, ilustraciones y fotos del login
└── images/        fotos de productos (subidas desde la app)
```

Paleta (definida en variables al inicio de `app.css`): rojo de marca `#D7191C` tomado del logo,
degradado análogo hacia `#CC4519`, carbón cálido `#231D1B` en la barra lateral, ámbar `#F5A524`
como acento y neutro cálido `#F7F2EE` de fondo (proporción 60-30-10). Verde para confirmar/recuperar,
ámbar para "pendiente" y rojo contorneado para dar de baja. Todos los pares de texto/fondo cumplen
WCAG AA (≥ 4.5:1).

Ya no se usan `assets2/`, `dist/` (AmpleAdmin), Bootstrap 3/4, Tailwind ni Font Awesome Pro por CDN.

Los assets antiguos se movieron a `_legacy_ci3/public_assets_old/` (incluye las fotos originales sin optimizar).

El código CI3 original quedó en `_legacy_ci3/` como referencia; puede borrarse cuando se valide la migración.
