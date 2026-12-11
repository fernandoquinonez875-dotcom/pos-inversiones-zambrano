{{-- Resultado del listado: tabla, pie con paginación o estado vacío.
     Es lo que devuelve el controlador cuando la petición es AJAX. Recibe: $facturas, $papelera y $cerradas
     (días de esta página con la caja cerrada: ahí no se ofrece Editar). --}}
@php
    $cerradas ??= [];
    $hayFiltros = request()->filled('q') || request()->filled('estado') || request()->filled('metodo_pago')
        || request()->filled('fecha_desde') || request()->filled('fecha_hasta');
@endphp

@if ($facturas->total() > 0)
    <x-tabla :etiqueta="$papelera ? 'Facturas en la papelera' : 'Lista de facturas'">
        <thead>
            <tr>
                <th scope="col">Número</th>
                <th scope="col">Fecha</th>
                <th scope="col" class="col-flexible">Cliente</th>
                <th scope="col">Pago</th>
                <th scope="col" class="num">Total</th>
                {{-- En la papelera todas están anuladas (eliminar primero anula): no hace falta la columna --}}
                @unless ($papelera)
                    <th scope="col">Estado</th>
                @endunless
                <th scope="col" class="col-acciones"><span class="solo-lector">Acciones</span></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($facturas as $factura)
                <tr>
                    <td>
                        @if ($papelera)
                            <span class="recortar recortar-codigo">{{ $factura->numero_factura }}</span>
                        @else
                            <a href="{{ route('facturas.show', $factura->id) }}" class="recortar recortar-codigo enlace-fila">{{ $factura->numero_factura }}</a>
                        @endif
                    </td>
                    <td class="fecha-hora">
                        {{ $factura->fecha->format('d/m/Y') }}
                        <span class="secundario">{{ $factura->fecha->format('H:i') }}</span>
                    </td>
                    <td class="col-flexible"><span class="recortar">{{ $factura->cliente }}</span></td>
                    <td>{{ $factura->metodo_pago === 'efectivo' ? 'Efectivo' : 'Transferencia' }}</td>
                    <td class="num"><x-dinero :valor="$factura->total" /></td>
                    @unless ($papelera)
                        <td><x-badge :estado="$factura->estado" /></td>
                    @endunless
                    <td class="col-acciones">
                        <div class="acciones-tabla">
                            @if ($papelera)
                                <form method="POST" action="{{ route('facturas.restaurar', $factura->id) }}">
                                    @csrf
                                    <x-boton tipo="submit" variante="secundario" icono="restaurar" peq>Restaurar</x-boton>
                                </form>
                            @else
                                <x-boton-icono icono="ver" etiqueta="Ver detalle" :href="route('facturas.show', $factura->id)" />
                                {{-- Solo se corrige una factura emitida de un día con la caja abierta --}}
                                @if ($factura->estaEmitida() && ! in_array($factura->fecha->toDateString(), $cerradas))
                                    <x-boton-icono icono="editar" etiqueta="Editar cliente o pago" :href="route('facturas.edit', $factura->id)" />
                                @endif
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </x-tabla>

    <div class="tabla-pie">
        <p data-listado-resumen>
            Mostrando <strong>{{ $facturas->firstItem() }}-{{ $facturas->lastItem() }}</strong>
            de <strong>{{ number_format($facturas->total()) }}</strong> {{ $facturas->total() === 1 ? 'factura' : 'facturas' }}
        </p>
        {{ $facturas->links() }}
    </div>
@elseif ($papelera && ! $hayFiltros)
    <x-estado-vacio titulo="La papelera está vacía" mensaje="Aquí aparecen las facturas eliminadas. Al restaurarlas vuelven como anuladas."
                    icono="papelera" data-listado-resumen />
@elseif ($hayFiltros)
    <x-estado-vacio titulo="No hay facturas con esos criterios" mensaje="Prueba con otro número o cliente, cambia las fechas o limpia los filtros."
                    data-listado-resumen>
        <x-boton :href="request()->url()" variante="secundario" data-listado-limpiar>Limpiar filtros</x-boton>
    </x-estado-vacio>
@else
    <x-estado-vacio titulo="Todavía no hay facturas" mensaje="Cada venta que se emite aparece aquí, con su total y su método de pago."
                    icono="facturacion" data-listado-resumen>
        <x-boton :href="route('facturas.create')" icono="agregar">Nueva factura</x-boton>
    </x-estado-vacio>
@endif
