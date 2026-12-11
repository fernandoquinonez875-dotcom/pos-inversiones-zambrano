{{-- Panel blanco. Con titulo muestra una cabecera; el slot "acciones" va a su derecha.
     :sinRelleno="true" para que una tabla llegue a los bordes. --}}
@props(['titulo' => null, 'sinRelleno' => false])

<section {{ $attributes->merge(['class' => 'panel'.($sinRelleno ? ' panel-sin-relleno' : '')]) }}>
    @if ($titulo || isset($acciones))
        <header class="panel-cabecera">
            @if ($titulo) <h2>{{ $titulo }}</h2> @endif
            @isset($acciones)
                <div class="acciones">{{ $acciones }}</div>
            @endisset
        </header>
    @endif
    <div class="panel-cuerpo">
        {{ $slot }}
    </div>
</section>
