@props(['reservation' => null])

<x-ui.modal id="view-reservation-modal" title="Reservation dossier & schedule" size="lg" wire:ignore.self>
    @if ($reservation)
        <article class="flex flex-col gap-4">
            <div class="flex flex-col gap-2.5 rounded-xl border border-slate-200/80 bg-slate-50/80 p-4">
                <div class="flex flex-wrap items-center gap-2">
                    <code class="rounded bg-white px-2 py-0.5 font-mono text-xs font-medium text-slate-600 ring-1 ring-slate-200/80">{{ $reservation->reference_code }}</code>
                    <x-ui.badge variant="info">{{ $reservation->facility?->name ?? 'Facility' }}</x-ui.badge>
                    <x-ui.badge variant="neutral">{{ $reservation->purpose_label }}</x-ui.badge>
                    <x-ui.badge :variant="$reservation->status_badge_variant">{{ $reservation->status_label }}</x-ui.badge>
                    <x-ui.badge :variant="$reservation->payment_badge_variant">{{ $reservation->payment_status_label }}</x-ui.badge>
                </div>
                <h2 class="m-0 font-display text-lg font-bold leading-snug tracking-tight text-slate-950 sm:text-xl">{{ $reservation->event_title }}</h2>
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-600">
                    <span class="inline-flex items-center gap-1.5 font-semibold text-slate-800">
                        <x-ui.icon name="calendar" :size="13" class="text-slate-400" />
                        {{ $reservation->formatted_schedule }}
                    </span>
                    <span class="text-slate-300" aria-hidden="true">&middot;</span>
                    <span>{{ number_format((float) $reservation->duration_hours, 1) }} hrs &middot; {{ number_format($reservation->attendees_count) }} pax</span>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-xl border border-slate-200/80 bg-white p-4">
                    <p class="m-0 mb-2.5 border-b border-slate-100 pb-2 text-xs font-bold uppercase tracking-wider text-slate-600">Booker &amp; Household</p>
                    <dl class="m-0 flex flex-col gap-2 text-sm">
                        <div>
                            <dt class="text-xs text-slate-500">Booked by</dt>
                            <dd class="m-0 font-semibold text-slate-900">{{ $reservation->booked_by_name }} ({{ $reservation->booker_type_label }})</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Contact phone</dt>
                            <dd class="m-0 font-medium text-slate-800">{{ $reservation->booked_by_phone }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Address</dt>
                            <dd class="m-0 font-medium text-slate-800">{{ $reservation->formatted_address }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-xl border border-slate-200/80 bg-white p-4">
                    <p class="m-0 mb-2.5 border-b border-slate-100 pb-2 text-xs font-bold uppercase tracking-wider text-slate-600">Fee Breakdown &amp; Receipt</p>
                    <dl class="m-0 flex flex-col gap-2 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-xs text-slate-500">Base rental fee</dt>
                            <dd class="m-0 font-medium text-slate-900">₱{{ number_format((float) $reservation->base_fee, 2) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-xs text-slate-500">Floodlight / lighting fee</dt>
                            <dd class="m-0 font-medium text-slate-900">₱{{ number_format((float) $reservation->lighting_fee, 2) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-xs text-slate-500">Security deposit</dt>
                            <dd class="m-0 font-medium text-slate-900">₱{{ number_format((float) $reservation->security_deposit, 2) }}</dd>
                        </div>
                        <div class="flex justify-between border-t border-slate-100 pt-1.5">
                            <dt class="text-xs font-bold text-slate-700">Total amount</dt>
                            <dd class="m-0 font-bold text-primary">₱{{ number_format((float) $reservation->total_amount, 2) }}</dd>
                        </div>
                        @if ($reservation->or_number)
                            <div class="flex justify-between">
                                <dt class="text-xs text-slate-500">Official Receipt</dt>
                                <dd class="m-0 font-mono text-xs font-semibold text-slate-800">{{ $reservation->or_number }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>

            @if ($reservation->notes)
                <div class="rounded-xl border border-slate-200/80 bg-white p-4">
                    <p class="m-0 mb-1.5 text-xs font-bold uppercase tracking-wider text-slate-600">Notes &amp; Special Instructions</p>
                    <p class="m-0 whitespace-pre-line text-sm text-slate-700">{{ $reservation->notes }}</p>
                </div>
            @endif

            @if ($reservation->rejection_reason)
                <div class="rounded-xl border border-red-200/80 bg-red-50/50 p-4">
                    <p class="m-0 mb-1 text-xs font-bold uppercase tracking-wider text-red-700">Rejection / Cancellation Reason</p>
                    <p class="m-0 text-sm text-red-900">{{ $reservation->rejection_reason }}</p>
                </div>
            @endif
        </article>
    @else
        <p class="m-0 text-sm text-slate-600">This reservation is no longer available. Close the dialog and refresh the calendar.</p>
    @endif
    <x-slot:footer><x-ui.button variant="subtle" data-modal-close>Close</x-ui.button></x-slot:footer>
</x-ui.modal>

