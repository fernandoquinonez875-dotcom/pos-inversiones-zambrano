{{-- Una línea de la requisición. Recibe: $i (índice, o __I__ en la plantilla), $linea y $productos.
     Al escoger el producto se muestra su unidad junto a la cantidad (lo hace lineas.ts). --}}
@php
    $plural = ['unidad' => 'unidades', 'libra' => 'libras', 'caja' => 'cajas'];
    $elegido = $productos->firstWhere('id', $linea['producto_id'] ?? null);
@endphp
<tr data-linea>
    <td class="col-flexible">
        <x-campo etiqueta="Producto" :etiquetaOculta="true" nombre="detalles[{{ $i }}][producto_id]" id="detalle-{{ $i }}-producto">
            <select id="detalle-{{ $i }}-producto" name="detalles[{{ $i }}][producto_id]" required data-producto data-producto-ayuda
                    @if ($elegido) data-tooltip="{{ $elegido->nombre }} — {{ $elegido->codigo }}" @endif>
                <option value="">Elige un producto</option>
                @foreach ($productos as $producto)
                    <option value="{{ $producto->id }}" data-unidad="{{ $plural[$producto->unidad_medida] ?? $producto->unidad_medida }}"
                            @selected($elegido?->id === $producto->id)>
                        {{ $producto->nombre }} — {{ $producto->codigo }}
                    </option>
                @endforeach
            </select>
        </x-campo>
    </td>
    <td class="col-cantidad">
        <x-campo etiqueta="Cantidad solicitada" :etiquetaOculta="true" nombre="detalles[{{ $i }}][cantidad_solicitada]" id="detalle-{{ $i }}-cantidad">
            <div class="control-sufijo">
                <input type="number" id="detalle-{{ $i }}-cantidad" name="detalles[{{ $i }}][cantidad_solicitada]" step="0.01" min="0.01"
                       inputmode="decimal" value="{{ $linea['cantidad_solicitada'] ?? '' }}" required data-cantidad>
                <span class="sufijo" data-unidad aria-hidden="true">{{ $elegido ? ($plural[$elegido->unidad_medida] ?? '') : '' }}</span>
            </div>
        </x-campo>
    </td>
    <td class="col-quitar">
        <x-boton-icono icono="eliminar" etiqueta="Quitar producto" :peligro="true" data-quitar-linea />
    </td>
</tr>
