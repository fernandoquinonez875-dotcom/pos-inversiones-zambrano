@if ($paginator->hasPages())
    <nav class="paginacion" aria-label="Paginación">
        @if ($paginator->onFirstPage())
            <span class="deshabilitado">Anterior</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}">Anterior</a>
        @endif

        <span>Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">Siguiente</a>
        @else
            <span class="deshabilitado">Siguiente</span>
        @endif
    </nav>
@endif
