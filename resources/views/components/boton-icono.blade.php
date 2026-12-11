{{-- Botón de solo icono (acciones de tabla). La etiqueta es obligatoria: se usa como aria-label y como tooltip. --}}
@props([
    'icono',
    'etiqueta',
    'href' => null,
    'tipo' => 'button',
    'peligro' => false,
])

@php
    $clases = 'boton-icono'.($peligro ? ' boton-icono-peligro' : '');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $clases]) }} aria-label="{{ $etiqueta }}" data-tooltip="{{ $etiqueta }}">
        <x-icono :nombre="$icono" :tamano="18" />
    </a>
@else
    <button type="{{ $tipo }}" {{ $attributes->merge(['class' => $clases]) }} aria-label="{{ $etiqueta }}" data-tooltip="{{ $etiqueta }}">
        <x-icono :nombre="$icono" :tamano="18" />
    </button>
@endif
