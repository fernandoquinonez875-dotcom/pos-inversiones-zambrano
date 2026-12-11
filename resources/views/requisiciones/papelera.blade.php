@extends('layouts.app')

@section('titulo', 'Papelera de requisiciones')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Papelera de requisiciones</h1>
    </div>

    @include('requisiciones._listado', ['accion' => route('requisiciones.papelera'), 'papelera' => true])
@endsection
