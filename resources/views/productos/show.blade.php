@extends('layouts.app')

@section('titulo', $producto->nombre)

@section('contenido')
    <div class="encabezado">
        <h1>{{ $producto->nombre }}</h1>
        <div class="acciones">
            <a href="{{ route('productos.index') }}" class="boton boton-sec">Volver</a>
            <a href="{{ route('productos.edit', $producto->id) }}" class="boton">Editar</a>
        </div>
    </div>

    <div class="tarjeta">
        <dl class="detalle">
            <div><dt>Código</dt><dd>{{ $producto->codigo }}</dd></div>
            <div><dt>Categoría</dt><dd>{{ $producto->categoria?->nombre }}</dd></div>
            <div><dt>Unidad de medida</dt><dd>{{ ucfirst($producto->unidad_medida) }}</dd></div>
            <div><dt>Precio de costo</dt><dd>L {{ number_format($producto->precio_costo, 2) }}</dd></div>
            <div><dt>Precio de venta</dt><dd>L {{ number_format($producto->precio_venta, 2) }}</dd></div>
            <div>
                <dt>Existencia actual</dt>
                <dd>
                    {{ $producto->existencia_texto }}
                    @if ($producto->existencia_baja)
                        <span class="etiqueta etiqueta-amarilla">Baja</span>
                    @endif
                </dd>
            </div>
            <div><dt>Existencia mínima</dt><dd>{{ $producto->existencia_minima_texto }}</dd></div>
            <div>
                <dt>Estado</dt>
                <dd>
                    <span class="etiqueta {{ $producto->estado === 'activo' ? 'etiqueta-verde' : 'etiqueta-gris' }}">{{ ucfirst($producto->estado) }}</span>
                </dd>
            </div>
        </dl>
    </div>

    <div class="tarjeta" style="margin-top: 16px;">
        <h2 style="margin-top: 0; font-size: 18px;">Historial de precios de venta</h2>

        @if ($producto->historialPrecios->isEmpty())
            <p class="vacio">El precio de venta no ha cambiado todavía.</p>
        @else
            <div class="tabla-caja">
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th class="num">Precio anterior</th>
                            <th class="num">Precio nuevo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($producto->historialPrecios as $cambio)
                            <tr>
                                <td>{{ $cambio->fecha->format('d/m/Y H:i') }}</td>
                                <td class="num">L {{ number_format($cambio->precio_anterior, 2) }}</td>
                                <td class="num">L {{ number_format($cambio->precio_nuevo, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
