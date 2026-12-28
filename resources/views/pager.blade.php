@if ($paginator->hasPages())
<nav class="pager" aria-label="Pages">
    @if (! $paginator->onFirstPage()) <a href="{{ $paginator->previousPageUrl() }}" rel="prev">← Newer</a> @endif
    @if ($paginator->hasMorePages()) <a href="{{ $paginator->nextPageUrl() }}" rel="next">Older →</a> @endif
</nav>
@endif
