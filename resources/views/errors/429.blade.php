{{-- 429: demasiados intentos de inicio de sesión (throttle:6,1).
     Se muestra el login con el aviso y el botón deshabilitado los segundos que indica Retry-After. --}}
@extends(auth()->check() ? 'layouts.app' : 'layouts.invitado')

@section('titulo', 'Demasiados intentos')

@php
    $cabeceras = isset($exception) && method_exists($exception, 'getHeaders') ? $exception->getHeaders() : [];
    $espera = max(1, (int) ($cabeceras['Retry-After'] ?? 60));
    // El usuario escrito se conserva; la contraseña nunca se devuelve
    $escrito = request()->input('username');
    $usuario = is_string($escrito) ? mb_substr($escrito, 0, 50) : '';
@endphp

@section('contenido')
    @auth
        @include('errors._mensaje', [
            'titulo' => 'Demasiados intentos',
            'mensaje' => 'Demasiados intentos. Espera un momento e inténtalo de nuevo.',
            'codigo' => 429,
        ])
    @else
        @include('auth._acceso', [
            'aviso' => 'Demasiados intentos. Espera un momento e inténtalo de nuevo.',
            'tipoAviso' => 'atencion',
            'espera' => $espera,
            'usuario' => $usuario,
        ])
    @endauth
@endsection
