<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Iniciar sesión') - {{ config('app.name') }}</title>
    <link rel="preload" href="{{ Vite::asset('resources/fonts/figtree/figtree-latin-variable.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/ts/app.ts'])
</head>
{{-- Pantallas sin sesión: inicio de sesión, sesión expirada y demasiados intentos --}}
<body class="pagina-invitado">
    @yield('contenido')

    @include('layouts._avisos')
    @stack('scripts')
</body>
</html>
