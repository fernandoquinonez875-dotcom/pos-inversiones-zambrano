{{-- Campo en pastilla de las pantallas sin sesión: etiqueta encima, icono a la izquierda
     y, si hace falta, el botón para mostrar la contraseña. El error va debajo. --}}
@props([
    'nombre',
    'etiqueta',
    'icono' => 'usuario',
    'tipo' => 'text',
    'valor' => null,
    'ayuda' => null,
    'ver' => false,
])

@php
    $error = $errors->first($nombre);
    $idError = $error ? $nombre.'-error' : null;
    $idAyuda = $ayuda && ! $error ? $nombre.'-ayuda' : null;
    $describe = collect([$idError, $idAyuda])->filter()->implode(' ');
    // Una contraseña nunca se devuelve escrita al navegador
    $contenido = $tipo === 'password' ? '' : ($valor ?? old($nombre));
@endphp

<div class="acceso-campo">
    <label for="{{ $nombre }}" class="acceso-etiqueta">{{ $etiqueta }}</label>

    <div class="acceso-pastilla" @if ($error) data-error @endif>
        <x-icono :nombre="$icono" :tamano="20" class="acceso-pastilla-icono" />
        <input type="{{ $tipo }}" id="{{ $nombre }}" name="{{ $nombre }}" value="{{ $contenido }}"
               {{ $attributes }}
               @if ($error) aria-invalid="true" @endif
               @if ($describe) aria-describedby="{{ $describe }}" @endif>

        @if ($ver)
            <button type="button" class="acceso-ver-clave" data-ver-clave
                    aria-label="Mostrar contraseña" aria-pressed="false" data-tooltip="Mostrar contraseña">
                <x-icono nombre="ver" :tamano="20" data-icono-mostrar />
                <x-icono nombre="ocultar" :tamano="20" data-icono-ocultar hidden />
            </button>
        @endif
    </div>

    @if ($error)
        <p class="acceso-error" id="{{ $idError }}">
            <x-icono nombre="error" :tamano="18" />
            <span>{{ $error }}</span>
        </p>
    @elseif ($ayuda)
        <p class="acceso-ayuda" id="{{ $idAyuda }}">{{ $ayuda }}</p>
    @endif
</div>
