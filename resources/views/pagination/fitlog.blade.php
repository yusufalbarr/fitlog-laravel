@if ($paginator->hasPages())
    <nav class="pagination" role="navigation" aria-label="Paginasi">
        @if ($paginator->onFirstPage())
            <span class="btn btn-ghost btn-sm disabled">‹ Sebelumnya</span>
        @else
            <a class="btn btn-ghost btn-sm" href="{{ $paginator->previousPageUrl() }}" rel="prev">‹ Sebelumnya</a>
        @endif

        <span class="muted small">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a class="btn btn-ghost btn-sm" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya ›</a>
        @else
            <span class="btn btn-ghost btn-sm disabled">Berikutnya ›</span>
        @endif
    </nav>
@endif
