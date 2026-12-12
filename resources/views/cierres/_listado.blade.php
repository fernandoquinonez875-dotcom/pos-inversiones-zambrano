{{-- Listado compartido por cierres y papelera. --}}
@php
    $columnas = [
        ['Fecha', 'texto'], ['Responsable', 'largo'], ['Fondo', 'num'],
        ['Ventas efectivo', 'num'], ['Esperado', 'num'], ['Contado', 'num'],
        ['Diferencia', 'num'], ['Estado', 'badge'], ['', 'acciones'],
    ];
@endphp

<x-listado error="No se pudo cargar la lista de cierres de caja" :columnas="$columnas">
    <x-slot:filtros>
        @include('cierres._filtros', ['accion' => $accion])
    </x-slot:filtros>

    @include('cierres._tabla', ['papelera' => $papelera])
</x-listado>
