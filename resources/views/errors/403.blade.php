{{-- 403: la acción no está permitida. En esta fase no hay roles, pero la página queda lista. --}}
@extends(auth()->check() ? 'layouts.app' : 'layouts.invitado')

@section('titulo', 'Sin permiso')

@section('contenido')
    @auth
        @include('errors._mensaje', [
            'titulo' => 'Sin permiso',
            'mensaje' => 'No tienes permiso para ver esta página.',
            'detalle' => 'Si crees que es un error, avisa a quien administra el sistema.',
            'codigo' => 403,
        ])
    @else
        @include('errors._invitado', [
            'titulo' => 'Sin permiso',
            'mensaje' => 'No tienes permiso para ver esta página. Inicia sesión con una cuenta que tenga acceso.',
            'codigo' => 403,
        ])
    @endauth
@endsection
