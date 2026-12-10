@if ($compras->total() > 0)
    <p class="resumen">Mostrando {{ $compras->firstItem() }} a {{ $compras->lastItem() }} de {{ $compras->total() }} compras</p>

    <div class="tabla-caja">
        <table>
            <thead>
                <tr>
                    <th>Documento</th>
                    <th>Proveedor</th>
                    <th>Fecha</th>
                    <th class="num">Productos</th>
                    <th class="num">Total</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($compras as $compra)
                    <tr>
                        <td>{{ $compra->numero_documento }}</td>
                        <td>{{ $compra->proveedor }}</td>
                        <td>{{ $compra->fecha->format('d/m/Y') }}</td>
                        <td class="num">{{ $compra->detalles_count }}</td>
                        <td class="num">L {{ number_format($compra->total, 2) }}</td>
                        <td>
                            <span class="etiqueta {{ $compra->estaPendiente() ? 'etiqueta-amarilla' : 'etiqueta-verde' }}">
                                {{ ucfirst($compra->estado) }}
                            </span>
                        </td>
                        <td>
                            <div class="acciones-fila">
                                @if ($papelera)
                                    <form method="POST" action="{{ route('compras.restaurar', $compra->id) }}">
                                        @csrf
                                        <button type="submit" class="boton boton-ok boton-peq">Restaurar</button>
                                    </form>
                                @else
                                    <a class="boton boton-sec boton-peq" href="{{ route('compras.show', $compra->id) }}">Ver</a>
                                    @if ($compra->estaPendiente())
                                        <a class="boton boton-peq" href="{{ route('compras.edit', $compra->id) }}">Editar</a>
                                        <form method="POST" action="{{ route('compras.destroy', $compra->id) }}"
                                              onsubmit="return confirm('¿Eliminar la compra {{ e($compra->numero_documento) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="boton boton-peligro boton-peq">Eliminar</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $compras->links() }}
@else
    <p class="vacio">
        @if ($papelera)
            La papelera está vacía.
        @else
            No se encontraron compras con esos criterios.
        @endif
    </p>
@endif
