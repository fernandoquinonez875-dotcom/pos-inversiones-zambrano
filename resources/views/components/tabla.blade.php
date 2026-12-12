{{-- Tabla de listado. Crece con su contenido; solo si no cabe a lo ancho se desplaza de lado,
     y por eso lleva tabindex para poder moverla con el teclado.
     "etiqueta" describe la tabla para lectores de pantalla (por ejemplo "Lista de productos"). --}}
@props(['etiqueta'])

<div class="tabla-contenedor" role="region" aria-label="{{ $etiqueta }}" tabindex="0">
    <table {{ $attributes->merge(['class' => 'tabla']) }}>
        {{ $slot }}
    </table>
</div>
