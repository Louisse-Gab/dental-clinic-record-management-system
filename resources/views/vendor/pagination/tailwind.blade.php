{{--
    DENTALLY pagination (overrides Laravel's default Tailwind pagination).
    Mobile: Previous / Next only. Larger screens: result count + page numbers.
--}}
@if ($paginator->hasPages())
    @php
        $btn = 'inline-flex min-w-9 items-center justify-center rounded-control border px-3 py-2 text-sm font-bold transition';
        $idle = 'border-line bg-surface text-slate-700 hover:border-primary-200 hover:bg-primary-50 hover:text-primary-700';
        $off = 'cursor-not-allowed border-line bg-slate-50 text-slate-400';
        $on = 'border-primary-700 bg-primary-700 text-white';
    @endphp

    <nav role="navigation" aria-label="Pagination" class="flex items-center justify-between gap-3">
        {{-- Mobile --}}
        <div class="flex w-full items-center justify-between gap-2 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="{{ $btn }} {{ $off }}">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $btn }} {{ $idle }}">Previous</a>
            @endif

            <span class="text-xs font-bold text-slate-500">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $btn }} {{ $idle }}">Next</a>
            @else
                <span class="{{ $btn }} {{ $off }}">Next</span>
            @endif
        </div>

        {{-- Tablet / desktop --}}
        <div class="hidden w-full items-center justify-between gap-4 sm:flex">
            <p class="text-sm text-slate-600">
                Showing <span class="font-bold">{{ $paginator->firstItem() }}</span>
                to <span class="font-bold">{{ $paginator->lastItem() }}</span>
                of <span class="font-bold">{{ $paginator->total() }}</span> results
            </p>

            <div class="flex flex-wrap items-center gap-1">
                @if ($paginator->onFirstPage())
                    <span class="{{ $btn }} {{ $off }}" aria-disabled="true" aria-label="Previous page">&lsaquo;</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $btn }} {{ $idle }}" aria-label="Previous page">&lsaquo;</a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="px-2 text-sm text-slate-400" aria-disabled="true">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span class="{{ $btn }} {{ $on }}" aria-current="page">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="{{ $btn }} {{ $idle }}" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $btn }} {{ $idle }}" aria-label="Next page">&rsaquo;</a>
                @else
                    <span class="{{ $btn }} {{ $off }}" aria-disabled="true" aria-label="Next page">&rsaquo;</span>
                @endif
            </div>
        </div>
    </nav>
@endif
