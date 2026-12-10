@extends('layouts.app')

@section('titulo', 'Requisiciones')

@section('contenido')
    <div class="encabezado">
        <h1>Requisiciones a bodega</h1>
        <div class="acciones">
            <a href="{{ route('requisiciones.papelera') }}" class="boton boton-sec">Papelera</a>
            <a href="{{ route('requisiciones.create') }}" class="boton">Nueva requisición</a>
        </div>
    </div>

    <div class="tarjeta">
        @include('requisiciones._filtros', ['accion' => route('requisiciones.index')])

        <div id="listado">
            @include('requisiciones._tabla', ['papelera' => false])
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/listado.js') }}"></script>
@endpush
