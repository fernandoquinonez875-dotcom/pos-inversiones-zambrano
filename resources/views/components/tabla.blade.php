{{-- Tabla de listado dentro de su zona de desplazamiento. El encabezado queda fijo al bajar.
     "etiqueta" describe la tabla para lectores de pantalla (por ejemplo "Lista de productos"). --}}
@props(['etiqueta'])

<div class="tabla-contenedor" role="region" aria-label="{{ $etiqueta }}" tabindex="0">
    <table {{ $attributes->merge(['class' => 'tabla']) }}>
        {{ $slot }}
    </table>
</div>
