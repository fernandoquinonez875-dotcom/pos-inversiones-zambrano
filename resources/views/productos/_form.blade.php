{{-- Campos compartidos de crear y editar. Recibe: $categorias y, al editar, $producto.
     El formulario que los envuelve lleva id="form-producto" (lo usa la categoría nueva para no perder lo escrito). --}}
@php($editando = isset($producto))

<p class="nota-obligatorios">Los campos marcados con <span class="campo-obligatorio" aria-hidden="true">*</span> son obligatorios.</p>

<x-grupo-campos titulo="Datos del producto" descripcion="El código y el nombre sirven para encontrarlo en la caja.">
    <x-campo etiqueta="Nombre" nombre="nombre" :obligatorio="true" class="campo-completo">
        <input type="text" id="nombre" name="nombre" maxlength="150" required
               value="{{ old('nombre', $producto->nombre ?? '') }}">
    </x-campo>

    <x-campo etiqueta="Código" nombre="codigo" :obligatorio="true" ayuda="Único. No se puede repetir, aunque el otro producto esté en la papelera.">
        <input type="text" id="codigo" name="codigo" maxlength="30" required autocomplete="off" spellcheck="false"
               value="{{ old('codigo', $producto->codigo ?? '') }}">
    </x-campo>

    <x-campo etiqueta="Categoría" nombre="categoria_id" :obligatorio="true">
        <select id="categoria_id" name="categoria_id" required>
            <option value="">Elige una categoría</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected(old('categoria_id', $producto->categoria_id ?? '') == $categoria->id)>{{ $categoria->nombre }}</option>
            @endforeach
        </select>
        <x-slot:accion>
            <x-boton variante="fantasma" icono="agregar" peq data-abrir-modal="modal-categoria">Nueva categoría</x-boton>
        </x-slot:accion>
    </x-campo>

    <x-campo etiqueta="Unidad de medida" nombre="unidad_medida" :obligatorio="true">
        <select id="unidad_medida" name="unidad_medida" required>
            @foreach (['unidad' => 'Unidad', 'libra' => 'Libra', 'caja' => 'Caja'] as $valor => $texto)
                <option value="{{ $valor }}" @selected(old('unidad_medida', $producto->unidad_medida ?? 'unidad') === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
    </x-campo>

    <x-campo etiqueta="Estado" nombre="estado" :obligatorio="true" ayuda="Un producto inactivo no aparece al hacer una factura.">
        <select id="estado" name="estado" required>
            <option value="activo" @selected(old('estado', $producto->estado ?? 'activo') === 'activo')>Activo</option>
            <option value="inactivo" @selected(old('estado', $producto->estado ?? 'activo') === 'inactivo')>Inactivo</option>
        </select>
    </x-campo>
</x-grupo-campos>

<x-grupo-campos titulo="Precios" descripcion="Cada cambio del precio de venta queda guardado en el historial del producto.">
    <x-campo etiqueta="Precio de costo" nombre="precio_costo" :obligatorio="true">
        <div class="control-prefijo">
            <span class="prefijo" aria-hidden="true">L.</span>
            <input type="number" id="precio_costo" name="precio_costo" step="0.01" min="0" inputmode="decimal" required
                   value="{{ old('precio_costo', $producto->precio_costo ?? '') }}">
        </div>
    </x-campo>

    <x-campo etiqueta="Precio de venta" nombre="precio_venta" :obligatorio="true">
        <div class="control-prefijo">
            <span class="prefijo" aria-hidden="true">L.</span>
            <input type="number" id="precio_venta" name="precio_venta" step="0.01" min="0" inputmode="decimal" required
                   value="{{ old('precio_venta', $producto->precio_venta ?? '') }}">
        </div>
    </x-campo>
</x-grupo-campos>

<x-grupo-campos titulo="Existencias" descripcion="Cuando la existencia llega a la mínima, el producto se marca con existencia baja.">
    @if ($editando)
        <x-campo etiqueta="Existencia actual" nombre="existencia_actual" ayuda="Solo cambia con compras, requisiciones y ventas.">
            <input type="text" id="existencia_actual" value="{{ $producto->existencia_texto }}" readonly>
        </x-campo>
    @else
        <x-campo etiqueta="Existencia inicial" nombre="existencia_actual" ayuda="Cantidad con la que empieza el producto. Puede ser 0.">
            <input type="number" id="existencia_actual" name="existencia_actual" step="0.01" min="0" inputmode="decimal"
                   value="{{ old('existencia_actual', 0) }}">
        </x-campo>
    @endif

    <x-campo etiqueta="Existencia mínima" nombre="existencia_minima" :obligatorio="true">
        <input type="number" id="existencia_minima" name="existencia_minima" step="0.01" min="0" inputmode="decimal" required
               value="{{ old('existencia_minima', $producto->existencia_minima ?? 0) }}">
    </x-campo>
</x-grupo-campos>

<div class="formulario-acciones">
    <x-boton :href="$editando ? route('productos.show', $producto->id) : route('productos.index')" variante="secundario">Cancelar</x-boton>
    <x-boton tipo="submit">{{ $editando ? 'Guardar cambios' : 'Guardar producto' }}</x-boton>
</div>
