{{-- Grupo de campos relacionados: título (y descripción opcional) a la izquierda, campos a la derecha.
     En pantallas angostas el título queda arriba. --}}
@props(['titulo', 'descripcion' => null])

<fieldset {{ $attributes->merge(['class' => 'grupo-campos']) }}>
    <legend class="grupo-campos-titulo">
        <span>{{ $titulo }}</span>
        @if ($descripcion)
            <span class="grupo-campos-descripcion">{{ $descripcion }}</span>
        @endif
    </legend>
    <div class="grupo-campos-rejilla">
        {{ $slot }}
    </div>
</fieldset>
