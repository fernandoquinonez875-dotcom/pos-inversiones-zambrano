@extends('layouts.app')

@section('titulo', 'Cierre de caja')

@section('contenido')
    <div class="encabezado">
        <h1>Cierre de caja</h1>
        <div class="acciones">
            <a href="{{ route('cierres.papelera') }}" class="boton boton-sec">Papelera</a>
            <a href="{{ route('cierres.create') }}" class="boton">Abrir caja</a>
        </div>
    </div>

    <div class="tarjeta">
        @include('cierres._filtros', ['accion' => route('cierres.index')])

        <div id="listado">
            @include('cierres._tabla', ['papelera' => false])
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/listado.js') }}"></script>
@endpush
