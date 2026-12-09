@props([
    'calendarDays' => [],
    'currentMonthLabel' => '',
    'facilities' => collect(),
])

@php
    $selectedFacility = ($this->facilityFilter !== 'all' && is_numeric($this->facilityFilter))
        ? $facilities->firstWhere('id', (int) $this->facilityFilter)
        : null;
@endphp

<x-ui.card bodyClass="p-0" data-reservation-calendar-grid>
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200/80 bg-slate-50/70 px-4 py-3 sm:px-5">
        <div class="flex flex-wrap items-center gap-2.5">
            <span class="flex size-8 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <x-ui.icon name="calendar" :size="17" />
            </span>
            <div>
                <h2 class="m-0 font-display text-base font-bold text-slate-950 sm:text-lg">{{ $currentMonthLabel }}</h2>
                <p class="m-0 text-xs text-slate-500">
                    @if ($selectedFacility)
                        Showing availability &amp; bookings for <strong>{{ $selectedFacility->name }}</strong> ({{ $selectedFacility->formatted_hours }} &middot; {{ $selectedFacility->formatted_available_days }})
                    @else
                        Showing combined schedule across all community facilities. Click any date to filter or schedule.
                    @endif
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <div class="hidden items-center gap-3 pr-2 text-[11px] font-medium text-slate-600 md:flex">
                <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-full bg-emerald-500"></span>Approved</span>
                <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-full bg-amber-500"></span>Pending</span>
                @if ($selectedFacility)
                    <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-full bg-slate-300"></span>Unavailable day</span>
                @endif
            </div>
            <div class="flex items-center gap-1">
                <x-ui.button variant="white" size="sm" icon="chevron-left" wire:click="previousMonth" aria-label="Previous month" />
                <x-ui.button variant="white" size="sm" wire:click="goToToday">Today</x-ui.button>
                <x-ui.button variant="white" size="sm" icon="chevron-right" wire:click="nextMonth" aria-label="Next month" />
            </div>
        </div>
    </div>

    <div class="grid grid-cols-7 border-b border-slate-200/80 bg-slate-50/40 text-center text-[11px] font-bold uppercase tracking-wider text-slate-500">
        @foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $dayHeading)
            <div class="py-2">{{ $dayHeading }}</div>
        @endforeach
    </div>

    <div class="grid grid-cols-7 divide-x divide-y divide-slate-200/70">
        @foreach ($calendarDays as $cell)
            @php
                $isSelectedDate = $this->dateFilter === $cell['date'];
                $cellBg = ! $cell['is_current_month']
                    ? 'bg-slate-50/60 text-slate-400'
                    : (! $cell['is_facility_open'] ? 'bg-slate-100/60 text-slate-500' : 'bg-white text-slate-900');
            @endphp
            <div
                wire:key="cal-day-{{ $cell['date'] }}"
                class="min-h-24 p-1.5 transition sm:min-h-28 sm:p-2 {{ $cellBg }} {{ $isSelectedDate ? 'ring-2 ring-inset ring-primary bg-primary/5' : 'hover:bg-slate-50/80' }}"
            >
                <div class="flex items-center justify-between gap-1">
                    <button
                        type="button"
                        wire:click="selectCalendarDate('{{ $cell['date'] }}')"
                        class="inline-flex size-6 cursor-pointer items-center justify-center rounded-full border-0 text-xs font-semibold transition {{ $cell['is_today'] ? 'bg-primary text-white shadow-xs' : ($isSelectedDate ? 'bg-primary/15 text-primary' : 'bg-transparent text-inherit hover:bg-slate-200/70') }}"
                        title="Filter reservations on {{ $cell['date'] }}"
                    >
                        {{ $cell['day'] }}
                    </button>

                    @if ($cell['is_current_month'] && $cell['is_facility_open'])
                        <button
                            type="button"
                            wire:click="createReservation('{{ $cell['date'] }}')"
                            class="cursor-pointer rounded border-0 bg-transparent px-1 py-0.5 text-[10px] font-semibold text-slate-400 opacity-80 transition hover:bg-primary/10 hover:text-primary"
                            title="Book on {{ $cell['date'] }}"
                            aria-label="Book on {{ $cell['date'] }}"
                        >
                            + Book
                        </button>
                    @elseif ($cell['is_current_month'] && ! $cell['is_facility_open'])
                        <span class="rounded bg-slate-200/80 px-1.5 py-0.5 text-[10px] font-medium text-slate-600">Closed</span>
                    @endif
                </div>

                <div class="mt-1.5 flex flex-col gap-1">
                    @foreach ($cell['reservations'] as $item)
                        @php
                            $pillClass = match ($item['status']) {
                                'approved' => 'border-emerald-200 bg-emerald-50/90 text-emerald-900 hover:bg-emerald-100',
                                'pending' => 'border-amber-200 bg-amber-50/90 text-amber-900 hover:bg-amber-100',
                                default => 'border-slate-200 bg-slate-100 text-slate-700 hover:bg-slate-200/80',
                            };
                        @endphp
                        <button
                            type="button"
                            wire:click="showReservation({{ $item['id'] }})"
                            class="flex w-full cursor-pointer flex-col items-start rounded-md border px-1.5 py-1 text-left transition {{ $pillClass }}"
                            title="{{ $item['facility_name'] }} — {{ $item['event_title'] }} ({{ $item['time_range'] }})"
                        >
                            <span class="w-full truncate text-[10px] font-bold leading-tight">{{ $item['facility_name'] }}</span>
                            <span class="w-full truncate text-[10px] leading-tight opacity-85">{{ $item['time_range'] }}</span>
                        </button>
                    @endforeach

                    @if ($cell['more_count'] > 0)
                        <button
                            type="button"
                            wire:click="selectCalendarDate('{{ $cell['date'] }}')"
                            class="cursor-pointer border-0 bg-transparent p-0 text-left text-[10px] font-semibold text-primary hover:underline"
                        >
                            +{{ $cell['more_count'] }} more {{ Str::plural('booking', $cell['more_count']) }}
                        </button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</x-ui.card>

