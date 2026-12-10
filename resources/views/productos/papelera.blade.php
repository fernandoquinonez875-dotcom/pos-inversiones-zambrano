@extends('layouts.app')

@section('titulo', 'Papelera de productos')

@section('contenido')
    <div class="encabezado">
        <h1>Papelera de productos</h1>
        <a href="{{ route('productos.index') }}" class="boton boton-sec">Volver a productos</a>
    </div>

    <div class="tarjeta">
        @include('productos._filtros', ['accion' => route('productos.papelera')])

        <div id="listado">
            @include('productos._tabla', ['papelera' => true])
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/listado.js') }}"></script>
@endpush
