# Sistema POS — Inversiones Zambrano #1

Sistema de punto de venta para una abarrotería con una sola caja que se abastece de una bodega principal. Esta es la primera fase del sistema.

## Problema

En Inversiones Zambrano #1 todo se lleva en hojas de Excel y listas impresas: el inventario, las ventas, las compras a proveedores, los pedidos a la bodega y el cuadre de caja al final del día. Eso provoca:

- Existencias que no coinciden con lo que hay en el estante, porque cada venta o compra se anota a mano (o no se anota).
- Cambios de precio sin registro: no se sabe cuánto costaba un producto antes.
- Totales de facturas y del cierre de caja calculados a mano, con errores.
- Pedidos a la bodega que se pierden o se reciben incompletos sin que quede constancia.

El sistema centraliza esa información en una base de datos, calcula los totales y mueve las existencias solo, y deja registro de quién hizo cada cambio.

## Módulos

Todos los módulos tienen crear, ver, editar, eliminar (con papelera para restaurar), búsqueda, paginación del servidor y filtros. La búsqueda y los filtros se mantienen al cambiar de página y hay un botón para limpiarlos.

| Módulo | Búsqueda | Filtros | Reglas principales |
|---|---|---|---|
| **Productos** (inventario) | código o nombre | categoría, estado, existencia baja | Al cambiar el precio de venta se guarda el historial de precios. Un producto con ventas no se borra: se desactiva. |
| **Compras** | número de documento o proveedor | estado, rango de fechas | Al marcar como recibida suben las existencias y se actualiza el precio de costo. Se recibe una sola vez. |
| **Requisiciones** (pedidos a bodega) | número o solicitante | estado, fecha de solicitud | Flujo pendiente → enviada → recibida (o cancelada). Al recibir suben las existencias según lo recibido. Solo se editan o eliminan las pendientes. |
| **Facturación** (ventas) | número de factura o cliente | rango de fechas, estado, método de pago | Subtotales y total los calcula el servidor. Al emitir baja la existencia; al anular o eliminar se devuelve. No se vende más de lo que hay. |
| **Cierre de caja** | responsable u observaciones | rango de fechas, estado, tipo de diferencia | Un cierre por fecha. Esperado = fondo inicial + ventas en efectivo del día. Diferencia = contado − esperado (faltante, sobrante o cuadrado). Una caja cerrada bloquea las ventas y cambios de ese día. |

Además: inicio y cierre de sesión, historial de precios por producto y categorías (como apoyo de Productos).

## Tecnologías

- Laravel 13 con vistas Blade (renderizadas en el servidor)
- MySQL
- Laravel Sanctum para la API (token Bearer)
- Interfaz con CSS propio y TypeScript, compilados con Vite
- Postman para documentar la API

## Requisitos

- PHP 8.3 o superior, con las extensiones `pdo_mysql`, `mbstring`, `openssl` y `zip`
- Composer 2
- MySQL o MariaDB (por ejemplo con XAMPP y phpMyAdmin)
- Postman (opcional, para probar la API)
- Node.js 20.19 o superior con npm (solo si se van a modificar los estilos o el TypeScript)

## Instalación

1. Clonar el repositorio y entrar a la carpeta:

   ```bash
   git clone <url-del-repositorio>
   cd pos-inversiones-zambrano
   ```

2. Instalar las dependencias:

   ```bash
   composer install
   ```

3. Crear el archivo de configuración y la llave de la aplicación:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   En Windows (CMD) se puede usar `copy .env.example .env`.

4. Crear la base de datos `pos_zambrano_db` en phpMyAdmin con cotejamiento `utf8mb4_unicode_ci`.

5. Crear las tablas y cargar los datos de demostración:

   ```bash
   php artisan migrate --seed
   ```

6. Levantar el servidor:

   ```bash
   php artisan serve
   ```

   El sistema queda en `http://localhost:8000`.

Los estilos y el TypeScript ya vienen compilados en `public/build`, así que para usar el sistema no hace falta Node.

### Modificar los estilos o el TypeScript

Los archivos fuente están en `resources/css` y `resources/ts`. Después de cambiarlos hay que compilar de nuevo:

```bash
npm install
npm run build
```

Mientras se trabaja en el diseño se puede usar `npm run dev` junto con `php artisan serve`: los cambios se ven al guardar, sin compilar. Antes de subir los cambios hay que ejecutar `npm run build`, porque el repositorio guarda la versión compilada.

Si la página aparece sin estilos después de cerrar `npm run dev`, hay que borrar el archivo `public/hot`, que indica a Laravel que use el servidor de desarrollo.

Para volver a dejar la base como recién instalada (solo en la base local de práctica):

```bash
php artisan migrate:fresh --seed
```

## Configuración

Las variables que normalmente hay que revisar en `.env` son las de la base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_zambrano_db
DB_USERNAME=root
DB_PASSWORD=
```

El idioma (`APP_LOCALE=es`) y la zona horaria (`America/Tegucigalpa`) ya vienen configurados. El archivo `.env` no se sube al repositorio; `.env.example` no contiene contraseñas ni llaves.

### Correo

El sistema envía un solo correo: el enlace para restablecer la contraseña. De fábrica viene así:

```env
MAIL_MAILER=log
```

Con `log` no se envía nada: el correo se escribe completo en `storage/logs/laravel.log`, que es lo que hace falta para probar en una computadora local. Para enviar de verdad, se cambia por los datos del servidor de correo:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.tuproveedor.com
MAIL_PORT=587
MAIL_USERNAME=tu-usuario
MAIL_PASSWORD=tu-contraseña
MAIL_SCHEME=tls
MAIL_FROM_ADDRESS="no-responder@tudominio.com"
MAIL_FROM_NAME="${APP_NAME}"
```

También hay que poner `APP_URL` con la dirección real del sitio, porque de ahí sale el enlace del correo.

## Credenciales de demostración

| Usuario | Contraseña | Correo | Estado |
|---|---|---|---|
| `admin` | `12345678` | admin@zambrano.com | activo |
| `mayala` | `12345678` | marlon.ayala@zambrano.com | pendiente |

Las crea el seeder `UsuarioApiSeeder`. Con `admin` se entra al sistema web y se pide un token de la API.

`mayala` es una solicitud de cuenta sin aprobar: **no puede entrar** ni por la web ni por la API, y recibe el mismo mensaje que una contraseña equivocada. Sirve para ver cómo se comporta una cuenta pendiente.

## Entrar, crear cuenta y recuperar la contraseña

- **Entrar:** usuario y contraseña. Solo pasan las cuentas con estado `activo`.
- **Crear cuenta** (`/registro`): deja una **solicitud**, no da acceso. El usuario queda en estado `pendiente` hasta que alguien lo apruebe desde dentro del sistema. Esto evita que cualquiera que llegue a la dirección del sitio se cree una cuenta y entre a ventas e inventario.
- **Recuperar la contraseña** (`/olvide-mi-contrasena`): se pide el correo y la respuesta es siempre la misma, exista o no, para no decir quién tiene cuenta. Si existe y está activa, llega un enlace de un solo uso que vence en 60 minutos (`config/auth.php`).

## Datos de demostración

`php artisan migrate --seed` carga categorías, 28 productos, 12 compras, 8 requisiciones, 18 facturas y 7 cierres de caja (6 cerrados y el de hoy abierto), con distintos estados para probar los filtros.

## Uso de la API

- URL base: `http://localhost:8000/api`
- Enviar siempre el header `Accept: application/json`.
- Todas las rutas, excepto el login, piden el token en el header `Authorization: Bearer <token>`.

### Autenticación

```http
POST /api/login
Content-Type: application/json

{ "username": "admin", "password": "12345678" }
```

Respuesta:

```json
{ "token": "1|...", "tipo": "Bearer", "vence_en": "2026-12-10 16:30:00" }
```

El token vence a las 2 horas. Con credenciales incorrectas responde `401` con `"Credenciales incorrectas."`.

| Método | Ruta | Descripción |
|---|---|---|
| POST | `/login` | Inicia sesión y devuelve el token |
| GET | `/me` | Usuario del token |
| POST | `/logout` | Revoca el token actual |

### Rutas por módulo

Cada módulo tiene las mismas rutas base. Se cambia `{modulo}` por `productos`, `compras`, `requisiciones`, `facturas` o `cierres-caja`:

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/{modulo}` | Listado con búsqueda, filtros y paginación |
| GET | `/{modulo}/papelera` | Registros eliminados |
| POST | `/{modulo}` | Crear |
| GET | `/{modulo}/{id}` | Ver uno (con sus líneas de detalle) |
| PUT | `/{modulo}/{id}` | Actualizar |
| DELETE | `/{modulo}/{id}` | Eliminar (pasa a la papelera) |
| POST | `/{modulo}/{id}/restaurar` | Restaurar desde la papelera |

Acciones propias de cada módulo:

| Método | Ruta | Descripción |
|---|---|---|
| POST | `/compras/{id}/recibir` | Recibe la compra y sube existencias |
| POST | `/requisiciones/{id}/enviar` | Marca la requisición como enviada |
| POST | `/requisiciones/{id}/recibir` | Recibe con las cantidades de cada línea |
| POST | `/requisiciones/{id}/cancelar` | Cancela la requisición |
| POST | `/facturas/{id}/anular` | Anula y devuelve existencias |
| POST | `/cierres-caja/{id}/cerrar` | Cierra la caja con el efectivo contado |
| GET / POST | `/categorias` | Listar y crear categorías (apoyo) |

### Parámetros de los listados

Todos aceptan `q` (búsqueda, máximo 100 caracteres), `page` y `per_page` (10, 15, 25 o 50; por defecto 10). Filtros de cada uno:

| Módulo | Filtros |
|---|---|
| Productos | `categoria_id`, `estado` (activo, inactivo), `existencia_baja=1` |
| Compras | `estado` (pendiente, recibida), `fecha_desde`, `fecha_hasta` |
| Requisiciones | `estado` (pendiente, enviada, recibida, cancelada), `fecha_desde`, `fecha_hasta` |
| Facturas | `estado` (emitida, anulada), `metodo_pago` (efectivo, transferencia), `fecha_desde`, `fecha_hasta` |
| Cierres de caja | `estado` (abierto, cerrado), `tipo_diferencia` (cuadrado, faltante, sobrante), `fecha_desde`, `fecha_hasta` |

Ejemplo:

```http
GET /api/facturas?q=consumidor&metodo_pago=efectivo&fecha_desde=2026-12-01&per_page=15&page=2
```

### Ejemplo: emitir una factura

```http
POST /api/facturas

{
  "cliente": "Juan Pérez",
  "metodo_pago": "efectivo",
  "detalles": [
    { "producto_id": 1, "cantidad": 2 },
    { "producto_id": 5, "cantidad": 1.5 }
  ]
}
```

Solo se envían el producto y la cantidad. El precio, los subtotales y el total los pone el servidor con el precio de venta del sistema. Si se deja vacío el cliente, queda "Consumidor final".

### Códigos de respuesta

| Código | Cuándo |
|---|---|
| 200 | Consulta o acción correcta |
| 201 | Registro creado |
| 204 | Registro eliminado |
| 401 | Sin token, token vencido o credenciales incorrectas |
| 404 | El registro no existe |
| 422 | Datos inválidos o regla de negocio (por ejemplo, vender más de la existencia) |
| 429 | Demasiadas peticiones: 60 por minuto en la API y 6 por minuto en el login |

Los errores de reglas de negocio llegan en `errors.general`.

### Colección de Postman

La colección está en `postman/POS-Inversiones-Zambrano.postman_collection.json`.

1. En Postman: **Import** y seleccionar el archivo.
2. Revisar la variable `base_url` de la colección (por defecto `http://localhost:8000/api`).
3. Ejecutar **0. Autenticación → Login**. El token se guarda solo en la variable `token`.
4. Ejecutar las peticiones de cada carpeta en orden. Los ids que se crean (producto, compra, factura, etc.) se guardan solos para las peticiones siguientes.

Cada petición tiene descripción y ejemplos de respuestas correctas y de error. También se puede correr completa con el **Collection Runner** sobre una base recién sembrada.

## Estructura del código

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Web/        Vistas Blade y redirecciones
│   │   └── Api/        Respuestas JSON
│   └── Requests/       Validación de cada formulario y listado
├── Models/             Modelos Eloquent (todos heredan de ModelBase)
├── Queries/            Búsqueda, filtros y paginación (los usan web y API)
└── Services/           Reglas de negocio: existencias, totales, cierre de caja
database/
├── migrations/
└── seeders/
resources/
├── views/              Vistas Blade por módulo y componentes de la interfaz
├── css/                Estilos: colores, componentes y pantallas
└── ts/                 Comportamiento de la interfaz: listados, avisos, ventanas, factura
public/build/           Estilos y TypeScript ya compilados
postman/                Colección de la API
```

- **ModelBase**: clase base de los modelos. Activa el borrado suave (papelera) y guarda automáticamente quién creó, editó o eliminó cada registro (`created_by`, `updated_by`, `deleted_by`).
- **Queries**: la misma clase arma el listado para la web y para la API, así la búsqueda y los filtros funcionan igual en los dos.
- **Services**: toda operación que mueve existencias va dentro de una transacción y bloquea las filas de los productos (`lockForUpdate`), para que dos operaciones al mismo tiempo no dejen mal el inventario. Antes de cambiar un estado se revisa el anterior, para que las existencias se apliquen una sola vez.

## Pruebas

```bash
php artisan test
```

Usan una base SQLite en memoria, así que no tocan la base de MySQL. Prueban el acceso web y de la API, el límite de existencia al vender, la devolución al anular y el bloqueo de facturas con la caja cerrada.

Para revisar que el TypeScript no tenga errores de tipos:

```bash
npm run tipos
```

## Fuera del alcance de esta fase

Facturación electrónica SAR, impresoras térmicas, roles y permisos, pagos con tarjeta, varias sucursales, inventario de la bodega, contabilidad formal, reportes PDF o Excel, gráficas y lector de código de barras.
