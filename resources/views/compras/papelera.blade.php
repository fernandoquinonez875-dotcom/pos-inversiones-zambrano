@extends('layouts.app')

@section('titulo', 'Papelera de compras')

@section('contenido')
    <div class="encabezado">
        <h1>Papelera de compras</h1>
        <a href="{{ route('compras.index') }}" class="boton boton-sec">Volver a compras</a>
    </div>

    <div class="tarjeta">
        @include('compras._filtros', ['accion' => route('compras.papelera')])

        <div id="listado">
            @include('compras._tabla', ['papelera' => true])
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/listado.js') }}"></script>
@endpush
