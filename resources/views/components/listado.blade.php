{{-- Panel del listado de cualquier módulo: filtros arriba (slot "filtros") y resultado abajo (slot principal).
     listado.ts reemplaza solo el resultado; las plantillas de "cargando" y "error" se copian cuando hacen falta.
     columnas: las del skeleton, como en x-tabla-skeleton. error: título del estado de error. --}}
@props(['columnas', 'error'])

<x-panel :sinRelleno="true" {{ $attributes->merge(['class' => 'listado']) }} data-listado>
    {{ $filtros }}

    <div class="listado-resultado" data-listado-resultado>
        {{ $slot }}
    </div>

    <template data-listado-cargando>
        <x-tabla-skeleton :columnas="$columnas" />
    </template>

    <template data-listado-error>
        <x-estado-error :titulo="$error" />
    </template>

    {{-- Error de un filtro (por ejemplo "Hasta" antes que "Desde"), cuando la respuesta llega sin recargar --}}
    <template data-listado-error-campo>
        <p class="campo-error">
            <x-icono nombre="error" :tamano="16" />
            <span></span>
        </p>
    </template>

    <p class="solo-lector" aria-live="polite" data-listado-anuncio></p>
</x-panel>
