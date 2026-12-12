@extends('layouts.app')

@section('titulo', 'Editar compra')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Editar compra {{ $compra->numero_documento }}</h1>
    </div>

    <div class="formulario">
        <form method="POST" action="{{ route('compras.update', $compra->id) }}" id="form-compra" novalidate>
            @csrf
            @method('PUT')
            @include('compras._form')
        </form>
    </div>
@endsection
