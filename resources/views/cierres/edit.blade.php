@extends('layouts.app')

@section('titulo', 'Editar cierre')

@section('contenido')
    <div class="encabezado-pagina">
        <div class="titulo-con-estado">
            <h1>Editar cierre del {{ $cierre->fecha->format('d/m/Y') }}</h1>
            <x-badge :estado="$cierre->estado" />
        </div>
    </div>

    <div class="formulario">
        <form method="POST" action="{{ route('cierres.update', $cierre->id) }}" novalidate>
            @csrf
            @method('PUT')
            @include('cierres._form')
        </form>
    </div>
@endsection
