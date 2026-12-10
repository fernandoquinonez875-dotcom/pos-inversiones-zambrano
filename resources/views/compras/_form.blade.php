{{-- Campos compartidos de crear y editar. Recibe: $productos y, al editar, $compra --}}
@php
    $lineasIniciales = isset($compra)
        ? $compra->detalles->map(fn ($d) => [
            'producto_id' => $d->producto_id,
            'cantidad' => $d->cantidad,
            'costo_unitario' => $d->costo_unitario,
        ])->all()
        : [['producto_id' => '', 'cantidad' => '', 'costo_unitario' => '']];

    // Si la validación falló se muestran las líneas que la persona había escrito.
    $lineas = old('detalles', $lineasIniciales);
    $lineas = is_array($lineas) ? array_filter($lineas, 'is_array') : [];
    if (empty($lineas)) {
        $lineas = [['producto_id' => '', 'cantidad' => '', 'costo_unitario' => '']];
    }
    $siguiente = max(array_map('intval', array_keys($lineas))) + 1;
@endphp

<div class="rejilla-form">
    <div>
        <label for="numero_documento">Número de documento del proveedor</label>
        <input type="text" id="numero_documento" name="numero_documento" maxlength="50"
               value="{{ old('numero_documento', $compra->numero_documento ?? '') }}" required>
        @error('numero_documento') <div class="error-campo">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="proveedor">Proveedor</label>
        <input type="text" id="proveedor" name="proveedor" maxlength="150"
               value="{{ old('proveedor', $compra->proveedor ?? '') }}" required>
        @error('proveedor') <div class="error-campo">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="fecha">Fecha</label>
        <input type="date" id="fecha" name="fecha" max="{{ now()->toDateString() }}"
               value="{{ old('fecha', isset($compra) ? $compra->fecha->toDateString() : now()->toDateString()) }}" required>
        @error('fecha') <div class="error-campo">{{ $message }}</div> @enderror
    </div>
</div>

<h2 style="font-size: 18px; margin: 22px 0 8px;">Productos</h2>
@error('detalles') <div class="alerta alerta-error">{{ $message }}</div> @enderror

<div data-lineas data-siguiente="{{ $siguiente }}">
    <div class="tabla-caja">
        <table class="tabla-lineas">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Costo unitario (L)</th>
                    <th class="num">Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody data-lineas-cuerpo>
                @foreach ($lineas as $i => $linea)
                    @include('compras._linea', ['i' => $i, 'linea' => $linea])
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="num">Total (referencia)</th>
                    <th class="num">L <span data-total>0.00</span></th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>

    <template data-plantilla>
        @include('compras._linea', ['i' => '__I__', 'linea' => []])
    </template>

    <button type="button" class="boton boton-sec" data-agregar-linea style="margin-top: 10px;">+ Agregar producto</button>
</div>

<p class="nota">El total final lo calcula el sistema al guardar.</p>

<div class="acciones" style="margin-top: 20px;">
    <button type="submit" class="boton">Guardar</button>
    <a href="{{ isset($compra) ? route('compras.show', $compra->id) : route('compras.index') }}" class="boton boton-sec">Cancelar</a>
</div>

@push('scripts')
    <script src="{{ asset('js/lineas.js') }}"></script>
@endpush
