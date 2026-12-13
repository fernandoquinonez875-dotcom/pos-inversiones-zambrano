@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    @php
        $cajaEnPapelera = $caja?->trashed() ?? false;
        $cajaAbierta = $caja && ! $cajaEnPapelera && $caja->estaAbierto();
        $saludo = match (true) {
            (int) $fecha->format('G') < 12 => 'Buenos días',
            (int) $fecha->format('G') < 18 => 'Buenas tardes',
            default => 'Buenas noches',
        };
        $totalPagos = $pagos['total'];
        $circunferenciaDona = 301.59;
        $arcoEfectivo = $totalPagos > 0 ? $circunferenciaDona * $pagos['efectivo'] / $totalPagos : 0;
        $arcoTransferencia = $totalPagos > 0 ? $circunferenciaDona * $pagos['transferencia'] / $totalPagos : 0;
        $porcentajeEfectivo = $totalPagos > 0 ? $pagos['efectivo'] / $totalPagos * 100 : 0;
        $porcentajeTransferencia = $totalPagos > 0 ? $pagos['transferencia'] / $totalPagos * 100 : 0;
        $maxVentasSemana = collect($ventasSemana)->max('total') ?? 0;
        $ventasAyer = $ventasSemana[count($ventasSemana) - 2]['total'] ?? 0;
        $variacionVentas = $ventasAyer > 0
            ? (($ventas['total'] - $ventasAyer) / $ventasAyer) * 100
            : null;
        $ventasValorLargo = strlen(number_format($ventas['total'], 2, '.', ',')) >= 15;
    @endphp

    <div class="encabezado-pagina">
        <div>
            <h1>Inicio</h1>
            <p class="encabezado-nota"><time datetime="{{ $fecha->toDateString() }}">{{ $fecha->format('d/m/Y') }}</time></p>
        </div>
    </div>

    <div class="inicio-dashboard">
        <section class="inicio-bienvenida" aria-labelledby="inicio-saludo">
            <div class="inicio-bienvenida-persona">
                <img src="{{ asset('img/avatar-administradora.svg') }}" width="64" height="64" alt="">
                <div>
                    <h2 id="inicio-saludo">{{ $saludo }}, {{ auth()->user()->name }}</h2>
                    <p>Resumen del negocio al {{ $fecha->locale('es')->translatedFormat('l d \d\e F \d\e Y') }}</p>
                </div>
            </div>
            <div class="inicio-estado-caja">
                <span>Estado de caja</span>
                @if ($cajaEnPapelera)
                    <x-badge estado="cerrado" texto="No disponible" />
                @elseif (! $caja)
                    <x-badge estado="cerrado" texto="Sin abrir" />
                @elseif ($cajaAbierta)
                    <x-badge estado="abierto" texto="Abierta" />
                @else
                    <x-badge estado="cerrado" texto="Cerrada" />
                @endif
            </div>
        </section>

        <section class="inicio-indicadores" aria-label="Indicadores de hoy">
            <a class="inicio-indicador" href="{{ route('facturas.index', ['fecha_desde' => $fecha->toDateString(), 'fecha_hasta' => $fecha->toDateString(), 'estado' => 'emitida']) }}">
                <span class="inicio-indicador-etiqueta">Ventas de hoy</span>
                <strong class="inicio-indicador-valor num{{ $ventasValorLargo ? ' inicio-indicador-valor-largo' : '' }}" data-conteo data-formato="dinero" data-valor="{{ number_format($ventas['total'], 2, '.', '') }}"><x-dinero :valor="$ventas['total']" /></strong>
                <span class="inicio-indicador-comparacion{{ $variacionVentas === null ? ' sin-base' : ($variacionVentas >= 0 ? ' subio' : ' bajo') }}">
                    @if ($variacionVentas === null)
                        {{ $ventasAyer > 0 ? 'Sin base de comparación' : 'Ayer no hubo ventas' }}
                    @elseif ($variacionVentas > 0)
                        Aumentó {{ number_format($variacionVentas, 1) }} % frente a ayer
                    @elseif ($variacionVentas < 0)
                        Bajó {{ number_format(abs($variacionVentas), 1) }} % frente a ayer
                    @else
                        Igual que ayer
                    @endif
                </span>
            </a>
            <a class="inicio-indicador" href="{{ route('facturas.index', ['fecha_desde' => $fecha->toDateString(), 'fecha_hasta' => $fecha->toDateString()]) }}">
                <span class="inicio-indicador-etiqueta">Facturas emitidas</span>
                <strong class="inicio-indicador-valor num" data-conteo data-formato="entero" data-valor="{{ $ventas['facturas'] }}">{{ number_format($ventas['facturas']) }}</strong>
                <span class="inicio-indicador-nota">Durante el día</span>
            </a>
            <a class="inicio-indicador" href="{{ route('compras.index', ['estado' => 'pendiente']) }}">
                <span class="inicio-indicador-etiqueta">Compras pendientes</span>
                <strong class="inicio-indicador-valor num" data-conteo data-formato="entero" data-valor="{{ $contadoresMenu['compras'] }}">{{ number_format($contadoresMenu['compras']) }}</strong>
                <span class="inicio-indicador-nota">Requieren seguimiento</span>
            </a>
            <a class="inicio-indicador" href="{{ route('productos.index', ['existencia_baja' => 1]) }}">
                <span class="inicio-indicador-etiqueta">Alertas de inventario</span>
                <strong class="inicio-indicador-valor num" data-conteo data-formato="entero" data-valor="{{ $contadoresMenu['productos'] }}">{{ number_format($contadoresMenu['productos']) }}</strong>
                <span class="inicio-indicador-nota">En mínimo o agotados</span>
            </a>
        </section>

        <section class="inicio-graficas" aria-label="Ventas y métodos de pago">
            <x-panel titulo="Ventas de los últimos 7 días" class="inicio-grafica">
                @if ($maxVentasSemana <= 0)
                    <x-estado-vacio titulo="No hay ventas emitidas en los últimos 7 días" mensaje="Cuando se emitan facturas, el resumen diario aparecerá aquí." icono="facturacion" />
                @else
                    <figure class="inicio-barras">
                        <svg viewBox="0 0 760 240" role="img" aria-labelledby="inicio-barras-titulo inicio-barras-descripcion">
                            <title id="inicio-barras-titulo">Ventas por día</title>
                            <desc id="inicio-barras-descripcion">Importe facturado cada día. Las barras tienen el total exacto al pasar el cursor y hoy está resaltado.</desc>
                            @foreach ([1, 0.5, 0] as $proporcion)
                                @php
                                    $yGuia = 34 + (1 - $proporcion) * 150;
                                    $valorGuia = $maxVentasSemana * $proporcion;
                                @endphp
                                <line x1="140" y1="{{ $yGuia }}" x2="736" y2="{{ $yGuia }}" class="inicio-barras-guia" />
                                <text class="inicio-barras-escala" x="130" y="{{ $yGuia + 4 }}" text-anchor="end">L. {{ number_format($valorGuia, 0) }}</text>
                            @endforeach
                            @foreach ($ventasSemana as $indice => $dia)
                                @php
                                    $alto = max(2, ($dia['total'] / $maxVentasSemana) * 150);
                                    $y = 184 - $alto;
                                    $x = 154 + $indice * 80;
                                    $centro = $x + 21;
                                @endphp
                                <rect class="inicio-barra{{ $dia['esHoy'] ? ' inicio-barra-hoy' : '' }}{{ $dia['total'] <= 0 ? ' inicio-barra-sin-ventas' : '' }}" x="{{ $x }}" y="{{ $y }}" width="42" height="{{ $alto }}" rx="5">
                                    <title>{{ \Illuminate\Support\Carbon::parse($dia['fecha'])->locale('es')->translatedFormat('l d/m') }}: L. {{ number_format($dia['total'], 2) }}. {{ $dia['facturas'] }} {{ $dia['facturas'] === 1 ? 'factura emitida' : 'facturas emitidas' }}</title>
                                </rect>
                                @if ($dia['total'] <= 0)
                                    <text class="inicio-barras-cero" x="{{ $centro }}" y="174" text-anchor="middle">L. 0</text>
                                @endif
                                <text class="inicio-barras-etiqueta{{ $dia['esHoy'] ? ' inicio-barras-etiqueta-hoy' : '' }}" x="{{ $centro }}" y="218" text-anchor="middle">{{ $dia['etiqueta'] }}</text>
                            @endforeach
                        </svg>
                        <figcaption class="solo-lector">
                            @foreach ($ventasSemana as $dia)
                                {{ $dia['etiqueta'] }} {{ \Illuminate\Support\Carbon::parse($dia['fecha'])->format('d/m') }}: <x-dinero :valor="$dia['total']" />.
                            @endforeach
                        </figcaption>
                    </figure>
                @endif
            </x-panel>

            <x-panel titulo="Ventas por método de pago" class="inicio-pagos">
                <x-slot:acciones>
                    <form class="inicio-filtro-mes" method="get" action="{{ route('inicio') }}">
                        <label for="mes-pagos">Consultar mes</label>
                        <input id="mes-pagos" name="mes" type="month" value="{{ $mesPagos ?? '' }}" aria-describedby="ayuda-mes-pagos">
                        <x-boton tipo="submit" variante="secundario" peq>Ver</x-boton>
                        <span id="ayuda-mes-pagos" class="inicio-ayuda-mes">Deja vacío para ver solo hoy.</span>
                    </form>
                </x-slot:acciones>

                @if ($totalPagos <= 0)
                    <x-estado-vacio titulo="Sin ventas para este período" :mensaje="$mesPagos ? 'No hay facturas emitidas en el mes seleccionado.' : 'Todavía no se han emitido facturas hoy.'" icono="facturacion" />
                @else
                    @php
                        $periodoPagos = $mesPagos
                            ? \Illuminate\Support\Carbon::parse($mesPagos.'-01')->locale('es')->translatedFormat('F Y')
                            : 'Hoy';
                    @endphp
                    <div class="inicio-dona-contenido">
                        <div class="inicio-dona" role="img" aria-label="Distribución de pagos para {{ $periodoPagos }}">
                            <svg viewBox="0 0 160 160" aria-hidden="true">
                                <circle class="inicio-dona-fondo" cx="80" cy="80" r="48" />
                                <g transform="rotate(-90 80 80)">
                                    @if ($pagos['efectivo'] > 0)
                                        <circle class="inicio-dona-efectivo" cx="80" cy="80" r="48" stroke-dasharray="{{ $arcoEfectivo }} {{ $circunferenciaDona }}">
                                            <title>Efectivo: L. {{ number_format($pagos['efectivo'], 2) }} ({{ number_format($porcentajeEfectivo, 1) }} %)</title>
                                        </circle>
                                    @endif
                                    @if ($pagos['transferencia'] > 0)
                                        <circle class="inicio-dona-transferencia" cx="80" cy="80" r="48" stroke-dasharray="{{ $arcoTransferencia }} {{ $circunferenciaDona }}" stroke-dashoffset="-{{ $arcoEfectivo }}">
                                            <title>Transferencia: L. {{ number_format($pagos['transferencia'], 2) }} ({{ number_format($porcentajeTransferencia, 1) }} %)</title>
                                        </circle>
                                    @endif
                                </g>
                            </svg>
                            <div class="inicio-dona-centro">
                                <span>{{ $periodoPagos }}</span>
                                <strong>{{ number_format($pagos['facturas']) }}</strong>
                                <small>{{ $pagos['facturas'] === 1 ? 'factura' : 'facturas' }}</small>
                            </div>
                        </div>
                        <ul class="inicio-leyenda-pagos">
                            <li>
                                <span class="inicio-leyenda-marca inicio-leyenda-efectivo" aria-hidden="true"></span>
                                <span>Efectivo</span>
                                <strong class="num"><x-dinero :valor="$pagos['efectivo']" /></strong>
                                <small>{{ number_format($porcentajeEfectivo, 1) }} %</small>
                            </li>
                            <li>
                                <span class="inicio-leyenda-marca inicio-leyenda-transferencia" aria-hidden="true"></span>
                                <span>Transferencia</span>
                                <strong class="num"><x-dinero :valor="$pagos['transferencia']" /></strong>
                                <small>{{ number_format($porcentajeTransferencia, 1) }} %</small>
                            </li>
                            <li class="inicio-leyenda-total">
                                <span>Total de {{ $pagos['facturas'] }} {{ $pagos['facturas'] === 1 ? 'factura' : 'facturas' }}</span>
                                <strong class="num"><x-dinero :valor="$totalPagos" /></strong>
                            </li>
                        </ul>
                    </div>
                @endif
            </x-panel>
        </section>

        <section class="inicio-supervision" aria-label="Supervisión de caja y atención requerida">
            <x-panel titulo="Resumen de caja" class="inicio-caja">
                @if (! $caja || $cajaEnPapelera)
                    <div class="inicio-caja-vacia">
                        <x-badge estado="cerrado" texto="{{ $cajaEnPapelera ? 'No disponible' : 'Sin abrir hoy' }}" />
                        <p>No hay una apertura de caja disponible para esta fecha.</p>
                    </div>
                @else
                    @php
                        $ingresosDelDia = $cajaAbierta
                            ? $ventas['total']
                            : (float) $caja->total_efectivo + (float) $caja->total_transferencias;
                    @endphp
                    <dl class="inicio-caja-datos">
                        <div>
                            <dt>Responsable</dt>
                            <dd>{{ $caja->responsable }}</dd>
                        </div>
                        <div>
                            <dt>Última apertura</dt>
                            <dd>{{ $caja->created_at?->format('d/m/Y H:i') ?? 'No disponible' }}</dd>
                        </div>
                        <div>
                            <dt>Saldo inicial</dt>
                            <dd class="num"><x-dinero :valor="$caja->fondo_inicial" /></dd>
                        </div>
                        <div>
                            <dt>Ingresos del día</dt>
                            <dd class="num"><x-dinero :valor="$ingresosDelDia" /></dd>
                        </div>
                        @if ($cajaAbierta)
                            <div>
                                <dt>Efectivo esperado</dt>
                                <dd class="num"><x-dinero :valor="(float) $caja->fondo_inicial + (float) $ventas['efectivo']" /></dd>
                            </div>
                        @else
                            <div>
                                <dt>Último cierre</dt>
                                <dd>{{ $caja->fecha_cierre?->format('d/m/Y H:i') ?? 'No disponible' }}</dd>
                            </div>
                            <div class="inicio-caja-diferencia">
                                <dt>Diferencia</dt>
                                <dd>
                                    @if ($caja->diferencia !== null)
                                        <span class="num"><x-dinero :valor="$caja->diferencia" /></span>
                                        <x-badge :estado="$caja->tipo_diferencia" />
                                    @else
                                        <span class="secundario">No registrada</span>
                                    @endif
                                </dd>
                            </div>
                        @endif
                    </dl>
                    @if ($cajaAbierta)
                        <p class="inicio-caja-nota">El efectivo esperado suma el saldo inicial y las ventas en efectivo; las transferencias no se incluyen.</p>
                    @endif
                @endif
            </x-panel>

            <aside class="inicio-atencion" aria-labelledby="inicio-atencion-titulo">
                <header class="inicio-panel-lateral-cabecera">
                    <div>
                        <h2 id="inicio-atencion-titulo">Atención requerida</h2>
                        <p>Situaciones que necesitan seguimiento</p>
                    </div>
                </header>

                <ul class="inicio-alertas">
                    <li>
                        <div>
                            <strong>Inventario bajo o agotado</strong>
                            <span>Productos en mínimo o sin existencias</span>
                        </div>
                        <strong class="inicio-alerta-cantidad num">{{ number_format($contadoresMenu['productos']) }}</strong>
                        <x-badge :estado="$contadoresMenu['productos'] > 0 ? 'baja' : 'activo'" :texto="$contadoresMenu['productos'] > 0 ? 'Revisar' : 'Al día'" />
                        <a href="{{ route('productos.index', ['existencia_baja' => 1]) }}">Ver</a>
                    </li>
                    <li>
                        <div>
                            <strong>Compras pendientes</strong>
                            <span>Documentos por recibir</span>
                        </div>
                        <strong class="inicio-alerta-cantidad num">{{ number_format($contadoresMenu['compras']) }}</strong>
                        <x-badge :estado="$contadoresMenu['compras'] > 0 ? 'pendiente' : 'activo'" :texto="$contadoresMenu['compras'] > 0 ? 'Pendiente' : 'Al día'" />
                        <a href="{{ route('compras.index', ['estado' => 'pendiente']) }}">Ver</a>
                    </li>
                    <li>
                        <div>
                            <strong>Requisiciones pendientes</strong>
                            <span>Solicitudes por atender</span>
                        </div>
                        <strong class="inicio-alerta-cantidad num">{{ number_format($contadoresMenu['requisiciones']) }}</strong>
                        <x-badge :estado="$contadoresMenu['requisiciones'] > 0 ? 'pendiente' : 'activo'" :texto="$contadoresMenu['requisiciones'] > 0 ? 'Pendiente' : 'Al día'" />
                        <a href="{{ route('requisiciones.index', ['estado' => 'pendiente']) }}">Ver</a>
                    </li>
                </ul>

                <div class="inicio-existencias">
                    <h3>Productos por revisar</h3>
                    <p class="inicio-existencias-nota">Hasta cinco productos con menor existencia.</p>
                    @if ($productosAgotandose->isEmpty())
                        <p class="inicio-agotandose-vacio">No hay productos en mínimo o agotados.</p>
                    @else
                        <ul class="inicio-productos-bajos">
                            @foreach ($productosAgotandose as $producto)
                                <li>
                                    <a href="{{ route('productos.show', $producto->id) }}">
                                        <span class="inicio-producto-identidad">
                                            <span class="inicio-producto-codigo">{{ $producto->codigo }}</span>
                                            <strong data-tooltip="{{ $producto->nombre }}" title="{{ $producto->nombre }}">{{ $producto->nombre }}</strong>
                                        </span>
                                        <span class="inicio-producto-existencia">
                                            <span class="num"><x-cantidad :valor="$producto->existencia_actual" /></span>
                                            <x-unidad :unidad="$producto->unidad_medida" :cantidad="$producto->existencia_actual" />
                                            <x-badge :estado="(float) $producto->existencia_actual <= 0 ? 'agotado' : 'baja'" :texto="(float) $producto->existencia_actual <= 0 ? 'Agotado' : 'Bajo mínimo'" />
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </aside>
        </section>

        <x-panel titulo="Últimas facturas" :sinRelleno="true" class="inicio-facturas">
            <x-slot:acciones>
                <x-boton :href="route('facturas.index')" variante="fantasma" peq>Ver todas</x-boton>
            </x-slot:acciones>
            @if ($ultimasFacturas->isEmpty())
                <x-estado-vacio titulo="Todavía no hay facturas" mensaje="Las facturas emitidas aparecerán aquí con su fecha, total y estado." icono="facturacion" />
            @else
                <x-tabla etiqueta="Últimas facturas">
                    <thead>
                        <tr>
                            <th scope="col">Número</th>
                            <th scope="col">Fecha y hora</th>
                            <th scope="col" class="col-flexible">Cliente</th>
                            <th scope="col">Pago</th>
                            <th scope="col" class="num">Total</th>
                            <th scope="col">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ultimasFacturas as $factura)
                            <tr>
                                <td><a href="{{ route('facturas.show', $factura->id) }}" class="recortar recortar-codigo enlace-fila">{{ $factura->numero_factura }}</a></td>
                                <td class="fecha-hora"><time datetime="{{ $factura->fecha->toIso8601String() }}">{{ $factura->fecha->format('d/m/Y') }} <span class="secundario">{{ $factura->fecha->format('H:i') }}</span></time></td>
                                <td class="col-flexible"><span class="recortar" data-tooltip="{{ $factura->cliente ?: 'Consumidor final' }}" title="{{ $factura->cliente ?: 'Consumidor final' }}">{{ $factura->cliente ?: 'Consumidor final' }}</span></td>
                                <td>{{ $factura->metodo_pago === 'efectivo' ? 'Efectivo' : 'Transferencia' }}</td>
                                <td class="num"><x-dinero :valor="$factura->total" /></td>
                                <td><x-badge :estado="$factura->estado" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-tabla>
            @endif
        </x-panel>
    </div>
@endsection
