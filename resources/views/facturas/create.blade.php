@extends('layouts.app')

@section('titulo', 'Nueva factura')

@php
    // Catálogo para la búsqueda: solo productos activos con existencia (los manda el controlador)
    $plurales = ['unidad' => 'unidades', 'libra' => 'libras', 'caja' => 'cajas'];
    $catalogo = $productos->map(fn ($producto) => [
        'id' => $producto->id,
        'codigo' => $producto->codigo,
        'nombre' => $producto->nombre,
        'unidad' => $producto->unidad_medida,
        'unidades' => $plurales[$producto->unidad_medida] ?? $producto->unidad_medida,
        'precio' => (float) $producto->precio_venta,
        'existencia' => (float) $producto->existencia_actual,
    ])->values();
    $porId = $catalogo->keyBy('id');

    // Si el servidor rechazó la factura, el ticket se rearma con lo que se había escrito
    $lineas = collect(old('detalles', []))->filter(fn ($linea) => is_array($linea));
    $siguiente = $lineas->keys()->map(fn ($clave) => (int) $clave)->max() + 1;
    $metodo = old('metodo_pago', 'efectivo');
@endphp

@section('contenido')
    <form method="POST" action="{{ route('facturas.store') }}" class="venta" id="form-venta" novalidate data-venta>
        @csrf

        {{-- Izquierda: buscar y agregar productos --}}
        <section class="panel venta-busqueda" aria-labelledby="venta-titulo">
            <div class="venta-busqueda-cabecera">
                <h1 id="venta-titulo">Nueva factura</h1>

                <div class="campo">
                    <label for="buscar-producto" class="campo-etiqueta">Buscar producto</label>
                    <div class="control-icono">
                        <x-icono nombre="buscar" :tamano="18" />
                        <input type="search" id="buscar-producto" placeholder="Código o nombre" autocomplete="off" spellcheck="false"
                               role="combobox" aria-autocomplete="list" aria-expanded="true" aria-controls="venta-resultados"
                               aria-describedby="buscar-ayuda" data-buscar>
                    </div>
                    <p class="campo-ayuda" id="buscar-ayuda">
                        Flechas para elegir, Enter para agregar. En la cantidad, Enter vuelve a la búsqueda.
                    </p>
                </div>
            </div>

            <ul class="venta-resultados" id="venta-resultados" role="listbox" aria-label="Productos encontrados" data-resultados></ul>
            <p class="venta-resultados-pie" data-resultados-pie></p>

            @if ($catalogo->isEmpty())
                <x-estado-vacio titulo="No hay productos para vender"
                                mensaje="Solo se venden productos activos con existencia. Registra una compra o una requisición para reponer.">
                    <x-boton :href="route('productos.index')" variante="secundario">Ir a productos</x-boton>
                </x-estado-vacio>
            @endif

            <noscript>
                <p class="venta-sin-js">Para vender hace falta tener JavaScript activado en el navegador.</p>
            </noscript>
        </section>

        {{-- Derecha: el ticket --}}
        <aside class="ticket" aria-labelledby="ticket-titulo">
            <header class="ticket-cabecera">
                <h2 id="ticket-titulo">Ticket</h2>
                <span class="ticket-cuenta" data-cuenta>
                    {{ $lineas->count() === 1 ? '1 producto' : $lineas->count().' productos' }}
                </span>
            </header>

            @error('detalles')
                <p class="campo-error ticket-error-general" role="alert">
                    <x-icono nombre="error" :tamano="16" />
                    <span>{{ $message }}</span>
                </p>
            @enderror

            <div class="ticket-cuerpo" data-ticket-cuerpo>
                <ol class="ticket-lineas" aria-label="Productos del ticket" data-lineas>
                    @foreach ($lineas as $clave => $linea)
                        @include('facturas._linea', [
                            'i' => $clave,
                            'productoId' => $linea['producto_id'] ?? '',
                            'producto' => $porId->get((int) ($linea['producto_id'] ?? 0)),
                            'cantidad' => $linea['cantidad'] ?? '',
                        ])
                    @endforeach
                </ol>

                <p class="ticket-vacio" data-ticket-vacio @if ($lineas->isNotEmpty()) hidden @endif>
                    Busca un producto y presiona Enter para agregarlo.
                </p>
            </div>

            <template data-plantilla-linea>
                @include('facturas._linea', ['i' => '__I__', 'productoId' => '', 'producto' => null, 'cantidad' => '1'])
            </template>

            <div class="ticket-pie">
                <x-campo etiqueta="Cliente" nombre="cliente">
                    <input type="text" id="cliente" name="cliente" maxlength="150" value="{{ old('cliente') }}"
                           placeholder="Consumidor final" autocomplete="off">
                </x-campo>

                <fieldset class="metodo-pago">
                    <legend class="campo-etiqueta">Método de pago</legend>
                    <div class="metodo-opciones">
                        <label class="metodo-opcion">
                            <input type="radio" name="metodo_pago" value="efectivo" @checked($metodo !== 'transferencia')>
                            <span>Efectivo</span>
                        </label>
                        <label class="metodo-opcion">
                            <input type="radio" name="metodo_pago" value="transferencia" @checked($metodo === 'transferencia')>
                            <span>Transferencia</span>
                        </label>
                    </div>
                    @error('metodo_pago')
                        <p class="campo-error"><x-icono nombre="error" :tamano="16" /><span>{{ $message }}</span></p>
                    @enderror
                </fieldset>

                <div class="ticket-total">
                    <span class="ticket-total-etiqueta">Total</span>
                    <strong class="ticket-total-valor" data-total>L. 0.00</strong>
                </div>

                <x-boton tipo="submit" icono="check" :ancho="true" :brillo="true" data-emitir>Emitir factura</x-boton>
                <p class="ticket-nota" data-motivo aria-live="polite">El total final lo calcula el sistema con el precio vigente.</p>
            </div>

            <p class="solo-lector" aria-live="polite" data-anuncio></p>
        </aside>

        <script type="application/json" id="catalogo-venta" data-siguiente="{{ $siguiente }}">@json($catalogo)</script>
    </form>
@endsection
