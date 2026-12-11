@extends('layouts.app')

@section('titulo', 'Facturación')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Facturación</h1>
        <div class="acciones">
            <x-boton :href="route('facturas.papelera')" variante="secundario" icono="papelera">Papelera</x-boton>
            <x-boton :href="route('facturas.create')" icono="agregar">Nueva factura</x-boton>
        </div>
    </div>

    @include('facturas._listado', ['accion' => route('facturas.index'), 'papelera' => false])
@endsection
