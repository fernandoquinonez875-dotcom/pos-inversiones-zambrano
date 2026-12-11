{{-- Listado de requisiciones (lo usan la lista y la papelera). Recibe: $accion y $papelera. --}}
<x-listado error="No se pudo cargar la lista de requisiciones" :columnas="[
    ['Número', 'texto'], ['Solicitada', 'texto'], ['Solicitado por', 'largo'], ['Productos', 'num'],
    ['Entrega', 'texto'], ['Estado', 'badge'], ['', 'acciones'],
]">
    <x-slot:filtros>
        @include('requisiciones._filtros', ['accion' => $accion])
    </x-slot:filtros>

    @include('requisiciones._tabla', ['papelera' => $papelera])
</x-listado>
