{{-- Listado de compras (lo usan la lista y la papelera). Recibe: $accion y $papelera. --}}
<x-listado error="No se pudo cargar la lista de compras" :columnas="[
    ['Documento', 'texto'], ['Proveedor', 'largo'], ['Fecha', 'texto'], ['Productos', 'num'],
    ['Total', 'num'], ['Estado', 'badge'], ['', 'acciones'],
]">
    <x-slot:filtros>
        @include('compras._filtros', ['accion' => $accion])
    </x-slot:filtros>

    @include('compras._tabla', ['papelera' => $papelera])
</x-listado>
