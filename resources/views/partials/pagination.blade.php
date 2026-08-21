@if ($paginator->hasPages())
    <nav class="pagination">
        <span>Menampilkan {{ $paginator->firstItem() }}-{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data</span>
        <span style="display: flex; gap: 8px;">
            @if ($paginator->onFirstPage())
                <span class="btn btn-outline btn-sm" style="opacity: 0.5; pointer-events: none;">Sebelumnya</span>
            @else
                <a class="btn btn-outline btn-sm" href="{{ $paginator->previousPageUrl() }}">Sebelumnya</a>
            @endif

            @if ($paginator->hasMorePages())
                <a class="btn btn-outline btn-sm" href="{{ $paginator->nextPageUrl() }}">Berikutnya</a>
            @else
                <span class="btn btn-outline btn-sm" style="opacity: 0.5; pointer-events: none;">Berikutnya</span>
            @endif
        </span>
    </nav>
@endif
