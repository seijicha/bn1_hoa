@props(['facilities', 'metrics' => [], 'categories' => [], 'selectedFacility' => null])

@php
    $tabs = [
        ['label' => 'All facilities', 'count' => $metrics['total'] ?? 0, 'value' => 'all'],
        ['label' => 'Operational', 'count' => $metrics['open_for_reservation'] ?? 0, 'value' => 'open'],
        ['label' => 'Under maintenance', 'count' => $metrics['maintenance'] ?? 0, 'value' => 'maintenance'],
        ['label' => 'Closed', 'count' => $metrics['closed'] ?? 0, 'value' => 'closed'],
    ];
    $tabs = array_map(fn ($tab) => [...$tab, 'active' => $this->status === $tab['value'], 'attributes' => ['wire:click' => "\$set('status', '{$tab['value']}')"]], $tabs);
@endphp

<div data-facilities-module>
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="flex flex-col gap-1.5">
                <h1 class="m-0 font-display text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Facilities &amp; Reservation Availability</h1>
                <p class="m-0 max-w-2xl text-sm leading-relaxed text-slate-600">Add community facilities, toggle whether they are open for reservation, and configure their allowed booking dates, days, and daily operating hours.</p>
            </div>
            <div class="flex shrink-0 items-center">
                <x-ui.button icon="plus" wire:click="createFacility">Add Facility</x-ui.button>
            </div>
        </header>

        @if ($this->notice)<span class="sr-only" role="status">{{ $this->notice }}</span>@endif

        <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
            <x-commons.stat-card compact label="Total facilities" :value="number_format($metrics['total'] ?? 0)" icon="building-2" description="All community venues" />
            <x-commons.stat-card compact label="Open for reservation" :value="number_format($metrics['open_for_reservation'] ?? 0)" icon="calendar-check" iconVariant="emerald" description="Accepting resident bookings" />
            <x-commons.stat-card compact label="Under maintenance" :value="number_format($metrics['maintenance'] ?? 0)" icon="wrench" iconVariant="amber" description="Scheduled upkeep or repairs" />
            <x-commons.stat-card compact label="Closed / unavailable" :value="number_format($metrics['closed'] ?? 0)" icon="lock" iconVariant="blue" description="Temporarily closed for booking" />
        </div>

        <x-ui.tabs :items="$tabs" />

        <x-commons.search-filter :stacked="true" :filterColumns="2" searchId="facility-search" searchLabel="Search facilities" wire:model.live.debounce.300ms="search" placeholder="Search facility name, code, location, or amenities…" resetAction="clearFilters" wire:submit="resetPage">
            <x-slot:filters>
                <x-ui.select id="facility-category" label="Facility category" wire:model.live="category" wrapperClass="m-0">
                    <option value="all">All categories</option>
                    <option value="court">Sports Court</option>
                    <option value="hall">Function Hall</option>
                    <option value="clubhouse">Clubhouse</option>
                    <option value="park">Park &amp; Pavilion</option>
                    <option value="pool">Swimming Pool</option>
                    <option value="other">Other Community Facility</option>
                </x-ui.select>
                <x-ui.select id="facility-open-filter" label="Reservation availability" wire:model.live="openFilter" wrapperClass="m-0">
                    <option value="all">All facilities</option>
                    <option value="1">Open for reservation</option>
                    <option value="0">Closed for reservation</option>
                </x-ui.select>
            </x-slot:filters>
        </x-commons.search-filter>

        <x-ui.card bodyClass="p-0" wire:loading.class="opacity-60">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 bg-slate-50/50 px-4 py-2.5">
                <div class="flex items-center gap-2">
                    <x-ui.icon name="building-2" :size="15" class="text-slate-500" />
                    <span class="text-xs font-semibold text-slate-700">Community Facilities Directory</span>
                    <span class="rounded-full bg-slate-200/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700">{{ number_format($facilities->total()) }}</span>
                </div>
                <p class="m-0 inline-flex items-center gap-1.5 text-xs font-medium text-primary" role="status" wire:loading.delay>
                    <span class="size-1.5 animate-pulse rounded-full bg-primary" aria-hidden="true"></span>
                    Updating facilities…
                </p>
            </div>
            <x-features.facilities.facility-table :facilities="$facilities" />
            {{ $facilities->links('vendor.pagination.tailwind', ['reactive' => true]) }}
        </x-ui.card>
    </div>

    <x-features.facilities.create-facility-modal />
    <x-features.facilities.edit-facility-modal />
    <x-features.facilities.view-facility-modal :facility="$selectedFacility" />
    <x-features.facilities.delete-facility-modal :facility="$selectedFacility" />
</div>
