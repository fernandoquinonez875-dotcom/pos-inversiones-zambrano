{{-- Menú lateral. La opción de la página actual se marca con aria-current. --}}
@php
    $opciones = [
        ['ruta' => 'inicio', 'activa' => 'inicio', 'icono' => 'inicio', 'texto' => 'Inicio'],
        ['ruta' => 'productos.index', 'activa' => 'productos.*', 'icono' => 'productos', 'texto' => 'Productos', 'contador' => 'productos', 'etiqueta' => 'productos con existencia baja', 'singular' => 'producto con existencia baja'],
        ['ruta' => 'facturas.index', 'activa' => 'facturas.*', 'icono' => 'facturacion', 'texto' => 'Facturación'],
        ['ruta' => 'compras.index', 'activa' => 'compras.*', 'icono' => 'compras', 'texto' => 'Compras', 'contador' => 'compras', 'etiqueta' => 'compras pendientes', 'singular' => 'compra pendiente'],
        ['ruta' => 'requisiciones.index', 'activa' => 'requisiciones.*', 'icono' => 'requisiciones', 'texto' => 'Requisiciones', 'contador' => 'requisiciones', 'etiqueta' => 'requisiciones pendientes', 'singular' => 'requisición pendiente'],
        ['ruta' => 'cierres.index', 'activa' => 'cierres.*', 'icono' => 'caja', 'texto' => 'Cierre de caja'],
        ['ruta' => 'usuarios.index', 'activa' => 'usuarios.*', 'icono' => 'usuario', 'texto' => 'Usuarios'],
    ];
@endphp

<aside class="menu-lateral">
    <a href="{{ route('inicio') }}" class="menu-marca">
        <span class="menu-logo">
            <img src="{{ asset('img/logo-iz-menu.png') }}" width="144" height="78" alt="">
        </span>
        <span class="menu-nombre">Inversiones Zambrano #1</span>
    </a>

    <nav class="menu" aria-label="Menú principal">
        <ul>
            @foreach ($opciones as $opcion)
                <li>
                    <a href="{{ route($opcion['ruta']) }}" class="menu-item"
                       @if (request()->routeIs($opcion['activa'])) aria-current="page" @endif>
                        <x-icono :nombre="$opcion['icono']" />
                        <span>{{ $opcion['texto'] }}</span>
                        @isset($opcion['contador'])
                            <x-contador :valor="$contadoresMenu[$opcion['contador']]"
                                        :etiqueta="$contadoresMenu[$opcion['contador']] === 1 ? $opcion['singular'] : $opcion['etiqueta']" />
                        @endisset
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="menu-pie">
        <div class="menu-usuario">
            <img class="menu-avatar" src="{{ asset('img/avatar-administradora.svg') }}" width="32" height="32" alt="">
            <span class="menu-usuario-datos">
                <strong>{{ auth()->user()->name }}</strong>
                <span class="recortar">{{ auth()->user()->username }}</span>
            </span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="menu-salir" aria-label="Cerrar sesión" data-tooltip="Cerrar sesión">
                    <x-icono nombre="salir" :tamano="18" />
                </button>
            </form>
        </div>
    </div>
</aside>
