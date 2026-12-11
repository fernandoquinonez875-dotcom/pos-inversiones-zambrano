{{-- Resultado del listado: tabla, pie con paginación o estado vacío.
     Es lo que devuelve el controlador cuando la petición es AJAX. Recibe: $requisiciones y $papelera. --}}
@php
    $hayFiltros = request()->filled('q') || request()->filled('estado')
        || request()->filled('fecha_desde') || request()->filled('fecha_hasta');
@endphp

@if ($requisiciones->total() > 0)
    <x-tabla :etiqueta="$papelera ? 'Requisiciones en la papelera' : 'Lista de requisiciones'">
        <thead>
            <tr>
                <th scope="col">Número</th>
                <th scope="col">Solicitada</th>
                <th scope="col" class="col-flexible">Solicitado por</th>
                <th scope="col" class="num">Productos</th>
                <th scope="col">Entrega</th>
                <th scope="col">Estado</th>
                <th scope="col" class="col-acciones"><span class="solo-lector">Acciones</span></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($requisiciones as $requisicion)
                <tr>
                    <td>
                        @if ($papelera)
                            <span class="recortar recortar-codigo">{{ $requisicion->numero_requisicion }}</span>
                        @else
                            <a href="{{ route('requisiciones.show', $requisicion->id) }}" class="recortar recortar-codigo enlace-fila">{{ $requisicion->numero_requisicion }}</a>
                        @endif
                    </td>
                    <td>{{ $requisicion->fecha_solicitud->format('d/m/Y') }}</td>
                    <td class="col-flexible"><span class="recortar">{{ $requisicion->solicitado_por }}</span></td>
                    <td class="num">{{ number_format($requisicion->detalles_count) }}</td>
                    <td>
                        @if ($requisicion->fecha_entrega)
                            {{ $requisicion->fecha_entrega->format('d/m/Y') }}
                        @else
                            <span class="secundario" aria-hidden="true">—</span>
                            <span class="solo-lector">Sin entregar</span>
                        @endif
                    </td>
                    <td><x-badge :estado="$requisicion->estado" /></td>
                    <td class="col-acciones">
                        <div class="acciones-tabla">
                            @if ($papelera)
                                <form method="POST" action="{{ route('requisiciones.restaurar', $requisicion->id) }}">
                                    @csrf
                                    <x-boton tipo="submit" variante="secundario" icono="restaurar" peq>Restaurar</x-boton>
                                </form>
                            @else
                                <x-boton-icono icono="ver" etiqueta="Ver detalle" :href="route('requisiciones.show', $requisicion->id)" />
                                {{-- Solo las pendientes se editan o eliminan --}}
                                @if ($requisicion->estaPendiente())
                                    <x-boton-icono icono="editar" etiqueta="Editar" :href="route('requisiciones.edit', $requisicion->id)" />
                                    <form method="POST" action="{{ route('requisiciones.destroy', $requisicion->id) }}"
                                          data-confirmar="Eliminar requisición"
                                          data-confirmar-mensaje="La requisición «{{ $requisicion->numero_requisicion }}» pasará a la papelera."
                                          data-confirmar-boton="Eliminar requisición">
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
            Mostrando <strong>{{ $requisiciones->firstItem() }}-{{ $requisiciones->lastItem() }}</strong>
            de <strong>{{ number_format($requisiciones->total()) }}</strong> {{ $requisiciones->total() === 1 ? 'requisición' : 'requisiciones' }}
        </p>
        {{ $requisiciones->links() }}
    </div>
@elseif ($papelera && ! $hayFiltros)
    <x-estado-vacio titulo="La papelera está vacía" mensaje="Aquí aparecen las requisiciones eliminadas, para restaurarlas si hace falta."
                    icono="papelera" data-listado-resumen />
@elseif ($hayFiltros)
    <x-estado-vacio titulo="No hay requisiciones con esos criterios" mensaje="Prueba con otro número o solicitante, cambia las fechas o limpia los filtros."
                    data-listado-resumen>
        <x-boton :href="request()->url()" variante="secundario" data-listado-limpiar>Limpiar filtros</x-boton>
    </x-estado-vacio>
@else
    <x-estado-vacio titulo="Todavía no hay requisiciones" mensaje="Crea una para pedir productos a la bodega principal."
                    icono="requisiciones" data-listado-resumen>
        <x-boton :href="route('requisiciones.create')" icono="agregar">Nueva requisición</x-boton>
    </x-estado-vacio>
@endif
