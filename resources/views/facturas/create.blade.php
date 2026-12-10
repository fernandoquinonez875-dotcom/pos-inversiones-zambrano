@extends('layouts.app')

@section('titulo', 'Nueva venta')

@section('contenido')
    @php
        $lineaVacia = ['producto_id' => '', 'cantidad' => ''];

        // Si la validación falló se muestran las líneas que se habían escrito.
        $lineas = old('detalles', [$lineaVacia]);
        $lineas = is_array($lineas) ? array_filter($lineas, 'is_array') : [];
        if (empty($lineas)) {
            $lineas = [$lineaVacia];
        }
        $siguiente = max(array_map('intval', array_keys($lineas))) + 1;
    @endphp

    <div class="encabezado">
        <h1>Nueva venta</h1>
    </div>

    <div class="tarjeta">
        <form method="POST" action="{{ route('facturas.store') }}"
              onsubmit="return confirm('¿Emitir la factura? Se descontará la existencia de los productos.');">
            @csrf

            <div class="rejilla-form">
                <div>
                    <label for="cliente">Cliente</label>
                    <input type="text" id="cliente" name="cliente" maxlength="150" value="{{ old('cliente') }}" placeholder="Consumidor final">
                    <div class="nota">Si se deja vacío queda como "Consumidor final".</div>
                    @error('cliente') <div class="error-campo">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label for="metodo_pago">Método de pago</label>
                    <select id="metodo_pago" name="metodo_pago" required>
                        <option value="efectivo" @selected(old('metodo_pago', 'efectivo') === 'efectivo')>Efectivo</option>
                        <option value="transferencia" @selected(old('metodo_pago') === 'transferencia')>Transferencia</option>
                    </select>
                    @error('metodo_pago') <div class="error-campo">{{ $message }}</div> @enderror
                </div>
            </div>

            <h2 style="font-size: 18px; margin: 22px 0 8px;">Productos</h2>
            @error('detalles') <div class="alerta alerta-error">{{ $message }}</div> @enderror

            @if ($productos->isEmpty())
                <div class="alerta alerta-error">No hay productos activos con existencia para vender.</div>
            @endif

            <div data-lineas data-siguiente="{{ $siguiente }}">
                <div class="tabla-caja">
                    <table class="tabla-lineas">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio (L)</th>
                                <th class="num">Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody data-lineas-cuerpo>
                            @foreach ($lineas as $i => $linea)
                                @include('facturas._linea', ['i' => $i, 'linea' => $linea])
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="num">Total</th>
                                <th class="num">L <span data-total>0.00</span></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <template data-plantilla>
                    @include('facturas._linea', ['i' => '__I__', 'linea' => []])
                </template>

                <button type="button" class="boton boton-sec" data-agregar-linea style="margin-top: 10px;">+ Agregar producto</button>
            </div>

            <p class="nota">El precio es el precio de venta actual de cada producto. El total final lo calcula el sistema.</p>

            <div class="acciones" style="margin-top: 20px;">
                <button type="submit" class="boton boton-ok">Emitir factura</button>
                <a href="{{ route('facturas.index') }}" class="boton boton-sec">Cancelar</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/lineas.js') }}"></script>
@endpush
