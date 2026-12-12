{{-- Barra de una cifra frente a su referencia. Es decorativa: el texto de al lado dice
     los números, por eso va con aria-hidden. valor, maximo y marca son números en las mismas
     unidades; la escala se estira sola si el valor pasa del máximo, para que la marca siga
     diciendo algo en vez de quedar la barra siempre llena. tono da el color. --}}
@props(['valor', 'maximo', 'tono' => 'azul', 'marca' => null])

@php
    $valor = (float) $valor;
    $maximo = (float) $maximo;
    $marca = $marca === null ? null : (float) $marca;

    // La escala llega hasta lo más alto que haya que dibujar
    $escala = max($maximo, $valor, $marca ?? 0);

    $porcentaje = $escala > 0 ? round($valor / $escala * 100) : 0;
    $porcentajeMarca = $escala > 0 && $marca !== null ? round($marca / $escala * 100) : null;
@endphp

<div class="barra barra-{{ $tono }}" aria-hidden="true">
    <span class="barra-relleno" style="width: {{ max(0, min(100, $porcentaje)) }}%"></span>
    @if ($porcentajeMarca !== null)
        <span class="barra-marca" style="left: {{ max(0, min(100, $porcentajeMarca)) }}%"></span>
    @endif
</div>
