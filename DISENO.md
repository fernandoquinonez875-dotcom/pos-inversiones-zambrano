# DISENO.md - Dirección visual del POS Inversiones Zambrano #1

Este documento es la fuente única del diseño de la interfaz. Ninguna skill ni decisión propia lo contradice. Si una skill sugiere algo distinto, gana este documento y se avisa al usuario.

## 0. Actualización de dirección visual (2026-12-12). Prevalece sobre lo anterior

La primera versión (D1) salió ordenada pero plana: el resultado no se parece a las referencias. Las imágenes están en `docs/referencias/` (ver `LEEME.md` ahí) y **deben mirarse como imágenes**. Esta sección corrige las reglas que causaron ese resultado. Si algo de las secciones 1 a 12 la contradice, gana esta.

### 0.1 Qué se busca
Calidad visual de producto terminado: capas con profundidad, color con matiz (no relleno plano), jerarquía de tamaños clara, aire generoso. Sigue siendo un sistema serio de uso diario, sin decoración gratuita.

### 0.2 Reglas que cambian
- **Capas y marco:** la aplicación se ve como piezas apiladas: menú lateral como placa de color, cuerpo que se monta encima con esquina de 24 px y sombra lateral suave, y paneles (radio 16 px) que flotan sobre el cuerpo. Un listado, un formulario o un resumen no es "una hoja blanca con todo adentro".
- **Color con matiz:** se permiten degradados suaves entre tonos vecinos de la marca (azul 600 a un azul más claro; naranja y verde en tonos suaves), superficies teñidas (`color-mix`) y elementos de vidrio (blanco al 12-20 % de opacidad con borde fino) sobre un degradado. El color fuerte se reserva para cifras, iconos, botones y estados. Se mantiene: sin resplandores borrosos, sin formas difuminadas de fondo, sin degradados de más de dos colores vecinos.
- **Sombras:** dos o tres niveles suaves y largos (por ejemplo `0 1px 2px` más `0 10px 28px`, de baja opacidad). Sin bordes duros ni sombras negras.
- **Tarjetas: sí, con criterio.** Van en tarjeta las cifras de resumen, los paneles laterales de contexto, los bloques de acción y cada tabla en su propio panel con encabezado. No van en tarjeta: texto corrido, formularios largos (se agrupan sobre el cuerpo con títulos) ni tarjetas dentro de tarjetas.
- **Color con significado, pero más presente:** azul = dinero y neutral (dominante); verde = en orden; naranja = atención; rojo = problema. En KPI y badges se usa fondo teñido al 8-12 % con el color fuerte solo en el número o el icono. Máximo tres de estos colores por pantalla.
- **Jerarquía:** cifra grande y gruesa con etiqueta pequeña y gris. Un solo radio por tipo de pieza (paneles 16, controles 8-10, chips pastilla). Espaciado en múltiplos de 8.
- **Iconos:** de línea, simples, sin cuadrito de fondo y sin iconos genéricos de IA. Facturación usa una caja registradora o moneda; Requisiciones un camión de entrega. No usar una hoja con renglones.
- **Sin antetítulos:** el menú no lleva etiquetas de grupo como "General" u "Operación".

### 0.3 Menú lateral (diseño final aprobado)
- Fondo con degradado vertical sutil de azules de marca (`#0B1F8F` a `#081457`); logo "iZ" en pieza blanca; ítems con icono de línea y texto.
- Pestaña activa unida al cuerpo con curvas amplias (16 px), mismo color exacto que el cuerpo, **sin costura de 1 px** (solapar 1 px si hace falta) y sombra lateral leve del cuerpo sobre el menú.
- Contadores: **un solo estilo**, píldora con fondo naranja suave (`#FFE9D2`) y texto `#9A4400`. Se ocultan en 0 y muestran 99+ desde 100. Deben mostrar datos reales (ver dashboard) o no mostrarse; nunca valores de prueba.
- Abajo: tarjeta de usuario translúcida con la ilustración `public/img/avatar-administradora.svg` (en círculo), nombre y usuario, y el icono de cerrar sesión.
- El menú es fijo; solo se desplaza el cuerpo. La barra de desplazamiento es delgada y está pegada al borde derecho del cuerpo. No hay barras de desplazamiento anidadas: las tablas crecen con su contenido (encabezado fijo opcional), la página se desplaza una sola vez. Si la ventana es baja, el menú se acomoda sin cortar la unión.

### 0.4 Fluidez y animación (todo aprobado)
Siempre `transform` y `opacity`, 100-300 ms, interrumpibles, y apagadas con `prefers-reduced-motion`.
- Hover de botón: sube 1 px y la sombra se suaviza. Presionar: se hunde (`scale(.97)`).
- Botón que va al servidor: se convierte en loader y luego en check (morph). Botones principales de Iniciar sesión y Emitir factura: destello (shine) al pasar el mouse.
- Fila de tabla: hover con tinte azul suave y aparición de iconos de acción. Tarjeta de resumen: sube 2 px con sombra más amplia.
- Ítem del menú: el fondo se aclara y el icono se desplaza un poco.
- **Cambio de pantalla (opción A, aprobada):** transición entre páginas con `@view-transition { navigation: auto; }`. La pestaña activa debe ser **un solo elemento** con `view-transition-name` (por ejemplo `nav-pastilla`) que se desliza hacia el nuevo ítem; el menú no se anima; el cuerpo entra con un movimiento corto hacia arriba. Duración máxima 250 ms. Si el navegador no la soporta, la página cambia sin animación y todo funciona. Se prueba con Playwright en local y luego en el subdominio. Si hay lentitud, se desactiva quitando la regla CSS.
- Modal: zoom desde 96 % con fondo oscuro. Toast: entra deslizando desde la derecha y se va solo. Skeleton con brillo lento. Error en campo: sacudida corta, una sola vez.
- Dashboard: las tarjetas entran escalonadas (40 ms de diferencia) solo al cargar; las barras y la dona crecen en 300 ms; las cifras cuentan de 0 a su valor en 500 ms solo al entrar.
- **Límites obligatorios:** (1) en Facturación casi no hay movimiento: solo respuesta al presionar y un resaltado de fila de 150 ms al agregar un producto; (2) nada se mueve solo: no hay elementos flotando, parpadeando ni animaciones decorativas.

### 0.5 Dashboard (pantalla Inicio, ahora de prioridad alta)
Es la pantalla de entrada. Aprobado por el usuario como backend nuevo: un `InicioController` con su consulta (`InicioQuery`) y las vistas, sin cambiar migraciones ni tablas. Presenta el plan de datos antes de escribir código.
Contenido, de arriba hacia abajo:
1. Banda principal con degradado suave de azules de marca: saludo con la ilustración de la administradora, fecha y estado de la caja de hoy (sin abrir, abierta o cerrada) con su botón de acción.
2. Cuatro cifras en tarjeta: ventas de hoy, facturas de hoy, productos con existencia baja y pendientes (compras y requisiciones). Fondo teñido y color fuerte solo en el número o el icono.
3. Barras de ventas de los últimos 7 días (SVG propio, sin librerías), con hoy resaltado.
4. Dona de método de pago (efectivo y transferencia), por defecto de hoy, con selector para el mes.
5. Últimas facturas (5 filas) con enlace a Facturación, y panel lateral teñido con productos por agotarse y acceso a requisición.
6. Acciones rápidas: Nueva factura, Nueva compra, Cerrar caja.
Reglas: solo cifras reales de la base; las facturas anuladas no cuentan en ninguna suma; sin datos, estado vacío honesto (sin ceros decorativos ni relleno). Los mismos datos alimentan los contadores del menú. Las gráficas son una excepción aprobada y se limitan a las dos indicadas, y barras de progreso para existencia y caja.

### 0.6 Login (dirección nueva del usuario, 2026-12-12; reemplaza la 9.1 donde choquen)
Referencia: `docs/referencias/10-login-liquido.png` (mírala como imagen) y el prototipo `docs/referencias/10-login-prototipo.html` (ábrelo en el navegador y toma de él **solo la técnica de las animaciones**: sus colores no valen, se usan los tokens). La estructura se parece a la referencia: casi igual, no idéntica.

- **Tarjeta** centrada, blanca, esquinas de 20 a 24 px, sombra suave, sobre un fondo de degradado de marca (azul, marino y un toque de naranja). Dos mitades: **izquierda decorativa** con formas grandes, **derecha con el formulario sobre blanco**.
- **Formas de la izquierda** como en la referencia: una forma grande tipo píldora girada que sale de la esquina, con un **anillo claro** alrededor, un círculo pequeño arriba, una píldora pequeña a la izquierda y una píldora naranja abajo. Se recortan con el borde de la tarjeta. En la forma grande va `logo-iz-arco.png` o, si choca con la animación, el logo va encima del formulario. Decide con Playwright cuál se ve mejor.
- **Líquido (animación aprobada solo para el login):** cada forma tiene una base de un color de marca y, dentro, capas con manchas de `radial-gradient` que se desplazan y giran despacio. **Solo los cuatro colores del logo, sin inventar tonos** (nada de naranja claro, azul claro ni verde claro). El verde va en formas propias (círculo superior y píldora pequeña) para que se vea verde y no se ensucie con el azul; la forma grande lleva azul, naranja y rojo; la píldora naranja de abajo lleva naranja con un poco de rojo. Los colores son los cuatro medidos del logo: azul `#0022A8`, naranja `#FD7A00`, rojo `#F00101`, verde `#39CF02`. En el código se usan los tokens (`--azul`, `--naranja`, `--rojo`, `--verde`), nunca valores sueltos. La captura aprobada está en `docs/referencias/10-login-prototipo-captura.png`. Las formas no se deforman: lo que se mueve es el color dentro. Ciclos de 12 a 24 s, desfasados entre formas para que no vayan al compás. Solo `transform` y `opacity`, `will-change: transform` en las capas, `overflow: hidden` en la forma.
- **Botón "Iniciar sesión"** con la misma técnica: el botón **es naranja** y el efecto líquido son manchas suaves de rojo (50 % de opacidad) y un brillo blanco tenue que se desplazan despacio dentro de él (9 s, `ease-in-out`, alternado, `transform`). Ningún otro color. Texto en `--tinta` (blanco sobre naranja no cumple el contraste). Conserva shine, presión, morph a loader/check y los seis estados.
- **Campos** como en la referencia: píldora gris muy clara con icono a la izquierda (usuario, candado), radio 12 px. Foco con anillo azul visible. Botón mostrar/ocultar contraseña con tooltip y `aria-label`.
- **Debajo del botón:** enlace "¿Olvidaste tu contraseña?" y, abajo de la tarjeta de formulario, "Crear cuenta →". Ambos son funcionalidades nuevas (ver 0.6.1).
- **Reglas de movimiento:** esta es la excepción al límite "nada se mueve solo", aprobada por el usuario solo para las formas y el botón del login. Con `prefers-reduced-motion: reduce` todo queda quieto (degradado estático). Se pausa con `animation-play-state: paused` cuando la pestaña no está visible o el formulario está enviándose.
- Errores y 429 como en 9.1. Con 419 se vuelve aquí con "Tu sesión expiró. Inicia sesión de nuevo."

#### 0.6.1 Crear cuenta y recuperar contraseña (backend nuevo, con plan y aprobación)
Decisión de seguridad que el usuario aceptó pedir: un registro abierto dejaría que cualquiera entrara a ventas e inventario. Por eso:
- **Crear cuenta = solicitud de acceso.** Pantalla `/registro` con nombre, usuario, correo, contraseña y confirmación. Crea el usuario en estado **pendiente** (no puede iniciar sesión). Mensaje: "Tu solicitud fue enviada. Un administrador debe aprobarla." La aprobación se hace dentro del sistema (etapa D9, Usuarios). Sin rol de administrador, nadie nuevo entra.
- **Recuperar contraseña.** `/olvide-mi-contrasena` pide el correo y responde siempre lo mismo ("Si el correo existe, te enviamos un enlace"), exista o no. Enlace con token de un solo uso y vigencia de 60 minutos a `/restablecer-contrasena/{token}`. Usa el broker de contraseñas de Laravel (tabla `password_reset_tokens`) y `throttle`. En local el correo se envía al log (`MAIL_MAILER=log`); el README explica cómo configurar SMTP real.
- Antes de tocar nada: revisa si `usuarios` ya tiene correo y estado. Si falta algún campo, se agrega **editando la migración original** (regla del proyecto), nunca con una migración incremental. Presenta el plan (rutas, FormRequests, Services, vistas, cambios de migración y seeder) y espera aprobación.
- La API (`/api/login`) no cambia; un usuario pendiente recibe el mismo "Credenciales incorrectas." con 401.

### 0.7 Lista de verificación visual (además de la sección 11)
- [ ] Comparar capturas de Playwright contra `docs/referencias/` lado a lado y anotar diferencias.
- [ ] Hay capas visibles (menú, cuerpo, paneles) y la pestaña activa está unida sin costura.
- [ ] Ninguna pantalla se ve como "hoja blanca plana".
- [ ] No hay iconos genéricos de IA, antetítulos ni contadores de colores distintos.
- [ ] Sin barras de desplazamiento anidadas.

## 1. Qué es esto (y qué no)

- Es un **sistema web interno** para una abarrotería: lo usa una persona todos los días, muchas horas, en computadora, con teclado y mouse. No es una página de presentación.
- Prioridades, en orden: **rapidez al operar, legibilidad, claridad de estados, y después belleza**. Una pantalla bonita que hace lenta la caja está mal.
- Tono visual: serio, ordenado y cálido (comercio de barrio con buena administración). Sin humor visual, sin decoración que no informe.
- Dispositivo: **computadora**. Objetivo 1280 px de ancho, debe funcionar bien desde 1024 px. La adaptación a celular es una fase posterior; aun así no se usan anchos fijos en píxeles que la hagan costosa (usar `grid`, `flex`, `minmax`, `rem`).

## 2. Marca (sacada del logo)

Archivos en `public/img/`: `logo-zambrano.png` (completo, con el nombre; para documentos o encabezados grandes), `logo-iz.png` (solo "iZ", para el menú lateral) y `logo-iz-arco.png` ("iZ" con el arco verde y las líneas roja y naranja de abajo, sin el nombre; para el login). El logo tiene letras azules, por eso **nunca va directo sobre azul oscuro**: en el menú lateral va dentro de una pieza blanca con esquinas redondeadas.

Colores medidos del logo: azul `#0022A8`, naranja `#FD7A00`, rojo `#F00101`, verde `#39CF02`, azul marino de "INVERSIONES" `#01194C`. Son los cuatro de la sección 0.6 y la única fuente: en `tokens.css` están como `--azul`, `--naranja`, `--rojo` y `--verde`, y todo lo demás sale de ellos con `color-mix`.

### Tokens (variables CSS en `:root`, un solo archivo `tokens.css`)

Solo los cuatro primeros son valores escritos a mano: son los colores medidos del logo.
Todos los demás se calculan con `color-mix` a partir de ellos, así que basta cambiar un color
de marca para que todo el sistema lo siga. La columna "Valor" es lo que resuelve el navegador.

| Token | Se calcula | Valor | Uso |
|---|---|---|---|
| `--azul` | medido del logo | `#0022A8` | Color de marca. Nace de aquí todo lo azul y los neutros |
| `--naranja` | medido del logo | `#FD7A00` | Acento de atención |
| `--rojo` | medido del logo | `#F00101` | Peligro y error |
| `--verde` | medido del logo | `#39CF02` | Éxito. Como texto no alcanza contraste (2.1) |
| `--azul-600` | `var(--azul)` | `#0022A8` | Acción principal, enlaces, foco. Sobre blanco: 11.7 |
| `--azul-700` | azul 84 % + negro | `#001D8D` | Hover/active del botón principal |
| `--azul-900` | azul 55 % + negro | `#00135C` | Base oscura del menú lateral |
| `--azul-100` | azul 11 % + blanco | `#E3E7F5` | Fondos suaves, fila seleccionada |
| `--azul-050` | azul 9 % + blanco | `#E8EBF7` | Fondo del cuerpo (lo usa `--fondo-cuerpo`) |
| `--naranja-500` | `var(--naranja)` | `#FD7A00` | Resaltar y alertas. **Nunca como texto sobre blanco** (2.6). Texto sobre naranja: `--tinta` |
| `--naranja-700` | naranja 62 % + negro | `#9D4C00` | Texto de atención sobre fondo claro (6.1) |
| `--naranja-100` | naranja 11 % + blanco | `#FFF0E3` | Fondo suave de atención |
| `--naranja-200` | naranja 18 % + blanco | `#FFE7D1` | Contador de pendientes del menú |
| `--rojo-600` | rojo 80 % + negro | `#C00101` | Peligro, error, faltante (6.5) |
| `--rojo-100` | rojo 8 % + blanco | `#FEEBEB` | Fondo suave de error |
| `--verde-700` | verde 58 % + negro | `#217801` | Éxito, cuadrado, recibida (5.6) |
| `--verde-100` | verde 12 % + blanco | `#E7F9E1` | Fondo suave de éxito |
| `--tinta` | azul 40 % + negro | `#000E43` | Texto principal (18.4) |
| `--tinta-suave` | tinta 68 % + blanco | `#525B7F` | Texto secundario (6.6) |
| `--borde` | azul 12 % + blanco | `#E0E4F5` | Líneas y bordes |
| `--superficie` | blanco | `#FFFFFF` | Paneles y tablas |
| `--marco-fondo` | azul 14 % + blanco | `#DBE0F3` | Superficie donde descansa la aplicación |
| `--fondo-cuerpo` | `var(--azul-050)` | `#E8EBF7` | Cuerpo, pestaña activa del menú y sus curvas: el mismo token para que no haya costura |
| `--superficie-azul` | azul 15 % + blanco | `#D9DEF2` | Panel lateral teñido (resumen, ticket) |
| `--borde-azul` | azul 26 % + blanco | `#BDC6E8` | Borde del panel teñido y divisores del formulario |
| `--tinta-suave-azul` | tinta-suave 75 % + azul-900 | `#3D4977` | Texto secundario dentro del panel teñido (8.7) |
| `--borde-control` | tinta-suave 70 % + blanco | `#868CA6` | Borde de campos (3.3, mínimo de un control) |
| `--gris-100` | tinta-suave 16 % + blanco | `#E3E5EB` | Fondo del badge neutro |
| `--texto-claro` | blanco 78 % + azul-900 | `#C7CBDB` | Texto secundario sobre el menú |

Los números entre paréntesis son el contraste sobre blanco, medido con Playwright.

El verde brillante `#39CF02` del logo es muy claro para texto: solo se usa en el logo.

**Regla de color:** el azul manda (80 %). Naranja, rojo y verde solo significan algo: atención, peligro, éxito. No se usan para decorar. Un estado nunca se comunica solo con color: siempre lleva texto (y a veces icono).

**Superficies teñidas (de la referencia "Circle"/"Nexa"):** los colores combinados con algo de transparencia se logran con mezclas de la marca sobre blanco, por ejemplo `color-mix(in srgb, var(--azul-600) 8%, white)`, y como máximo **un degradado suave de dos tonos de azul por pantalla** (por ejemplo en el panel de resumen). No usar resplandores borrosos ni formas difuminadas de fondo.

## 3. Estructura de pantalla (capas)

La referencia 1 y 2 muestra una pantalla en regiones con colores distintos, no una hoja blanca con todo adentro. Se aplica así:

1. **Menú lateral** (fijo, 240 px): fondo `--azul-900`, texto claro. Arriba el logo "iZ" en pieza blanca; el nombre "Inversiones Zambrano #1". Abajo el usuario y "Cerrar sesión".
2. **Cuerpo**: fondo `--azul-050`, con esquina superior izquierda redondeada (24 px) que se "monta" sobre el menú lateral. Aquí están el título de la pantalla, las acciones y el contenido.
3. **Paneles de contenido**: superficies blancas con radio 14 px y sombra mínima. Una tabla va directamente en su panel, sin tarjetas dentro de tarjetas.
4. **Panel lateral derecho (solo donde ayuda)**: fondo teñido distinto (azul o naranja suave) para el contexto de la pantalla. Ejemplos: el ticket en Facturación, los pendientes en Inicio.

**Ítem activo conectado al cuerpo** (referencia "PinHome"): la opción del menú donde estás toma exactamente el color del cuerpo (`--azul-050`), se extiende hasta el borde derecho del menú y lleva esquinas redondeadas hacia afuera arriba y abajo (curvas de 16 px), de modo que parece una pestaña que se une con la pantalla. Detalles:
- Se dibuja solo con CSS: el ítem activo con `border-radius: 16px 0 0 16px` y dos pseudo-elementos de 16 px (`::before` arriba, `::after` abajo) con `radial-gradient` para las curvas invertidas. Sin imágenes ni JavaScript.
- Los ítems inactivos dejan un margen a la derecha (12 px) y no se tocan con el cuerpo; el activo no tiene margen derecho.
- Marca la página actual con `aria-current="page"` además del color (no depender solo del color).
- La curva superior del primer ítem no debe chocar con la esquina redondeada del cuerpo: dejar espacio entre el logo y el primer ítem.
- Como el sistema recarga la página al navegar, el cambio de pestaña es instantáneo. Mejora opcional y de bajo riesgo: transición entre páginas con `@view-transition { navigation: auto; }`, que en navegadores basados en Chromium hace que la pestaña se deslice entre ítems; en los demás simplemente no se anima. Evaluarla con `animate` y `choreograph`; si no se ve claramente mejor o se siente lenta, no se usa.
- No copiar de la referencia la tarjeta de "Upgrade" ni el bloque de soporte: aquí no hay planes ni soporte.
- Orden del menú: Inicio, Productos, Facturación, Compras, Requisiciones, Cierre de caja. Un divisor fino y abajo el usuario y "Cerrar sesión".

Barra superior del cuerpo: título de la página, ruta corta, y a la derecha el usuario. Sin buscador global en esta fase.

Menú: Inicio, Productos, Facturación, Compras, Requisiciones, Cierre de caja. Los contadores rojos (badge) van solo donde hay algo que atender: productos con existencia baja, compras pendientes, requisiciones pendientes.

## 4. Tipografía

- Una sola familia sans para todo: **Figtree** (pesos 400, 500, 600, 700), alojada en el proyecto (sin CDN). Si Impeccable propone otra mejor para este caso, puede cambiarla, siempre sans y legible en tablas; se explica y se pide aprobación.
- Cantidades y dinero con `font-variant-numeric: tabular-nums` y **alineados a la derecha** en tablas.
- Escala: 12 / 14 / 15 (cuerpo) / 18 / 22 (títulos de panel) / 28 (título de página) / 36 (total de factura y cifras clave).
- Prohibido: Instrument Serif, cualquier serif de moda, una palabra en cursiva dentro de un título.

Formato: dinero `L. 1,234.50`; fechas `dd/mm/aaaa`; textos en español claro, verbos directos ("Guardar", "Emitir factura", "Cerrar caja").

## 5. Espaciado, forma y profundidad

- Escala de 4 px: 4, 8, 12, 16, 24, 32, 48.
- Radios: 8 px controles, 14 px paneles, 24 px esquina del cuerpo.
- Sombras: dos niveles muy suaves (panel y ventana emergente). Sin brillos ni resplandores.
- Iconos: un solo set de iconos de línea, mismo grosor, como SVG en línea o sprite propio. Prohibido emoji e iconos de destellos. Instalar un paquete de iconos requiere aprobación.

## 6. Componentes

Todos se construyen **una sola vez** como componentes Blade anónimos en `resources/views/components/` con su CSS propio, y se reutilizan. Si dos pantallas necesitan lo mismo, no se copia: se usa el componente.

### 6.1 Botón
Variantes: principal (azul), secundario (borde), fantasma, peligro (rojo). Tamaño estándar 40 px de alto.

**Seis estados obligatorios** en toda variante:

| Estado | Comportamiento |
|---|---|
| default | Reposo |
| hover | Un tono más oscuro (principal: `--azul-700`) |
| active | Un tono más oscuro y `transform: scale(0.97)` |
| focus | Anillo de 2 px azul con separación de 2 px, solo con `:focus-visible` |
| disabled | Opacidad reducida, sin hover, cursor no permitido, `aria-disabled` |
| loading | Texto reemplazado por indicador, ancho fijo (no salta), botón no clicable |

**Efectos de clic, con criterio y sin mezclar:**
- **Morph a loader y luego check (obligatorio)** en todo botón que dispara una acción al servidor: iniciar sesión, guardar, emitir factura, cerrar caja, recibir compra, confirmar eliminación. Estados: reposo, cargando, éxito (check 700 ms), o vuelve a reposo con error y aviso.
- **Shine (brillo que cruza)**: solo en el botón principal de Iniciar sesión y en Emitir factura. En ningún otro.
- **Glow border y ripple: no se usan.** Un negocio serio con muchos botones iguales se ve mejor con una sola respuesta al clic (la de arriba) y no con tres efectos distintos.

### 6.2 Campos de formulario
Etiqueta siempre visible encima (nunca solo placeholder), ayuda corta opcional, error debajo del campo en `--rojo-600` con texto claro. Campos relacionados agrupados con título. Si el servidor responde 422, se conservan los datos escritos y se marca el primer campo con error. Los obligatorios se marcan una vez, de forma consistente.

### 6.3 Tabla y listado (módulos)
- Barra de filtros arriba: búsqueda mientras escribe (retraso 300 ms), filtros del módulo, "por página" (10/15/25/50) y botón **Limpiar**.
- Encabezado fijo al desplazar, fila con hover suave, acciones por fila como iconos con tooltip (Ver, Editar, Eliminar).
- Texto a la izquierda, números y dinero a la derecha, estados como badge con texto.
- Pie con "Mostrando 1-15 de 120" y paginación que conserva búsqueda y filtros.
- Textos largos se cortan con puntos suspensivos y muestran el completo en tooltip. La tabla no se desborda: si no cabe, desplaza dentro de su panel.
- **Skeleton** mientras carga la tabla (filas con las mismas medidas que las reales), **estado vacío** (mensaje + acción principal, sin ilustraciones de stock) y **estado de error** con botón "Reintentar".

### 6.4 Badges
- **De estado** (píldora con texto): activo, inactivo, emitida, anulada, pendiente, recibida, cancelada, abierto, cerrado, cuadrado, faltante, sobrante. Colores semánticos de la sección 2.
- **Contador rojo** (círculo con número) en el menú. Se oculta si es 0 y muestra "99+" desde 100.

### 6.5 Toast
Esquina superior derecha, máximo 3 a la vez, se cierra solo a los 4 s (los de error esperan a que se cierren), con botón de cerrar, `role="status"` (error: `role="alert"`). Se usa para confirmar acciones ("Producto guardado") y errores de red. Implementado en TypeScript propio, sin librerías de React.

### 6.6 Modal
Elemento `<dialog>`, fondo oscurecido, el foco queda atrapado adentro, Esc lo cierra, el foco regresa al botón que lo abrió. **Todo borrado, anulación y cierre de caja pide confirmación** con título claro, consecuencia en una línea, "Cancelar" (foco inicial) y el botón de acción. El de peligro es rojo y dice el verbo ("Eliminar producto"), no "Aceptar".

### 6.7 Tooltip
Aparece en hover y también con foco de teclado, retraso 400 ms. Obligatorio en botones de solo icono (que además llevan `aria-label`) y en textos cortados. No se pone en botones que ya tienen texto.

### 6.8 Skeleton
Cajas grises con brillo lento (1.4 s) con las **mismas dimensiones** que el contenido final para evitar saltos de diseño. Se usa en: tablas, tarjetas de resumen, formularios que cargan datos y el ticket. Respeta `prefers-reduced-motion` (sin brillo, solo gris).

## 7. Movimiento

- Solo se anima `transform` y `opacity`. Duración 100-160 ms para respuesta a un clic, 200-250 ms para ventanas y avisos, curva de salida suave (`ease-out`). Todo se puede interrumpir sin saltos.
- En la caja se trabaja rápido: **no se anima lo que se repite cientos de veces** (agregar producto al ticket, cambiar cantidad). Solo un resaltado de fila de 150 ms.
- Prohibido: secciones que aparecen con fundido al hacer scroll, puntos parpadeantes, rebotes, parallax.
- Respetar `prefers-reduced-motion`: sin movimiento, solo cambios de color.

## 8. Cómo evitar que parezca hecho con IA

Esta lista viene del usuario. Es una **guía de criterio, no una prohibición absoluta**: si algo es realmente necesario, se usa poco y se justifica.

1. Flechas en los botones → no.
2. Puntitos entre palabras `·` → no; usar etiquetas o separación con espacio.
3. Antetítulos (texto pequeño sobre el título) por todas partes → no.
4. Fondos color crema → no; el fondo es el azul muy claro de la marca.
5. Una sola palabra en cursiva en el titular → no.
6. Iconos de destellos → no.
7. Todo metido en tarjetas → no. Tabla directo en el panel; tarjetas solo para resúmenes y paneles laterales.
8. La palabra "silencioso" → no.
9. Secciones numeradas → no.
10. Puntos verdes parpadeando → no.
11. Resplandores borrosos de fondo → no.
12. Fuente Instrument Serif → no.
13. Bordes izquierdos de color en tarjetas → no.
14. Tres tarjetas con icono en fila → no. Los resúmenes de Inicio son cifras con su contexto, no tarjetas de características.
15. Píldoras encima del titular → no.
16. La palabra "real" → no.
17. Estadísticas inventadas → **nunca**. Toda cifra sale de la base de datos. Sin datos, estado vacío honesto.
18. Frases de dos palabras tipo eslogan → no. Textos de interfaz, no de publicidad.
19. Secciones que aparecen con fundido al hacer scroll → no.

## 9. Pantallas y su intención

| Pantalla | Qué debe lograr |
|---|---|
| Inicio de sesión | Ver sección 9.1 |
| Inicio | Resumen corto de lo que hay que atender hoy: ventas del día, productos con existencia baja, compras y requisiciones pendientes, estado de la caja y las últimas facturas. Todo con datos de la base. **Sin gráficas** (cifras, tablas y barras de progreso hechas con CSS). Es la última etapa del diseño y necesita un controlador y consultas nuevos: se hace como paso aparte, con plan y aprobación |
| Productos | Plantilla de todos los módulos: listado con filtros, formulario, detalle con historial de precios, papelera |
| Facturación | Pantalla más importante. Listado de facturas y pantalla "Nueva factura" de dos zonas: búsqueda de producto y resultados a la izquierda, ticket en panel lateral a la derecha con total grande, método de pago y "Emitir factura". Búsqueda con foco automático, Enter agrega el primer resultado, cantidades con teclado. No se puede pasar de la existencia |
| Compras y Requisiciones | Encabezado + líneas editables; estado visible; acción "Marcar como recibida" con confirmación |
| Cierre de caja | Formulario que muestra efectivo esperado y diferencia calculados; diferencia con badge (cuadrado / faltante / sobrante) |
| Usuarios (opcional, fase posterior) | Listado y formulario para crear usuarios, solo accesible con sesión iniciada. Necesita código de backend nuevo (controlador, validación, contraseña con Hash::make). Se hace solo si el usuario lo aprueba; no forma parte de los cinco módulos |
| Papelera (por módulo) | Mismo listado, con "Restaurar" |
| Errores 403, 404, 419, 500 | Mensaje claro y botón para volver |

### 9.1 Inicio de sesión
**Aviso: la sección 0.6 reemplaza la estructura de este apartado (login con tarjeta blanca, formas líquidas, "¿Olvidaste tu contraseña?" y "Crear cuenta"). De aquí sigue valiendo solo lo de errores, 429, 419, accesibilidad y los seis estados del botón. Donde 9.1 diga "no lleva ¿Olvidaste tu contraseña?" o "no hay registro público", manda 0.6.1.**

Referencia: login "Maranatha" (panel claro con forma orgánica + panel oscuro con el formulario). Se adapta a la marca así. Los bocetos del chat son solo una idea de la estructura; el resultado final lo afina quien implementa, comparando con Playwright:

- **Estructura:** pantalla dividida en dos capas con esquinas redondeadas (24 px), centrada sobre un fondo azul muy oscuro `--azul-900` con margen alrededor.
  - **Izquierda (clara, ~55 %):** fondo blanco con una **forma orgánica suave** (una sola mancha de curvas amplias, hecha con SVG o `border-radius` irregular, teñida con `--azul-100`) que entra por la derecha y da la curva entre las dos capas. Dentro de la forma va **solo la marca**: `logo-iz-arco.png` (la "iZ" con el círculo naranja de la "i", el arco verde de arriba y las líneas roja y naranja de abajo), grande y centrado, **sin el nombre escrito ni lemas**. Alrededor, **tres o cuatro círculos planos** translúcidos (azul al 6 %, naranja al 10 %, rojo al 6 %) a distintos tamaños, sin desenfoque, como en la referencia. Abajo a la izquierda, texto pequeño con el nombre del negocio.
  - **Derecha (oscura, ~45 %):** fondo `--azul-900` y el formulario. Sin panel blanco: los campos van directo sobre el azul.
- **Calidad:** el logo con aire a su alrededor (al menos la mitad de su alto), colores solo de la marca, un único ritmo de espaciado (múltiplos de 8), sin ilustraciones de stock ni personajes. La forma orgánica y los círculos son decoración mínima: no se animan.
- **Formulario (sobre fondo oscuro):** título "Iniciar sesión" en blanco; etiquetas claras encima de cada campo; campos redondeados (radio 12 px) con fondo blanco al 8 %, borde blanco al 20 % y texto blanco; foco con anillo naranja claro visible; botón de mostrar u ocultar contraseña con tooltip y `aria-label`.
- **Botón principal:** ancho completo, 44 px. En este fondo oscuro es el **único lugar** donde un botón usa el naranja de marca (`--naranja-500` con texto `--tinta`, contraste 6.1), con **shine** y **morph a loader/check**. Seis estados completos.
- **Errores:** debajo de los campos, "Credenciales incorrectas." (mensaje genérico, sin decir cuál campo falló), en un rojo claro legible sobre fondo oscuro. Con 429: "Demasiados intentos. Espera un momento e inténtalo de nuevo." y el botón deshabilitado unos segundos.
- **No lleva:** inicio con Google o Facebook, "¿Olvidaste tu contraseña?", "Recordarme", términos y servicios, ni las credenciales de demostración visibles.
- **Crear usuario: no hay registro público en el login.** Un "Crear cuenta" abierto permitiría que cualquiera cree una cuenta y entre a ventas e inventario. Los usuarios se crean desde dentro del sistema, por alguien que ya inició sesión (ver "Usuarios" en la tabla de pantallas), o por el seeder. Esto es una decisión de seguridad; se cambia solo si el usuario lo pide con conocimiento de este riesgo.
- Con la página de error 419 (sesión expirada) se vuelve a esta pantalla con el aviso "Tu sesión expiró. Inicia sesión de nuevo."

## 10. Reglas técnicas

- **Tecnologías:** HTML (Blade), CSS propio con variables y TypeScript. Sin Tailwind, Bootstrap, React ni librerías de componentes. Vite (que ya trae Laravel) compila. Si hace falta agregar `typescript` u otro paquete, **se explica y se pide aprobación antes de instalar**.
- **Estructura sugerida:** `resources/css/` (`tokens.css`, `base.css`, `layout.css`, `components/*.css`), `resources/ts/` (`toast.ts`, `modal.ts`, `tooltip.ts`, `boton.ts`, `listado.ts`), `resources/views/layouts/app.blade.php` y `resources/views/components/`.
- **Alcance:** en esta fase solo se tocan vistas Blade, CSS, TypeScript y archivos en `public/`. **No se modifican** controladores, servicios, queries, requests, rutas, modelos ni migraciones. Si una vista necesita un dato que no existe (por ejemplo el resumen de Inicio), se avisa y se hace como paso aparte, con plan y aprobación.
- Mantener el patrón del listado: la vista completa en la visita normal y la tabla parcial para peticiones AJAX; los enlaces y formularios siguen funcionando sin JavaScript.
- Accesibilidad mínima: contraste mínimo 4.5:1 en texto, `lang="es"`, foco visible, formularios con `label`, tablas con `th scope`, iconos decorativos con `aria-hidden`, todo operable con teclado.

## 11. Comprobación de cada pantalla (checklist)

- [ ] Los 6 estados de cada botón se ven bien (probar hover, tab, clic, deshabilitado, cargando).
- [ ] Skeleton, vacío, error y éxito existen y se ven.
- [ ] Nombres largos, cifras grandes (`L. 1,234,567.89`), 0 registros y 500 registros no rompen el diseño.
- [ ] Se ve bien a 1440, 1280 y 1024 px de ancho, sin desbordes horizontales.
- [ ] Sin errores en la consola del navegador.
- [ ] Se puede hacer todo solo con teclado, con foco visible.
- [ ] Revisada contra la lista de la sección 8.
- [ ] No cambió ninguna funcionalidad.

## 12. Referencias de criterio

Material Design 3 (m3.material.io), Atlassian Design System (atlassian.design), Laws of UX (lawsofux.com) y MDN Accessibility (developer.mozilla.org/en-US/docs/Web/Accessibility). Se consultan para decidir patrones; no se copia su estética.

Las capturas de referencia del usuario aportan (incluidas dos de la última tanda: el menú lateral con el ítem activo conectado al cuerpo, y el login dividido con forma orgánica): estructura por capas y regiones de distinto color (menú lateral + cuerpo + panel lateral), filas de resumen con cifras, tablas con indicadores de estado y superficies teñidas con transparencia. **No** se copian sus ilustraciones, sus fotos ni sus gráficas decorativas.
