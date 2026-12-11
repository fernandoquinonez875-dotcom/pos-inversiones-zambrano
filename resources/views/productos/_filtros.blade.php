{{-- Búsqueda y filtros del listado. Recibe: $accion, $categorias, $filtros.
     Con JavaScript la tabla se actualiza sola; sin él, el botón Buscar envía el formulario. --}}
<form method="GET" action="{{ $accion }}" class="filtros-barra" role="search" aria-label="Buscar y filtrar productos" data-listado-filtros>
    <x-busqueda :valor="$filtros['q'] ?? ''" placeholder="Código o nombre" />

    <x-campo etiqueta="Categoría" nombre="categoria_id">
        <select id="categoria_id" name="categoria_id">
            <option value="">Todas</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected(($filtros['categoria_id'] ?? '') == $categoria->id)>{{ $categoria->nombre }}</option>
            @endforeach
        </select>
    </x-campo>

    <x-campo etiqueta="Estado" nombre="estado">
        <select id="estado" name="estado">
            <option value="">Todos</option>
            <option value="activo" @selected(($filtros['estado'] ?? '') === 'activo')>Activo</option>
            <option value="inactivo" @selected(($filtros['estado'] ?? '') === 'inactivo')>Inactivo</option>
        </select>
    </x-campo>

    <x-por-pagina :valor="$filtros['per_page'] ?? 10" />

    <x-campo etiqueta="Solo existencia baja" nombre="existencia_baja" :casilla="true">
        <input type="checkbox" id="existencia_baja" name="existencia_baja" value="1" @checked(! empty($filtros['existencia_baja']))>
    </x-campo>

    <div class="filtros-acciones">
        <x-boton tipo="submit" variante="secundario" icono="buscar" :carga="false" data-solo-sin-js>Buscar</x-boton>
        <x-boton :href="$accion" variante="fantasma" data-listado-limpiar>Limpiar</x-boton>
    </div>
</form>
