{{-- Una línea del ticket. Recibe: $i (clave de la línea), $productoId, $producto (datos del catálogo o null) y $cantidad.
     Con $i = '__I__' sirve de plantilla: el script completa el nombre, el precio y la unidad.
     El precio solo se muestra: no se envía, lo pone el servidor al emitir. --}}
@php
    $plantilla = $i === '__I__';
    $nombre = $producto['nombre'] ?? ($plantilla ? '' : 'Producto sin existencia');
    $error = $plantilla ? null : ($errors->first("detalles.$i.cantidad") ?: $errors->first("detalles.$i.producto_id"));
    $cantidadNumero = is_numeric($cantidad) ? (float) $cantidad : 0;
@endphp
<li class="ticket-linea" data-linea data-clave="{{ $i }}">
    <span class="ticket-resalte" aria-hidden="true"></span>
    <input type="hidden" name="detalles[{{ $i }}][producto_id]" value="{{ $productoId }}" data-producto>

    <div class="ticket-linea-cabecera">
        <span class="ticket-nombre recortar" data-nombre>{{ $nombre }}</span>
        <button type="button" class="boton-icono" aria-label="Quitar {{ $nombre }}" data-tooltip="Quitar del ticket" data-quitar-linea>
            <x-icono nombre="cerrar" :tamano="18" />
        </button>
    </div>

    <div class="ticket-linea-cifras">
        <label for="cantidad-{{ $i }}" class="solo-lector" data-etiqueta-cantidad>Cantidad de {{ $nombre }}</label>
        <div class="control-sufijo ticket-cantidad">
            <input type="number" id="cantidad-{{ $i }}" name="detalles[{{ $i }}][cantidad]" value="{{ $cantidad }}"
                   step="0.01" min="0.01" inputmode="decimal" required data-cantidad
                   @if ($producto) max="{{ $producto['existencia'] }}" @endif
                   @if ($error) aria-invalid="true" aria-describedby="error-linea-{{ $i }}" @endif>
            <span class="sufijo" aria-hidden="true" data-unidad>
                @if ($producto)<x-unidad :unidad="$producto['unidad']" :cantidad="$cantidadNumero" />@endif
            </span>
        </div>
        <span class="ticket-precio">
            <span aria-hidden="true">×</span>
            <span class="solo-lector">a</span>
            <span data-precio>@if ($producto)<x-dinero :valor="$producto['precio']" />@endif</span>
        </span>
        <span class="ticket-subtotal" data-subtotal>
            @if ($producto)<x-dinero :valor="round($cantidadNumero * $producto['precio'], 2)" />@endif
        </span>
    </div>

    <p class="campo-error" id="error-linea-{{ $i }}" data-error-linea @unless ($error) hidden @endunless>
        <x-icono nombre="error" :tamano="16" />
        <span data-error-texto>{{ $error }}</span>
    </p>
</li>
