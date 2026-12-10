@extends('layouts.app')

@section('titulo', 'Requisición ' . $requisicion->numero_requisicion)

@section('contenido')
    <div class="encabezado">
        <h1>Requisición {{ $requisicion->numero_requisicion }}</h1>
        <div class="acciones">
            <a href="{{ route('requisiciones.index') }}" class="boton boton-sec">Volver</a>

            @if ($requisicion->estaPendiente())
                <a href="{{ route('requisiciones.edit', $requisicion->id) }}" class="boton">Editar</a>
                <form method="POST" action="{{ route('requisiciones.enviar', $requisicion->id) }}"
                      onsubmit="return confirm('¿Marcar como enviada? Después ya no se podrá editar.');">
                    @csrf
                    <button type="submit" class="boton">Marcar como enviada</button>
                </form>
            @endif

            @if ($requisicion->estaEnviada())
                <a href="{{ route('requisiciones.recibir.form', $requisicion->id) }}" class="boton boton-ok">Recibir</a>
            @endif

            @if ($requisicion->sePuedeCancelar())
                <form method="POST" action="{{ route('requisiciones.cancelar', $requisicion->id) }}"
                      onsubmit="return confirm('¿Cancelar esta requisición? No se podrá recibir después.');">
                    @csrf
                    <button type="submit" class="boton boton-peligro">Cancelar requisición</button>
                </form>
            @endif
        </div>
    </div>

    <div class="tarjeta">
        <dl class="detalle">
            <div><dt>Fecha de solicitud</dt><dd>{{ $requisicion->fecha_solicitud->format('d/m/Y') }}</dd></div>
            <div><dt>Fecha de entrega</dt><dd>{{ $requisicion->fecha_entrega?->format('d/m/Y') ?? '—' }}</dd></div>
            <div><dt>Solicitado por</dt><dd>{{ $requisicion->solicitado_por }}</dd></div>
            <div><dt>Estado</dt><dd><span class="etiqueta {{ $requisicion->color_estado }}">{{ ucfirst($requisicion->estado) }}</span></dd></div>
        </dl>
        @if ($requisicion->observaciones)
            <p><strong>Observaciones:</strong> {{ $requisicion->observaciones }}</p>
        @endif
    </div>

    <div class="tarjeta" style="margin-top: 16px;">
        <h2 style="margin-top: 0; font-size: 18px;">Productos</h2>
        <div class="tabla-caja">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Producto</th>
                        <th class="num">Solicitada</th>
                        <th class="num">Recibida</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($requisicion->detalles as $detalle)
                        <tr>
                            <td>{{ $detalle->producto->codigo }}</td>
                            <td>
                                {{ $detalle->producto->nombre }}
                                @if ($detalle->producto->trashed())
                                    <span class="etiqueta etiqueta-gris">En papelera</span>
                                @endif
                            </td>
                            <td class="num">{{ $detalle->cantidad_solicitada_texto }} {{ $detalle->producto->unidad_medida }}</td>
                            <td class="num">{{ $detalle->cantidad_recibida_texto }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if ($requisicion->estaPendiente())
        <form method="POST" action="{{ route('requisiciones.destroy', $requisicion->id) }}" style="margin-top: 16px;"
              onsubmit="return confirm('¿Eliminar esta requisición?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="boton boton-peligro">Eliminar requisición</button>
        </form>
    @endif
@endsection
