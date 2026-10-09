@props([
    'action' => null,
    'method' => 'GET',
    'searchId' => null,
    'searchName' => 'q',
    'searchValue' => null,
    'placeholder' => 'Search by keyword...',
    'resetUrl' => null,
    'autoSubmit' => true,
    'countBadge' => null,
    'countId' => null,
    'filterGroupId' => null,
    'categories' => [],
    'formId' => null,
])

@php
    $resolvedAction = $action ?? url()->current();
    $cleanResetUrl = $resetUrl ?? (request()->has('per_page') ? request()->fullUrlWithQuery([$searchName => null, 'role' => null, 'status' => null, 'type' => null, 'category' => null, 'module' => null, 'action' => null, 'date_from' => null, 'date_to' => null, 'page' => 1]) : $resolvedAction);
    $resolvedSearchValue = $searchValue ?? request($searchName);
    $hasCategories = !empty($categories);
@endphp

<x-ui.card {{ $attributes->merge(['class' => ($hasCategories ? 'bg-white border border-slate-200 rounded-2xl p-6 sm:p-7 mb-10 sm:mb-12 shadow-sm' : 'p-2 sm:p-2.5 shadow-xs overflow-visible')]) }} data-search-filter-card>
    <form
        @if($formId) id="{{ $formId }}" @endif
        method="{{ strtoupper($method) === 'POST' ? 'POST' : 'GET' }}"
        action="{{ $resolvedAction }}"
        class="{{ $hasCategories ? 'space-y-5 m-0' : 'flex flex-col md:flex-row items-center gap-2.5 sm:gap-3 m-0' }}"
        data-search-filter-form
        @if($autoSubmit) data-auto-submit="true" @endif
    >
        @if(strtoupper($method) === 'POST')
            @csrf
        @endif

        {{-- Preserve per_page parameter if present in query --}}
        @if(request()->has('per_page'))
            <input type="hidden" name="per_page" value="{{ request('per_page') }}" />
        @endif

        @if(request()->has('role') && !isset($filters))
            <input type="hidden" name="role" value="{{ request('role') }}" />
        @endif

        @if(request()->has('status') && !isset($filters))
            <input type="hidden" name="status" value="{{ request('status') }}" />
        @endif

        <!-- Search Input Row / Element -->
        <div class="{{ $hasCategories ? 'w-full' : 'w-full md:flex-1 relative' }}">
            <x-ui.input
                :id="$searchId ?? $searchName"
                :name="$searchName"
                :value="$resolvedSearchValue"
                :placeholder="$placeholder"
                icon="search"
                :suffixText="$countBadge"
                :suffixId="$countId"
                wrapperClass="m-0"
                data-search-input
            />
        </div>

        @if($hasCategories)
            <!-- Category Filter Pills Mode -->
            <div class="flex flex-wrap gap-2.5 items-center" @if($filterGroupId) id="{{ $filterGroupId }}" @endif>
                @foreach($categories as $category)
                    <x-commons.filter-pill
                        :label="$category['label']"
                        :category="$category['category'] ?? $category['value'] ?? strtolower($category['label'])"
                        :active="$category['active'] ?? false"
                    />
                @endforeach
            </div>
        @else
            <!-- Custom Filter Controls Slot (Symmetrical Selects) -->
            @if (isset($filters) || (isset($slot) && trim($slot)))
                <div class="w-full md:w-auto flex flex-col sm:flex-row gap-3 items-center shrink-0">
                    {{ $filters ?? $slot }}
                </div>
            @endif

            <!-- Clear Button (Always Displayed in toolbar mode) -->
            <div class="w-full md:w-auto shrink-0">
                <x-ui.button
                    type="button"
                    variant="subtle"
                    size="md"
                    :href="$cleanResetUrl"
                    icon="rotate-ccw"
                    title="Clear all filters and search"
                    aria-label="Clear all filters and search"
                    class="w-full md:w-auto"
                    data-search-filter-clear
                >
                    Clear
                </x-ui.button>
            </div>
        @endif
    </form>
</x-ui.card>
