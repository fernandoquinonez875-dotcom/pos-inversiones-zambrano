@extends('layouts.app')

@section('titulo', 'Papelera de compras')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Papelera de compras</h1>
    </div>

    @include('compras._listado', ['accion' => route('compras.papelera'), 'papelera' => true])
@endsection
