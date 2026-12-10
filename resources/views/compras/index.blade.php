@extends('layouts.app')

@section('titulo', 'Compras')

@section('contenido')
    <div class="encabezado">
        <h1>Compras</h1>
        <div class="acciones">
            <a href="{{ route('compras.papelera') }}" class="boton boton-sec">Papelera</a>
            <a href="{{ route('compras.create') }}" class="boton">Nueva compra</a>
        </div>
    </div>

    <div class="tarjeta">
        @include('compras._filtros', ['accion' => route('compras.index')])

        <div id="listado">
            @include('compras._tabla', ['papelera' => false])
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/listado.js') }}"></script>
@endpush
