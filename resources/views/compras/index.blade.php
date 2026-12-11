@extends('layouts.app')

@section('titulo', 'Compras')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Compras</h1>
        <div class="acciones">
            <x-boton :href="route('compras.papelera')" variante="secundario" icono="papelera">Papelera</x-boton>
            <x-boton :href="route('compras.create')" icono="agregar">Nueva compra</x-boton>
        </div>
    </div>

    @include('compras._listado', ['accion' => route('compras.index'), 'papelera' => false])
@endsection
