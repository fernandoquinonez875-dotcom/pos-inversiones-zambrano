@extends('layouts.app')

@section('titulo', 'Nuevo producto')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Nuevo producto</h1>
    </div>

    <x-panel>
        <form method="POST" action="{{ route('productos.store') }}" id="form-producto" novalidate>
            @csrf
            @include('productos._form')
        </form>
    </x-panel>

    @include('productos._categoria_nueva')
@endsection
