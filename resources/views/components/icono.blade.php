{{-- Icono de línea del sprite public/img/iconos.svg (Lucide, licencia ISC; la caja registradora, Tabler, licencia MIT). Es decorativo: el texto o el aria-label del botón dicen qué hace. --}}
@props(['nombre', 'tamano' => 20])

<svg {{ $attributes->merge(['class' => 'icono']) }} width="{{ $tamano }}" height="{{ $tamano }}" viewBox="0 0 24 24"
     fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"
     aria-hidden="true" focusable="false"><use href="{{ asset('img/iconos.svg') }}#i-{{ $nombre }}"></use></svg>
