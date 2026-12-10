@extends('layouts.app')

@section('titulo', 'Compra ' . $compra->numero_documento)

@section('contenido')
    <div class="encabezado">
        <h1>Compra {{ $compra->numero_documento }}</h1>
        <div class="acciones">
            <a href="{{ route('compras.index') }}" class="boton boton-sec">Volver</a>
            @if ($compra->estaPendiente())
                <a href="{{ route('compras.edit', $compra->id) }}" class="boton">Editar</a>
                <form method="POST" action="{{ route('compras.recibir', $compra->id) }}"
                      onsubmit="return confirm('¿Marcar la compra como recibida? Se sumará la existencia de los productos y ya no se podrá editar.');">
                    @csrf
                    <button type="submit" class="boton boton-ok">Marcar como recibida</button>
                </form>
            @endif
        </div>
    </div>

    <div class="tarjeta">
        <dl class="detalle">
            <div><dt>Proveedor</dt><dd>{{ $compra->proveedor }}</dd></div>
            <div><dt>Fecha</dt><dd>{{ $compra->fecha->format('d/m/Y') }}</dd></div>
            <div>
                <dt>Estado</dt>
                <dd>
                    <span class="etiqueta {{ $compra->estaPendiente() ? 'etiqueta-amarilla' : 'etiqueta-verde' }}">{{ ucfirst($compra->estado) }}</span>
                </dd>
            </div>
            @if ($compra->fecha_recepcion)
                <div><dt>Recibida el</dt><dd>{{ $compra->fecha_recepcion->format('d/m/Y H:i') }}</dd></div>
            @endif
            <div><dt>Total</dt><dd><strong>L {{ number_format($compra->total, 2) }}</strong></dd></div>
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
                        <th class="num">Costo unitario</th>
                        <th class="num">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($compra->detalles as $detalle)
                        <tr>
                            <td>{{ $detalle->producto->codigo }}</td>
                            <td>
                                {{ $detalle->producto->nombre }}
                                @if ($detalle->producto->trashed())
                                    <span class="etiqueta etiqueta-gris">En papelera</span>
                                @endif
                            </td>
                            <td class="num">{{ $detalle->cantidad_texto }} {{ $detalle->producto->unidad_medida }}</td>
                            <td class="num">L {{ number_format($detalle->costo_unitario, 2) }}</td>
                            <td class="num">L {{ number_format($detalle->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="num">Total</th>
                        <th class="num">L {{ number_format($compra->total, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    @if ($compra->estaPendiente())
        <form method="POST" action="{{ route('compras.destroy', $compra->id) }}" style="margin-top: 16px;"
              onsubmit="return confirm('¿Eliminar esta compra?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="boton boton-peligro">Eliminar compra</button>
        </form>
    @endif
@endsection
