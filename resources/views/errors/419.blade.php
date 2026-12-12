{{-- 419: el formulario venció porque la sesión expiró o la página estuvo abierta mucho tiempo.
     Sin sesión se vuelve al login con el aviso; con sesión se explica y se ofrece volver. --}}
@extends(auth()->check() ? 'layouts.app' : 'layouts.invitado')

@section('titulo', 'Sesión expirada')

@section('contenido')
    @auth
        @include('errors._mensaje', [
            'titulo' => 'Formulario vencido',
            'mensaje' => 'La página estuvo abierta mucho tiempo y el formulario venció.',
            'detalle' => 'Vuelve a la página y envíalo de nuevo. Los datos no se guardaron.',
            'codigo' => 419,
        ])
    @else
        @include('auth._acceso', [
            'aviso' => 'Tu sesión expiró. Inicia sesión de nuevo.',
            'tipoAviso' => 'info',
        ])
    @endauth
@endsection
