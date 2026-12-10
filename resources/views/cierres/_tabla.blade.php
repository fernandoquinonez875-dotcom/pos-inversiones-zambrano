@if ($cierres->total() > 0)
    <p class="resumen">Mostrando {{ $cierres->firstItem() }} a {{ $cierres->lastItem() }} de {{ $cierres->total() }} cierres</p>

    <div class="tabla-caja">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Responsable</th>
                    <th class="num">Fondo</th>
                    <th class="num">Ventas efectivo</th>
                    <th class="num">Esperado</th>
                    <th class="num">Contado</th>
                    <th class="num">Diferencia</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cierres as $cierre)
                    <tr>
                        <td>{{ $cierre->fecha->format('d/m/Y') }}</td>
                        <td>{{ $cierre->responsable }}</td>
                        <td class="num">L {{ number_format($cierre->fondo_inicial, 2) }}</td>
                        @if ($cierre->estaAbierto())
                            <td class="num" colspan="4" style="text-align: center; color: #6b7280;">Se calcula al cerrar</td>
                        @else
                            <td class="num">L {{ number_format($cierre->total_efectivo, 2) }}</td>
                            <td class="num">L {{ number_format($cierre->efectivo_esperado, 2) }}</td>
                            <td class="num">L {{ number_format($cierre->efectivo_contado, 2) }}</td>
                            <td class="num">
                                <span class="etiqueta {{ $cierre->color_diferencia }}">
                                    L {{ number_format($cierre->diferencia, 2) }} · {{ ucfirst($cierre->tipo_diferencia) }}
                                </span>
                            </td>
                        @endif
                        <td>
                            <span class="etiqueta {{ $cierre->estaAbierto() ? 'etiqueta-amarilla' : 'etiqueta-gris' }}">{{ ucfirst($cierre->estado) }}</span>
                        </td>
                        <td>
                            <div class="acciones-fila">
                                @if ($papelera)
                                    <form method="POST" action="{{ route('cierres.restaurar', $cierre->id) }}">
                                        @csrf
                                        <button type="submit" class="boton boton-ok boton-peq">Restaurar</button>
                                    </form>
                                @else
                                    <a class="boton boton-sec boton-peq" href="{{ route('cierres.show', $cierre->id) }}">Ver</a>
                                    @if ($cierre->estaAbierto())
                                        <a class="boton boton-ok boton-peq" href="{{ route('cierres.cerrar.form', $cierre->id) }}">Cerrar caja</a>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $cierres->links() }}
@else
    <p class="vacio">
        @if ($papelera)
            La papelera está vacía.
        @else
            No se encontraron cierres con esos criterios.
        @endif
    </p>
@endif
