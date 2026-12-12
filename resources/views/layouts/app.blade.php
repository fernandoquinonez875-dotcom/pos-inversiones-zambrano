<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Inicio') - {{ config('app.name') }}</title>
    <link rel="preload" href="{{ Vite::asset('resources/fonts/figtree/figtree-latin-variable.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/ts/app.ts'])
    {{-- Activa la transición al cambiar de página. Vale para todo el documento, por eso
         va aquí y no en la hoja compartida: las pantallas sin sesión no la usan. --}}
    <style>@view-transition { navigation: auto; }</style>
</head>
<body>
    @auth
        <div class="app">
            @include('layouts._menu')

            <div class="cuerpo">
                <header class="barra-superior">
                    @include('layouts._ruta')
                </header>

                <main class="contenido">
                    @yield('contenido')
                </main>
            </div>
        </div>

        @include('layouts._confirmar')
    @else
        {{-- Las pantallas sin sesión usan layouts.invitado; esto solo evita una página en blanco --}}
        <main class="contenido">
            @yield('contenido')
        </main>
    @endauth

    @include('layouts._avisos')
    @stack('scripts')
</body>
</html>
