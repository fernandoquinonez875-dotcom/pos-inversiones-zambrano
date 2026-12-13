# Traspaso del POS Inversiones Zambrano #1

Resumen compacto para continuar el proyecto con otro asistente sin compartir toda la carpeta. Estado comprobado el 13 de diciembre de 2026.

## Qué es el sistema

POS web interno para una abarrotería con una caja y una bodega principal. Sustituye el control en Excel de productos, ventas, compras, requisiciones y cierre diario. La aplicación calcula totales y actualiza existencias; no incluye facturación electrónica SAR, pagos con tarjeta, varias sucursales ni roles diferenciados.

## Estado actual

- La funcionalidad de web y API está implementada.
- La fase de diseño está terminada: D1–D9, incluidos productos, compras, requisiciones, facturación, cierre de caja, Inicio, páginas de error y usuarios.
- El último commit observado en `main` es `ab0cd4a Usuarios`; el árbol estaba limpio.
- Validación más reciente: `php artisan test` (29 pruebas), `npm run build` y `npm run tipos` pasaron. También se revisaron las pantallas a 1440, 1280 y 1024 px y 7 fixtures extremos de D8; no reportaron fallos.
- No se ha desplegado el sistema en Internet. No hay proveedor de hosting ni dominio/subdominio seleccionado.
- `docs/estado-y-siguiente-paso.md` está desactualizado: todavía señala D4 como la siguiente etapa. Este traspaso refleja el estado más reciente.

## Tecnologías y estructura

- Laravel 13, PHP 8.3+, MySQL/MariaDB, Blade renderizado en servidor.
- API REST con Laravel Sanctum y tokens Bearer.
- CSS propio y TypeScript compilados con Vite; no usa Tailwind, Bootstrap ni React.
- `app/Http/Controllers/Web` sirve vistas; `Api` responde JSON; `Requests` valida; `Queries` comparte búsqueda/filtros; `Services` contiene reglas de negocio.
- Modelos de negocio usan `ModelBase`, borrado suave y auditoría.
- `resources/views` contiene vistas y componentes Blade; `resources/css` y `resources/ts` contienen el frontend.
- `public/build` contiene los assets compilados y se guarda en el repositorio. Para ejecutar la versión compilada no hace falta Node en producción.
- La colección de Postman está en `postman/POS-Inversiones-Zambrano.postman_collection.json`.

## Módulos y reglas principales

- **Productos:** inventario, categorías, búsqueda/filtros, papelera e historial de precios. Un producto con ventas no se elimina; se desactiva.
- **Compras:** al recibir, aumenta existencia y actualiza costo.
- **Requisiciones:** pedidos a bodega; al recibir, aumenta existencia según cantidades recibidas.
- **Facturación:** el servidor calcula montos; emitir descuenta existencia, anular/eliminar la devuelve. No permite vender más de lo disponible.
- **Cierre de caja:** esperado = fondo inicial + ventas en efectivo; transferencia no entra al efectivo esperado. Un cierre cerrado bloquea operaciones de ese día.
- Todos los listados incluyen búsqueda, filtros y paginación; la API ofrece los endpoints equivalentes.
- Inicio resume datos de la base y muestra gráficas SVG propias.

## Seguridad y cuentas

- Hay autenticación web por sesión y autenticación API por Sanctum.
- El registro público crea cuentas pendientes, no habilitadas para iniciar sesión.
- No existen roles: **cualquier usuario activo puede realizar todas las operaciones**, incluida la administración de usuarios, aprobar solicitudes y crear cuentas activas. Es adecuado solo para un grupo pequeño de personas plenamente confiables; no hay permisos por puesto.
- El usuario y contraseña de demostración (`admin` / `12345678`) son solo para la base local. No deben usarse públicamente.
- `database/seeders/UsuarioApiSeeder.php` restablece la contraseña de demostración y agrega una cuenta pendiente. **No ejecutar `db:seed` en producción**; preparar la cuenta inicial de producción con una contraseña única.
- El entorno de ejemplo es de desarrollo (`APP_DEBUG=true`, `APP_ENV=local`) y el correo usa `MAIL_MAILER=log`; ambos deben cambiarse antes de publicar.
- La recuperación de contraseña necesita SMTP u otro proveedor de correo configurado. No se ha configurado un correo de producción.

## Publicación posible en subdominio

Una dirección como `https://pos.tudominio.com` es compatible; la API quedaría en `https://pos.tudominio.com/api`. Requisitos mínimos del servidor: PHP 8.3+, extensiones requeridas por Laravel, MySQL/MariaDB, Composer, HTTPS y permisos de escritura para `storage/` y `bootstrap/cache/`. El servidor web debe apuntar el document root a la carpeta `public/`, nunca a la raíz del proyecto.

Antes de una puesta en producción:

1. Elegir dominio/hosting y configurar DNS (registro A o CNAME) para el subdominio.
2. Crear una base de producción separada y credenciales limitadas; nunca copiar el `.env` local.
3. Configurar `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://pos.tudominio.com`, `APP_KEY` única y valores de DB, correo y sesiones. Activar cookies seguras y certificado HTTPS.
4. Desplegar el código y `public/build`; instalar Composer sin dependencias de desarrollo y ejecutar solo `php artisan migrate --force`. No ejecutar `migrate:fresh` ni sembrar datos de demostración.
5. Crear la cuenta inicial con credencial nueva; probar login, recuperación por correo, API y flujos de inventario.
6. Configurar copias de seguridad automáticas de la base de datos y un procedimiento de restauración.

No usar aún el sitio para operaciones reales hasta resolver la cuenta inicial, el acceso administrativo sin roles, correo, respaldos y hosting. La aplicación depende de Internet y no tiene modo sin conexión.

## Contexto para el siguiente asistente

Responder en español y explicar cambios en lenguaje sencillo. El propietario hace los commits; no crear commits ni push. No modificar lógica/backend por una tarea de diseño sin aprobación previa. Nunca usar `php artisan migrate:fresh` ni alterar/borrar datos locales de prueba. Para continuar la publicación, primero solicitar los datos necesarios del hosting/dominio y acordar si será demostración o uso real. Consultar también `AGENTS.md`, `CLAUDE.md`, `DISENO.md` y `README.md`; la dirección visual del producto está en `DISENO.md`.
