{{-- Caja de búsqueda de la barra de filtros. El placeholder dice por qué campos se busca. --}}
@props(['valor' => '', 'placeholder'])

<x-campo etiqueta="Buscar" nombre="q" class="filtros-busqueda">
    <div class="control-icono">
        <x-icono nombre="buscar" :tamano="18" />
        <input type="search" id="q" name="q" maxlength="100" value="{{ $valor }}"
               placeholder="{{ $placeholder }}" autocomplete="off" spellcheck="false">
    </div>
</x-campo>
