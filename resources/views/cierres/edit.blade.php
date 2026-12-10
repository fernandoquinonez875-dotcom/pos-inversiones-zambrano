@extends('layouts.app')

@section('titulo', 'Editar cierre')

@section('contenido')
    <div class="encabezado">
        <h1>Editar cierre del {{ $cierre->fecha->format('d/m/Y') }}</h1>
    </div>

    <div class="tarjeta">
        @unless ($cierre->estaAbierto())
            <p class="nota" style="margin-top: 0;">Este cierre ya está cerrado: solo se pueden cambiar las observaciones.</p>
        @endunless

        <form method="POST" action="{{ route('cierres.update', $cierre->id) }}">
            @csrf
            @method('PUT')

            <div class="rejilla-form">
                <div>
                    <label for="responsable">Responsable</label>
                    @if ($cierre->estaAbierto())
                        <input type="text" id="responsable" name="responsable" maxlength="100" value="{{ old('responsable', $cierre->responsable) }}" required>
                        @error('responsable') <div class="error-campo">{{ $message }}</div> @enderror
                    @else
                        <input type="text" id="responsable" value="{{ $cierre->responsable }}" disabled>
                    @endif
                </div>

                <div>
                    <label for="fondo_inicial">Fondo inicial (L)</label>
                    @if ($cierre->estaAbierto())
                        <input type="number" id="fondo_inicial" name="fondo_inicial" step="0.01" min="0" value="{{ old('fondo_inicial', $cierre->fondo_inicial) }}" required>
                        @error('fondo_inicial') <div class="error-campo">{{ $message }}</div> @enderror
                    @else
                        <input type="text" id="fondo_inicial" value="{{ number_format($cierre->fondo_inicial, 2) }}" disabled>
                    @endif
                </div>
            </div>

            <label for="observaciones">Observaciones</label>
            <textarea id="observaciones" name="observaciones" rows="3" maxlength="500">{{ old('observaciones', $cierre->observaciones) }}</textarea>
            @error('observaciones') <div class="error-campo">{{ $message }}</div> @enderror

            <div class="acciones" style="margin-top: 20px;">
                <button type="submit" class="boton">Guardar</button>
                <a href="{{ route('cierres.show', $cierre->id) }}" class="boton boton-sec">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
