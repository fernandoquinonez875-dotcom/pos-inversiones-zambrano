@extends('layouts.app')

@section('titulo', 'Editar factura')

@section('contenido')
    <div class="encabezado">
        <h1>Editar factura {{ $factura->numero_factura }}</h1>
    </div>

    <div class="tarjeta">
        <p class="nota" style="margin-top: 0;">
            Solo se puede corregir el cliente y el método de pago. Si los productos o cantidades están mal, anule la factura y emita una nueva.
        </p>

        <form method="POST" action="{{ route('facturas.update', $factura->id) }}">
            @csrf
            @method('PUT')

            <div class="rejilla-form">
                <div>
                    <label for="cliente">Cliente</label>
                    <input type="text" id="cliente" name="cliente" maxlength="150" value="{{ old('cliente', $factura->cliente) }}">
                    @error('cliente') <div class="error-campo">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label for="metodo_pago">Método de pago</label>
                    <select id="metodo_pago" name="metodo_pago" required>
                        <option value="efectivo" @selected(old('metodo_pago', $factura->metodo_pago) === 'efectivo')>Efectivo</option>
                        <option value="transferencia" @selected(old('metodo_pago', $factura->metodo_pago) === 'transferencia')>Transferencia</option>
                    </select>
                    @error('metodo_pago') <div class="error-campo">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="acciones" style="margin-top: 20px;">
                <button type="submit" class="boton">Guardar</button>
                <a href="{{ route('facturas.show', $factura->id) }}" class="boton boton-sec">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
