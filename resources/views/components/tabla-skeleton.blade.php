{{-- Skeleton de una tabla mientras carga: mismo encabezado y filas de la misma altura que las reales.
     columnas: lista de [titulo, tipo]. Tipos: texto, largo, num, badge, acciones. --}}
@props(['columnas', 'filas' => 10])

@php
    // Anchos que se alternan para que las filas no se vean iguales
    $anchos = ['skeleton-largo', 'skeleton-medio', 'skeleton-largo', 'skeleton-corto', 'skeleton-medio'];
@endphp

<div class="tabla-contenedor" aria-busy="true">
    <span class="solo-lector" role="status">Cargando…</span>
    <table {{ $attributes->merge(['class' => 'tabla tabla-cargando']) }} aria-hidden="true">
        <thead>
            <tr>
                @foreach ($columnas as [$titulo, $tipo])
                    <th scope="col" @class(['num' => $tipo === 'num'])>{{ $titulo }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @for ($i = 0; $i < $filas; $i++)
                <tr>
                    @foreach ($columnas as $c => [$titulo, $tipo])
                        <td @class(['num' => $tipo === 'num'])>
                            @switch($tipo)
                                @case('num')
                                    <span class="skeleton skeleton-corto"></span>
                                    @break
                                @case('badge')
                                    <span class="skeleton skeleton-badge"></span>
                                    @break
                                @case('acciones')
                                    <span class="skeleton skeleton-acciones"></span>
                                    @break
                                @case('largo')
                                    <span class="skeleton {{ $anchos[($i + $c) % 5] }}"></span>
                                    @break
                                @default
                                    <span class="skeleton {{ ($i + $c) % 2 ? 'skeleton-medio' : 'skeleton-corto' }}"></span>
                            @endswitch
                        </td>
                    @endforeach
                </tr>
            @endfor
        </tbody>
    </table>
</div>
