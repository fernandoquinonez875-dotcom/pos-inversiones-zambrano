@extends('layouts.app')

@section('titulo', 'Nueva requisición')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Nueva requisición</h1>
    </div>

    <div class="formulario">
        <form method="POST" action="{{ route('requisiciones.store') }}" id="form-requisicion" novalidate>
            @csrf
            @include('requisiciones._form')
        </form>
    </div>
@endsection
