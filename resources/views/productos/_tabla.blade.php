{{-- Resultado del listado: tabla, pie con paginación o estado vacío.
     Es lo que devuelve el controlador cuando la petición es AJAX. Recibe: $productos y $papelera. --}}
@php
    $hayFiltros = request()->filled('q') || request()->filled('categoria_id')
        || request()->filled('estado') || request()->boolean('existencia_baja');
@endphp

@if ($productos->total() > 0)
    <x-tabla :etiqueta="$papelera ? 'Productos en la papelera' : 'Lista de productos'">
        <thead>
            <tr>
                <th scope="col">Código</th>
                <th scope="col" class="col-flexible">Nombre</th>
                <th scope="col">Categoría</th>
                <th scope="col">Unidad</th>
                <th scope="col" class="num">Precio de venta</th>
                <th scope="col" class="num">Existencia</th>
                <th scope="col">Estado</th>
                <th scope="col" class="col-acciones"><span class="solo-lector">Acciones</span></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($productos as $producto)
                <tr>
                    <td class="secundario"><span class="recortar recortar-codigo">{{ $producto->codigo }}</span></td>
                    <td class="col-flexible">
                        @if ($papelera)
                            <span class="recortar">{{ $producto->nombre }}</span>
                        @else
                            <a href="{{ route('productos.show', $producto->id) }}" class="recortar enlace-fila">{{ $producto->nombre }}</a>
                        @endif
                    </td>
                    <td><span class="recortar recortar-corto">{{ $producto->categoria?->nombre }}</span></td>
                    <td>{{ ucfirst($producto->unidad_medida) }}</td>
                    <td class="num"><x-dinero :valor="$producto->precio_venta" /></td>
                    <td class="num">
                        {{-- El aviso va antes de la cifra para que los números queden alineados a la derecha --}}
                        <span class="existencia">
                            @if (! $papelera && $producto->existencia_baja)
                                <x-badge estado="baja" />
                            @endif
                            <x-cantidad :valor="$producto->existencia_actual" />
                        </span>
                    </td>
                    <td><x-badge :estado="$producto->estado" /></td>
                    <td class="col-acciones">
                        <div class="acciones-tabla">
                            @if ($papelera)
                                <form method="POST" action="{{ route('productos.restaurar', $producto->id) }}">
                                    @csrf
                                    <x-boton tipo="submit" variante="secundario" icono="restaurar" peq>Restaurar</x-boton>
                                </form>
                            @else
                                <x-boton-icono icono="ver" etiqueta="Ver detalle" :href="route('productos.show', $producto->id)" />
                                <x-boton-icono icono="editar" etiqueta="Editar" :href="route('productos.edit', $producto->id)" />
                                <form method="POST" action="{{ route('productos.destroy', $producto->id) }}"
                                      data-confirmar="Eliminar producto"
                                      data-confirmar-mensaje="«{{ $producto->nombre }}» pasará a la papelera. Si tiene ventas, quedará desactivado en lugar de eliminarse."
                                      data-confirmar-boton="Eliminar producto">
                                    @csrf
                                    @method('DELETE')
                                    <x-boton-icono icono="eliminar" etiqueta="Eliminar" tipo="submit" :peligro="true" />
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </x-tabla>

    <div class="tabla-pie">
        <p data-listado-resumen>
            Mostrando <strong>{{ $productos->firstItem() }}-{{ $productos->lastItem() }}</strong>
            de <strong>{{ number_format($productos->total()) }}</strong> {{ $productos->total() === 1 ? 'producto' : 'productos' }}
        </p>
        {{ $productos->links() }}
    </div>
@elseif ($papelera && ! $hayFiltros)
    <x-estado-vacio titulo="La papelera está vacía" mensaje="Aquí aparecen los productos eliminados, para restaurarlos si hace falta."
                    icono="papelera" data-listado-resumen />
@elseif ($hayFiltros)
    <x-estado-vacio titulo="No hay productos con esos criterios" mensaje="Prueba con otro código o nombre, o limpia los filtros."
                    data-listado-resumen>
        <x-boton :href="request()->url()" variante="secundario" data-listado-limpiar>Limpiar filtros</x-boton>
    </x-estado-vacio>
@else
    <x-estado-vacio titulo="Todavía no hay productos" mensaje="Registra el primero para empezar a vender y controlar la existencia."
                    icono="productos" data-listado-resumen>
        <x-boton :href="route('productos.create')" icono="agregar">Nuevo producto</x-boton>
    </x-estado-vacio>
@endif
