{{-- Ruta corta de la barra superior. Se arma con el nombre de la ruta (modulo.accion).
     Una vista puede reemplazar el último tramo con @section('ruta'). --}}
@php
    $nombreRuta = request()->route()?->getName() ?? '';
    $modulo = explode('.', $nombreRuta)[0];
    $accion = substr($nombreRuta, strlen($modulo) + 1);

    $modulos = [
        'inicio' => ['Inicio', 'inicio'],
        'productos' => ['Productos', 'productos.index'],
        'facturas' => ['Facturación', 'facturas.index'],
        'compras' => ['Compras', 'compras.index'],
        'requisiciones' => ['Requisiciones', 'requisiciones.index'],
        'cierres' => ['Cierre de caja', 'cierres.index'],
    ];

    $nuevos = [
        'productos' => 'Nuevo producto',
        'facturas' => 'Nueva factura',
        'compras' => 'Nueva compra',
        'requisiciones' => 'Nueva requisición',
        'cierres' => 'Nuevo cierre',
    ];

    $acciones = [
        'create' => $nuevos[$modulo] ?? 'Nuevo',
        'edit' => 'Editar',
        'show' => 'Detalle',
        'papelera' => 'Papelera',
        'recibir.form' => 'Recibir',
        'cerrar.form' => 'Cerrar caja',
    ];

    $tramo = View::hasSection('ruta') ? trim(View::yieldContent('ruta')) : ($acciones[$accion] ?? null);
@endphp

{{-- En el listado de cada módulo no se muestra: el título y el menú ya dicen dónde se está --}}
@if (isset($modulos[$modulo]) && $tramo)
    <nav class="ruta" aria-label="Ruta">
        <ol>
            <li><a href="{{ route($modulos[$modulo][1]) }}">{{ $modulos[$modulo][0] }}</a></li>
            <li>
                <x-icono nombre="flecha-ruta" :tamano="14" />
                <span aria-current="page">{!! $tramo !!}</span>
            </li>
        </ol>
    </nav>
@else
    <span></span>
@endif
