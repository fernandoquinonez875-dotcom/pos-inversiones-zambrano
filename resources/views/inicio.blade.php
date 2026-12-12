@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <div class="encabezado-pagina">
        <div>
            <h1>Inicio</h1>
            <p class="encabezado-nota">Resumen del <time datetime="{{ $fecha->toDateString() }}">{{ $fecha->format('d/m/Y') }}</time></p>
        </div>
        @if (! $caja || $caja->estado !== 'cerrado')
            <x-boton :href="route('facturas.create')" icono="agregar">Nueva factura</x-boton>
        @endif
    </div>

    <div class="detalle-rejilla inicio-resumen">
        <x-panel titulo="Ventas de hoy">
            <dl class="inicio-ventas">
                <div>
                    <dt>Efectivo</dt>
                    <dd class="num"><x-dinero :valor="$ventas['efectivo']" /></dd>
                </div>
                <div>
                    <dt>Transferencia</dt>
                    <dd class="num"><x-dinero :valor="$ventas['transferencias']" /></dd>
                </div>
                <div class="inicio-total">
                    <dt>Total vendido</dt>
                    <dd class="num"><x-dinero :valor="$ventas['total']" /></dd>
                </div>
            </dl>
            <div class="inicio-ventas-pie">
                <a href="{{ route('facturas.index', ['fecha_desde' => $fecha->toDateString(), 'fecha_hasta' => $fecha->toDateString(), 'estado' => 'emitida']) }}">
                    {{ number_format($ventas['facturas']) }} {{ $ventas['facturas'] === 1 ? 'factura emitida' : 'facturas emitidas' }} hoy
                </a>
                <p>{{ $ventas['facturas'] === 0 ? 'Todavía no se han emitido facturas hoy.' : 'Solo facturas emitidas; las anuladas no se suman.' }}</p>
            </div>
        </x-panel>

        <aside class="resumen-lateral inicio-caja" aria-labelledby="inicio-caja-titulo">
            <div class="inicio-caja-titulo">
                <h2 id="inicio-caja-titulo">Caja de hoy</h2>
                @if ($caja?->trashed())
                    <x-badge estado="inactivo" texto="En papelera" />
                @elseif ($caja)
                    <x-badge :estado="$caja->estado" :texto="$caja->estaAbierto() ? 'Abierta' : 'Cerrada'" />
                @else
                    <x-badge estado="inactivo" texto="Sin abrir" />
                @endif
            </div>
            @if ($caja?->trashed())
                <p>La caja de hoy está en la papelera. Restaúrala para volver a consultarla.</p>
                <x-boton :href="route('cierres.papelera', ['fecha_desde' => $fecha->toDateString(), 'fecha_hasta' => $fecha->toDateString()])" variante="secundario">Ir a la papelera</x-boton>
            @elseif ($caja)
                <dl class="datos">
                    <div class="datos-completo">
                        <dt>Responsable</dt>
                        <dd>{{ $caja->responsable }}</dd>
                    </div>
                </dl>
                <p>{{ $caja->estaAbierto() ? 'Consulta los totales o registra el conteo al terminar el día.' : 'El día está cerrado. No se pueden emitir nuevas facturas hoy.' }}</p>
                <x-boton :href="route('cierres.show', $caja->id)" variante="secundario">Ver caja</x-boton>
            @else
                <p>Registra el fondo inicial y la persona responsable de la caja de hoy.</p>
                <x-boton :href="route('cierres.create')" variante="secundario" icono="agregar">Abrir caja</x-boton>
            @endif
        </aside>
    </div>

    <section class="inicio-pendientes" aria-labelledby="inicio-pendientes-titulo">
        <h2 id="inicio-pendientes-titulo">Por revisar</h2>
        <ul>
            <li>
                <a href="{{ route('productos.index', ['existencia_baja' => 1]) }}">
                    <strong class="num">{{ number_format($contadoresMenu['productos']) }}</strong>
                    <span>{{ $contadoresMenu['productos'] === 1 ? 'Producto con existencia baja' : 'Productos con existencia baja' }}</span>
                </a>
            </li>
            <li>
                <a href="{{ route('compras.index', ['estado' => 'pendiente']) }}">
                    <strong class="num">{{ number_format($contadoresMenu['compras']) }}</strong>
                    <span>{{ $contadoresMenu['compras'] === 1 ? 'Compra pendiente' : 'Compras pendientes' }}</span>
                </a>
            </li>
            <li>
                <a href="{{ route('requisiciones.index', ['estado' => 'pendiente']) }}">
                    <strong class="num">{{ number_format($contadoresMenu['requisiciones']) }}</strong>
                    <span>{{ $contadoresMenu['requisiciones'] === 1 ? 'Requisición pendiente' : 'Requisiciones pendientes' }}</span>
                </a>
            </li>
        </ul>
    </section>

    <x-panel titulo="Últimas facturas" :sinRelleno="true" class="inicio-facturas">
        <x-slot:acciones>
            <x-boton :href="route('facturas.index')" variante="fantasma" peq>Ver todas</x-boton>
        </x-slot:acciones>
        @if ($ultimasFacturas->isEmpty())
            <x-estado-vacio titulo="Todavía no hay facturas" mensaje="Las últimas ventas aparecerán aquí, con su fecha, total y estado." icono="facturacion" />
        @else
            <x-tabla etiqueta="Últimas facturas">
                <thead>
                    <tr>
                        <th scope="col">Número</th>
                        <th scope="col">Fecha</th>
                        <th scope="col" class="col-flexible">Cliente</th>
                        <th scope="col">Pago</th>
                        <th scope="col" class="num">Total</th>
                        <th scope="col">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ultimasFacturas as $factura)
                        <tr>
                            <td><a href="{{ route('facturas.show', $factura->id) }}" class="recortar recortar-codigo enlace-fila">{{ $factura->numero_factura }}</a></td>
                            <td class="fecha-hora">{{ $factura->fecha->format('d/m/Y') }} <span class="secundario">{{ $factura->fecha->format('H:i') }}</span></td>
                            <td class="col-flexible"><span class="recortar">{{ $factura->cliente ?: 'Consumidor final' }}</span></td>
                            <td>{{ $factura->metodo_pago === 'efectivo' ? 'Efectivo' : 'Transferencia' }}</td>
                            <td class="num"><x-dinero :valor="$factura->total" /></td>
                            <td><x-badge :estado="$factura->estado" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </x-tabla>
        @endif
    </x-panel>
@endsection
