{{-- Badge de estado: siempre con texto, el color solo lo refuerza.
     Recibe el estado tal como se guarda en la base (activo, emitida, faltante...). --}}
@props(['estado', 'texto' => null])

@php
    $colores = [
        'activo' => 'exito',
        'inactivo' => 'neutro',
        'emitida' => 'exito',
        'anulada' => 'peligro',
        'pendiente' => 'atencion',
        'enviada' => 'info',
        'recibida' => 'exito',
        'cancelada' => 'neutro',
        'abierto' => 'info',
        'cerrado' => 'neutro',
        'cuadrado' => 'exito',
        'faltante' => 'peligro',
        'sobrante' => 'atencion',
        'baja' => 'atencion',
        'agotado' => 'peligro',
    ];
    $color = $colores[$estado] ?? 'neutro';
@endphp

<span {{ $attributes->merge(['class' => 'badge badge-'.$color]) }}>{{ $texto ?? ucfirst($estado) }}</span>
