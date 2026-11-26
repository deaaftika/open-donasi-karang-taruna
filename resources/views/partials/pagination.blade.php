@if ($paginator->hasPages())
<nav class="pager" role="navigation" aria-label="Halaman">
    @if ($paginator->onFirstPage())
        <span class="btn btn-outline btn-sm" aria-disabled="true" style="opacity:.45">Sebelumnya</span>
    @else
        <a class="btn btn-outline btn-sm" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
    @endif

    <span class="muted">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>

    @if ($paginator->hasMorePages())
        <a class="btn btn-outline btn-sm" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
    @else
        <span class="btn btn-outline btn-sm" aria-disabled="true" style="opacity:.45">Berikutnya</span>
    @endif
</nav>
@endif
