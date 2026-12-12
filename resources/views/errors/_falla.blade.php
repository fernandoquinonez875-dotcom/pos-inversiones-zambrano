{{-- Error del servidor (500 y demás 5xx). Esta página no usa la base de datos, la sesión ni los
     archivos compilados: si la falla viene de alguno de ellos, igual se puede mostrar.
     Por eso sus estilos van aquí mismo, con los mismos colores del sistema. Recibe $titulo, $mensaje y $codigo. --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $titulo }} - {{ config('app.name') }}</title>
    <style>
        :root {
            --azul-600: #0022A6;
            --azul-700: #001B85;
            --azul-900: #0A1A6B;
            --tinta: #0F1B3D;
            --tinta-suave: #5B6784;
        }

        * { box-sizing: border-box; }

        body {
            display: grid;
            place-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 1.5rem;
            background: color-mix(in srgb, var(--azul-900) 72%, black);
            color: var(--tinta);
            font-family: 'Figtree', system-ui, sans-serif;
            font-size: 0.9375rem;
            line-height: 1.5;
        }

        main {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: min(100%, 32rem);
            padding: 3rem 2rem 2rem;
            border-radius: 24px;
            background: #FFFFFF;
            text-align: center;
        }

        img { margin-bottom: 1.5rem; }

        h1 {
            margin: 0 0 0.5rem;
            font-size: 1.75rem;
            line-height: 1.2;
        }

        p { margin: 0; }

        .mensaje {
            max-width: 26rem;
            margin-bottom: 1.5rem;
            color: var(--tinta-suave);
        }

        .acciones {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.5rem;
        }

        a {
            display: inline-flex;
            align-items: center;
            height: 2.5rem;
            padding: 0 1rem;
            border: 1px solid transparent;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 140ms ease, transform 140ms cubic-bezier(0.23, 1, 0.32, 1);
        }

        a:active { transform: scale(0.97); }

        a:focus-visible {
            outline: 2px solid var(--azul-600);
            outline-offset: 2px;
        }

        .principal { background: var(--azul-600); color: #FFFFFF; }
        .principal:hover { background: var(--azul-700); }
        .secundario { border-color: #C3C8D4; color: var(--tinta); }
        .secundario:hover { background: #F4F6FB; }

        .codigo {
            margin-top: 1.5rem;
            color: var(--tinta-suave);
            font-size: 0.875rem;
        }

        @media (prefers-reduced-motion: reduce) {
            a { transition: background-color 140ms ease; }
            a:active { transform: none; }
        }
    </style>
</head>
<body>
    <main>
        <img src="{{ asset('img/logo-iz-arco.png') }}" alt="Inversiones Zambrano #1" width="112" height="112">
        <h1>{{ $titulo }}</h1>
        <p class="mensaje">{{ $mensaje }}</p>
        <div class="acciones">
            {{-- Repetir solo tiene sentido al abrir una página; tras enviar un formulario se vuelve al inicio --}}
            @if (request()->isMethod('get'))
                <a href="{{ request()->fullUrl() }}" class="secundario">Intentar de nuevo</a>
            @endif
            <a href="{{ url('/') }}" class="principal">Ir al inicio</a>
        </div>
        <p class="codigo">Código del error: {{ $codigo }}</p>
    </main>
</body>
</html>
