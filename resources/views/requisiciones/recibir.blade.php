@extends('layouts.app')

@section('titulo', 'Recibir requisición')

@section('contenido')
    <div class="encabezado-pagina">
        <div class="titulo-con-estado">
            <h1>Recibir requisición {{ $requisicion->numero_requisicion }}</h1>
            <x-badge :estado="$requisicion->estado" />
        </div>
    </div>

    <x-panel>
        <form method="POST" action="{{ route('requisiciones.recibir', $requisicion->id) }}" id="form-recibir" novalidate
              data-confirmar="Confirmar la recepción"
              data-confirmar-mensaje="La existencia de los productos subirá según estas cantidades. Después ya no se podrá cambiar."
              data-confirmar-boton="Confirmar recepción"
              data-confirmar-tipo="principal">
            @csrf

            <div class="lineas-cabecera">
                <h2>¿Cuánto llegó de cada producto?</h2>
                <p>
                    Cada cantidad empieza con lo solicitado. Si llegó menos, escribe lo que llegó (puede ser 0);
                    no puede ser más de lo solicitado.
                </p>
            </div>

            <div class="lineas-contenedor lineas-requisicion">
                <table class="tabla tabla-editable">
                    <thead>
                        <tr>
                            <th scope="col">Código</th>
                            <th scope="col" class="col-flexible">Producto</th>
                            <th scope="col" class="num">Solicitada</th>
                            <th scope="col" class="col-cantidad">Cantidad recibida</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requisicion->detalles as $detalle)
                            @php($unidad = $detalle->producto->unidad_medida)
                            <tr>
                                <td class="secundario celda-texto"><span class="recortar recortar-codigo">{{ $detalle->producto->codigo }}</span></td>
                                <td class="col-flexible celda-texto"><span class="recortar">{{ $detalle->producto->nombre }}</span></td>
                                <td class="num celda-texto">
                                    <x-cantidad :valor="$detalle->cantidad_solicitada" />
                                    <span class="secundario"><x-unidad :unidad="$unidad" :cantidad="$detalle->cantidad_solicitada" /></span>
                                </td>
                                <td class="col-cantidad">
                                    {{-- Las líneas se identifican por su id --}}
                                    <input type="hidden" name="detalles[{{ $detalle->id }}][id]" value="{{ $detalle->id }}">
                                    <x-campo :etiqueta="'Cantidad recibida de '.$detalle->producto->nombre" :etiquetaOculta="true"
                                             nombre="detalles[{{ $detalle->id }}][cantidad_recibida]" id="recibida-{{ $detalle->id }}">
                                        <div class="control-sufijo">
                                            <input type="number" id="recibida-{{ $detalle->id }}" name="detalles[{{ $detalle->id }}][cantidad_recibida]"
                                                   step="0.01" min="0" max="{{ $detalle->cantidad_solicitada_texto }}" inputmode="decimal" required
                                                   value="{{ old("detalles.{$detalle->id}.cantidad_recibida", $detalle->cantidad_solicitada_texto) }}">
                                            <span class="sufijo" aria-hidden="true"><x-unidad :unidad="$unidad" :cantidad="2" /></span>
                                        </div>
                                    </x-campo>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="formulario-acciones">
                <x-boton :href="route('requisiciones.show', $requisicion->id)" variante="secundario">Volver sin recibir</x-boton>
                <x-boton tipo="submit" icono="check" :carga="false">Confirmar recepción</x-boton>
            </div>
        </form>
    </x-panel>
@endsection
