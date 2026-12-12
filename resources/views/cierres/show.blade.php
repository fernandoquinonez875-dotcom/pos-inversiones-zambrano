@extends('layouts.app')

@section('titulo', 'Caja del '.$cierre->fecha->format('d/m/Y'))

@section('contenido')
    <div class="encabezado-pagina">
        <div class="titulo-con-estado">
            <h1>Caja del {{ $cierre->fecha->format('d/m/Y') }}</h1>
            <x-badge :estado="$cierre->estado" />
        </div>
        <div class="acciones">
            <x-boton :href="route('cierres.index')" variante="secundario">Volver</x-boton>
            @if ($cierre->estaAbierto())
                <form method="POST" action="{{ route('cierres.destroy', $cierre->id) }}"
                      data-confirmar="Eliminar cierre"
                      data-confirmar-mensaje="El cierre pasará a la papelera. Las facturas del día se conservarán."
                      data-confirmar-boton="Eliminar cierre"
                      data-confirmar-tipo="peligro">
                    @csrf
                    @method('DELETE')
                    <x-boton tipo="submit" variante="secundario" icono="eliminar" :carga="false">Eliminar</x-boton>
                </form>
            @endif
            <x-boton :href="route('cierres.edit', $cierre->id)" variante="secundario" icono="editar">Editar</x-boton>
            @if ($cierre->estaAbierto())
                <x-boton :href="route('cierres.cerrar.form', $cierre->id)">Cerrar caja</x-boton>
            @endif
        </div>
    </div>

    <p class="nota-obligatorios">
        @if ($resumen['en_vivo'])
            La caja está abierta. Estos totales corresponden a las facturas emitidas del día al cargar la página.
        @else
            La caja está cerrada. No se pueden hacer ventas ni cambios en las facturas de este día; solo se pueden corregir las observaciones del cierre.
        @endif
    </p>

    <div class="detalle-rejilla">
        <x-panel titulo="Datos de la caja">
            <dl class="datos">
                <div class="datos-completo">
                    <dt>Responsable</dt>
                    <dd>{{ $cierre->responsable }}</dd>
                </div>
                <div>
                    <dt>Fondo inicial</dt>
                    <dd class="num"><x-dinero :valor="$cierre->fondo_inicial" /></dd>
                </div>
                <div>
                    <dt>Ventas en efectivo</dt>
                    <dd class="num"><x-dinero :valor="$resumen['ventas_efectivo']" /></dd>
                </div>
                <div>
                    <dt>Ventas por transferencia</dt>
                    <dd class="num"><x-dinero :valor="$resumen['ventas_transferencia']" /></dd>
                    <dd class="secundario">Solo de referencia. No entran en caja.</dd>
                </div>
                <div>
                    <dt>Facturas emitidas</dt>
                    <dd class="num">{{ $resumen['facturas'] }}</dd>
                </div>
                @unless ($cierre->estaAbierto())
                    <div class="datos-completo">
                        <dt>Cerrada el</dt>
                        <dd>{{ $cierre->fecha_cierre?->format('d/m/Y H:i') ?? 'Sin fecha registrada' }}</dd>
                    </div>
                @endunless
                <div class="datos-completo">
                    <dt>Observaciones</dt>
                    <dd class="datos-texto">{{ $cierre->observaciones ?: 'Sin observaciones.' }}</dd>
                </div>
            </dl>
        </x-panel>

        <aside class="resumen-lateral" aria-label="Resumen de la caja">
            <div class="cifra">
                <p class="cifra-etiqueta">Efectivo esperado</p>
                <p @class(['cifra-valor', 'num', 'cifra-larga' => abs((float) $resumen['efectivo_esperado']) >= 1000000])><x-dinero :valor="$resumen['efectivo_esperado']" /></p>
                <p class="cifra-nota">Fondo inicial más ventas en efectivo.</p>
            </div>
            @if ($cierre->estaAbierto())
                <div class="cifra">
                    <p class="cifra-etiqueta">Conteo pendiente</p>
                    <p class="cifra-nota">El efectivo contado y la diferencia se registran al cerrar la caja.</p>
                </div>
            @else
                <div class="cifra">
                    <p class="cifra-etiqueta">Efectivo contado</p>
                    <p @class(['cifra-valor', 'num', 'cifra-larga' => abs((float) $cierre->efectivo_contado) >= 1000000])><x-dinero :valor="$cierre->efectivo_contado" /></p>
                    {{-- La línea marca lo esperado: a la izquierda falta, a la derecha sobra --}}
                    <x-barra :valor="$cierre->efectivo_contado" :maximo="$cierre->efectivo_esperado"
                             :marca="$cierre->efectivo_esperado"
                             :tono="['cuadrado' => 'verde', 'sobrante' => 'naranja', 'faltante' => 'rojo'][$cierre->tipo_diferencia] ?? 'azul'" />
                    <p class="cifra-nota">El esperado es <x-dinero :valor="$cierre->efectivo_esperado" />.</p>
                </div>
                <div class="cifra">
                    <p class="cifra-etiqueta">Diferencia</p>
                    <p @class(['cifra-valor', 'num', 'cifra-larga' => abs((float) $cierre->diferencia) >= 1000000])><x-dinero :valor="$cierre->diferencia" /></p>
                    <p class="cifra-nota"><x-badge :estado="$cierre->tipo_diferencia" /></p>
                    <p class="cifra-nota">Efectivo contado menos efectivo esperado.</p>
                </div>
            @endif
        </aside>
    </div>

    <x-panel :titulo="'Facturas del día ('.$facturas->count().')'" :sinRelleno="true">
        @if ($facturas->isEmpty())
            <x-estado-vacio titulo="No hay facturas en esta fecha" descripcion="Las facturas de este día aparecerán aquí." />
        @else
            <x-tabla etiqueta="Facturas del día">
                <thead>
                    <tr>
                        <th scope="col">Número</th>
                        <th scope="col">Hora</th>
                        <th scope="col" class="col-flexible">Cliente</th>
                        <th scope="col">Pago</th>
                        <th scope="col" class="num">Total</th>
                        <th scope="col">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($facturas as $factura)
                        <tr>
                            <td><a href="{{ route('facturas.show', $factura->id) }}" class="enlace-fila">{{ $factura->numero_factura }}</a></td>
                            <td class="secundario">{{ $factura->fecha->format('H:i') }}</td>
                            <td class="col-flexible"><span class="recortar">{{ $factura->cliente }}</span></td>
                            <td>{{ ucfirst($factura->metodo_pago) }}</td>
                            <td class="num"><x-dinero :valor="$factura->total" /></td>
                            <td><x-badge :estado="$factura->estado" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </x-tabla>
            <div class="tabla-pie">Las facturas anuladas no cuentan en los totales.</div>
        @endif
    </x-panel>
@endsection
