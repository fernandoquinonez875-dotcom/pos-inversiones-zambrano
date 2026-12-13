{{-- Una línea de la compra. Recibe: $i (índice, o __I__ en la plantilla), $linea y $productos.
     Al escoger el producto se sugiere su último costo y se muestra su unidad (lo hace lineas.ts). --}}
@php
    $plural = ['unidad' => 'unidades', 'libra' => 'libras', 'caja' => 'cajas'];
    $elegido = $productos->firstWhere('id', $linea['producto_id'] ?? null);
    $cantidad = $linea['cantidad'] ?? '';
    $costo = $linea['costo_unitario'] ?? '';
    $subtotal = is_numeric($cantidad) && is_numeric($costo) ? round($cantidad * $costo, 2) : 0;
@endphp
<tr data-linea>
    <td class="col-flexible">
        <x-campo etiqueta="Producto" :etiquetaOculta="true" nombre="detalles[{{ $i }}][producto_id]" id="detalle-{{ $i }}-producto">
            <select id="detalle-{{ $i }}-producto" name="detalles[{{ $i }}][producto_id]" required data-producto
                    data-producto-ayuda @if ($elegido) data-tooltip="{{ $elegido->nombre }} — {{ $elegido->codigo }}" @endif>
                <option value="">Elige un producto</option>
                @foreach ($productos as $producto)
                    <option value="{{ $producto->id }}" data-unidad="{{ $plural[$producto->unidad_medida] ?? $producto->unidad_medida }}"
                            data-costo="{{ $producto->precio_costo }}" @selected($elegido?->id === $producto->id)>
                        {{ $producto->nombre }} — {{ $producto->codigo }}
                    </option>
                @endforeach
            </select>
        </x-campo>
    </td>
    <td class="col-cantidad">
        <x-campo etiqueta="Cantidad" :etiquetaOculta="true" nombre="detalles[{{ $i }}][cantidad]" id="detalle-{{ $i }}-cantidad">
            <div class="control-sufijo">
                <input type="number" id="detalle-{{ $i }}-cantidad" name="detalles[{{ $i }}][cantidad]" step="0.01" min="0.01"
                       inputmode="decimal" value="{{ $cantidad }}" required data-cantidad>
                <span class="sufijo" data-unidad aria-hidden="true">{{ $elegido ? ($plural[$elegido->unidad_medida] ?? '') : '' }}</span>
            </div>
        </x-campo>
    </td>
    <td class="col-precio">
        <x-campo etiqueta="Costo unitario" :etiquetaOculta="true" nombre="detalles[{{ $i }}][costo_unitario]" id="detalle-{{ $i }}-costo">
            <div class="control-prefijo">
                <span class="prefijo" aria-hidden="true">L.</span>
                <input type="number" id="detalle-{{ $i }}-costo" name="detalles[{{ $i }}][costo_unitario]" step="0.01" min="0"
                       inputmode="decimal" value="{{ $costo }}" required data-precio>
            </div>
        </x-campo>
    </td>
    <td class="num col-subtotal"><span data-subtotal><x-dinero :valor="$subtotal" /></span></td>
    <td class="col-quitar">
        <x-boton-icono icono="eliminar" etiqueta="Quitar producto" :peligro="true" data-quitar-linea />
    </td>
</tr>
