@extends('layouts.app')

@section('titulo', 'Requisiciones')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Requisiciones a bodega</h1>
        <div class="acciones">
            <x-boton :href="route('requisiciones.papelera')" variante="secundario" icono="papelera">Papelera</x-boton>
            <x-boton :href="route('requisiciones.create')" icono="agregar">Nueva requisición</x-boton>
        </div>
    </div>

    @include('requisiciones._listado', ['accion' => route('requisiciones.index'), 'papelera' => false])
@endsection
