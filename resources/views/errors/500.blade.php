{{-- 500: falla inesperada del sistema. Ver errors/_falla. --}}
@include('errors._falla', [
    'titulo' => 'Algo falló en el sistema',
    'mensaje' => 'No se pudo completar la acción. Inténtalo de nuevo en un momento; si vuelve a pasar, avisa a quien administra el sistema.',
    'codigo' => 500,
])
