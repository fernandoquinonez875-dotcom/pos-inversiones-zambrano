@if ($facturas->total() > 0)
    <p class="resumen">Mostrando {{ $facturas->firstItem() }} a {{ $facturas->lastItem() }} de {{ $facturas->total() }} facturas</p>

    <div class="tabla-caja">
        <table>
            <thead>
                <tr>
                    <th>Número</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Pago</th>
                    <th class="num">Total</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($facturas as $factura)
                    <tr>
                        <td>{{ $factura->numero_factura }}</td>
                        <td>{{ $factura->fecha->format('d/m/Y H:i') }}</td>
                        <td>{{ $factura->cliente }}</td>
                        <td>{{ ucfirst($factura->metodo_pago) }}</td>
                        <td class="num">L {{ number_format($factura->total, 2) }}</td>
                        <td>
                            <span class="etiqueta {{ $factura->estaEmitida() ? 'etiqueta-verde' : 'etiqueta-gris' }}">{{ ucfirst($factura->estado) }}</span>
                        </td>
                        <td>
                            <div class="acciones-fila">
                                @if ($papelera)
                                    <form method="POST" action="{{ route('facturas.restaurar', $factura->id) }}">
                                        @csrf
                                        <button type="submit" class="boton boton-ok boton-peq">Restaurar</button>
                                    </form>
                                @else
                                    <a class="boton boton-sec boton-peq" href="{{ route('facturas.show', $factura->id) }}">Ver</a>
                                    @if ($factura->estaEmitida() && ! in_array($factura->fecha->toDateString(), $cerradas))
                                        <a class="boton boton-peq" href="{{ route('facturas.edit', $factura->id) }}">Editar</a>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $facturas->links() }}
@else
    <p class="vacio">
        @if ($papelera)
            La papelera está vacía.
        @else
            No se encontraron facturas con esos criterios.
        @endif
    </p>
@endif
