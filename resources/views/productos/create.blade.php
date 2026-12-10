@extends('layouts.app')

@section('titulo', 'Nuevo producto')

@section('contenido')
    <div class="encabezado">
        <h1>Nuevo producto</h1>
    </div>

    <div class="tarjeta">
        <form method="POST" action="{{ route('productos.store') }}">
            @csrf
            @include('productos._form')
        </form>
    </div>

    @include('productos._categoria_nueva')
@endsection
