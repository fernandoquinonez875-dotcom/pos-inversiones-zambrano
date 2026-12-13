{{-- Campos compartidos de crear y editar. Recibe: $productos y, al editar, $requisicion --}}
@php
    $editando = isset($requisicion);
    $lineaVacia = ['producto_id' => '', 'cantidad_solicitada' => ''];

    $lineasIniciales = $editando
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

<p class="nota-obligatorios">Los campos marcados con <span class="campo-obligatorio" aria-hidden="true">*</span> son obligatorios.</p>

<x-grupo-campos titulo="Datos de la requisición"
                :descripcion="$editando ? 'Solo se puede editar mientras esté pendiente.' : 'El número se asigna solo al guardar.'">
    <x-campo etiqueta="Solicitado por" nombre="solicitado_por" :obligatorio="true">
        <input type="text" id="solicitado_por" name="solicitado_por" maxlength="100" required
               value="{{ old('solicitado_por', $requisicion->solicitado_por ?? auth()->user()->name) }}">
    </x-campo>

    <x-campo etiqueta="Fecha de solicitud" nombre="fecha_solicitud" :obligatorio="true">
        <input type="date" id="fecha_solicitud" name="fecha_solicitud" max="{{ now()->toDateString() }}" required
               value="{{ old('fecha_solicitud', $editando ? $requisicion->fecha_solicitud->toDateString() : now()->toDateString()) }}">
    </x-campo>

    <x-campo etiqueta="Observaciones" nombre="observaciones" class="campo-completo"
             ayuda="Opcional. Por ejemplo, si algo es urgente o cómo se debe entregar.">
        <textarea id="observaciones" name="observaciones" rows="3" maxlength="500">{{ old('observaciones', $requisicion->observaciones ?? '') }}</textarea>
    </x-campo>
</x-grupo-campos>

<x-lineas class="lineas-requisicion" titulo="Productos que se piden a la bodega" :siguiente="$siguiente" :error="$errors->first('detalles')"
          descripcion="La cantidad recibida se anota cuando llega el pedido; puede ser menor a la solicitada.">
    <x-slot:encabezado>
        <th scope="col" class="col-flexible">Producto</th>
        <th scope="col" class="col-cantidad">Cantidad solicitada</th>
    </x-slot:encabezado>

    @foreach ($lineas as $i => $linea)
        @include('requisiciones._linea', ['i' => $i, 'linea' => $linea])
    @endforeach

    <x-slot:plantilla>
        @include('requisiciones._linea', ['i' => '__I__', 'linea' => []])
    </x-slot:plantilla>
</x-lineas>

<div class="formulario-acciones">
    <x-boton :href="$editando ? route('requisiciones.show', $requisicion->id) : route('requisiciones.index')" variante="secundario">Cancelar</x-boton>
    <x-boton tipo="submit">{{ $editando ? 'Guardar cambios' : 'Guardar requisición' }}</x-boton>
</div>
