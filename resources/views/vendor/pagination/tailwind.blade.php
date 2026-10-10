<nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex flex-col sm:flex-row items-center justify-between gap-3 sm:gap-4 w-full text-center sm:text-left" data-pagination>
    <!-- Left: Showing records count & Per Page Selector -->
    <div class="flex flex-col sm:flex-row items-center justify-center sm:justify-start gap-2 sm:gap-3 text-xs text-slate-600 w-full sm:w-auto">
        <p class="m-0 font-medium text-center sm:text-left">
            @if ($paginator->total() > 0)
                {!! __('Showing') !!}
                @if ($paginator->firstItem())
                    <span class="font-bold text-slate-900">{{ $paginator->firstItem() }}</span>
                    {!! __('to') !!}
                    <span class="font-bold text-slate-900">{{ $paginator->lastItem() }}</span>
                @else
                    {{ $paginator->count() }}
                @endif
                {!! __('of') !!}
                <span class="font-bold text-slate-900">{{ $paginator->total() }}</span>
                {!! __('results') !!}
            @else
                {!! __('Showing') !!} <span class="font-bold text-slate-900">0</span> {!! __('results') !!}
            @endif
        </p>

        <span class="text-slate-300 hidden sm:inline">&bull;</span>

        <!-- Per Page Selection -->
        <div class="flex items-center justify-center gap-1.5" data-per-page-container>
            <label for="per_page_select" class="text-slate-500 font-medium whitespace-nowrap">Show:</label>
            <select
                id="per_page_select"
                class="py-1 px-2.5 text-xs font-semibold bg-white border border-slate-300 rounded-lg text-slate-800 focus:outline-hidden focus:border-primary focus:ring-1 focus:ring-primary cursor-pointer transition duration-150 shadow-2xs"
                onchange="window.location.href = this.value"
                aria-label="Select number of records per page"
            >
                @foreach([10, 15, 25, 50, 100] as $option)
                    <option
                        value="{{ request()->fullUrlWithQuery(['per_page' => $option, 'page' => 1]) }}"
                        {{ request('per_page', 15) == $option ? 'selected' : '' }}
                    >
                        {{ $option }} per page
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Right: Primary-Themed Page Navigation Buttons -->
    <div class="flex items-center justify-center gap-1 w-full sm:w-auto">
        @if ($paginator->hasPages())
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-300 bg-slate-50 border border-slate-200 cursor-not-allowed">
                    <x-ui.icon name="chevron-left" :size="15" />
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-700 bg-white border border-slate-300 hover:bg-primary/10 hover:text-primary hover:border-primary transition duration-150 no-underline shadow-2xs" aria-label="{{ __('pagination.previous') }}">
                    <x-ui.icon name="chevron-left" :size="15" />
                </a>
            @endif

            {{-- Pagination Page Number Elements (Capped to Max 3 Buttons) --}}
            @php
                $totalPages = $paginator->lastPage();
                $currentPage = $paginator->currentPage();

                if ($totalPages <= 3) {
                    $startPage = 1;
                    $endPage = $totalPages;
                } elseif ($currentPage <= 2) {
                    $startPage = 1;
                    $endPage = min(3, $totalPages);
                } elseif ($currentPage >= $totalPages - 1) {
                    $startPage = max(1, $totalPages - 2);
                    $endPage = $totalPages;
                } else {
                    $startPage = $currentPage - 1;
                    $endPage = $currentPage + 1;
                }
            @endphp

            @for ($page = $startPage; $page <= $endPage; $page++)
                @if ($page == $currentPage)
                    <span aria-current="page" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-xs font-bold text-white bg-primary border border-primary shadow-xs">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $paginator->url($page) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-primary/10 hover:text-primary hover:border-primary transition duration-150 no-underline shadow-2xs" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                        {{ $page }}
                    </a>
                @endif
            @endfor

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-700 bg-white border border-slate-300 hover:bg-primary/10 hover:text-primary hover:border-primary transition duration-150 no-underline shadow-2xs" aria-label="{{ __('pagination.next') }}">
                    <x-ui.icon name="chevron-right" :size="15" />
                </a>
            @else
                <span aria-disabled="true" aria-label="{{ __('pagination.next') }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-300 bg-slate-50 border border-slate-200 cursor-not-allowed">
                    <x-ui.icon name="chevron-right" :size="15" />
                </span>
            @endif
        @else
            {{-- When only 1 page or empty, display static disabled controls for layout symmetry --}}
            <span aria-disabled="true" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-300 bg-slate-50 border border-slate-200 cursor-not-allowed">
                <x-ui.icon name="chevron-left" :size="15" />
            </span>
            <span aria-current="page" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-xs font-bold text-white bg-primary border border-primary shadow-xs">
                1
            </span>
            <span aria-disabled="true" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-300 bg-slate-50 border border-slate-200 cursor-not-allowed">
                <x-ui.icon name="chevron-right" :size="15" />
            </span>
        @endif
    </div>
</nav>
