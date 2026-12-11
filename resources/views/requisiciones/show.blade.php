@extends('layouts.app')

@section('titulo', 'Requisición '.$requisicion->numero_requisicion)

@php
    $estado = $requisicion->estado;
    $cantidadProductos = $requisicion->detalles->count();
    // Líneas donde llegó menos de lo pedido (solo cuenta si ya se recibió)
    $incompletas = $estado === 'recibida'
        ? $requisicion->detalles->filter(fn ($d) => (float) $d->cantidad_recibida < (float) $d->cantidad_solicitada)->count()
        : 0;
    $siguientePaso = [
        'pendiente' => 'Marcarla como enviada cuando se haga el pedido a la bodega. Mientras esté pendiente se puede editar.',
        'enviada' => 'Recibirla cuando llegue el pedido y anotar cuánto llegó de cada producto.',
        'recibida' => 'Ninguno. La existencia de los productos ya se actualizó.',
        'cancelada' => 'Ninguno. Una requisición cancelada no se puede recibir.',
    ][$estado] ?? '';
@endphp

@section('contenido')
    <div class="encabezado-pagina">
        <div class="titulo-con-estado">
            <h1>Requisición {{ $requisicion->numero_requisicion }}</h1>
            <x-badge :estado="$estado" />
        </div>

        @if ($requisicion->estaPendiente() || $requisicion->sePuedeCancelar())
            <div class="acciones">
                @if ($requisicion->estaPendiente())
                    <form method="POST" action="{{ route('requisiciones.destroy', $requisicion->id) }}"
                          data-confirmar="Eliminar requisición"
                          data-confirmar-mensaje="La requisición «{{ $requisicion->numero_requisicion }}» pasará a la papelera."
                          data-confirmar-boton="Eliminar requisición">
                        @csrf
                        @method('DELETE')
                        <x-boton tipo="submit" variante="secundario" icono="eliminar" :carga="false">Eliminar</x-boton>
                    </form>
                @endif

                @if ($requisicion->sePuedeCancelar())
                    <form method="POST" action="{{ route('requisiciones.cancelar', $requisicion->id) }}"
                          data-confirmar="Cancelar la requisición"
                          data-confirmar-mensaje="La requisición «{{ $requisicion->numero_requisicion }}» quedará cancelada y ya no se podrá recibir ni editar."
                          data-confirmar-boton="Cancelar requisición">
                        @csrf
                        <x-boton tipo="submit" variante="secundario" icono="cerrar" :carga="false">Cancelar requisición</x-boton>
                    </form>
                @endif

                @if ($requisicion->estaPendiente())
                    <x-boton :href="route('requisiciones.edit', $requisicion->id)" variante="secundario" icono="editar">Editar</x-boton>
                    <form method="POST" action="{{ route('requisiciones.enviar', $requisicion->id) }}"
                          data-confirmar="Marcar la requisición como enviada"
                          data-confirmar-mensaje="Indica que el pedido ya se hizo a la bodega. Después ya no se podrá editar."
                          data-confirmar-boton="Marcar como enviada"
                          data-confirmar-tipo="principal">
                        @csrf
                        <x-boton tipo="submit" icono="check" :carga="false">Marcar como enviada</x-boton>
                    </form>
                @endif

                @if ($requisicion->estaEnviada())
                    <x-boton :href="route('requisiciones.recibir.form', $requisicion->id)" icono="check">Recibir</x-boton>
                @endif
            </div>
        @endif
    </div>

    <div class="detalle-rejilla">
        <x-panel titulo="Datos de la requisición">
            <dl class="datos">
                <div>
                    <dt>Solicitado por</dt>
                    <dd>{{ $requisicion->solicitado_por }}</dd>
                </div>
                <div>
                    <dt>Fecha de solicitud</dt>
                    <dd>{{ $requisicion->fecha_solicitud->format('d/m/Y') }}</dd>
                </div>
                <div>
                    <dt>Fecha de entrega</dt>
                    <dd>
                        @if ($requisicion->fecha_entrega)
                            {{ $requisicion->fecha_entrega->format('d/m/Y') }}
                        @else
                            <span class="secundario">{{ $estado === 'cancelada' ? 'No se entregó' : 'Todavía no llega' }}</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt>Productos</dt>
                    <dd class="num">{{ $cantidadProductos }}</dd>
                </div>
                <div class="datos-completo">
                    <dt>Observaciones</dt>
                    <dd @class(['datos-texto', 'secundario' => ! $requisicion->observaciones])>{{ $requisicion->observaciones ?: 'Sin observaciones' }}</dd>
                </div>
            </dl>
        </x-panel>

        <aside class="resumen-lateral" aria-label="Estado de la requisición">
            <div class="cifra">
                <p class="cifra-etiqueta">Entrega</p>
                @if ($estado === 'recibida')
                    <p class="cifra-valor">{{ $incompletas === 0 ? 'Completa' : 'Parcial' }}</p>
                    <p class="cifra-nota">
                        {{ $incompletas === 0
                            ? 'Llegó todo lo que se pidió.'
                            : ($incompletas === 1 ? 'Un producto llegó incompleto.' : "{$incompletas} productos llegaron incompletos.") }}
                    </p>
                @elseif ($estado === 'cancelada')
                    <p class="cifra-valor">Cancelada</p>
                    <p class="cifra-nota">La existencia no cambió.</p>
                @else
                    <p class="cifra-valor">Pendiente</p>
                    <p class="cifra-nota">{{ $estado === 'enviada' ? 'El pedido ya se hizo a la bodega.' : 'El pedido todavía no se hace.' }}</p>
                @endif
            </div>
            <div class="cifra">
                <p class="cifra-etiqueta">Siguiente paso</p>
                <p class="cifra-texto">{{ $siguientePaso }}</p>
            </div>
        </aside>
    </div>

    <x-panel titulo="Productos" :sinRelleno="true">
        <x-tabla etiqueta="Productos de la requisición">
            <thead>
                <tr>
                    <th scope="col">Código</th>
                    <th scope="col" class="col-flexible">Producto</th>
                    <th scope="col" class="num">Solicitada</th>
                    <th scope="col" class="num">Recibida</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($requisicion->detalles as $detalle)
                    @php
                        $unidad = $detalle->producto->unidad_medida;
                        $faltante = $detalle->cantidad_recibida !== null
                            ? round((float) $detalle->cantidad_solicitada - (float) $detalle->cantidad_recibida, 2)
                            : 0;
                    @endphp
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
                            <x-cantidad :valor="$detalle->cantidad_solicitada" />
                            <span class="secundario"><x-unidad :unidad="$unidad" :cantidad="$detalle->cantidad_solicitada" /></span>
                        </td>
                        <td class="num">
                            @if ($detalle->cantidad_recibida === null)
                                <span class="secundario" aria-hidden="true">—</span>
                                <span class="solo-lector">Sin recibir</span>
                            @else
                                {{-- Si llegó menos, el faltante va antes de la cifra para que los números queden alineados --}}
                                <span class="recibida">
                                    @if ($faltante > 0)
                                        <span class="texto-atencion">Faltaron <x-cantidad :valor="$faltante" /></span>
                                    @endif
                                    <span>
                                        <x-cantidad :valor="$detalle->cantidad_recibida" />
                                        <span class="secundario"><x-unidad :unidad="$unidad" :cantidad="$detalle->cantidad_recibida" /></span>
                                    </span>
                                </span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-tabla>
    </x-panel>
@endsection
