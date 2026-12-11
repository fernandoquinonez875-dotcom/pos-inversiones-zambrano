{{-- Resultado del listado: tabla, pie con paginación o estado vacío.
     Es lo que devuelve el controlador cuando la petición es AJAX. Recibe: $compras y $papelera. --}}
@php
    $hayFiltros = request()->filled('q') || request()->filled('estado')
        || request()->filled('fecha_desde') || request()->filled('fecha_hasta');
@endphp

@if ($compras->total() > 0)
    <x-tabla :etiqueta="$papelera ? 'Compras en la papelera' : 'Lista de compras'">
        <thead>
            <tr>
                <th scope="col">Documento</th>
                <th scope="col" class="col-flexible">Proveedor</th>
                <th scope="col">Fecha</th>
                <th scope="col" class="num">Productos</th>
                <th scope="col" class="num">Total</th>
                <th scope="col">Estado</th>
                <th scope="col" class="col-acciones"><span class="solo-lector">Acciones</span></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($compras as $compra)
                <tr>
                    <td>
                        @if ($papelera)
                            <span class="recortar recortar-codigo">{{ $compra->numero_documento }}</span>
                        @else
                            <a href="{{ route('compras.show', $compra->id) }}" class="recortar recortar-codigo enlace-fila">{{ $compra->numero_documento }}</a>
                        @endif
                    </td>
                    <td class="col-flexible"><span class="recortar">{{ $compra->proveedor }}</span></td>
                    <td>{{ $compra->fecha->format('d/m/Y') }}</td>
                    <td class="num">{{ number_format($compra->detalles_count) }}</td>
                    <td class="num"><x-dinero :valor="$compra->total" /></td>
                    <td><x-badge :estado="$compra->estado" /></td>
                    <td class="col-acciones">
                        <div class="acciones-tabla">
                            @if ($papelera)
                                <form method="POST" action="{{ route('compras.restaurar', $compra->id) }}">
                                    @csrf
                                    <x-boton tipo="submit" variante="secundario" icono="restaurar" peq>Restaurar</x-boton>
                                </form>
                            @else
                                <x-boton-icono icono="ver" etiqueta="Ver detalle" :href="route('compras.show', $compra->id)" />
                                {{-- Una compra recibida ya sumó existencia: no se edita ni se elimina --}}
                                @if ($compra->estaPendiente())
                                    <x-boton-icono icono="editar" etiqueta="Editar" :href="route('compras.edit', $compra->id)" />
                                    <form method="POST" action="{{ route('compras.destroy', $compra->id) }}"
                                          data-confirmar="Eliminar compra"
                                          data-confirmar-mensaje="La compra «{{ $compra->numero_documento }}» de {{ $compra->proveedor }} pasará a la papelera."
                                          data-confirmar-boton="Eliminar compra">
                                        @csrf
                                        @method('DELETE')
                                        <x-boton-icono icono="eliminar" etiqueta="Eliminar" tipo="submit" :peligro="true" />
                                    </form>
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
            Mostrando <strong>{{ $compras->firstItem() }}-{{ $compras->lastItem() }}</strong>
            de <strong>{{ number_format($compras->total()) }}</strong> {{ $compras->total() === 1 ? 'compra' : 'compras' }}
        </p>
        {{ $compras->links() }}
    </div>
@elseif ($papelera && ! $hayFiltros)
    <x-estado-vacio titulo="La papelera está vacía" mensaje="Aquí aparecen las compras eliminadas, para restaurarlas si hace falta."
                    icono="papelera" data-listado-resumen />
@elseif ($hayFiltros)
    <x-estado-vacio titulo="No hay compras con esos criterios" mensaje="Prueba con otro documento o proveedor, cambia las fechas o limpia los filtros."
                    data-listado-resumen>
        <x-boton :href="request()->url()" variante="secundario" data-listado-limpiar>Limpiar filtros</x-boton>
    </x-estado-vacio>
@else
    <x-estado-vacio titulo="Todavía no hay compras" mensaje="Registra la primera compra a un proveedor. La existencia sube cuando la marcas como recibida."
                    icono="compras" data-listado-resumen>
        <x-boton :href="route('compras.create')" icono="agregar">Nueva compra</x-boton>
    </x-estado-vacio>
@endif
