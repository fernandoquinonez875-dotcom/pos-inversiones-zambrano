@extends('layouts.app')

@section('titulo', 'Cierre de caja')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Cierre de caja</h1>
        <div class="acciones">
            <x-boton :href="route('cierres.papelera')" variante="secundario" icono="papelera">Papelera</x-boton>
            <x-boton :href="route('cierres.create')" icono="agregar">Abrir caja</x-boton>
        </div>
    </div>

    @include('cierres._listado', ['accion' => route('cierres.index'), 'papelera' => false])
@endsection
