@extends('layouts.app')

@section('titulo', 'Abrir caja')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Abrir caja</h1>
    </div>

    <x-panel>
        <form method="POST" action="{{ route('cierres.store') }}" novalidate>
            @csrf
            @include('cierres._form')
        </form>
    </x-panel>
@endsection
