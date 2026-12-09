@props(['facility' => null])

<x-ui.modal id="view-facility-modal" title="Facility profile & availability" size="lg" wire:ignore.self>
    @if ($facility)
        <article class="flex flex-col gap-4">
            <div class="flex flex-col gap-2.5 rounded-xl border border-slate-200/80 bg-slate-50/80 p-4">
                <div class="flex flex-wrap items-center gap-2">
                    <code class="rounded bg-white px-2 py-0.5 font-mono text-xs font-medium text-slate-600 ring-1 ring-slate-200/80">{{ $facility->code }}</code>
                    <x-ui.badge variant="neutral">{{ $facility->category_label }}</x-ui.badge>
                    <x-ui.badge :variant="$facility->status_badge_variant">{{ $facility->status_label }}</x-ui.badge>
                    @if ($facility->is_open_for_reservation && $facility->status === 'open')
                        <x-ui.badge variant="success" :dot="true">Open for Reservation</x-ui.badge>
                    @else
                        <x-ui.badge variant="neutral" icon="lock">Closed for Reservation</x-ui.badge>
                    @endif
                </div>
                <h2 class="m-0 font-display text-lg font-bold leading-snug tracking-tight text-slate-950 sm:text-xl">{{ $facility->name }}</h2>
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-600">
                    <span class="inline-flex items-center gap-1.5 font-medium text-slate-700">
                        <x-ui.icon name="map-pin" :size="13" class="text-slate-400" />
                        {{ $facility->location }}
                    </span>
                    <span class="text-slate-300" aria-hidden="true">&middot;</span>
                    <span>Capacity: {{ number_format($facility->capacity_seated) }} seated / {{ number_format($facility->capacity_standing) }} standing</span>
                </div>
            </div>

            @if ($facility->description)
                <div class="rounded-xl border border-primary/20 bg-primary-light/20 p-3.5">
                    <p class="m-0 text-xs font-bold uppercase tracking-wider text-primary">Overview</p>
                    <p class="m-0 mt-1 text-sm font-medium leading-relaxed text-slate-800">{{ $facility->description }}</p>
                </div>
            @endif

            <div class="rounded-xl border border-slate-200/80 bg-white p-4">
                <p class="m-0 mb-3 border-b border-slate-100 pb-2 text-xs font-bold uppercase tracking-wider text-slate-600">Reservation Schedule &amp; Booking Window</p>
                <dl class="m-0 grid grid-cols-1 gap-x-6 gap-y-3.5 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs text-slate-500">Daily operating hours</dt>
                        <dd class="m-0 mt-0.5 font-semibold text-slate-900">{{ $facility->formatted_hours }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Available days</dt>
                        <dd class="m-0 mt-0.5 font-semibold text-slate-900">{{ $facility->formatted_available_days }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Date availability window</dt>
                        <dd class="m-0 mt-0.5 font-medium text-slate-900">{{ $facility->formatted_date_window }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Booking duration &amp; lead time</dt>
                        <dd class="m-0 mt-0.5 font-medium text-slate-900">{{ $facility->min_booking_hours }}–{{ $facility->max_booking_hours }} hrs &middot; {{ $facility->advance_lead_days }} {{ Str::plural('day', $facility->advance_lead_days) }} advance notice</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Member rate</dt>
                        <dd class="m-0 mt-0.5 font-semibold text-slate-900">₱{{ number_format((float) $facility->member_rate, 2) }} ({{ $facility->rate_unit_label }})</dd>
                    </div>
                </dl>

                @if (count($facility->unavailable_dates_list) > 0)
                    <div class="mt-3.5 border-t border-slate-100 pt-3">
                        <p class="m-0 text-xs font-semibold text-amber-800">Blocked / Blackout Dates</p>
                        <div class="mt-1.5 flex flex-wrap gap-1.5">
                            @foreach ($facility->unavailable_dates_list as $blockedDate)
                                <code class="rounded bg-amber-50 px-2 py-0.5 font-mono text-xs font-medium text-amber-900 ring-1 ring-amber-200/80">{{ $blockedDate }}</code>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            @if (count($facility->amenities_list) > 0 || count($facility->rules_list) > 0)
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @if (count($facility->amenities_list) > 0)
                        <div class="rounded-xl border border-slate-200/80 bg-white p-4">
                            <p class="m-0 mb-2 border-b border-slate-100 pb-2 text-xs font-bold uppercase tracking-wider text-slate-600">Included Amenities</p>
                            <ul class="m-0 list-disc space-y-1 pl-4 text-xs leading-relaxed text-slate-700">
                                @foreach ($facility->amenities_list as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (count($facility->rules_list) > 0)
                        <div class="rounded-xl border border-slate-200/80 bg-white p-4">
                            <p class="m-0 mb-2 border-b border-slate-100 pb-2 text-xs font-bold uppercase tracking-wider text-slate-600">Reservation Rules</p>
                            <ul class="m-0 list-disc space-y-1 pl-4 text-xs leading-relaxed text-slate-700">
                                @foreach ($facility->rules_list as $rule)
                                    <li>{{ $rule }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endif
        </article>
    @else
        <p class="m-0 text-sm text-slate-600">This facility is no longer available. Close the dialog and refresh the list.</p>
    @endif
    <x-slot:footer><x-ui.button variant="subtle" data-modal-close>Close</x-ui.button></x-slot:footer>
</x-ui.modal>
