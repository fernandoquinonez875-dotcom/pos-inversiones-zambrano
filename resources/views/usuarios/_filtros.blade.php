<form method="GET" action="{{ $accion }}" class="filtros-barra" role="search" aria-label="Buscar y filtrar usuarios" data-listado-filtros>
    <x-busqueda :valor="$filtros['q'] ?? ''" placeholder="Nombre, usuario o correo" />

    <x-campo etiqueta="Estado" nombre="estado">
        <select id="estado" name="estado">
            <option value="">Todos</option>
            <option value="activo" @selected(($filtros['estado'] ?? '') === 'activo')>Activo</option>
            <option value="pendiente" @selected(($filtros['estado'] ?? '') === 'pendiente')>Pendiente</option>
        </select>
    </x-campo>

    <x-por-pagina :valor="$filtros['per_page'] ?? 10" />

    <div class="filtros-acciones">
        <x-boton tipo="submit" variante="secundario" icono="buscar" :carga="false" data-solo-sin-js>Buscar</x-boton>
        <x-boton :href="$accion" variante="fantasma" data-listado-limpiar>Limpiar</x-boton>
    </div>
</form>
