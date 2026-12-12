{{-- Botón. Variantes: principal, secundario, fantasma, peligro.
     Con href se dibuja como enlace. Los de tipo submit pasan a "cargando" al enviar el formulario
     (se desactiva con :carga="false"). Brillo solo en "Iniciar sesión" y "Emitir factura".
     El color líquido es solo del botón del login. --}}
@props([
    'variante' => 'principal',
    'tipo' => 'button',
    'href' => null,
    'icono' => null,
    'peq' => false,
    'ancho' => false,
    'brillo' => false,
    'liquido' => false,
    'carga' => true,
])

@php
    $clases = collect([
        'boton',
        $variante !== 'principal' ? 'boton-'.$variante : null,
        $peq ? 'boton-peq' : null,
        $ancho ? 'boton-ancho' : null,
        $brillo ? 'boton-brillo' : null,
        $liquido ? 'boton-liquido' : null,
    ])->filter()->implode(' ');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $clases]) }}>
        <span class="boton-texto">
            @if ($icono) <x-icono :nombre="$icono" :tamano="18" /> @endif
            {{ $slot }}
        </span>
    </a>
@else
    <button type="{{ $tipo }}" {{ $attributes->merge(['class' => $clases]) }}
            @if ($tipo === 'submit' && $carga) data-accion @endif>
        @if ($liquido) <span class="boton-manchas" aria-hidden="true"></span> @endif
        <span class="boton-texto">
            @if ($icono) <x-icono :nombre="$icono" :tamano="18" /> @endif
            {{ $slot }}
        </span>
        <span class="boton-indicador" aria-hidden="true">
            <span class="boton-loader"></span>
            <x-icono nombre="check" :tamano="20" class="boton-check" />
        </span>
    </button>
@endif
