@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Usuarios</h1>
        <div class="acciones">
            <x-boton :href="route('usuarios.create')" icono="agregar">Nuevo usuario</x-boton>
        </div>
    </div>

    @include('usuarios._listado', ['accion' => route('usuarios.index')])
@endsection
