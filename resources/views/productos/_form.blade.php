{{-- Campos compartidos de crear y editar. Recibe: $categorias y, al editar, $producto --}}
@php($editando = isset($producto))

<div class="rejilla-form">
    <div>
        <label for="codigo">Código</label>
        <input type="text" id="codigo" name="codigo" maxlength="30" value="{{ old('codigo', $producto->codigo ?? '') }}" required>
        @error('codigo') <div class="error-campo">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" maxlength="150" value="{{ old('nombre', $producto->nombre ?? '') }}" required>
        @error('nombre') <div class="error-campo">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="categoria_id">Categoría</label>
        <select id="categoria_id" name="categoria_id" required>
            <option value="">Seleccione...</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected(old('categoria_id', $producto->categoria_id ?? '') == $categoria->id)>{{ $categoria->nombre }}</option>
            @endforeach
        </select>
        @error('categoria_id') <div class="error-campo">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="unidad_medida">Unidad de medida</label>
        <select id="unidad_medida" name="unidad_medida" required>
            @foreach (['unidad' => 'Unidad', 'libra' => 'Libra', 'caja' => 'Caja'] as $valor => $texto)
                <option value="{{ $valor }}" @selected(old('unidad_medida', $producto->unidad_medida ?? 'unidad') === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
        @error('unidad_medida') <div class="error-campo">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="precio_costo">Precio de costo (L)</label>
        <input type="number" id="precio_costo" name="precio_costo" step="0.01" min="0" value="{{ old('precio_costo', $producto->precio_costo ?? '') }}" required>
        @error('precio_costo') <div class="error-campo">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="precio_venta">Precio de venta (L)</label>
        <input type="number" id="precio_venta" name="precio_venta" step="0.01" min="0" value="{{ old('precio_venta', $producto->precio_venta ?? '') }}" required>
        @error('precio_venta') <div class="error-campo">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="existencia_actual">Existencia actual</label>
        @if ($editando)
            <input type="text" id="existencia_actual" value="{{ $producto->existencia_texto }}" disabled>
            <div class="nota">Solo cambia con compras, requisiciones y ventas.</div>
        @else
            <input type="number" id="existencia_actual" name="existencia_actual" step="0.01" min="0" value="{{ old('existencia_actual', 0) }}">
            <div class="nota">Existencia con la que empieza el producto.</div>
            @error('existencia_actual') <div class="error-campo">{{ $message }}</div> @enderror
        @endif
    </div>

    <div>
        <label for="existencia_minima">Existencia mínima</label>
        <input type="number" id="existencia_minima" name="existencia_minima" step="0.01" min="0" value="{{ old('existencia_minima', $producto->existencia_minima ?? 0) }}" required>
        @error('existencia_minima') <div class="error-campo">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="estado">Estado</label>
        <select id="estado" name="estado" required>
            <option value="activo" @selected(old('estado', $producto->estado ?? 'activo') === 'activo')>Activo</option>
            <option value="inactivo" @selected(old('estado', $producto->estado ?? 'activo') === 'inactivo')>Inactivo</option>
        </select>
        @error('estado') <div class="error-campo">{{ $message }}</div> @enderror
    </div>
</div>

<div class="acciones" style="margin-top: 20px;">
    <button type="submit" class="boton">Guardar</button>
    <a href="{{ route('productos.index') }}" class="boton boton-sec">Cancelar</a>
</div>
