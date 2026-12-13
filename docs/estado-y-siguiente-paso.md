# Estado del proyecto y siguiente paso

Documento de traspaso. Lo lee quien continúe el trabajo (otra persona u otro agente).
Antes de tocar nada, lee completos `CLAUDE.md` y `DISENO.md` de la raíz. `DISENO.md`
manda sobre cualquier skill y sobre el criterio propio: si una skill sugiere otra cosa,
hay que avisar y esperar la decisión del usuario.

## Estado

La parte funcional (base de datos, web y API) está terminada desde antes. Lo que está
en curso es la fase de diseño de la interfaz.

Etapas completas:

- **D1** y **D1b**: fundamentos, menú lateral, marco de la aplicación, componentes y animaciones.
- **D2 parte A**: login visual (tarjeta con formas líquidas).
- **D2 parte B**: crear cuenta y recuperar contraseña (backend aprobado aparte).
- **D3**: Productos (listado, filtros, formulario, detalle y papelera).

Todo está confirmado en el commit `861c34a` y subido a `origin/main`. El árbol está limpio.

## Siguiente: D4, Compras y Requisiciones

Presenta un plan y espera aprobación antes de escribir código. Productos es la plantilla:
míralo primero (listado con tres regiones, formulario sin tarjeta envolvente, bloque de
acción propio, detalle con panel lateral teñido).

Qué revisar en estos dos módulos:

- El editor de líneas (`resources/css/components/lineas.css`) con muchas filas, nombres
  largos y cantidades grandes.
- "Marcar como recibida": confirmación en modal y el morph del botón a loader y check.
- Que los estados (pendiente, enviada, recibida, cancelada) se lean sin depender del color.
- break-ui al terminar, como se hizo en Productos.

Después vienen D5 (Facturación, con prioridad en la pantalla Nueva factura), D6 (Cierre
de caja), D7 (Inicio), D8 (pulido) y D9 (Usuarios).

## Reglas que no se negocian

- Nunca `git commit` ni `git push`. Los hace el usuario, a mano, con su nombre.
- Responder siempre en español. Comentarios del código breves y naturales, en español.
- Un módulo a la vez. Plan antes, resumen y mensaje de commit sugerido después.
- Alcance de la fase: solo vistas Blade, CSS, TypeScript y `public/`. Nada de controladores,
  servicios, queries, requests, rutas, modelos, migraciones ni seeders sin un plan aprobado aparte.
- Sin Tailwind, Bootstrap ni React. CSS propio con variables y TypeScript.
- No instalar dependencias sin explicar antes y esperar aprobación.
- **Nunca `php artisan migrate:fresh`.** La base local tiene los datos de demostración que
  hacen falta para la presentación.
- Las capturas y los scripts de Playwright van a `e2e/capturas/`, que git ignora.

## Trampas que ya costaron tiempo

1. **`throttle:6,1` sin nombre comparte un solo contador** entre todas las rutas que lo usan:
   la clave es dominio e IP, no la ruta. Por eso crear una cuenta gastaba los intentos de
   inicio de sesión. Los limitadores con nombre están en `AppServiceProvider` (`registro` y
   `contrasena`). Si agregas rutas con límite, dales nombre propio.
2. **`@view-transition` es una regla de documento**, no se puede acotar por clase. Está en
   `resources/views/layouts/app.blade.php`, no en `layout.css`. Si vuelve a la hoja compartida,
   el login escribe un `InvalidStateError` en la consola al entrar.
3. **La tabla de usuarios se llama `users`**, no `usuarios`. Ya tiene la columna `estado`
   (pendiente, activo, rechazado) en la migración original y aplicada en la base local con
   `ALTER TABLE`, sin perder datos. Solo entran los activos: la regla está en las credenciales
   de `Auth::attempt` y en `Api\AuthController`.
4. Con **anidamiento nativo de CSS** todo `CSSStyleRule` tiene `.cssRules`, así que un recorrido
   del CSSOM debe *leer* la regla además de recursar, o no encuentra nada. Y `getComputedStyle`
   no expande `transition` ni `animation` cuando el valor lleva `var()`: hay que buscar en `cssText`.
5. **Chrome serializa `color-mix()` como `color(srgb 0–1)`**, no como `rgb(0–255)`. Si mides
   contraste, escala antes.
6. En **Git Bash** usa `MSYS_NO_PATHCONV=1` cuando pases argumentos que empiezan con `/`
   (rutas de la aplicación), o los convierte a `C:/Program Files/...`.
7. **`public/build` se sube al repositorio**: corre `npm run build` antes de cada commit, y
   `npm run tipos` para revisar el TypeScript.

## Cómo probar

MySQL de XAMPP y `php artisan serve` en el puerto 8000. Entra con `admin` / `12345678`
(solo en la base local). Hay scripts reutilizables en `e2e/capturas/`:

- `d1b-p3.mjs`: mide desbordes y barras de desplazamiento anidadas en varias rutas y anchos.
- `d3-romper.mjs`: break-ui con datos del peor caso.
- `d1b-transicion.mjs`: comprueba la transición al cambiar de página.

Revisa siempre a 1440, 1280 y 1024 px, lee la consola del navegador y comprueba
`prefers-reduced-motion`.

## Dos cosas abiertas

1. En el listado de Productos hay 28 píldoras verdes "Activo", una por fila. Si todo está en
   orden el verde no informa y compite con el naranja de "Baja", que es lo único que hay que
   atender. La recomendación es dejar "Activo" en gris neutro, pero la sección 6.4 de
   `DISENO.md` asigna el verde a "activo" y `DISENO.md` manda. Espera decisión del usuario.
2. A 1024 px el listado de Cierre de caja se desplaza 122 px dentro de su panel (9 columnas).
   El usuario ya lo aceptó así.

## Cosas sabidas y aceptadas

- Con datos del peor caso a la vez (código de 30 caracteres, categoría larga, `L. 1,234,567.89`
  y existencia de siete cifras) la tabla de Productos se desplaza 66 px dentro de su panel. Es
  el comportamiento que define la sección 6.3 de `DISENO.md`. Con datos reales a 50 por página
  el desborde es 0.
- En Nueva factura queda una barra de desplazamiento anidada en `.venta-resultados`. Se
  resuelve en D5.
