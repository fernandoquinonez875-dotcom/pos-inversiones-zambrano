@extends('layouts.app')

@section('titulo', 'Papelera de productos')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Papelera de productos</h1>
    </div>

    @include('productos._listado', ['accion' => route('productos.papelera'), 'papelera' => true])
@endsection
