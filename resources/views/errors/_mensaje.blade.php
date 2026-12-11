{{-- Página de error dentro del sistema (con sesión iniciada): título, explicación y botón para volver.
     Recibe $titulo, $mensaje y opcionalmente $detalle e $icono. --}}
@php
    $anterior = url()->previous();
    // Si no hay página anterior o es la misma, se vuelve al inicio
    $volver = $anterior && $anterior !== url()->current() ? $anterior : route('inicio');
@endphp

<div class="encabezado-pagina">
    <h1>{{ $titulo }}</h1>
</div>

<x-panel>
    <x-estado-vacio :titulo="$mensaje" :mensaje="$detalle ?? null" :icono="$icono ?? 'aviso'">
        <x-boton :href="$volver">Volver a la página anterior</x-boton>
    </x-estado-vacio>
</x-panel>
