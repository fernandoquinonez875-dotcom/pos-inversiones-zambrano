{{-- Cuántos registros se muestran por página: las mismas opciones que acepta el servidor. --}}
@props(['valor' => 10])

<x-campo etiqueta="Por página" nombre="per_page" class="filtros-por-pagina">
    <select id="per_page" name="per_page">
        @foreach ([10, 15, 25, 50] as $cantidad)
            <option value="{{ $cantidad }}" @selected($valor == $cantidad)>{{ $cantidad }}</option>
        @endforeach
    </select>
</x-campo>
