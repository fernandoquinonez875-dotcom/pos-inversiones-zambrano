{{-- Búsqueda y filtros de facturas. Recibe: $accion, $filtros y $papelera (ahí todas están anuladas: no se filtra por estado).
     Con JavaScript la tabla se actualiza sola; sin él, el botón Buscar envía el formulario. --}}
<form method="GET" action="{{ $accion }}" class="filtros-barra" role="search" aria-label="Buscar y filtrar facturas" data-listado-filtros>
    <x-busqueda :valor="$filtros['q'] ?? ''" placeholder="Número o cliente" />

    @unless ($papelera)
        <x-campo etiqueta="Estado" nombre="estado">
            <select id="estado" name="estado">
                <option value="">Todos</option>
                <option value="emitida" @selected(($filtros['estado'] ?? '') === 'emitida')>Emitida</option>
                <option value="anulada" @selected(($filtros['estado'] ?? '') === 'anulada')>Anulada</option>
            </select>
        </x-campo>
    @endunless

    <x-campo etiqueta="Pago" nombre="metodo_pago">
        <select id="metodo_pago" name="metodo_pago">
            <option value="">Todos</option>
            <option value="efectivo" @selected(($filtros['metodo_pago'] ?? '') === 'efectivo')>Efectivo</option>
            <option value="transferencia" @selected(($filtros['metodo_pago'] ?? '') === 'transferencia')>Transferencia</option>
        </select>
    </x-campo>

    <x-rango-fechas :desde="$filtros['fecha_desde'] ?? ''" :hasta="$filtros['fecha_hasta'] ?? ''" />

    <x-por-pagina :valor="$filtros['per_page'] ?? 10" />

    <div class="filtros-acciones">
        <x-boton tipo="submit" variante="secundario" icono="buscar" :carga="false" data-solo-sin-js>Buscar</x-boton>
        <x-boton :href="$accion" variante="fantasma" data-listado-limpiar>Limpiar</x-boton>
    </div>
</form>
