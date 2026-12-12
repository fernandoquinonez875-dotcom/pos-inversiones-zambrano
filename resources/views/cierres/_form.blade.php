@php
    $editando = isset($cierre);
    $cerrado = $editando && ! $cierre->estaAbierto();
@endphp

@if ($cerrado)
    <p class="nota-obligatorios">La caja ya está cerrada. Solo se pueden cambiar las observaciones.</p>
@else
    <p class="nota-obligatorios">Los campos marcados con <span class="campo-obligatorio" aria-hidden="true">*</span> son obligatorios.</p>
@endif

<x-grupo-campos titulo="Datos de la caja" :descripcion="$cerrado ? 'La fecha, el responsable y el fondo inicial se conservan como referencia del cierre.' : 'Indica quién está a cargo y el efectivo con el que empieza la caja.'">
    <x-campo etiqueta="Fecha" nombre="fecha" :obligatorio="! $editando" :ayuda="$editando ? 'La fecha no se puede cambiar.' : 'Solo una caja por fecha. No puede ser una fecha futura.'">
        @if ($editando)
            <input type="text" id="fecha" value="{{ $cierre->fecha->format('d/m/Y') }}" readonly>
        @else
            <input type="date" id="fecha" name="fecha" max="{{ now()->toDateString() }}" value="{{ old('fecha', now()->toDateString()) }}" required>
        @endif
    </x-campo>

    <x-campo etiqueta="Fondo inicial (lempiras)" nombre="fondo_inicial" :obligatorio="! $cerrado" ayuda="Efectivo con el que empieza la caja.">
        <div class="control-prefijo">
            <span class="prefijo" aria-hidden="true">L.</span>
            @if ($cerrado)
                <input type="text" id="fondo_inicial" value="{{ number_format($cierre->fondo_inicial, 2) }}" readonly>
            @else
                <input type="number" id="fondo_inicial" name="fondo_inicial" step="0.01" min="0" max="9999999999.99" inputmode="decimal" value="{{ old('fondo_inicial', $cierre->fondo_inicial ?? 500) }}" required>
            @endif
        </div>
    </x-campo>

    <x-campo etiqueta="Responsable" nombre="responsable" :obligatorio="! $cerrado" class="campo-completo">
        @if ($cerrado)
            <input type="text" id="responsable" value="{{ $cierre->responsable }}" readonly>
        @else
            <input type="text" id="responsable" name="responsable" maxlength="100" value="{{ old('responsable', $cierre->responsable ?? auth()->user()->name) }}" required>
        @endif
    </x-campo>
</x-grupo-campos>

<x-grupo-campos titulo="Observaciones" descripcion="Anota cualquier detalle que ayude a entender el movimiento de la caja.">
    <x-campo etiqueta="Observaciones" nombre="observaciones" ayuda="Opcional. Máximo 500 caracteres." class="campo-completo">
        <textarea id="observaciones" name="observaciones" rows="3" maxlength="500">{{ old('observaciones', $cierre->observaciones ?? '') }}</textarea>
    </x-campo>
</x-grupo-campos>

<div class="formulario-acciones">
    <x-boton :href="$editando ? route('cierres.show', $cierre->id) : route('cierres.index')" variante="secundario">Cancelar</x-boton>
    <x-boton tipo="submit">{{ $editando ? 'Guardar cambios' : 'Abrir caja' }}</x-boton>
</div>
