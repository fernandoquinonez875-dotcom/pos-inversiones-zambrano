@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <div class="tarjeta">
        <h1>Bienvenida, {{ auth()->user()->name }}</h1>
        <p>Sistema de punto de venta de Inversiones Zambrano #1.</p>
    </div>
@endsection
