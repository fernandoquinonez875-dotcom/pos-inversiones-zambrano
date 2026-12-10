@extends('layouts.app')

@section('titulo', 'Facturación')

@section('contenido')
    <div class="encabezado">
        <h1>Facturación</h1>
        <div class="acciones">
            <a href="{{ route('facturas.papelera') }}" class="boton boton-sec">Papelera</a>
            <a href="{{ route('facturas.create') }}" class="boton">Nueva venta</a>
        </div>
    </div>

    <div class="tarjeta">
        @include('facturas._filtros', ['accion' => route('facturas.index')])

        <div id="listado">
            @include('facturas._tabla', ['papelera' => false])
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/listado.js') }}"></script>
@endpush
