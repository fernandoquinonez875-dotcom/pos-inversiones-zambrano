@extends('layouts.app')

@section('titulo', 'Compra '.$compra->numero_documento)

@php
    $pendiente = $compra->estaPendiente();
    $cantidadProductos = $compra->detalles->count();
    // Un total de millones se muestra más pequeño para que quepa en una línea
    $totalLargo = (float) $compra->total >= 1000000;
@endphp

@section('contenido')
    <div class="encabezado-pagina">
        <div class="titulo-con-estado">
            <h1>Compra {{ $compra->numero_documento }}</h1>
            <x-badge :estado="$compra->estado" />
        </div>

        {{-- Una compra recibida ya sumó existencia: no se edita, no se elimina y no se vuelve a recibir --}}
        @if ($pendiente)
            <div class="acciones">
                <form method="POST" action="{{ route('compras.destroy', $compra->id) }}"
                      data-confirmar="Eliminar compra"
                      data-confirmar-mensaje="La compra «{{ $compra->numero_documento }}» de {{ $compra->proveedor }} pasará a la papelera."
                      data-confirmar-boton="Eliminar compra">
                    @csrf
                    @method('DELETE')
                    <x-boton tipo="submit" variante="secundario" icono="eliminar" :carga="false">Eliminar</x-boton>
                </form>
                <x-boton :href="route('compras.edit', $compra->id)" variante="secundario" icono="editar">Editar</x-boton>
                <form method="POST" action="{{ route('compras.recibir', $compra->id) }}"
                      data-confirmar="Marcar la compra como recibida"
                      data-confirmar-mensaje="La existencia de {{ $cantidadProductos === 1 ? 'su producto' : "sus {$cantidadProductos} productos" }} subirá y se actualizará su precio de costo. Después ya no se podrá editar ni eliminar."
                      data-confirmar-boton="Marcar como recibida"
                      data-confirmar-tipo="principal">
                    @csrf
                    <x-boton tipo="submit" icono="check" :carga="false">Marcar como recibida</x-boton>
                </form>
            </div>
        @endif
    </div>

    <div class="detalle-rejilla">
        <x-panel titulo="Datos de la compra">
            <dl class="datos">
                <div class="datos-completo">
                    <dt>Proveedor</dt>
                    <dd>{{ $compra->proveedor }}</dd>
                </div>
                <div>
                    <dt>Número de documento</dt>
                    <dd>{{ $compra->numero_documento }}</dd>
                </div>
                <div>
                    <dt>Fecha de la compra</dt>
                    <dd>{{ $compra->fecha->format('d/m/Y') }}</dd>
                </div>
                <div>
                    <dt>Estado</dt>
                    <dd>
                        @if ($pendiente)
                            Pendiente: todavía no suma existencia
                        @else
                            Recibida{{ $compra->fecha_recepcion ? ' el '.$compra->fecha_recepcion->format('d/m/Y').' a las '.$compra->fecha_recepcion->format('H:i') : '' }}
                        @endif
                    </dd>
                </div>
                <div>
                    <dt>Productos</dt>
                    <dd class="num">{{ $cantidadProductos }}</dd>
                </div>
            </dl>
        </x-panel>

        <aside class="resumen-lateral" aria-label="Total de la compra">
            <div class="cifra">
                <p class="cifra-etiqueta">Total</p>
                <p @class(['cifra-valor', 'num', 'cifra-larga' => $totalLargo])><x-dinero :valor="$compra->total" /></p>
                <p class="cifra-nota">Calculado por el sistema con el costo de cada producto.</p>
            </div>
            <div class="cifra">
                <p class="cifra-etiqueta">Existencia</p>
                @if ($pendiente)
                    <p class="cifra-texto">Sube cuando la compra se marque como recibida.</p>
                @else
                    <p class="cifra-texto">Ya se sumó a los productos y se actualizó su precio de costo.</p>
                @endif
            </div>
        </aside>
    </div>

    <x-panel titulo="Productos" :sinRelleno="true">
        <x-tabla etiqueta="Productos de la compra">
            <thead>
                <tr>
                    <th scope="col">Código</th>
                    <th scope="col" class="col-flexible">Producto</th>
                    <th scope="col" class="num">Cantidad</th>
                    <th scope="col" class="num">Costo unitario</th>
                    <th scope="col" class="num">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($compra->detalles as $detalle)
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
                        <td class="num"><x-dinero :valor="$detalle->costo_unitario" /></td>
                        <td class="num"><x-dinero :valor="$detalle->subtotal" /></td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th scope="row" colspan="4" class="num">Total</th>
                    <td class="num"><x-dinero :valor="$compra->total" /></td>
                </tr>
            </tfoot>
        </x-tabla>
    </x-panel>
@endsection
