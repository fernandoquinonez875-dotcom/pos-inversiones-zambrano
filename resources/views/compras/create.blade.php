@extends('layouts.app')

@section('titulo', 'Nueva compra')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Nueva compra</h1>
    </div>

    <div class="formulario">
        <form method="POST" action="{{ route('compras.store') }}" id="form-compra" novalidate>
            @csrf
            @include('compras._form')
        </form>
    </div>
@endsection
