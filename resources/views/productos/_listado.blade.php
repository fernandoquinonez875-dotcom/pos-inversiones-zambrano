{{-- Listado de productos (lo usan la lista y la papelera). Recibe: $accion y $papelera. --}}
<x-listado error="No se pudo cargar la lista de productos" :columnas="[
    ['Código', 'texto'], ['Nombre', 'largo'], ['Categoría', 'texto'], ['Unidad', 'texto'],
    ['Precio de venta', 'num'], ['Existencia', 'num'], ['Estado', 'badge'], ['', 'acciones'],
]">
    <x-slot:filtros>
        @include('productos._filtros', ['accion' => $accion])
    </x-slot:filtros>

    @include('productos._tabla', ['papelera' => $papelera])
</x-listado>
