@extends('layouts.app')

@section('titulo', 'Papelera de facturas')

@section('contenido')
    <div class="encabezado">
        <h1>Papelera de facturas</h1>
        <a href="{{ route('facturas.index') }}" class="boton boton-sec">Volver a facturación</a>
    </div>

    <div class="tarjeta">
        <p class="nota" style="margin-top: 0;">Una factura restaurada vuelve como anulada; la existencia no cambia.</p>
        @include('facturas._filtros', ['accion' => route('facturas.papelera')])

        <div id="listado">
            @include('facturas._tabla', ['papelera' => true])
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/listado.js') }}"></script>
@endpush
