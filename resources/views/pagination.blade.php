@if ($paginator->hasPages())
    <p class="pages">
        @if ($paginator->previousPageUrl())
            <a href="{{ $paginator->previousPageUrl() }}">Anterior</a>
        @endif
        Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}
        @if ($paginator->nextPageUrl())
            <a href="{{ $paginator->nextPageUrl() }}">Siguiente</a>
        @endif
    </p>
@endif
