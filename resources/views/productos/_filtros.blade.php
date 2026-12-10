{{-- Formulario de búsqueda y filtros. Recibe: $accion, $categorias, $filtros --}}
<form method="GET" action="{{ $accion }}" class="filtros" data-listado-form>
    <div>
        <label for="q">Buscar (código o nombre)</label>
        <input type="text" id="q" name="q" maxlength="100" value="{{ $filtros['q'] ?? '' }}" placeholder="Ej: arroz">
    </div>

    <div>
        <label for="categoria_id">Categoría</label>
        <select id="categoria_id" name="categoria_id">
            <option value="">Todas</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected(($filtros['categoria_id'] ?? '') == $categoria->id)>{{ $categoria->nombre }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="estado">Estado</label>
        <select id="estado" name="estado">
            <option value="">Todos</option>
            <option value="activo" @selected(($filtros['estado'] ?? '') === 'activo')>Activo</option>
            <option value="inactivo" @selected(($filtros['estado'] ?? '') === 'inactivo')>Inactivo</option>
        </select>
    </div>

    <div>
        <label for="per_page">Por página</label>
        <select id="per_page" name="per_page">
            @foreach ([10, 15, 25, 50] as $cantidad)
                <option value="{{ $cantidad }}" @selected(($filtros['per_page'] ?? 10) == $cantidad)>{{ $cantidad }}</option>
            @endforeach
        </select>
    </div>

    <label class="marca-check">
        <input type="checkbox" name="existencia_baja" value="1" @checked(! empty($filtros['existencia_baja']))>
        Solo existencia baja
    </label>

    <div class="acciones">
        <button type="submit" class="boton">Buscar</button>
        <a href="{{ $accion }}" class="boton boton-sec">Limpiar</a>
    </div>
</form>
