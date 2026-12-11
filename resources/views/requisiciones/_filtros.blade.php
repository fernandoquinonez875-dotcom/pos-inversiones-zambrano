{{-- Búsqueda y filtros de requisiciones. Recibe: $accion, $filtros.
     Con JavaScript la tabla se actualiza sola; sin él, el botón Buscar envía el formulario. --}}
<form method="GET" action="{{ $accion }}" class="filtros-barra" role="search" aria-label="Buscar y filtrar requisiciones" data-listado-filtros>
    <x-busqueda :valor="$filtros['q'] ?? ''" placeholder="Número o solicitante" />

    <x-campo etiqueta="Estado" nombre="estado">
        <select id="estado" name="estado">
            <option value="">Todos</option>
            @foreach (['pendiente' => 'Pendiente', 'enviada' => 'Enviada', 'recibida' => 'Recibida', 'cancelada' => 'Cancelada'] as $valor => $texto)
                <option value="{{ $valor }}" @selected(($filtros['estado'] ?? '') === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
    </x-campo>

    <x-rango-fechas :desde="$filtros['fecha_desde'] ?? ''" :hasta="$filtros['fecha_hasta'] ?? ''"
                    etiqueta-desde="Solicitada desde" etiqueta-hasta="Solicitada hasta" />

    <x-por-pagina :valor="$filtros['per_page'] ?? 10" />

    <div class="filtros-acciones">
        <x-boton tipo="submit" variante="secundario" icono="buscar" :carga="false" data-solo-sin-js>Buscar</x-boton>
        <x-boton :href="$accion" variante="fantasma" data-listado-limpiar>Limpiar</x-boton>
    </div>
</form>
