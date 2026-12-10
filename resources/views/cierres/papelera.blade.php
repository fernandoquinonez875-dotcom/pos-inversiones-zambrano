@extends('layouts.app')

@section('titulo', 'Papelera de cierres')

@section('contenido')
    <div class="encabezado">
        <h1>Papelera de cierres de caja</h1>
        <a href="{{ route('cierres.index') }}" class="boton boton-sec">Volver a cierres</a>
    </div>

    <div class="tarjeta">
        @include('cierres._filtros', ['accion' => route('cierres.papelera')])

        <div id="listado">
            @include('cierres._tabla', ['papelera' => true])
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/listado.js') }}"></script>
@endpush
