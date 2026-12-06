@if ($paginator->hasPages())
    <nav class="pager" role="navigation" aria-label="Menu pages">
        @if ($paginator->onFirstPage())
            <span class="pager-btn pager-arrow is-disabled" aria-hidden="true">
                <i class="fa-solid fa-chevron-left"></i>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="pager-btn pager-arrow" rel="prev" aria-label="Previous page">
                <i class="fa-solid fa-chevron-left"></i>
            </a>
        @endif

        @for ($page = 1; $page <= $paginator->lastPage(); $page++)
            @if ($page === $paginator->currentPage())
                <span class="pager-btn is-current" aria-current="page">{{ $page }}</span>
            @else
                <a href="{{ $paginator->url($page) }}" class="pager-btn">{{ $page }}</a>
            @endif
        @endfor

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="pager-btn pager-arrow" rel="next" aria-label="Next page">
                <i class="fa-solid fa-chevron-right"></i>
            </a>
        @else
            <span class="pager-btn pager-arrow is-disabled" aria-hidden="true">
                <i class="fa-solid fa-chevron-right"></i>
            </span>
        @endif
    </nav>
@endif
