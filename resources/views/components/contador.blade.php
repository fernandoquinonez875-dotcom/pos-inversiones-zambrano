{{-- Contador de pendientes del menú. No se muestra en 0 y desde 100 dice "99+".
     "etiqueta" es el texto para lectores de pantalla, por ejemplo "productos con existencia baja". --}}
@props(['valor' => 0, 'etiqueta' => 'pendientes'])

@if ($valor > 0)
    <span {{ $attributes->merge(['class' => 'contador']) }}>
        <span aria-hidden="true">{{ $valor > 99 ? '99+' : $valor }}</span>
        <span class="solo-lector">{{ $valor }} {{ $etiqueta }}</span>
    </span>
@endif
