{{-- Resultado que también devuelve el servidor cuando se filtra sin recargar. --}}
@php
    $hayFiltros = request()->filled('q') || request()->filled('estado') || request()->filled('tipo_diferencia')
        || request()->filled('fecha_desde') || request()->filled('fecha_hasta');
@endphp

@if ($cierres->total() > 0)
    <x-tabla class="tabla-apretada" :etiqueta="$papelera ? 'Cierres en la papelera' : 'Lista de cierres de caja'">
        <thead>
            <tr>
                <th scope="col">Fecha</th>
                <th scope="col" class="col-flexible">Responsable</th>
                <th scope="col" class="num">Fondo</th>
                <th scope="col" class="num">Ventas efectivo</th>
                <th scope="col" class="num">Esperado</th>
                <th scope="col" class="num">Contado</th>
                <th scope="col" class="num">Diferencia</th>
                <th scope="col">Estado</th>
                <th scope="col" class="col-acciones"><span class="solo-lector">Acciones</span></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cierres as $cierre)
                <tr>
                    <td>
                        @if ($papelera)
                            {{ $cierre->fecha->format('d/m/Y') }}
                        @else
                            <a href="{{ route('cierres.show', $cierre->id) }}" class="enlace-fila">{{ $cierre->fecha->format('d/m/Y') }}</a>
                        @endif
                    </td>
                    <td class="col-flexible"><span class="recortar">{{ $cierre->responsable }}</span></td>
                    <td class="num"><x-dinero :valor="$cierre->fondo_inicial" /></td>
                    @if ($cierre->estaAbierto())
                        <td colspan="4" class="secundario">Se calcula al cerrar</td>
                    @else
                        <td class="num"><x-dinero :valor="$cierre->total_efectivo" /></td>
                        <td class="num"><x-dinero :valor="$cierre->efectivo_esperado" /></td>
                        <td class="num"><x-dinero :valor="$cierre->efectivo_contado" /></td>
                        <td class="num">
                            <span class="diferencia-caja">
                                <span><x-dinero :valor="$cierre->diferencia" /></span>
                                <x-badge :estado="$cierre->tipo_diferencia" />
                            </span>
                        </td>
                    @endif
                    <td><x-badge :estado="$cierre->estado" /></td>
                    <td class="col-acciones">
                        <div class="acciones-tabla">
                            @if ($papelera)
                                <form method="POST" action="{{ route('cierres.restaurar', $cierre->id) }}">
                                    @csrf
                                    <x-boton tipo="submit" variante="secundario" icono="restaurar" peq>Restaurar</x-boton>
                                </form>
                            @else
                                <x-boton-icono icono="ver" etiqueta="Ver detalle" :href="route('cierres.show', $cierre->id)" />
                                @if ($cierre->estaAbierto())
                                    <x-boton :href="route('cierres.cerrar.form', $cierre->id)" variante="secundario" peq>Cerrar caja</x-boton>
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
            Mostrando <strong>{{ $cierres->firstItem() }}-{{ $cierres->lastItem() }}</strong>
            de <strong>{{ number_format($cierres->total()) }}</strong> {{ $cierres->total() === 1 ? 'cierre' : 'cierres' }}
        </p>
        {{ $cierres->links() }}
    </div>
@elseif ($papelera && ! $hayFiltros)
    <x-estado-vacio titulo="La papelera está vacía" mensaje="Aquí aparecen los registros de caja eliminados."
                    icono="papelera" data-listado-resumen />
@elseif ($hayFiltros)
    <x-estado-vacio titulo="No hay cierres con esos criterios" mensaje="Prueba con otro responsable, cambia las fechas o limpia los filtros."
                    data-listado-resumen>
        <x-boton :href="request()->url()" variante="secundario" data-listado-limpiar>Limpiar filtros</x-boton>
    </x-estado-vacio>
@else
    <x-estado-vacio titulo="Todavía no hay registros de caja" mensaje="Abre la caja del día para registrar el fondo inicial."
                    icono="caja" data-listado-resumen>
        <x-boton :href="route('cierres.create')" icono="agregar">Abrir caja</x-boton>
    </x-estado-vacio>
@endif
