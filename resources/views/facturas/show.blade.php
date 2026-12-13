@extends('layouts.app')

@section('titulo', 'Factura '.$factura->numero_factura)

@php
    $emitida = $factura->estaEmitida();
    $cantidadProductos = $factura->detalles->count();
    $totalLargo = (float) $factura->total >= 1000000;
@endphp

@section('contenido')
    <div class="encabezado-pagina">
        <div class="titulo-con-estado">
            <h1>Factura {{ $factura->numero_factura }}</h1>
            <x-badge :estado="$factura->estado" />
        </div>

        @if (! $cajaCerrada)
            <div class="acciones">
                <x-boton :href="route('facturas.index')" variante="secundario">Volver</x-boton>
                <x-boton :href="route('facturas.create')" variante="secundario">Nueva factura</x-boton>
                <form method="POST" action="{{ route('facturas.destroy', $factura->id) }}"
                      data-confirmar="Eliminar factura"
                      data-confirmar-mensaje="{{ $emitida ? 'Primero se anulará la factura y se devolverá la existencia de los productos. Después pasará a la papelera.' : 'La factura pasará a la papelera.' }}"
                      data-confirmar-boton="Eliminar factura"
                      data-confirmar-tipo="peligro">
                    @csrf
                    @method('DELETE')
                    <x-boton tipo="submit" variante="secundario" icono="eliminar" :carga="false">Eliminar</x-boton>
                </form>
                @if ($emitida)
                    <x-boton :href="route('facturas.edit', $factura->id)" variante="secundario" icono="editar">Editar</x-boton>
                    <form method="POST" action="{{ route('facturas.anular', $factura->id) }}"
                          data-confirmar="Anular factura"
                          data-confirmar-mensaje="La existencia de los productos se devolverá. La factura quedará anulada y ya no se podrá editar."
                          data-confirmar-boton="Anular factura"
                          data-confirmar-tipo="peligro">
                        @csrf
                        <x-boton tipo="submit" variante="peligro" :carga="false">Anular factura</x-boton>
                    </form>
                @endif
            </div>
        @endif
    </div>

    @if ($cajaCerrada)
        <p class="nota-obligatorios">La caja de este día ya está cerrada: la factura no se puede editar, anular ni eliminar.</p>
    @endif

    <div class="detalle-rejilla">
        <x-panel titulo="Datos de la factura">
            <dl class="datos">
                <div class="datos-completo">
                    <dt>Cliente</dt>
                    <dd>{{ $factura->cliente }}</dd>
                </div>
                <div>
                    <dt>Fecha y hora</dt>
                    <dd>{{ $factura->fecha->format('d/m/Y H:i') }}</dd>
                </div>
                <div>
                    <dt>Método de pago</dt>
                    <dd>{{ ucfirst($factura->metodo_pago) }}</dd>
                </div>
                <div>
                    <dt>Estado</dt>
                    <dd>
                        @if ($emitida)
                            Emitida: la existencia ya se descontó.
                        @else
                            Anulada{{ $factura->fecha_anulacion ? ' el '.$factura->fecha_anulacion->format('d/m/Y').' a las '.$factura->fecha_anulacion->format('H:i') : '' }}
                        @endif
                    </dd>
                </div>
                <div>
                    <dt>Productos</dt>
                    <dd class="num">{{ $cantidadProductos }}</dd>
                </div>
            </dl>
        </x-panel>

        <aside class="resumen-lateral" aria-label="Resumen de la factura">
            <div class="cifra">
                <p class="cifra-etiqueta">Total</p>
                <p @class(['cifra-valor', 'num', 'cifra-larga' => $totalLargo])><x-dinero :valor="$factura->total" /></p>
                <p class="cifra-nota">Calculado por el sistema con el precio de cada producto al emitir la factura.</p>
            </div>
            <div class="cifra">
                <p class="cifra-etiqueta">Caja del día</p>
                <p class="cifra-texto">{{ $cajaCerrada ? 'Cerrada' : 'Abierta' }}</p>
            </div>
        </aside>
    </div>

    <x-panel titulo="Productos" :sinRelleno="true">
        <x-tabla etiqueta="Productos de la factura">
            <thead>
                <tr>
                    <th scope="col">Código</th>
                    <th scope="col" class="col-flexible">Producto</th>
                    <th scope="col" class="num">Cantidad</th>
                    <th scope="col" class="num">Precio unitario</th>
                    <th scope="col" class="num">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($factura->detalles as $detalle)
                    <tr>
                        <td class="secundario"><span class="recortar recortar-codigo">{{ $detalle->producto->codigo }}</span></td>
                        <td class="col-flexible">
                            <span class="producto-celda">
                                @if ($detalle->producto->trashed())
                                    <span class="recortar">{{ $detalle->producto->nombre }}</span>
                                    <x-badge estado="papelera" texto="En papelera" />
                                @else
                                    <a href="{{ route('productos.show', $detalle->producto_id) }}" class="recortar enlace-fila">{{ $detalle->producto->nombre }}</a>
                                @endif
                            </span>
                        </td>
                        <td class="num">
                            <x-cantidad :valor="$detalle->cantidad" />
                            <span class="secundario"><x-unidad :unidad="$detalle->producto->unidad_medida" :cantidad="$detalle->cantidad" /></span>
                        </td>
                        <td class="num"><x-dinero :valor="$detalle->precio_unitario" /></td>
                        <td class="num"><x-dinero :valor="$detalle->subtotal" /></td>
                    </tr>
                @empty
                    <tr><td colspan="5"><x-estado-vacio titulo="No hay productos en esta factura" /></td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th scope="row" colspan="4" class="num">Subtotal</th>
                    <td class="num"><x-dinero :valor="$factura->subtotal" /></td>
                </tr>
                <tr>
                    <th scope="row" colspan="4" class="num">Total</th>
                    <td class="num"><x-dinero :valor="$factura->total" /></td>
                </tr>
            </tfoot>
        </x-tabla>
    </x-panel>
@endsection
