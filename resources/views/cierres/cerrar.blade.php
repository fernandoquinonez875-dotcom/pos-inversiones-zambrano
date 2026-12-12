@extends('layouts.app')

@section('titulo', 'Cerrar caja del '.$cierre->fecha->format('d/m/Y'))

@section('contenido')
    <div class="encabezado-pagina">
        <div class="titulo-con-estado">
            <h1>Cerrar caja del {{ $cierre->fecha->format('d/m/Y') }}</h1>
            <x-badge :estado="$cierre->estado" />
        </div>
    </div>

    <p class="nota-obligatorios">Al cerrar la caja no se podrán hacer ventas ni cambios en las facturas de este día.</p>

    <div class="detalle-rejilla" data-cierre>
        <x-panel titulo="Conteo de efectivo">
            <form method="POST" action="{{ route('cierres.cerrar', $cierre->id) }}" novalidate
                  data-confirmar="Cerrar caja del {{ $cierre->fecha->format('d/m/Y') }}"
                  data-confirmar-mensaje="No se podrán hacer ventas ni cambios en las facturas de este día. El sistema volverá a calcular los totales al confirmar."
                  data-confirmar-boton="Cerrar caja"
                  data-confirmar-tipo="principal">
                @csrf
                <p class="nota-obligatorios">Los campos marcados con <span class="campo-obligatorio" aria-hidden="true">*</span> son obligatorios.</p>
                <div class="cierre-campos">
                    <x-campo etiqueta="Efectivo contado (lempiras)" nombre="efectivo_contado" :obligatorio="true" ayuda="Cuenta todo el efectivo, incluido el fondo inicial.">
                        <div class="control-prefijo">
                            <span class="prefijo" aria-hidden="true">L.</span>
                            <input type="number" id="efectivo_contado" name="efectivo_contado" step="0.01" min="0" max="9999999999.99" inputmode="decimal"
                                   value="{{ old('efectivo_contado') }}" data-esperado="{{ $resumen['efectivo_esperado'] }}" required autofocus>
                        </div>
                    </x-campo>
                    <x-campo etiqueta="Observaciones" nombre="observaciones" ayuda="Opcional. Máximo 500 caracteres.">
                        <textarea id="observaciones" name="observaciones" rows="4" maxlength="500">{{ old('observaciones', $cierre->observaciones) }}</textarea>
                    </x-campo>
                    <p class="campo-ayuda">El sistema vuelve a calcular los totales con las facturas del día al confirmar el cierre.</p>
                </div>
                <div class="formulario-acciones">
                    <x-boton :href="route('cierres.show', $cierre->id)" variante="secundario">Volver sin cerrar</x-boton>
                    <x-boton tipo="submit" :carga="false">Cerrar caja</x-boton>
                </div>
            </form>
        </x-panel>

        <aside class="resumen-lateral" aria-label="Resumen para cerrar la caja">
            <div class="cifra">
                <p class="cifra-etiqueta">Efectivo esperado</p>
                <p @class(['cifra-valor', 'num', 'cifra-larga' => abs((float) $resumen['efectivo_esperado']) >= 1000000])><x-dinero :valor="$resumen['efectivo_esperado']" /></p>
                <dl class="cierre-desglose">
                    <div><dt>Fondo inicial</dt><dd class="num"><x-dinero :valor="$cierre->fondo_inicial" /></dd></div>
                    <div><dt>Ventas en efectivo</dt><dd class="num"><x-dinero :valor="$resumen['ventas_efectivo']" /></dd></div>
                    <div><dt>Transferencias</dt><dd class="num"><x-dinero :valor="$resumen['ventas_transferencia']" /></dd></div>
                </dl>
                <p class="cifra-nota">Las transferencias no entran en el efectivo esperado.</p>
                <p class="cifra-nota">{{ $resumen['facturas'] }} {{ $resumen['facturas'] === 1 ? 'factura emitida' : 'facturas emitidas' }}.</p>
            </div>
            <div class="cifra">
                <p class="cifra-etiqueta" id="etiqueta-diferencia">Diferencia de referencia</p>
                <output class="cierre-diferencia" for="efectivo_contado" aria-labelledby="etiqueta-diferencia" aria-live="polite" aria-atomic="true">
                    <span class="cifra-valor num" data-cierre-importe>—</span>
                    <span class="cifra-nota"><x-badge estado="neutro" texto="Sin contar" data-cierre-estado /></span>
                </output>
                <p class="cifra-nota">Efectivo contado menos efectivo esperado. El resultado final se guarda al cerrar.</p>
                <noscript><p class="cifra-nota">La diferencia se mostrará después de cerrar la caja.</p></noscript>
            </div>
        </aside>
    </div>
@endsection
