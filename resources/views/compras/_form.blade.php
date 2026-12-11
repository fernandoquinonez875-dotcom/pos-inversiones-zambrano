{{-- Campos compartidos de crear y editar. Recibe: $productos y, al editar, $compra --}}
@php
    $editando = isset($compra);
    $lineaVacia = ['producto_id' => '', 'cantidad' => '', 'costo_unitario' => ''];

    $lineasIniciales = $editando
        ? $compra->detalles->map(fn ($d) => [
            'producto_id' => $d->producto_id,
            'cantidad' => $d->cantidad,
            'costo_unitario' => $d->costo_unitario,
        ])->all()
        : [$lineaVacia];

    // Si la validación falló se muestran las líneas que la persona había escrito.
    $lineas = old('detalles', $lineasIniciales);
    $lineas = is_array($lineas) ? array_filter($lineas, 'is_array') : [];
    if (empty($lineas)) {
        $lineas = [$lineaVacia];
    }
    $siguiente = max(array_map('intval', array_keys($lineas))) + 1;

    $total = collect($lineas)->sum(fn ($l) => is_numeric($l['cantidad'] ?? null) && is_numeric($l['costo_unitario'] ?? null)
        ? round($l['cantidad'] * $l['costo_unitario'], 2) : 0);
@endphp

<p class="nota-obligatorios">Los campos marcados con <span class="campo-obligatorio" aria-hidden="true">*</span> son obligatorios.</p>

<x-grupo-campos titulo="Datos del documento" descripcion="Tal como aparecen en la factura o nota que entrega el proveedor.">
    <x-campo etiqueta="Proveedor" nombre="proveedor" :obligatorio="true" class="campo-completo">
        <input type="text" id="proveedor" name="proveedor" maxlength="150" required
               value="{{ old('proveedor', $compra->proveedor ?? '') }}">
    </x-campo>

    <x-campo etiqueta="Número de documento" nombre="numero_documento" :obligatorio="true"
             ayuda="Un proveedor no puede repetir el mismo número.">
        <input type="text" id="numero_documento" name="numero_documento" maxlength="50" required autocomplete="off" spellcheck="false"
               value="{{ old('numero_documento', $compra->numero_documento ?? '') }}">
    </x-campo>

    <x-campo etiqueta="Fecha" nombre="fecha" :obligatorio="true">
        <input type="date" id="fecha" name="fecha" max="{{ now()->toDateString() }}" required
               value="{{ old('fecha', $editando ? $compra->fecha->toDateString() : now()->toDateString()) }}">
    </x-campo>
</x-grupo-campos>

<x-lineas titulo="Productos" :siguiente="$siguiente" :error="$errors->first('detalles')"
          descripcion="Al escoger un producto se sugiere su último costo. La existencia sube cuando la compra se marca como recibida.">
    <x-slot:encabezado>
        <th scope="col" class="col-flexible">Producto</th>
        <th scope="col" class="col-cantidad">Cantidad</th>
        <th scope="col" class="col-precio">Costo unitario</th>
        <th scope="col" class="num col-subtotal">Subtotal</th>
    </x-slot:encabezado>

    @foreach ($lineas as $i => $linea)
        @include('compras._linea', ['i' => $i, 'linea' => $linea])
    @endforeach

    <x-slot:plantilla>
        @include('compras._linea', ['i' => '__I__', 'linea' => []])
    </x-slot:plantilla>

    <x-slot:pie>
        <tr>
            <th scope="row" colspan="3" class="num">
                Total
                <span class="lineas-total-nota">El definitivo lo calcula el sistema al guardar.</span>
            </th>
            <td class="num lineas-total"><span data-total><x-dinero :valor="$total" /></span></td>
            <td></td>
        </tr>
    </x-slot:pie>
</x-lineas>

<div class="formulario-acciones">
    <x-boton :href="$editando ? route('compras.show', $compra->id) : route('compras.index')" variante="secundario">Cancelar</x-boton>
    <x-boton tipo="submit">{{ $editando ? 'Guardar cambios' : 'Guardar compra' }}</x-boton>
</div>
