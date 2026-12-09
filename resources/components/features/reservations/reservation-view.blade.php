@props([
    'reservations',
    'metrics' => [],
    'facilities' => collect(),
    'reservableFacilities' => collect(),
    'calendarDays' => [],
    'currentMonthValue' => '',
    'currentMonthLabel' => '',
    'selectedReservation' => null,
    'residents' => collect(),
    'activeFormFacility' => null,
    'feePreview' => [],
])

@php
    $tabs = [
        ['label' => 'All bookings', 'count' => $metrics['total'] ?? 0, 'value' => 'all'],
        ['label' => 'Pending review', 'count' => $metrics['pending'] ?? 0, 'value' => 'pending'],
        ['label' => 'Approved', 'count' => $metrics['approved'] ?? 0, 'value' => 'approved'],
    ];
    $tabs = array_map(fn ($tab) => [...$tab, 'active' => $this->status === $tab['value'], 'attributes' => ['wire:click' => "\$set('status', '{$tab['value']}')"]], $tabs);
@endphp

<div data-reservation-calendar-module>
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="flex flex-col gap-1.5">
                <h1 class="m-0 font-display text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Facility Reservation Calendar</h1>
                <p class="m-0 max-w-2xl text-sm leading-relaxed text-slate-600">View monthly facility schedules, check date and time slot availability across community venues, and manage homeowner or guest bookings.</p>
            </div>
            <div class="flex shrink-0 items-center">
                <x-ui.button icon="calendar-plus" wire:click="createReservation">Schedule Reservation</x-ui.button>
            </div>
        </header>

        @if ($this->notice)<span class="sr-only" role="status">{{ $this->notice }}</span>@endif

        <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
            <x-commons.stat-card compact label="Total reservations" :value="number_format($metrics['total'] ?? 0)" icon="calendar" description="All recorded bookings" />
            <x-commons.stat-card compact label="Upcoming schedules" :value="number_format($metrics['upcoming'] ?? 0)" icon="calendar-clock" iconVariant="blue" description="Today & future bookings" />
            <x-commons.stat-card compact label="Pending review" :value="number_format($metrics['pending'] ?? 0)" icon="clock" iconVariant="amber" description="Awaiting approval or payment" />
            <x-commons.stat-card compact label="Approved bookings" :value="number_format($metrics['approved'] ?? 0)" icon="circle-check" iconVariant="emerald" description="Confirmed time slots" />
        </div>

        <x-features.reservations.reservation-calendar-grid
            :calendarDays="$calendarDays"
            :currentMonthLabel="$currentMonthLabel"
            :facilities="$facilities"
        />

        <x-ui.tabs :items="$tabs" />

        <x-commons.search-filter :stacked="true" :filterColumns="4" searchId="reservation-search" searchLabel="Search reservations" wire:model.live.debounce.300ms="search" placeholder="Search reference, event title, booker name, facility, or OR number…" resetAction="clearFilters" wire:submit="resetPage">
            <x-slot:filters>
                <x-ui.select id="reservation-facility-filter" label="Facility" wire:model.live="facilityFilter" wrapperClass="m-0">
                    <option value="all">All facilities</option>
                    @foreach ($facilities as $facilityItem)
                        <option value="{{ $facilityItem->id }}">{{ $facilityItem->name }} ({{ $facilityItem->code }})</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select id="reservation-purpose-filter" label="Event purpose" wire:model.live="purpose" wrapperClass="m-0">
                    <option value="all">All purposes</option>
                    <option value="sports">Sports &amp; Recreation</option>
                    <option value="assembly">HOA Assembly / Meeting</option>
                    <option value="private_event">Private Celebration / Event</option>
                    <option value="community_program">Community Program</option>
                    <option value="other">General Reservation</option>
                </x-ui.select>
                <x-ui.select id="reservation-payment-filter" label="Payment status" wire:model.live="paymentFilter" wrapperClass="m-0">
                    <option value="all">All payment states</option>
                    <option value="unpaid">Unpaid</option>
                    <option value="partial">Partial Payment</option>
                    <option value="paid">Paid</option>
                    <option value="waived">Fee Waived</option>
                    <option value="refunded">Refunded</option>
                </x-ui.select>
                <x-ui.date id="reservation-date-filter" label="Reservation date" wire:model.live="dateFilter" wrapperClass="m-0" />
            </x-slot:filters>
        </x-commons.search-filter>

        <x-ui.card bodyClass="p-0" wire:loading.class="opacity-60">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 bg-slate-50/50 px-4 py-2.5">
                <div class="flex items-center gap-2">
                    <x-ui.icon name="calendar" :size="15" class="text-slate-500" />
                    <span class="text-xs font-semibold text-slate-700">Scheduled Facility Reservations</span>
                    <span class="rounded-full bg-slate-200/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700">{{ number_format($reservations->total()) }}</span>
                    @if ($this->dateFilter !== '')
                        <span class="inline-flex items-center gap-1 rounded-full bg-primary/10 px-2.5 py-0.5 text-[11px] font-semibold text-primary">
                            Filtered: {{ \Carbon\Carbon::parse($this->dateFilter)->format('M j, Y') }}
                            <button type="button" wire:click="$set('dateFilter', '')" class="cursor-pointer border-0 bg-transparent p-0 text-primary hover:text-primary-hover" aria-label="Clear selected date filter">&times;</button>
                        </span>
                    @endif
                </div>
                <p class="m-0 inline-flex items-center gap-1.5 text-xs font-medium text-primary" role="status" wire:loading.delay>
                    <span class="size-1.5 animate-pulse rounded-full bg-primary" aria-hidden="true"></span>
                    Updating calendar…
                </p>
            </div>
            <x-features.reservations.reservation-table :reservations="$reservations" />
            {{ $reservations->links('vendor.pagination.tailwind', ['reactive' => true]) }}
        </x-ui.card>
    </div>

    <x-features.reservations.create-reservation-modal :facilities="$facilities" :residents="$residents" :activeFormFacility="$activeFormFacility" :feePreview="$feePreview" />
    <x-features.reservations.edit-reservation-modal :facilities="$facilities" :residents="$residents" :activeFormFacility="$activeFormFacility" :feePreview="$feePreview" />
    <x-features.reservations.view-reservation-modal :reservation="$selectedReservation" />
    <x-features.reservations.delete-reservation-modal :reservation="$selectedReservation" :action="$this->pendingAction" />
</div>

