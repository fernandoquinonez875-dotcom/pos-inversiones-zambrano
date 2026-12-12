@extends('layouts.app')

@section('titulo', 'Editar producto')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Editar producto</h1>
    </div>

    <div class="formulario">
        <form method="POST" action="{{ route('productos.update', $producto->id) }}" id="form-producto" novalidate>
            @csrf
            @method('PUT')
            @include('productos._form')
        </form>
    </div>

    @include('productos._categoria_nueva')
@endsection
