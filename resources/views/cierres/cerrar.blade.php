@extends('layouts.app')

@section('titulo', 'Cerrar caja')

@section('contenido')
    <div class="encabezado">
        <h1>Cerrar caja del {{ $cierre->fecha->format('d/m/Y') }}</h1>
        <a href="{{ route('cierres.show', $cierre->id) }}" class="boton boton-sec">Volver</a>
    </div>

    <div class="tarjeta">
        <dl class="detalle">
            <div><dt>Fondo inicial</dt><dd>L {{ number_format($cierre->fondo_inicial, 2) }}</dd></div>
            <div><dt>+ Ventas en efectivo ({{ $resumen['facturas'] }} facturas emitidas)</dt><dd>L {{ number_format($resumen['ventas_efectivo'], 2) }}</dd></div>
            <div><dt>= Efectivo esperado</dt><dd><strong>L {{ number_format($resumen['efectivo_esperado'], 2) }}</strong></dd></div>
            <div><dt>Transferencias (no entran en caja)</dt><dd>L {{ number_format($resumen['ventas_transferencia'], 2) }}</dd></div>
        </dl>

        <form method="POST" action="{{ route('cierres.cerrar', $cierre->id) }}" style="margin-top: 10px;"
              onsubmit="return confirm('¿Cerrar la caja? Después no se podrán hacer ventas ni cambios en las facturas de este día.');">
            @csrf

            <div class="rejilla-form">
                <div>
                    <label for="efectivo_contado">Efectivo contado (L)</label>
                    <input type="number" id="efectivo_contado" name="efectivo_contado" step="0.01" min="0"
                           value="{{ old('efectivo_contado') }}" data-esperado="{{ $resumen['efectivo_esperado'] }}" required autofocus>
                    @error('efectivo_contado') <div class="error-campo">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label>Diferencia (referencia)</label>
                    <p id="diferencia" style="font-size: 18px; margin: 8px 0;">—</p>
                </div>
            </div>

            <label for="observaciones">Observaciones</label>
            <textarea id="observaciones" name="observaciones" rows="2" maxlength="500">{{ old('observaciones', $cierre->observaciones) }}</textarea>
            @error('observaciones') <div class="error-campo">{{ $message }}</div> @enderror

            <p class="nota">Al confirmar, el sistema vuelve a calcular los totales con las facturas del día.</p>

            <div class="acciones" style="margin-top: 20px;">
                <button type="submit" class="boton boton-ok">Confirmar cierre</button>
                <a href="{{ route('cierres.show', $cierre->id) }}" class="boton boton-sec">Volver sin cerrar</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        // Muestra la diferencia mientras se escribe el efectivo contado.
        (function () {
            var campo = document.getElementById('efectivo_contado');
            var texto = document.getElementById('diferencia');
            var esperado = parseFloat(campo.dataset.esperado);

            function mostrar() {
                if (campo.value === '') {
                    texto.textContent = '—';
                    return;
                }
                var diferencia = Math.round((parseFloat(campo.value) - esperado) * 100) / 100;
                var tipo = diferencia < 0 ? 'Faltante' : (diferencia > 0 ? 'Sobrante' : 'Cuadrado');
                texto.textContent = 'L ' + diferencia.toFixed(2) + ' · ' + tipo;
                texto.style.color = diferencia < 0 ? '#991b1b' : (diferencia > 0 ? '#1e40af' : '#166534');
            }

            campo.addEventListener('input', mostrar);
            mostrar();
        })();
    </script>
@endpush
