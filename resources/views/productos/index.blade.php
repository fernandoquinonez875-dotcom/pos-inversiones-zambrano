@extends('layouts.app')

@section('titulo', 'Productos')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Productos</h1>
        <div class="acciones">
            <x-boton variante="fantasma" icono="agregar" data-abrir-modal="modal-categoria">Nueva categoría</x-boton>
            <x-boton :href="route('productos.papelera')" variante="secundario" icono="papelera">Papelera</x-boton>
            <x-boton :href="route('productos.create')" icono="agregar">Nuevo producto</x-boton>
        </div>
    </div>

    @include('productos._listado', ['accion' => route('productos.index'), 'papelera' => false])

    @include('productos._categoria_nueva')
@endsection
