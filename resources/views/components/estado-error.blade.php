{{-- Estado de error al cargar un listado, con botón "Reintentar" (data-reintentar). --}}
@props([
    'titulo' => 'No se pudo cargar la información',
    'mensaje' => 'Revisa la conexión e inténtalo de nuevo.',
])

<div {{ $attributes->merge(['class' => 'estado estado-error']) }} role="alert">
    <span class="estado-icono"><x-icono nombre="error" :tamano="24" /></span>
    <p class="estado-titulo">{{ $titulo }}</p>
    <p class="estado-mensaje">{{ $mensaje }}</p>
    <div class="estado-acciones">
        <x-boton variante="secundario" icono="reintentar" data-reintentar>Reintentar</x-boton>
    </div>
</div>
