{{-- Campos compartidos de crear y editar. Recibe: $productos y, al editar, $requisicion --}}
@php
    $lineaVacia = ['producto_id' => '', 'cantidad_solicitada' => ''];

    $lineasIniciales = isset($requisicion)
        ? $requisicion->detalles->map(fn ($d) => [
            'producto_id' => $d->producto_id,
            'cantidad_solicitada' => $d->cantidad_solicitada,
        ])->all()
        : [$lineaVacia];

    // Si la validación falló se muestran las líneas que la persona había escrito.
    $lineas = old('detalles', $lineasIniciales);
    $lineas = is_array($lineas) ? array_filter($lineas, 'is_array') : [];
    if (empty($lineas)) {
        $lineas = [$lineaVacia];
    }
    $siguiente = max(array_map('intval', array_keys($lineas))) + 1;
@endphp

<div class="rejilla-form">
    <div>
        <label for="fecha_solicitud">Fecha de solicitud</label>
        <input type="date" id="fecha_solicitud" name="fecha_solicitud" max="{{ now()->toDateString() }}"
               value="{{ old('fecha_solicitud', isset($requisicion) ? $requisicion->fecha_solicitud->toDateString() : now()->toDateString()) }}" required>
        @error('fecha_solicitud') <div class="error-campo">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="solicitado_por">Solicitado por</label>
        <input type="text" id="solicitado_por" name="solicitado_por" maxlength="100"
               value="{{ old('solicitado_por', $requisicion->solicitado_por ?? auth()->user()->name) }}" required>
        @error('solicitado_por') <div class="error-campo">{{ $message }}</div> @enderror
    </div>
</div>

<label for="observaciones">Observaciones</label>
<textarea id="observaciones" name="observaciones" rows="2" maxlength="500">{{ old('observaciones', $requisicion->observaciones ?? '') }}</textarea>
@error('observaciones') <div class="error-campo">{{ $message }}</div> @enderror

<h2 style="font-size: 18px; margin: 22px 0 8px;">Productos que se piden a la bodega</h2>
@error('detalles') <div class="alerta alerta-error">{{ $message }}</div> @enderror

<div data-lineas data-siguiente="{{ $siguiente }}">
    <div class="tabla-caja">
        <table class="tabla-lineas">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad solicitada</th>
                    <th></th>
                </tr>
            </thead>
            <tbody data-lineas-cuerpo>
                @foreach ($lineas as $i => $linea)
                    @include('requisiciones._linea', ['i' => $i, 'linea' => $linea])
                @endforeach
            </tbody>
        </table>
    </div>

    <template data-plantilla>
        @include('requisiciones._linea', ['i' => '__I__', 'linea' => []])
    </template>

    <button type="button" class="boton boton-sec" data-agregar-linea style="margin-top: 10px;">+ Agregar producto</button>
</div>

<div class="acciones" style="margin-top: 20px;">
    <button type="submit" class="boton">Guardar</button>
    <a href="{{ isset($requisicion) ? route('requisiciones.show', $requisicion->id) : route('requisiciones.index') }}" class="boton boton-sec">Cancelar</a>
</div>

@push('scripts')
    <script src="{{ asset('js/lineas.js') }}"></script>
@endpush
