@extends('layouts.app')

@section('titulo', 'Editar compra')

@section('contenido')
    <div class="encabezado">
        <h1>Editar compra {{ $compra->numero_documento }}</h1>
    </div>

    <div class="tarjeta">
        <form method="POST" action="{{ route('compras.update', $compra->id) }}">
            @csrf
            @method('PUT')
            @include('compras._form')
        </form>
    </div>
@endsection
