@extends('layouts.app')

@section('titulo', 'Papelera de facturas')

@section('contenido')
    <div class="encabezado-pagina">
        <div>
            <h1>Papelera de facturas</h1>
            <p class="encabezado-nota">Una factura restaurada vuelve como anulada: la existencia no cambia.</p>
        </div>
    </div>

    @include('facturas._listado', ['accion' => route('facturas.papelera'), 'papelera' => true])
@endsection
