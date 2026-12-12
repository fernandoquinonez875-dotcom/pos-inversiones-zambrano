@extends('layouts.app')

@section('titulo', 'Abrir caja')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Abrir caja</h1>
    </div>

    <div class="formulario">
        <form method="POST" action="{{ route('cierres.store') }}" novalidate>
            @csrf
            @include('cierres._form')
        </form>
    </div>
@endsection
