{{-- 404: la dirección no existe o el registro ya no está.
     Una dirección que no existe responde antes de leer la sesión, así que se ve la versión sin sesión;
     un registro que no existe (por ejemplo /facturas/99999) se ve dentro del sistema. --}}
@extends(auth()->check() ? 'layouts.app' : 'layouts.invitado')

@section('titulo', 'Página no encontrada')

@section('contenido')
    @auth
        @include('errors._mensaje', [
            'titulo' => 'Página no encontrada',
            'mensaje' => 'No encontramos lo que buscas.',
            'detalle' => 'Puede que el registro se haya eliminado o que la dirección esté mal escrita. Si lo eliminaste, búscalo en la papelera del módulo.',
            'icono' => 'buscar',
            'codigo' => 404,
        ])
    @else
        @include('errors._invitado', [
            'titulo' => 'Página no encontrada',
            'mensaje' => 'La dirección no existe o está mal escrita.',
            'codigo' => 404,
        ])
    @endauth
@endsection
