{{-- Paginación de todos los listados. Los enlaces ya traen la búsqueda y los filtros (withQueryString). --}}
@if ($paginator->hasPages())
    <nav class="paginacion" aria-label="Paginación">
        <ul>
            <li>
                @if ($paginator->onFirstPage())
                    <span class="paginacion-deshabilitado" aria-disabled="true">
                        <x-icono nombre="pagina-anterior" :tamano="18" />
                        <span class="solo-lector">Página anterior</span>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Página anterior" data-tooltip="Página anterior">
                        <x-icono nombre="pagina-anterior" :tamano="18" />
                    </a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="paginacion-separador" aria-hidden="true">…</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $pagina => $url)
                        <li>
                            @if ($pagina == $paginator->currentPage())
                                <span aria-current="page"><span class="solo-lector">Página </span>{{ $pagina }}</span>
                            @else
                                <a href="{{ $url }}" aria-label="Página {{ $pagina }}">{{ $pagina }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Página siguiente" data-tooltip="Página siguiente">
                        <x-icono nombre="pagina-siguiente" :tamano="18" />
                    </a>
                @else
                    <span class="paginacion-deshabilitado" aria-disabled="true">
                        <x-icono nombre="pagina-siguiente" :tamano="18" />
                        <span class="solo-lector">Página siguiente</span>
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif
