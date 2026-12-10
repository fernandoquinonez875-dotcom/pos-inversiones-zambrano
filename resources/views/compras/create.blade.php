@extends('layouts.app')

@section('titulo', 'Nueva compra')

@section('contenido')
    <div class="encabezado">
        <h1>Nueva compra</h1>
    </div>

    <div class="tarjeta">
        <form method="POST" action="{{ route('compras.store') }}">
            @csrf
            @include('compras._form')
        </form>
    </div>
@endsection
