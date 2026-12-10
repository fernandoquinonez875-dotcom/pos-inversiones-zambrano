@extends('layouts.app')

@section('titulo', 'Factura ' . $factura->numero_factura)

@section('contenido')
    <div class="encabezado">
        <h1>Factura {{ $factura->numero_factura }}</h1>
        <div class="acciones">
            <a href="{{ route('facturas.index') }}" class="boton boton-sec">Volver</a>
            <a href="{{ route('facturas.create') }}" class="boton">Nueva venta</a>
            @if ($factura->estaEmitida() && ! $cajaCerrada)
                <a href="{{ route('facturas.edit', $factura->id) }}" class="boton">Editar</a>
                <form method="POST" action="{{ route('facturas.anular', $factura->id) }}"
                      onsubmit="return confirm('¿Anular la factura? Se devolverá la existencia de los productos.');">
                    @csrf
                    <button type="submit" class="boton boton-peligro">Anular</button>
                </form>
            @endif
        </div>
    </div>

    <div class="tarjeta">
        <dl class="detalle">
            <div><dt>Fecha</dt><dd>{{ $factura->fecha->format('d/m/Y H:i') }}</dd></div>
            <div><dt>Cliente</dt><dd>{{ $factura->cliente }}</dd></div>
            <div><dt>Método de pago</dt><dd>{{ ucfirst($factura->metodo_pago) }}</dd></div>
            <div>
                <dt>Estado</dt>
                <dd><span class="etiqueta {{ $factura->estaEmitida() ? 'etiqueta-verde' : 'etiqueta-gris' }}">{{ ucfirst($factura->estado) }}</span></dd>
            </div>
            @if ($factura->fecha_anulacion)
                <div><dt>Anulada el</dt><dd>{{ $factura->fecha_anulacion->format('d/m/Y H:i') }}</dd></div>
            @endif
        </dl>
    </div>

    <div class="tarjeta" style="margin-top: 16px;">
        <h2 style="margin-top: 0; font-size: 18px;">Productos</h2>
        <div class="tabla-caja">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Producto</th>
                        <th class="num">Cantidad</th>
                        <th class="num">Precio unitario</th>
                        <th class="num">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($factura->detalles as $detalle)
                        <tr>
                            <td>{{ $detalle->producto->codigo }}</td>
                            <td>{{ $detalle->producto->nombre }}</td>
                            <td class="num">{{ $detalle->cantidad_texto }} {{ $detalle->producto->unidad_medida }}</td>
                            <td class="num">L {{ number_format($detalle->precio_unitario, 2) }}</td>
                            <td class="num">L {{ number_format($detalle->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="num">Subtotal</th>
                        <th class="num">L {{ number_format($factura->subtotal, 2) }}</th>
                    </tr>
                    <tr>
                        <th colspan="4" class="num">Total</th>
                        <th class="num">L {{ number_format($factura->total, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    @if ($cajaCerrada)
        <p class="nota" style="margin-top: 16px;">La caja de este día ya está cerrada: la factura no se puede editar, anular ni eliminar.</p>
    @else
        <form method="POST" action="{{ route('facturas.destroy', $factura->id) }}" style="margin-top: 16px;"
              onsubmit="return confirm('{{ $factura->estaEmitida() ? '¿Eliminar la factura? Primero se anulará y se devolverá la existencia.' : '¿Mover la factura a la papelera?' }}');">
            @csrf
            @method('DELETE')
            <button type="submit" class="boton boton-peligro">Eliminar factura</button>
        </form>
    @endif
@endsection
