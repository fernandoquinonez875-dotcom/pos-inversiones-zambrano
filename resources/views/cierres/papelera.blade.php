@extends('layouts.app')

@section('titulo', 'Papelera de cierres')

@section('contenido')
    <div class="encabezado-pagina">
        <div>
            <h1>Papelera de cierres de caja</h1>
            <p class="encabezado-nota">Aquí puedes restaurar los registros de caja eliminados.</p>
        </div>
        <x-boton :href="route('cierres.index')" variante="secundario">Volver a cierres</x-boton>
    </div>

    @include('cierres._listado', ['accion' => route('cierres.papelera'), 'papelera' => true])
@endsection
