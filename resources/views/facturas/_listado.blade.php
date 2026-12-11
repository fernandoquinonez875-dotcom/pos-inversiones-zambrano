{{-- Listado de facturas (lo usan la lista y la papelera). Recibe: $accion y $papelera. --}}
@php
    $columnas = [['Número', 'texto'], ['Fecha', 'texto'], ['Cliente', 'largo'], ['Pago', 'texto'], ['Total', 'num']];
    if (! $papelera) {
        $columnas[] = ['Estado', 'badge'];
    }
    $columnas[] = ['', 'acciones'];
@endphp

<x-listado error="No se pudo cargar la lista de facturas" :columnas="$columnas">
    <x-slot:filtros>
        @include('facturas._filtros', ['accion' => $accion, 'papelera' => $papelera])
    </x-slot:filtros>

    @include('facturas._tabla', ['papelera' => $papelera])
</x-listado>
