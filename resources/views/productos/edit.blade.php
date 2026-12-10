@extends('layouts.app')

@section('titulo', 'Editar producto')

@section('contenido')
    <div class="encabezado">
        <h1>Editar producto</h1>
    </div>

    <div class="tarjeta">
        <form method="POST" action="{{ route('productos.update', $producto->id) }}">
            @csrf
            @method('PUT')
            @include('productos._form')
        </form>
    </div>

    @include('productos._categoria_nueva')
@endsection
