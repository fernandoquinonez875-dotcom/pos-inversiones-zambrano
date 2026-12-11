{{-- Filtro de rango de fechas: dos campos, "desde" y "hasta". Cada uno limita al otro en el calendario;
     si aun así "hasta" queda antes que "desde" (escrito a mano), listado.ts avisa sin consultar al servidor,
     y sin JavaScript el servidor devuelve su propio error. --}}
@props(['desde' => '', 'hasta' => '', 'etiquetaDesde' => 'Desde', 'etiquetaHasta' => 'Hasta'])

<x-campo :etiqueta="$etiquetaDesde" nombre="fecha_desde" class="filtros-fecha">
    <input type="date" id="fecha_desde" name="fecha_desde" value="{{ $desde }}"
           @if ($hasta) max="{{ $hasta }}" @endif data-rango="desde">
</x-campo>

<x-campo :etiqueta="$etiquetaHasta" nombre="fecha_hasta" class="filtros-fecha">
    <input type="date" id="fecha_hasta" name="fecha_hasta" value="{{ $hasta }}"
           @if ($desde) min="{{ $desde }}" @endif data-rango="hasta"
           data-rango-mensaje="La fecha final no puede ser anterior a la inicial.">
</x-campo>
