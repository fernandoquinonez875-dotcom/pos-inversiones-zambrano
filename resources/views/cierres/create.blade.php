@extends('layouts.app')

@section('titulo', 'Abrir caja')

@section('contenido')
    <div class="encabezado">
        <h1>Abrir caja</h1>
    </div>

    <div class="tarjeta">
        <form method="POST" action="{{ route('cierres.store') }}">
            @csrf

            <div class="rejilla-form">
                <div>
                    <label for="fecha">Fecha</label>
                    <input type="date" id="fecha" name="fecha" max="{{ now()->toDateString() }}" value="{{ old('fecha', now()->toDateString()) }}" required>
                    @error('fecha') <div class="error-campo">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label for="responsable">Responsable</label>
                    <input type="text" id="responsable" name="responsable" maxlength="100" value="{{ old('responsable', auth()->user()->name) }}" required>
                    @error('responsable') <div class="error-campo">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label for="fondo_inicial">Fondo inicial (L)</label>
                    <input type="number" id="fondo_inicial" name="fondo_inicial" step="0.01" min="0" value="{{ old('fondo_inicial', 500) }}" required>
                    <div class="nota">Efectivo con el que empieza la caja.</div>
                    @error('fondo_inicial') <div class="error-campo">{{ $message }}</div> @enderror
                </div>
            </div>

            <label for="observaciones">Observaciones</label>
            <textarea id="observaciones" name="observaciones" rows="2" maxlength="500">{{ old('observaciones') }}</textarea>
            @error('observaciones') <div class="error-campo">{{ $message }}</div> @enderror

            <div class="acciones" style="margin-top: 20px;">
                <button type="submit" class="boton">Abrir caja</button>
                <a href="{{ route('cierres.index') }}" class="boton boton-sec">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
