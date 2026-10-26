@php
    $reactive = $reactive ?? false;
    $hasTotal = $paginator instanceof Illuminate\Contracts\Pagination\LengthAwarePaginator;
    $perPageSelectId = 'pagination-'.$paginator->getPageName().'-per-page';
@endphp

<nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex flex-col sm:flex-row sm:flex-wrap items-center justify-between gap-3 sm:gap-4 w-full px-4 sm:px-6 py-4 border-t border-slate-200 rounded-b-xl bg-slate-50/50 text-center sm:text-left" @if ($reactive) data-livewire-pagination @endif @if (!$reactive) x-data="paginationControls(@js($paginator->getPageName()))" x-on:change="changeSize($event)" @endif data-pagination data-page-name="{{ $paginator->getPageName() }}">
    <!-- Left: Showing records count & Per Page Selector -->
    <div class="flex flex-col sm:flex-row items-center justify-center sm:justify-start gap-2 sm:gap-3 text-xs text-slate-600 w-full sm:w-auto">
        <p class="m-0 font-medium text-center sm:text-left">
            @if ($paginator->count() > 0)
                {!! __('Showing') !!}
                @if ($paginator->firstItem())
                    <span class="font-bold text-slate-900">{{ $paginator->firstItem() }}</span>
                    {!! __('to') !!}
                    <span class="font-bold text-slate-900">{{ $paginator->lastItem() }}</span>
                @else
                    {{ $paginator->count() }}
                @endif
                @if ($hasTotal)
                {!! __('of') !!}
                <span class="font-bold text-slate-900">{{ $paginator->total() }}</span>
                @endif
                {!! __('results') !!}
            @else
                {!! __('Showing') !!} <span class="font-bold text-slate-900">0</span> {!! __('results') !!}
            @endif
        </p>

        <span class="text-slate-300 hidden sm:inline">&bull;</span>

        <!-- Per Page Selection -->
        <div class="flex items-center justify-center gap-1.5" data-per-page-container>
            <label for="{{ $perPageSelectId }}-trigger" class="text-slate-500 font-medium whitespace-nowrap">Show:</label>
            <x-ui.select
                :id="$perPageSelectId"
                name="pagination_per_page"
                :wire:model.live="$reactive ? 'perPage' : null"
                :value="$paginator->perPage()"
                size="sm"
                placement="top"
                wrapperClass="w-36 mb-0"
                aria-label="Select number of records per page"
            >
                @foreach([10, 15, 25, 50, 100] as $option)
                    <option value="{{ $option }}">{{ $option }} per page</option>
                @endforeach
            </x-ui.select>
        </div>
    </div>

    <!-- Right: Primary-Themed Page Navigation Buttons -->
    <div class="flex items-center justify-center gap-1 w-full sm:w-auto">
        @if ($paginator->hasPages())
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="{{ __('Previous page') }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-300 bg-slate-50 border border-slate-200 cursor-not-allowed">
                    <x-ui.icon name="chevron-left" :size="15" />
                </span>
            @else
                <a @if ($reactive) wire:click.prevent="previousPage('{{ $paginator->getPageName() }}')" wire:loading.attr="aria-disabled" @endif href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-700 bg-white border border-slate-300 hover:bg-primary/10 hover:text-primary hover:border-primary transition duration-150 no-underline shadow-2xs" aria-label="{{ __('Previous page') }}">
                    <x-ui.icon name="chevron-left" :size="15" />
                </a>
            @endif

            {{-- Pagination Page Number Elements (Capped to Max 3 Buttons) --}}
            @if ($hasTotal)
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
                    <a @if ($reactive) wire:click.prevent="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')" wire:loading.attr="aria-disabled" @endif href="{{ $paginator->url($page) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-primary/10 hover:text-primary hover:border-primary transition duration-150 no-underline shadow-2xs" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                        {{ $page }}
                    </a>
                @endif
            @endfor
            @else
                <span aria-current="page" class="inline-flex size-8 items-center justify-center rounded-lg border border-primary bg-primary text-xs font-bold text-white">{{ $paginator->currentPage() }}</span>
            @endif

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a @if ($reactive) wire:click.prevent="nextPage('{{ $paginator->getPageName() }}')" wire:loading.attr="aria-disabled" @endif href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-700 bg-white border border-slate-300 hover:bg-primary/10 hover:text-primary hover:border-primary transition duration-150 no-underline shadow-2xs" aria-label="{{ __('Next page') }}">
                    <x-ui.icon name="chevron-right" :size="15" />
                </a>
            @else
                <span aria-disabled="true" aria-label="{{ __('Next page') }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-300 bg-slate-50 border border-slate-200 cursor-not-allowed">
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
