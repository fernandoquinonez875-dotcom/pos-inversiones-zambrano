@extends('layouts.app')

@section('titulo', 'Recibir requisición')

@section('contenido')
    <div class="encabezado">
        <h1>Recibir requisición {{ $requisicion->numero_requisicion }}</h1>
        <a href="{{ route('requisiciones.show', $requisicion->id) }}" class="boton boton-sec">Volver</a>
    </div>

    <div class="tarjeta">
        <p style="margin-top: 0;">
            Escriba lo que realmente llegó de cada producto. Puede ser menos de lo solicitado (entrega parcial),
            pero no más. La existencia aumentará según estas cantidades.
        </p>

        <form method="POST" action="{{ route('requisiciones.recibir', $requisicion->id) }}"
              onsubmit="return confirm('¿Confirmar la recepción? La existencia se actualizará y ya no se podrá cambiar.');">
            @csrf

            <div class="tabla-caja">
                <table class="tabla-lineas">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th class="num">Solicitada</th>
                            <th>Cantidad recibida</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requisicion->detalles as $detalle)
                            {{-- Las líneas se identifican por su id --}}
                            <tr>
                                <td>{{ $detalle->producto->codigo }} - {{ $detalle->producto->nombre }}</td>
                                <td class="num">{{ $detalle->cantidad_solicitada_texto }} {{ $detalle->producto->unidad_medida }}</td>
                                <td>
                                    <input type="hidden" name="detalles[{{ $detalle->id }}][id]" value="{{ $detalle->id }}">
                                    <input type="number" name="detalles[{{ $detalle->id }}][cantidad_recibida]" step="0.01" min="0"
                                           max="{{ $detalle->cantidad_solicitada }}"
                                           value="{{ old("detalles.{$detalle->id}.cantidad_recibida", $detalle->cantidad_solicitada) }}" required>
                                    @if ($errors->has("detalles.{$detalle->id}.cantidad_recibida"))
                                        <div class="error-campo">{{ $errors->first("detalles.{$detalle->id}.cantidad_recibida") }}</div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="acciones" style="margin-top: 20px;">
                <button type="submit" class="boton boton-ok">Confirmar recepción</button>
                <a href="{{ route('requisiciones.show', $requisicion->id) }}" class="boton boton-sec">Volver sin recibir</a>
            </div>
        </form>
    </div>
@endsection
