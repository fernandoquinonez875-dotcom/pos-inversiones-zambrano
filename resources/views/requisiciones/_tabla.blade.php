@if ($requisiciones->total() > 0)
    <p class="resumen">Mostrando {{ $requisiciones->firstItem() }} a {{ $requisiciones->lastItem() }} de {{ $requisiciones->total() }} requisiciones</p>

    <div class="tabla-caja">
        <table>
            <thead>
                <tr>
                    <th>Número</th>
                    <th>Solicitada</th>
                    <th>Solicitado por</th>
                    <th class="num">Productos</th>
                    <th>Entregada</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($requisiciones as $requisicion)
                    <tr>
                        <td>{{ $requisicion->numero_requisicion }}</td>
                        <td>{{ $requisicion->fecha_solicitud->format('d/m/Y') }}</td>
                        <td>{{ $requisicion->solicitado_por }}</td>
                        <td class="num">{{ $requisicion->detalles_count }}</td>
                        <td>{{ $requisicion->fecha_entrega?->format('d/m/Y') ?? '—' }}</td>
                        <td><span class="etiqueta {{ $requisicion->color_estado }}">{{ ucfirst($requisicion->estado) }}</span></td>
                        <td>
                            <div class="acciones-fila">
                                @if ($papelera)
                                    <form method="POST" action="{{ route('requisiciones.restaurar', $requisicion->id) }}">
                                        @csrf
                                        <button type="submit" class="boton boton-ok boton-peq">Restaurar</button>
                                    </form>
                                @else
                                    <a class="boton boton-sec boton-peq" href="{{ route('requisiciones.show', $requisicion->id) }}">Ver</a>
                                    @if ($requisicion->estaPendiente())
                                        <a class="boton boton-peq" href="{{ route('requisiciones.edit', $requisicion->id) }}">Editar</a>
                                        <form method="POST" action="{{ route('requisiciones.destroy', $requisicion->id) }}"
                                              onsubmit="return confirm('¿Eliminar la requisición {{ $requisicion->numero_requisicion }}?');">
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

    {{ $requisiciones->links() }}
@else
    <p class="vacio">
        @if ($papelera)
            La papelera está vacía.
        @else
            No se encontraron requisiciones con esos criterios.
        @endif
    </p>
@endif
