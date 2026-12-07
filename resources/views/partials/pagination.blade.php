@if($paginator->hasPages())
    <nav class="mt-8 flex flex-wrap items-center justify-center gap-2" aria-label="Pagination">
        @if($paginator->onFirstPage())
            <span class="btn-ghost !py-2 !px-3 opacity-40">Prethodna</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="btn-ghost !py-2 !px-3">Prethodna</a>
        @endif

        @foreach($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
            @if($page == $paginator->currentPage())
                <span class="rounded-lg bg-lime px-3 py-2 text-sm font-semibold text-ink-950">{{ $page }}</span>
            @else
                <a href="{{ $url }}" class="btn-ghost !py-2 !px-3">{{ $page }}</a>
            @endif
        @endforeach

        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="btn-ghost !py-2 !px-3">Sledeća</a>
        @else
            <span class="btn-ghost !py-2 !px-3 opacity-40">Sledeća</span>
        @endif
    </nav>
@endif
