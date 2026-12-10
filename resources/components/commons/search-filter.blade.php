@props([
    'action' => null,
    'method' => 'GET',
    'searchId' => null,
    'searchName' => 'q',
    'searchValue' => null,
    'searchLabel' => 'Search',
    'placeholder' => 'Search by keyword...',
    'resetUrl' => null,
    'resetAction' => null,
    'autoSubmit' => true,
    'countBadge' => null,
    'countId' => null,
    'filterGroupId' => null,
    'categories' => [],
    'formId' => null,
    'stacked' => false,
    'filterColumns' => 4,
])

@php
    $isLivewireRequest = request()->hasHeader('X-Livewire') || str_contains(url()->current(), '/livewire');
    $resolvedAction = $action ?? ($isLivewireRequest ? url()->previous() : url()->current());
    $cleanResetUrl = $resetUrl ?? (! $isLivewireRequest && request()->has('per_page') ? request()->fullUrlWithQuery([$searchName => null, 'role' => null, 'status' => null, 'type' => null, 'category' => null, 'module' => null, 'action' => null, 'date_from' => null, 'date_to' => null, 'page' => 1]) : $resolvedAction);
    $modelAttributes = $attributes->whereStartsWith('wire:model');
    $formAttributes = $attributes->whereStartsWith('wire:submit');
    $isLivewireForm = count($modelAttributes->getAttributes()) > 0 || count($formAttributes->getAttributes()) > 0 || $resetAction !== null;
    $resolvedSearchValue = $searchValue ?? (count($modelAttributes->getAttributes()) ? null : request($searchName));
    $hasCategories = !empty($categories);
    $nativeSubmit = $autoSubmit && !$hasCategories && !$isLivewireForm;
    $filterGridClasses = match ($filterColumns) {
        2 => 'order-3 grid min-w-0 grid-cols-1 gap-3 sm:col-span-4 sm:grid-cols-2',
        3 => 'order-3 grid min-w-0 grid-cols-1 gap-3 sm:col-span-4 sm:grid-cols-2 xl:grid-cols-3',
        default => 'order-3 grid min-w-0 grid-cols-1 gap-3 sm:col-span-4 sm:grid-cols-2 xl:grid-cols-4',
    };
@endphp

<x-ui.card :bodyClass="$hasCategories ? 'p-4 sm:p-5 flex flex-col gap-4' : ($stacked ? 'p-4 sm:p-5' : 'p-3')" overflow="visible"
    {{ $attributes->whereDoesntStartWith(['wire:model', 'wire:submit'])->merge(['class' => $hasCategories ? 'mb-8 sm:mb-10' : '']) }} data-search-filter-card>
    <form @if ($formId) id="{{ $formId }}" @endif method="{{ strtoupper($method) === 'POST' ? 'POST' : 'GET' }}" action="{{ $resolvedAction }}"
        class="m-0 {{ $hasCategories ? 'flex flex-col gap-4' : ($stacked ? 'grid grid-cols-1 gap-4 sm:grid-cols-4' : 'flex flex-col gap-3 lg:flex-row lg:flex-wrap lg:items-center') }}"
        {{ $formAttributes }} data-search-filter-form @if ($nativeSubmit) x-data="searchFilterForm" x-on:change="submit()" x-on:input.debounce.350ms="search($event)" @endif
        @if ((($hasCategories && $action === null) || $isLivewireForm) && !count($formAttributes->getAttributes())) x-data x-on:submit.prevent @endif>
        @if (strtoupper($method) === 'POST')
            @csrf
        @endif
        @if (request()->has('per_page'))
            <input type="hidden" name="per_page" value="{{ request('per_page') }}" />
        @endif
        @if (request()->has('role') && !isset($filters))
            <input type="hidden" name="role" value="{{ request('role') }}" />
        @endif
        @if (request()->has('status') && !isset($filters))
            <input type="hidden" name="status" value="{{ request('status') }}" />
        @endif
        <div class="{{ $stacked ? 'min-w-0 sm:col-span-3' : 'w-full min-w-0 flex-1 lg:min-w-48' }}">
            <x-ui.input :id="$searchId ?? $searchName" :name="$searchName" :value="$resolvedSearchValue" :placeholder="$placeholder"
                :label="$stacked ? $searchLabel : null" :aria-label="$searchLabel" icon="search" wrapperClass="m-0" {{ $attributes->whereStartsWith('wire:model') }} data-search-input />
        </div>
        @if ($hasCategories)
            <div class="flex flex-wrap items-center gap-2" @if ($filterGroupId) id="{{ $filterGroupId }}" @endif data-filter-group role="group" aria-label="Filter by category">
                @foreach ($categories as $category)
                    <x-commons.filter-pill wire:key="{{ ($filterGroupId ?? $formId ?? $searchId ?? $searchName).'-category-'.$loop->index }}" :label="$category['label']" :category="$category['category'] ?? $category['value'] ?? strtolower($category['label'])"
                        :value="$category['value'] ?? null" :count="$category['count'] ?? null" :active="$category['active'] ?? false" />
                @endforeach
            </div>
        @else
            @if (isset($filters) || $slot->isNotEmpty())
                <div class="{{ $stacked ? $filterGridClasses : 'flex w-full flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center lg:w-auto' }}">
                    {{ $filters ?? $slot }}
                </div>
            @endif
            @if ($resetAction)
                <x-ui.button :wire:click="$resetAction" variant="subtle" icon="rotate-ccw" :class="$stacked ? 'order-4 w-full self-end sm:order-2' : 'w-full lg:w-auto'" aria-label="Clear all filters and search" data-search-filter-clear>Clear</x-ui.button>
            @else
                <x-ui.button :href="$cleanResetUrl" variant="subtle" icon="rotate-ccw" class="w-full lg:w-auto" aria-label="Clear all filters and search" data-search-filter-clear>Clear</x-ui.button>
            @endif
        @endif
        @if ($countBadge !== null)
            <p class="m-0 text-xs text-slate-600 tabular-nums {{ $hasCategories ? '' : 'shrink-0' }}" @if ($countId) id="{{ $countId }}" @endif role="status" aria-live="polite" aria-atomic="true">{{ $countBadge }}</p>
        @endif
    </form>
</x-ui.card>
