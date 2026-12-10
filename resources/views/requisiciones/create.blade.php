@extends('layouts.app')

@section('titulo', 'Nueva requisición')

@section('contenido')
    <div class="encabezado">
        <h1>Nueva requisición</h1>
    </div>

    <div class="tarjeta">
        <p class="nota" style="margin-top: 0;">El número de requisición lo asigna el sistema al guardar.</p>
        <form method="POST" action="{{ route('requisiciones.store') }}">
            @csrf
            @include('requisiciones._form')
        </form>
    </div>
@endsection
