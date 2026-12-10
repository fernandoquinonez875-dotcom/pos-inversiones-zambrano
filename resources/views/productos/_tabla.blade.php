@if ($productos->total() > 0)
    <p class="resumen">Mostrando {{ $productos->firstItem() }} a {{ $productos->lastItem() }} de {{ $productos->total() }} productos</p>

    <div class="tabla-caja">
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Unidad</th>
                    <th class="num">Precio venta</th>
                    <th class="num">Existencia</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productos as $producto)
                    <tr class="{{ ! $papelera && $producto->existencia_baja ? 'fila-baja' : '' }}">
                        <td>{{ $producto->codigo }}</td>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->categoria?->nombre }}</td>
                        <td>{{ ucfirst($producto->unidad_medida) }}</td>
                        <td class="num">L {{ number_format($producto->precio_venta, 2) }}</td>
                        <td class="num">
                            {{ $producto->existencia_texto }}
                            @if (! $papelera && $producto->existencia_baja)
                                <span class="etiqueta etiqueta-amarilla">Baja</span>
                            @endif
                        </td>
                        <td>
                            <span class="etiqueta {{ $producto->estado === 'activo' ? 'etiqueta-verde' : 'etiqueta-gris' }}">
                                {{ ucfirst($producto->estado) }}
                            </span>
                        </td>
                        <td>
                            <div class="acciones-fila">
                                @if ($papelera)
                                    <form method="POST" action="{{ route('productos.restaurar', $producto->id) }}">
                                        @csrf
                                        <button type="submit" class="boton boton-ok boton-peq">Restaurar</button>
                                    </form>
                                @else
                                    <a class="boton boton-sec boton-peq" href="{{ route('productos.show', $producto->id) }}">Ver</a>
                                    <a class="boton boton-peq" href="{{ route('productos.edit', $producto->id) }}">Editar</a>
                                    <form method="POST" action="{{ route('productos.destroy', $producto->id) }}"
                                          onsubmit="return confirm('¿Eliminar el producto {{ e($producto->nombre) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="boton boton-peligro boton-peq">Eliminar</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $productos->links() }}
@else
    <p class="vacio">
        @if ($papelera)
            La papelera está vacía.
        @else
            No se encontraron productos con esos criterios.
        @endif
    </p>
@endif
