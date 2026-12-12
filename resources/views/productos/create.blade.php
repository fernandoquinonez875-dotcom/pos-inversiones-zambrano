@extends('layouts.app')

@section('titulo', 'Nuevo producto')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Nuevo producto</h1>
    </div>

    <div class="formulario">
        <form method="POST" action="{{ route('productos.store') }}" id="form-producto" novalidate>
            @csrf
            @include('productos._form')
        </form>
    </div>

    @include('productos._categoria_nueva')
@endsection
