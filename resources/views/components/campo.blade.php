{{-- Campo de formulario: etiqueta visible, el control (en el slot), ayuda opcional y error del servidor.
     "nombre" es el name del control; sirve para buscar su error (detalles[0][cantidad] → detalles.0.cantidad).
     Con :casilla="true" la etiqueta va a la derecha de la casilla.
     "bolsa" indica otra bolsa de errores (por ejemplo la de la categoría nueva).
     Con :etiquetaOculta="true" la etiqueta solo la leen los lectores de pantalla (campos dentro de una tabla,
     donde el encabezado de la columna ya dice qué es). --}}
@props([
    'etiqueta',
    'nombre',
    'id' => null,
    'ayuda' => null,
    'obligatorio' => false,
    'casilla' => false,
    'bolsa' => 'default',
    'etiquetaOculta' => false,
])

@php
    $id = $id ?? $nombre;
    $clave = trim(str_replace(['][', '[', ']'], ['.', '.', ''], $nombre), '.');
    $error = isset($errors) ? $errors->getBag($bolsa)->first($clave) : null;
@endphp

<div {{ $attributes->merge(['class' => 'campo']) }} @if ($error) data-error @endif>
    @if ($casilla)
        <label for="{{ $id }}" class="campo-casilla">
            {{ $slot }}
            <span>{{ $etiqueta }}</span>
        </label>
    @else
        <label for="{{ $id }}" @class(['campo-etiqueta', 'solo-lector' => $etiquetaOculta])>
            {{ $etiqueta }}@if ($obligatorio)<span class="campo-obligatorio" aria-hidden="true">*</span>@endif
        </label>
        {{ $slot }}
    @endif

    @if ($ayuda)
        <p class="campo-ayuda" id="{{ $id }}-ayuda">{{ $ayuda }}</p>
    @endif

    @if ($error)
        <p class="campo-error" id="{{ $id }}-error">
            <x-icono nombre="error" :tamano="16" />
            <span>{{ $error }}</span>
        </p>
    @endif

    {{-- Acción opcional debajo del campo (slot "accion"), por ejemplo "Nueva categoría" --}}
    @isset($accion)
        <div class="campo-accion">{{ $accion }}</div>
    @endisset
</div>
