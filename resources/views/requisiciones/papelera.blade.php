@extends('layouts.app')

@section('titulo', 'Papelera de requisiciones')

@section('contenido')
    <div class="encabezado">
        <h1>Papelera de requisiciones</h1>
        <a href="{{ route('requisiciones.index') }}" class="boton boton-sec">Volver a requisiciones</a>
    </div>

    <div class="tarjeta">
        @include('requisiciones._filtros', ['accion' => route('requisiciones.papelera')])

        <div id="listado">
            @include('requisiciones._tabla', ['papelera' => true])
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/listado.js') }}"></script>
@endpush
