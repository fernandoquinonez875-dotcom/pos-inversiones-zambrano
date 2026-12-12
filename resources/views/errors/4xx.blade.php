{{-- Cualquier otro error 4xx sin página propia (por ejemplo 405: se abrió con el navegador una dirección que solo acepta formularios). --}}
@php($codigo = isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : 400)
@extends(auth()->check() ? 'layouts.app' : 'layouts.invitado')

@section('titulo', 'No se pudo completar')

@section('contenido')
    @auth
        @include('errors._mensaje', [
            'titulo' => 'No se pudo completar',
            'mensaje' => 'El sistema no pudo atender esta petición.',
            'detalle' => 'Vuelve a la página anterior e inténtalo desde sus botones.',
            'codigo' => $codigo,
        ])
    @else
        @include('errors._invitado', [
            'titulo' => 'No se pudo completar',
            'mensaje' => 'El sistema no pudo atender esta petición. Vuelve al inicio e inténtalo de nuevo.',
            'codigo' => $codigo,
        ])
    @endauth
@endsection
