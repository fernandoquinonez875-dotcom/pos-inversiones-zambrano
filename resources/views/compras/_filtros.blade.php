{{-- Búsqueda y filtros de compras. Recibe: $accion, $filtros.
     Con JavaScript la tabla se actualiza sola; sin él, el botón Buscar envía el formulario. --}}
<form method="GET" action="{{ $accion }}" class="filtros-barra" role="search" aria-label="Buscar y filtrar compras" data-listado-filtros>
    <x-busqueda :valor="$filtros['q'] ?? ''" placeholder="Documento o proveedor" />

    <x-campo etiqueta="Estado" nombre="estado">
        <select id="estado" name="estado">
            <option value="">Todos</option>
            <option value="pendiente" @selected(($filtros['estado'] ?? '') === 'pendiente')>Pendiente</option>
            <option value="recibida" @selected(($filtros['estado'] ?? '') === 'recibida')>Recibida</option>
        </select>
    </x-campo>

    <x-rango-fechas :desde="$filtros['fecha_desde'] ?? ''" :hasta="$filtros['fecha_hasta'] ?? ''" />

    <x-por-pagina :valor="$filtros['per_page'] ?? 10" />

    <div class="filtros-acciones">
        <x-boton tipo="submit" variante="secundario" icono="buscar" :carga="false" data-solo-sin-js>Buscar</x-boton>
        <x-boton :href="$accion" variante="fantasma" data-listado-limpiar>Limpiar</x-boton>
    </div>
</form>
