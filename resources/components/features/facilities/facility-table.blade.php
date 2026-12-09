@props(['facilities'])

<x-ui.table :headers="['Facility & Location', 'Reservation Availability', 'Date & Time Schedule', 'Rates & Capacity', 'Actions']" data-facility-table-wrapper>
    @forelse ($facilities as $facility)
        @php
            $categoryVariant = match ($facility->category) {
                'court' => 'primary',
                'hall', 'clubhouse' => 'info',
                'park' => 'success',
                'pool' => 'info',
                default => 'neutral',
            };
            $categoryIcon = match ($facility->category) {
                'court' => 'trophy',
                'hall', 'clubhouse' => 'building-2',
                'park' => 'trees',
                'pool' => 'waves',
                default => 'map-pin',
            };
        @endphp
        <tr wire:key="facility-{{ $facility->id }}" class="transition-colors hover:bg-slate-50/70">
            <td class="min-w-68 px-4 py-3.5 align-top">
                <div class="flex flex-col gap-1.5">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] font-medium text-slate-600">{{ $facility->code }}</code>
                        <x-ui.badge :variant="$categoryVariant" :icon="$categoryIcon" size="sm">{{ $facility->category_label }}</x-ui.badge>
                    </div>
                    <button type="button" wire:click="showFacility({{ $facility->id }})" class="cursor-pointer border-0 bg-transparent p-0 text-left text-sm font-semibold leading-snug text-slate-950 hover:text-primary hover:underline focus-visible:outline-2 focus-visible:outline-primary">{{ $facility->name }}</button>
                    <div class="flex items-start gap-1.5 text-xs text-slate-600">
                        <x-ui.icon name="map-pin" :size="13" class="mt-0.5 shrink-0 text-slate-400" />
                        <span>{{ $facility->location }}</span>
                    </div>
                </div>
            </td>
            <td class="min-w-48 px-4 py-3.5 align-top">
                <div class="flex flex-col items-start gap-2">
                    <div class="flex flex-wrap items-center gap-1.5">
                        @if ($facility->is_open_for_reservation && $facility->status === 'open')
                            <x-ui.badge variant="success" :dot="true">Open for Reservation</x-ui.badge>
                        @else
                            <x-ui.badge variant="neutral" icon="lock">Closed for Reservation</x-ui.badge>
                        @endif
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5">
                        <x-ui.badge :variant="$facility->status_badge_variant" size="sm">{{ $facility->status_label }}</x-ui.badge>
                        <button type="button" wire:click="toggleReservation({{ $facility->id }})" class="cursor-pointer rounded-md border border-slate-200 bg-white px-2 py-0.5 text-[11px] font-semibold text-slate-700 transition hover:border-primary/40 hover:bg-primary/5 hover:text-primary">
                            {{ $facility->is_open_for_reservation ? 'Close booking' : 'Open booking' }}
                        </button>
                    </div>
                </div>
            </td>
            <td class="min-w-60 px-4 py-3.5 align-top text-sm text-slate-700">
                <div class="flex flex-col gap-1.5">
                    <div class="flex items-center gap-1.5">
                        <x-ui.icon name="clock" :size="13" class="shrink-0 text-slate-400" />
                        <span class="text-xs font-semibold text-slate-900">{{ $facility->formatted_hours }}</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <x-ui.icon name="calendar" :size="13" class="shrink-0 text-slate-400" />
                        <span class="text-xs font-medium text-slate-700">{{ $facility->formatted_available_days }}</span>
                    </div>
                    <p class="m-0 pl-5 text-[11px] text-slate-500">
                        Window: {{ $facility->formatted_date_window }}
                        @if (count($facility->unavailable_dates_list) > 0)
                            &middot; <span class="font-medium text-amber-700">{{ count($facility->unavailable_dates_list) }} blackout {{ Str::plural('date', count($facility->unavailable_dates_list)) }}</span>
                        @endif
                    </p>
                </div>
            </td>
            <td class="min-w-44 px-4 py-3.5 align-top text-sm text-slate-700">
                <div class="flex flex-col gap-1">
                    @if ((float) $facility->member_rate === 0.0)
                        <span class="text-xs font-semibold text-emerald-700">Free Community Access</span>
                    @else
                        <div class="flex items-baseline gap-1.5">
                            <span class="text-xs font-bold text-slate-900">₱{{ number_format((float) $facility->member_rate, 2) }}</span>
                            <span class="text-[11px] text-slate-500">Member ({{ $facility->rate_unit_label }})</span>
                        </div>
                    @endif
                    <span class="text-[11px] font-medium text-slate-600">{{ number_format($facility->capacity_seated) }} seated / {{ number_format($facility->capacity_standing) }} standing &middot; {{ $facility->min_booking_hours }}–{{ $facility->max_booking_hours }} hrs</span>
                </div>
            </td>
            <td class="min-w-52 px-4 py-3.5 align-top text-right">
                <div class="flex items-center justify-end gap-1.5">
                    <x-ui.button variant="ghost" size="sm" icon="eye" wire:click="showFacility({{ $facility->id }})" title="View details & schedule">View</x-ui.button>
                    <x-ui.button variant="outline" size="sm" icon="pencil" wire:click="editFacility({{ $facility->id }})" aria-label="Edit {{ $facility->name }}" title="Edit facility details">Edit</x-ui.button>
                    <x-ui.dropdown align="right" width="w-52">
                        <x-slot:trigger><x-ui.button variant="outline" size="sm" icon="ellipsis" aria-label="More actions for {{ $facility->code }}">More</x-ui.button></x-slot:trigger>
                        <div class="flex flex-col gap-1 p-1.5">
                            <x-ui.button variant="white" size="sm" class="w-full justify-start border-0 shadow-none" icon="power" wire:click="toggleReservation({{ $facility->id }})" x-on:click="close(true)">{{ $facility->is_open_for_reservation ? 'Close for reservation' : 'Open for reservation' }}</x-ui.button>
                            <x-ui.button variant="white" size="sm" class="w-full justify-start border-0 text-red-700 shadow-none hover:bg-red-50 hover:text-red-800" icon="trash-2" wire:click="confirmDeleteFacility({{ $facility->id }})" x-on:click="close(true)">Delete facility</x-ui.button>
                        </div>
                    </x-ui.dropdown>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="px-6 py-14 text-center">
            <div class="mx-auto mb-3 flex size-11 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                <x-ui.icon name="building-2" :size="22" />
            </div>
            <h2 class="m-0 text-base font-semibold text-slate-900">No facilities match your filters</h2>
            <p class="mb-4 mt-1.5 text-sm text-slate-600">Try another search query, category, or reservation status filter.</p>
            <x-ui.button variant="subtle" wire:click="clearFilters">Clear filters</x-ui.button>
        </td></tr>
    @endforelse
</x-ui.table>
