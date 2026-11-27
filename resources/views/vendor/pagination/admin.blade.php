@if ($paginator->hasPages())
    <nav class="flex items-center justify-between gap-3 pt-5 text-sm" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="rounded-lg border border-stone-200 bg-white px-4 py-2 text-stone-400">&larr; Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-lg border border-stone-300 bg-white px-4 py-2 font-medium hover:bg-stone-50">&larr; Previous</a>
        @endif

        <span class="text-stone-500">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-lg border border-stone-300 bg-white px-4 py-2 font-medium hover:bg-stone-50">Next &rarr;</a>
        @else
            <span class="rounded-lg border border-stone-200 bg-white px-4 py-2 text-stone-400">Next &rarr;</span>
        @endif
    </nav>
@endif
