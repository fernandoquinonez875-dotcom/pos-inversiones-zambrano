@extends('layouts.app')

@section('titulo', 'Cierre ' . $cierre->fecha->format('d/m/Y'))

@section('contenido')
    <div class="encabezado">
        <h1>Caja del {{ $cierre->fecha->format('d/m/Y') }}</h1>
        <div class="acciones">
            <a href="{{ route('cierres.index') }}" class="boton boton-sec">Volver</a>
            <a href="{{ route('cierres.edit', $cierre->id) }}" class="boton">Editar</a>
            @if ($cierre->estaAbierto())
                <a href="{{ route('cierres.cerrar.form', $cierre->id) }}" class="boton boton-ok">Cerrar caja</a>
            @endif
        </div>
    </div>

    <div class="tarjeta">
        @if ($resumen['en_vivo'])
            <p class="nota" style="margin-top: 0;">La caja está abierta: los totales se calculan en este momento con las facturas emitidas del día.</p>
        @endif

        <dl class="detalle">
            <div><dt>Responsable</dt><dd>{{ $cierre->responsable }}</dd></div>
            <div>
                <dt>Estado</dt>
                <dd><span class="etiqueta {{ $cierre->estaAbierto() ? 'etiqueta-amarilla' : 'etiqueta-gris' }}">{{ ucfirst($cierre->estado) }}</span></dd>
            </div>
            <div><dt>Fondo inicial</dt><dd>L {{ number_format($cierre->fondo_inicial, 2) }}</dd></div>
            <div><dt>Ventas en efectivo</dt><dd>L {{ number_format($resumen['ventas_efectivo'], 2) }}</dd></div>
            <div><dt>Ventas por transferencia (referencia)</dt><dd>L {{ number_format($resumen['ventas_transferencia'], 2) }}</dd></div>
            <div><dt>Efectivo esperado</dt><dd><strong>L {{ number_format($resumen['efectivo_esperado'], 2) }}</strong></dd></div>

            @unless ($cierre->estaAbierto())
                <div><dt>Efectivo contado</dt><dd><strong>L {{ number_format($cierre->efectivo_contado, 2) }}</strong></dd></div>
                <div>
                    <dt>Diferencia</dt>
                    <dd>
                        <span class="etiqueta {{ $cierre->color_diferencia }}">
                            L {{ number_format($cierre->diferencia, 2) }} · {{ ucfirst($cierre->tipo_diferencia) }}
                        </span>
                    </dd>
                </div>
                <div><dt>Cerrado el</dt><dd>{{ $cierre->fecha_cierre->format('d/m/Y H:i') }}</dd></div>
            @endunless
        </dl>

        @if ($cierre->observaciones)
            <p><strong>Observaciones:</strong> {{ $cierre->observaciones }}</p>
        @endif
    </div>

    <div class="tarjeta" style="margin-top: 16px;">
        <h2 style="margin-top: 0; font-size: 18px;">Facturas del día ({{ $facturas->count() }})</h2>

        @if ($facturas->isEmpty())
            <p class="vacio">No hay facturas en esta fecha.</p>
        @else
            <div class="tabla-caja">
                <table>
                    <thead>
                        <tr>
                            <th>Número</th>
                            <th>Hora</th>
                            <th>Cliente</th>
                            <th>Pago</th>
                            <th class="num">Total</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($facturas as $factura)
                            <tr>
                                <td><a href="{{ route('facturas.show', $factura->id) }}">{{ $factura->numero_factura }}</a></td>
                                <td>{{ $factura->fecha->format('H:i') }}</td>
                                <td>{{ $factura->cliente }}</td>
                                <td>{{ ucfirst($factura->metodo_pago) }}</td>
                                <td class="num">L {{ number_format($factura->total, 2) }}</td>
                                <td>
                                    <span class="etiqueta {{ $factura->estaEmitida() ? 'etiqueta-verde' : 'etiqueta-gris' }}">{{ ucfirst($factura->estado) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="nota">Las facturas anuladas no cuentan en los totales.</p>
        @endif
    </div>

    @if ($cierre->estaAbierto())
        <form method="POST" action="{{ route('cierres.destroy', $cierre->id) }}" style="margin-top: 16px;"
              onsubmit="return confirm('¿Eliminar este cierre de caja?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="boton boton-peligro">Eliminar cierre</button>
        </form>
    @endif
@endsection
