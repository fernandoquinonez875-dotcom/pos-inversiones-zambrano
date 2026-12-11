{{-- Estado vacío: mensaje honesto y, si aplica, la acción principal en el slot. --}}
@props(['titulo', 'mensaje' => null, 'icono' => 'buscar'])

<div {{ $attributes->merge(['class' => 'estado']) }}>
    <span class="estado-icono"><x-icono :nombre="$icono" :tamano="24" /></span>
    <p class="estado-titulo">{{ $titulo }}</p>
    @if ($mensaje)
        <p class="estado-mensaje">{{ $mensaje }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="estado-acciones">{{ $slot }}</div>
    @endif
</div>
