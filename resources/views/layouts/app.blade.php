<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Inicio') - {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @auth
        <header class="barra">
            <span class="marca">{{ config('app.name') }}</span>
            <nav>
                <a href="{{ route('inicio') }}">Inicio</a>
                <a href="{{ route('facturas.index') }}">Facturación</a>
                <a href="{{ route('productos.index') }}">Productos</a>
                <a href="{{ route('compras.index') }}">Compras</a>
                <a href="{{ route('requisiciones.index') }}">Requisiciones</a>
                <a href="{{ route('cierres.index') }}">Cierre de caja</a>
                <span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="boton boton-salir">Cerrar sesión</button>
                </form>
            </nav>
        </header>
    @endauth

    <main class="contenedor">
        @if (session('exito'))
            <div class="alerta alerta-exito">{{ session('exito') }}</div>
        @endif
        @if (session('error'))
            <div class="alerta alerta-error">{{ session('error') }}</div>
        @endif
        {{-- Errores de reglas de negocio (por ejemplo, una compra ya recibida) --}}
        @error('general')
            <div class="alerta alerta-error">{{ $message }}</div>
        @enderror

        @yield('contenido')
    </main>

    @stack('scripts')
</body>
</html>
