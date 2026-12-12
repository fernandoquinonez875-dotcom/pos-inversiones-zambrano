{{-- Cualquier otro error 5xx sin página propia (por ejemplo 503 en mantenimiento). Ver errors/_falla. --}}
@php
    $codigo = isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : 500;
    $mantenimiento = $codigo === 503;
@endphp
@include('errors._falla', [
    'titulo' => $mantenimiento ? 'Sistema en mantenimiento' : 'Algo falló en el sistema',
    'mensaje' => $mantenimiento
        ? 'El sistema se está actualizando. Vuelve a intentarlo en unos minutos.'
        : 'No se pudo completar la acción. Inténtalo de nuevo en un momento; si vuelve a pasar, avisa a quien administra el sistema.',
    'codigo' => $codigo,
])
