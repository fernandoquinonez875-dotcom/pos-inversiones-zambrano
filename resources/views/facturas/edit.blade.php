@extends('layouts.app')

@section('titulo', 'Editar factura '.$factura->numero_factura)

@php
    $metodo = old('metodo_pago', $factura->metodo_pago);
@endphp

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Editar factura {{ $factura->numero_factura }}</h1>
    </div>

    <div class="formulario">
        <p class="nota-obligatorios">
            Solo se corrige el cliente y el método de pago. Si los productos o cantidades están mal, anula la factura y emite una nueva.
        </p>

        <form method="POST" action="{{ route('facturas.update', $factura->id) }}" novalidate>
            @csrf
            @method('PUT')

            <x-grupo-campos titulo="Datos de la factura">
                <x-campo etiqueta="Cliente" nombre="cliente" class="campo-completo"
                         ayuda="Si se deja vacío queda como Consumidor final.">
                    <input type="text" id="cliente" name="cliente" maxlength="150"
                           value="{{ old('cliente', $factura->cliente) }}" placeholder="Consumidor final"
                           aria-describedby="cliente-ayuda" autocomplete="off">
                </x-campo>

                <fieldset class="metodo-pago campo campo-completo" @error('metodo_pago') data-error @enderror>
                    <legend class="campo-etiqueta">Método de pago</legend>
                    <div class="metodo-opciones">
                        @foreach (['efectivo' => 'Efectivo', 'transferencia' => 'Transferencia'] as $valor => $etiqueta)
                            <label class="metodo-opcion">
                                <input type="radio" name="metodo_pago" value="{{ $valor }}" @checked($metodo === $valor)
                                       @error('metodo_pago') aria-invalid="true" aria-describedby="metodo_pago-error" @enderror>
                                <span>{{ $etiqueta }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('metodo_pago')
                        <p class="campo-error" id="metodo_pago-error"><x-icono nombre="error" :tamano="16" /><span>{{ $message }}</span></p>
                    @enderror
                </fieldset>
            </x-grupo-campos>

            <div class="formulario-acciones">
                <x-boton :href="route('facturas.show', $factura->id)" variante="secundario">Cancelar</x-boton>
                <x-boton tipo="submit">Guardar cambios</x-boton>
            </div>
        </form>
    </div>
@endsection
