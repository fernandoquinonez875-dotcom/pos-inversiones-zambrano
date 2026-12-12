{{-- Página de error dentro del sistema (con sesión iniciada): título, explicación y botón para volver.
     Recibe $titulo, $mensaje y opcionalmente $detalle, $icono y $codigo. --}}
@php
    $anterior = url()->previous();
    // Si no hay página anterior o es la misma, se ofrece ir al inicio
    $hayAnterior = $anterior && $anterior !== url()->current();
@endphp

<div class="encabezado-pagina">
    <h1>{{ $titulo }}</h1>
</div>

<x-panel>
    <x-estado-vacio :titulo="$mensaje" :mensaje="$detalle ?? null" :icono="$icono ?? 'aviso'">
        @if ($hayAnterior)
            <x-boton :href="$anterior" variante="secundario">Volver a la página anterior</x-boton>
        @endif
        <x-boton :href="route('inicio')" icono="inicio">Ir al inicio</x-boton>
    </x-estado-vacio>
    @isset($codigo)
        <p class="error-codigo">Código del error: {{ $codigo }}</p>
    @endisset
</x-panel>
