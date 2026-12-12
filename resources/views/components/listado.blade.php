{{-- Listado de un módulo, en tres piezas: panel de filtros arriba (slot "filtros"), panel de la tabla
     con su banda de encabezado, y el pie teñido con el conteo y la paginación (va dentro del resultado).
     listado.ts reemplaza solo el resultado; las plantillas de "cargando" y "error" se copian cuando hacen falta.
     columnas: las del skeleton, como en x-tabla-skeleton. error: título del estado de error. --}}
@props(['columnas', 'error'])

<div {{ $attributes->merge(['class' => 'listado']) }} data-listado>
    <section class="panel panel-filtros">
        {{ $filtros }}
    </section>

    <x-panel :sinRelleno="true" class="panel-listado">
        <div class="listado-resultado" data-listado-resultado>
            {{ $slot }}
        </div>
    </x-panel>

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
</div>
