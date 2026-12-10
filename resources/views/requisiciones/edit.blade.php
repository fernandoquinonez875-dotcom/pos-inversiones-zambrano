@extends('layouts.app')

@section('titulo', 'Editar requisición')

@section('contenido')
    <div class="encabezado">
        <h1>Editar requisición {{ $requisicion->numero_requisicion }}</h1>
    </div>

    <div class="tarjeta">
        <form method="POST" action="{{ route('requisiciones.update', $requisicion->id) }}">
            @csrf
            @method('PUT')
            @include('requisiciones._form')
        </form>
    </div>
@endsection
