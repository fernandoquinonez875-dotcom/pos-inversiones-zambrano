{{-- Una fila de producto de la requisición. Recibe: $i (índice), $linea, $productos --}}
<tr data-linea>
    <td>
        <select name="detalles[{{ $i }}][producto_id]" data-producto required>
            <option value="">Seleccione...</option>
            @foreach ($productos as $producto)
                <option value="{{ $producto->id }}" @selected(($linea['producto_id'] ?? '') == $producto->id)>
                    {{ $producto->codigo }} - {{ $producto->nombre }} ({{ $producto->unidad_medida }})
                </option>
            @endforeach
        </select>
        @if ($errors->has("detalles.$i.producto_id"))
            <div class="error-campo">{{ $errors->first("detalles.$i.producto_id") }}</div>
        @endif
    </td>
    <td>
        <input type="number" name="detalles[{{ $i }}][cantidad_solicitada]" step="0.01" min="0.01"
               value="{{ $linea['cantidad_solicitada'] ?? '' }}" required>
        @if ($errors->has("detalles.$i.cantidad_solicitada"))
            <div class="error-campo">{{ $errors->first("detalles.$i.cantidad_solicitada") }}</div>
        @endif
    </td>
    <td><button type="button" class="boton boton-peligro boton-peq" data-quitar-linea>Quitar</button></td>
</tr>
