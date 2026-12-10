@extends('layouts.app')

@section('titulo', 'Productos')

@section('contenido')
    <div class="encabezado">
        <h1>Productos</h1>
        <div class="acciones">
            <a href="{{ route('productos.papelera') }}" class="boton boton-sec">Papelera</a>
            <a href="{{ route('productos.create') }}" class="boton">Nuevo producto</a>
        </div>
    </div>

    <div class="tarjeta">
        @include('productos._filtros', ['accion' => route('productos.index')])

        <div id="listado">
            @include('productos._tabla', ['papelera' => false])
        </div>
    </div>

    @include('productos._categoria_nueva')
@endsection

@push('scripts')
    <script src="{{ asset('js/listado.js') }}"></script>
@endpush
