@extends('layouts.app')

@section('titulo', $producto->nombre)

@php
    // Unidad con plural para leer la existencia como frase: "47 unidades", "1 libra"
    $plurales = ['unidad' => 'unidades', 'libra' => 'libras', 'caja' => 'cajas'];
    $unidadDe = fn ($cantidad) => (float) $cantidad == 1
        ? $producto->unidad_medida
        : ($plurales[$producto->unidad_medida] ?? $producto->unidad_medida);
    // Cifras de millones: se muestran más pequeñas para que quepan en una línea
    $precioLargo = (float) $producto->precio_venta >= 1000000;
    $existenciaLarga = (float) $producto->existencia_actual >= 100000;
@endphp

@section('contenido')
    <div class="encabezado-pagina">
        <div class="titulo-con-estado">
            <h1>{{ $producto->nombre }}</h1>
            <x-badge :estado="$producto->estado" />
        </div>
        <div class="acciones">
            <form method="POST" action="{{ route('productos.destroy', $producto->id) }}"
                  data-confirmar="Eliminar producto"
                  data-confirmar-mensaje="«{{ $producto->nombre }}» pasará a la papelera. Si tiene ventas, quedará desactivado en lugar de eliminarse."
                  data-confirmar-boton="Eliminar producto">
                @csrf
                @method('DELETE')
                <x-boton tipo="submit" variante="secundario" icono="eliminar" :carga="false">Eliminar</x-boton>
            </form>
            <x-boton :href="route('productos.edit', $producto->id)" icono="editar">Editar</x-boton>
        </div>
    </div>

    <div class="detalle-rejilla">
        <x-panel titulo="Datos del producto">
            <dl class="datos">
                <div>
                    <dt>Código</dt>
                    <dd>{{ $producto->codigo }}</dd>
                </div>
                <div>
                    <dt>Categoría</dt>
                    <dd>{{ $producto->categoria?->nombre ?? 'Sin categoría' }}</dd>
                </div>
                <div>
                    <dt>Unidad de medida</dt>
                    <dd>{{ ucfirst($producto->unidad_medida) }}</dd>
                </div>
                <div>
                    <dt>Estado</dt>
                    <dd>{{ $producto->estado === 'activo' ? 'Activo: aparece al hacer una factura' : 'Inactivo: no aparece al hacer una factura' }}</dd>
                </div>
                <div>
                    <dt>Precio de costo</dt>
                    <dd class="num"><x-dinero :valor="$producto->precio_costo" /></dd>
                </div>
                <div>
                    <dt>Existencia mínima</dt>
                    <dd class="num"><x-cantidad :valor="$producto->existencia_minima" /> {{ $unidadDe($producto->existencia_minima) }}</dd>
                </div>
            </dl>
        </x-panel>

        {{-- Las dos cifras que más se consultan: a cuánto se vende y cuánto queda --}}
        <aside class="resumen-lateral" aria-label="Precio y existencia">
            <div class="cifra">
                <p class="cifra-etiqueta">Precio de venta</p>
                <p @class(['cifra-valor', 'num', 'cifra-larga' => $precioLargo])><x-dinero :valor="$producto->precio_venta" /></p>
            </div>
            <div class="cifra">
                <p class="cifra-etiqueta">Existencia actual</p>
                <p @class(['cifra-valor', 'num', 'cifra-larga' => $existenciaLarga])>
                    <x-cantidad :valor="$producto->existencia_actual" />
                    <span class="cifra-unidad">{{ $unidadDe($producto->existencia_actual) }}</span>
                </p>
                @if ($producto->existencia_minima > 0)
                    {{-- La línea marca el mínimo: se ve de un vistazo qué tan lejos está la existencia --}}
                    <x-barra :valor="$producto->existencia_actual" :maximo="$producto->existencia_minima * 2"
                             :marca="$producto->existencia_minima"
                             :tono="$producto->existencia_baja ? 'naranja' : 'azul'" />
                @endif
                @if ($producto->existencia_baja)
                    <p class="cifra-nota">
                        <x-badge estado="baja" texto="Existencia baja" />
                        <span>El mínimo es <x-cantidad :valor="$producto->existencia_minima" />.</span>
                    </p>
                @else
                    <p class="cifra-nota">El mínimo es <x-cantidad :valor="$producto->existencia_minima" />.</p>
                @endif
            </div>
        </aside>
    </div>

    <x-panel titulo="Historial de precios de venta" :sinRelleno="true" class="panel-historial">
        @if ($producto->historialPrecios->isEmpty())
            <x-estado-vacio icono="info" titulo="El precio de venta no ha cambiado"
                            mensaje="Cuando se cambie al editar el producto, el cambio aparecerá aquí con su fecha." />
        @else
            <x-tabla etiqueta="Historial de precios de venta">
                <thead>
                    <tr>
                        <th scope="col">Fecha</th>
                        <th scope="col" class="num">Precio anterior</th>
                        <th scope="col" class="num">Precio nuevo</th>
                        <th scope="col" class="num">Diferencia</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($producto->historialPrecios as $cambio)
                        <tr>
                            <td>{{ $cambio->fecha->format('d/m/Y H:i') }}</td>
                            <td class="num"><x-dinero :valor="$cambio->precio_anterior" /></td>
                            <td class="num"><x-dinero :valor="$cambio->precio_nuevo" /></td>
                            <td class="num secundario">
                                <x-dinero :valor="(float) $cambio->precio_nuevo - (float) $cambio->precio_anterior" :signo="true" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-tabla>
        @endif
    </x-panel>
@endsection
