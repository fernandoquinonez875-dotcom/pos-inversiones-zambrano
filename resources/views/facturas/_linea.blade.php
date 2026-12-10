{{-- Una fila de producto de la venta. Recibe: $i (índice), $linea, $productos --}}
@php
    $elegido = $productos->firstWhere('id', $linea['producto_id'] ?? null);
@endphp
<tr data-linea>
    <td>
        <select name="detalles[{{ $i }}][producto_id]" data-producto required>
            <option value="">Seleccione...</option>
            @foreach ($productos as $producto)
                <option value="{{ $producto->id }}" data-precio="{{ $producto->precio_venta }}"
                        @selected(($linea['producto_id'] ?? '') == $producto->id)>
                    {{ $producto->codigo }} - {{ $producto->nombre }} · hay {{ $producto->existencia_texto }} {{ $producto->unidad_medida }}
                </option>
            @endforeach
        </select>
        @if ($errors->has("detalles.$i.producto_id"))
            <div class="error-campo">{{ $errors->first("detalles.$i.producto_id") }}</div>
        @endif
    </td>
    <td>
        <input type="number" name="detalles[{{ $i }}][cantidad]" step="0.01" min="0.01"
               value="{{ $linea['cantidad'] ?? '' }}" data-cantidad required>
        @if ($errors->has("detalles.$i.cantidad"))
            <div class="error-campo">{{ $errors->first("detalles.$i.cantidad") }}</div>
        @endif
    </td>
    <td>
        {{-- Solo para mostrar: no tiene name, el precio lo pone el servidor --}}
        <input type="number" value="{{ $elegido->precio_venta ?? '' }}" data-precio readonly tabindex="-1">
    </td>
    <td class="num">L <span data-subtotal>0.00</span></td>
    <td><button type="button" class="boton boton-peligro boton-peq" data-quitar-linea>Quitar</button></td>
</tr>
