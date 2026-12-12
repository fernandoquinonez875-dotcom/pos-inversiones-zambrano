@extends('layouts.app')

@section('titulo', 'Editar requisición')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Editar requisición {{ $requisicion->numero_requisicion }}</h1>
    </div>

    <div class="formulario">
        <form method="POST" action="{{ route('requisiciones.update', $requisicion->id) }}" id="form-requisicion" novalidate>
            @csrf
            @method('PUT')
            @include('requisiciones._form')
        </form>
    </div>
@endsection
