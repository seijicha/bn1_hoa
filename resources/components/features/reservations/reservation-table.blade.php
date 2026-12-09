@props(['reservations'])

<x-ui.table :headers="['Reservation & Facility', 'Booker & Contact', 'Date & Time Slot', 'Fees & Payment', 'Status', 'Actions']" data-reservation-table-wrapper>
    @forelse ($reservations as $reservation)
        <tr wire:key="reservation-{{ $reservation->id }}" class="transition-colors hover:bg-slate-50/70">
            <td class="min-w-64 px-4 py-3.5 align-top">
                <div class="flex flex-col gap-1.5">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] font-medium text-slate-600">{{ $reservation->reference_code }}</code>
                        <x-ui.badge variant="info" size="sm">{{ $reservation->facility?->name ?? 'Facility' }}</x-ui.badge>
                        <x-ui.badge variant="neutral" size="sm">{{ $reservation->purpose_label }}</x-ui.badge>
                    </div>
                    <button type="button" wire:click="showReservation({{ $reservation->id }})" class="cursor-pointer border-0 bg-transparent p-0 text-left text-sm font-semibold leading-snug text-slate-950 hover:text-primary hover:underline focus-visible:outline-2 focus-visible:outline-primary">{{ $reservation->event_title }}</button>
                    <p class="m-0 text-xs text-slate-500">{{ number_format($reservation->attendees_count) }} pax{{ $reservation->with_lighting ? ' · Floodlights requested' : '' }}</p>
                </div>
            </td>
            <td class="min-w-48 px-4 py-3.5 align-top text-sm text-slate-700">
                <div class="flex flex-col gap-1">
                    <span class="text-xs font-semibold text-slate-900">{{ $reservation->booked_by_name }}</span>
                    <span class="text-xs text-slate-600">{{ $reservation->booked_by_phone }}</span>
                    <span class="text-[11px] text-slate-500">{{ $reservation->formatted_address }} &middot; {{ $reservation->booker_type_label }}</span>
                </div>
            </td>
            <td class="min-w-48 px-4 py-3.5 align-top text-sm text-slate-700">
                <div class="flex flex-col gap-1">
                    <div class="flex items-center gap-1.5">
                        <x-ui.icon name="calendar" :size="13" class="shrink-0 text-slate-400" />
                        <span class="text-xs font-semibold text-slate-900">{{ $reservation->reservation_date?->format('M j, Y (D)') }}</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <x-ui.icon name="clock" :size="13" class="shrink-0 text-slate-400" />
                        <span class="text-xs font-medium text-slate-700">{{ $reservation->formatted_time_range }} ({{ number_format((float) $reservation->duration_hours, 1) }} hrs)</span>
                    </div>
                </div>
            </td>
            <td class="min-w-40 px-4 py-3.5 align-top text-sm text-slate-700">
                <div class="flex flex-col items-start gap-1">
                    <span class="text-xs font-bold text-slate-900">₱{{ number_format((float) $reservation->total_amount, 2) }}</span>
                    <div class="flex flex-wrap items-center gap-1">
                        <x-ui.badge :variant="$reservation->payment_badge_variant" size="sm">{{ $reservation->payment_status_label }}</x-ui.badge>
                        @if ($reservation->or_number)
                            <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[10px] text-slate-600">{{ $reservation->or_number }}</code>
                        @endif
                    </div>
                </div>
            </td>
            <td class="min-w-36 px-4 py-3.5 align-top">
                <div class="flex flex-col items-start gap-1">
                    <x-ui.badge :variant="$reservation->status_badge_variant" :dot="in_array($reservation->status, ['pending', 'approved'], true)">{{ $reservation->status_label }}</x-ui.badge>
                    @if ($reservation->reviewer)
                        <span class="text-[11px] text-slate-500">By {{ $reservation->reviewer->name }}</span>
                    @endif
                </div>
            </td>
            <td class="min-w-52 px-4 py-3.5 align-top text-right">
                <div class="flex items-center justify-end gap-1.5">
                    <x-ui.button variant="ghost" size="sm" icon="eye" wire:click="showReservation({{ $reservation->id }})" title="View reservation details">View</x-ui.button>
                    <x-ui.button variant="outline" size="sm" icon="pencil" wire:click="editReservation({{ $reservation->id }})" aria-label="Edit {{ $reservation->reference_code }}" title="Edit reservation">Edit</x-ui.button>
                    <x-ui.dropdown align="right" width="w-48">
                        <x-slot:trigger><x-ui.button variant="outline" size="sm" icon="ellipsis" aria-label="More actions for {{ $reservation->reference_code }}">More</x-ui.button></x-slot:trigger>
                        <div class="flex flex-col gap-1 p-1.5">
                            @if ($reservation->status !== 'approved')
                                <x-ui.button variant="white" size="sm" class="w-full justify-start border-0 shadow-none" icon="circle-check" wire:click="confirmReservationAction({{ $reservation->id }}, 'approved')" x-on:click="close(true)">Approve booking</x-ui.button>
                            @endif
                            @if ($reservation->status === 'approved')
                                <x-ui.button variant="white" size="sm" class="w-full justify-start border-0 shadow-none" icon="check" wire:click="confirmReservationAction({{ $reservation->id }}, 'completed')" x-on:click="close(true)">Mark completed</x-ui.button>
                            @endif
                            @if (! in_array($reservation->status, ['cancelled', 'rejected'], true))
                                <x-ui.button variant="white" size="sm" class="w-full justify-start border-0 shadow-none" icon="x" wire:click="confirmReservationAction({{ $reservation->id }}, 'rejected')" x-on:click="close(true)">Reject booking</x-ui.button>
                                <x-ui.button variant="white" size="sm" class="w-full justify-start border-0 shadow-none" icon="ban" wire:click="confirmReservationAction({{ $reservation->id }}, 'cancelled')" x-on:click="close(true)">Cancel booking</x-ui.button>
                            @endif
                            <x-ui.button variant="white" size="sm" class="w-full justify-start border-0 text-red-700 shadow-none hover:bg-red-50 hover:text-red-800" icon="trash-2" wire:click="confirmReservationAction({{ $reservation->id }}, 'delete')" x-on:click="close(true)">Delete booking</x-ui.button>
                        </div>
                    </x-ui.dropdown>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="px-6 py-14 text-center">
            <div class="mx-auto mb-3 flex size-11 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                <x-ui.icon name="calendar" :size="22" />
            </div>
            <h2 class="m-0 text-base font-semibold text-slate-900">No reservations match your filters</h2>
            <p class="mb-4 mt-1.5 text-sm text-slate-600">Try selecting another facility, clearing the date filter, or scheduling a new booking.</p>
            <x-ui.button variant="subtle" wire:click="clearFilters">Clear filters</x-ui.button>
        </td></tr>
    @endforelse
</x-ui.table>

