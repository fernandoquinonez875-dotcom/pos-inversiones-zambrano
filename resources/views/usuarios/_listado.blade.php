@php
    $columnas = [
        ['Nombre', 'largo'], ['Usuario', 'texto'], ['Correo', 'largo'],
        ['Estado', 'badge'], ['', 'acciones'],
    ];
@endphp

<x-listado error="No se pudo cargar la lista de usuarios" :columnas="$columnas">
    <x-slot:filtros>
        @include('usuarios._filtros', ['accion' => $accion])
    </x-slot:filtros>

    @include('usuarios._tabla')
</x-listado>
