{{-- Los filtros actualizan la tabla; sin JavaScript se usa el botón Buscar. --}}
<form method="GET" action="{{ $accion }}" class="filtros-barra" role="search" aria-label="Buscar y filtrar cierres de caja" data-listado-filtros>
    <x-busqueda :valor="$filtros['q'] ?? ''" placeholder="Responsable u observaciones" />

    <x-campo etiqueta="Estado" nombre="estado">
        <select id="estado" name="estado">
            <option value="">Todos</option>
            <option value="abierto" @selected(($filtros['estado'] ?? '') === 'abierto')>Abierto</option>
            <option value="cerrado" @selected(($filtros['estado'] ?? '') === 'cerrado')>Cerrado</option>
        </select>
    </x-campo>

    <x-campo etiqueta="Diferencia" nombre="tipo_diferencia">
        <select id="tipo_diferencia" name="tipo_diferencia">
            <option value="">Todas</option>
            @foreach (['cuadrado' => 'Cuadrado', 'faltante' => 'Faltante', 'sobrante' => 'Sobrante'] as $valor => $texto)
                <option value="{{ $valor }}" @selected(($filtros['tipo_diferencia'] ?? '') === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
    </x-campo>

    <x-rango-fechas :desde="$filtros['fecha_desde'] ?? ''" :hasta="$filtros['fecha_hasta'] ?? ''" />
    <x-por-pagina :valor="$filtros['per_page'] ?? 10" />

    <div class="filtros-acciones">
        <x-boton tipo="submit" variante="secundario" icono="buscar" :carga="false" data-solo-sin-js>Buscar</x-boton>
        <x-boton :href="$accion" variante="fantasma" data-listado-limpiar>Limpiar</x-boton>
    </div>
</form>
