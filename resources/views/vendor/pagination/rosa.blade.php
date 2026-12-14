@if ($paginator->hasPages())
<nav class="pager" role="navigation" aria-label="Paginación">
    <span class="info">Mostrando {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} de {{ $paginator->total() }}</span>
    @if ($paginator->onFirstPage())
        <span class="disabled">‹ Anterior</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" rel="prev">‹ Anterior</a>
    @endif
    @foreach ($elements as $element)
        @if (is_string($element))
            <span class="disabled">{{ $element }}</span>
        @endif
        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="current" aria-current="page">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach
        @endif
    @endforeach
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" rel="next">Siguiente ›</a>
    @else
        <span class="disabled">Siguiente ›</span>
    @endif
</nav>
@endif
