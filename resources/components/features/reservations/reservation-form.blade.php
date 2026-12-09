@props([
    'prefix' => 'create',
    'facilities' => collect(),
    'residents' => collect(),
    'activeFormFacility' => null,
    'feePreview' => [],
])

<div class="flex flex-col gap-5">
    <div class="flex flex-col gap-4 rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
        <div class="flex items-center gap-2 border-b border-slate-200/70 pb-3">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <x-ui.icon name="building-2" :size="15" />
            </span>
            <div>
                <h3 class="m-0 text-sm font-semibold text-slate-950">Facility &amp; reservation schedule</h3>
                <p class="m-0 text-xs text-slate-500">Select the community facility and choose an available date and time window.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-ui.select id="{{ $prefix }}-reservation-facility" label="Community facility" wire:model.live="form.fields.facility_id" required wrapperClass="m-0">
                    <option value="">Select a facility…</option>
                    @foreach ($facilities as $facilityOption)
                        <option value="{{ $facilityOption->id }}">
                            {{ $facilityOption->name }} ({{ $facilityOption->code }}) — {{ $facilityOption->is_open_for_reservation && $facilityOption->status === 'open' ? $facilityOption->formatted_hours : 'Closed for reservation' }}
                        </option>
                    @endforeach
                </x-ui.select>
            </div>

            @if ($activeFormFacility)
                <div class="sm:col-span-2 flex flex-wrap items-center justify-between gap-2 rounded-lg border border-primary/20 bg-primary-light/20 px-3 py-2 text-xs text-slate-700">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                        <span><strong>Hours:</strong> {{ $activeFormFacility->formatted_hours }}</span>
                        <span><strong>Days:</strong> {{ $activeFormFacility->formatted_available_days }}</span>
                        <span><strong>Duration:</strong> {{ $activeFormFacility->min_booking_hours }}–{{ $activeFormFacility->max_booking_hours }} hrs</span>
                        <span><strong>Capacity:</strong> {{ number_format($activeFormFacility->capacity_seated) }} seated / {{ number_format($activeFormFacility->capacity_standing) }} standing</span>
                    </div>
                    @if (! $activeFormFacility->is_open_for_reservation || $activeFormFacility->status !== 'open')
                        <x-ui.badge variant="danger" size="sm">Closed for booking</x-ui.badge>
                    @endif
                </div>
            @endif

            <x-ui.date id="{{ $prefix }}-reservation-date" label="Reservation date" wire:model.live="form.fields.reservation_date" required wrapperClass="m-0" />
            <x-ui.input type="number" id="{{ $prefix }}-reservation-attendees" label="Expected attendees (pax)" wire:model="form.fields.attendees_count" required min="1" max="5000" wrapperClass="m-0" />
            <x-ui.input type="time" id="{{ $prefix }}-reservation-start" label="Start time" wire:model.live="form.fields.start_time" required wrapperClass="m-0" />
            <x-ui.input type="time" id="{{ $prefix }}-reservation-end" label="End time" wire:model.live="form.fields.end_time" required wrapperClass="m-0" />
        </div>
    </div>

    <div class="flex flex-col gap-4 rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
        <div class="flex items-center gap-2 border-b border-slate-200/70 pb-3">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <x-ui.icon name="users" :size="15" />
            </span>
            <div>
                <h3 class="m-0 text-sm font-semibold text-slate-950">Event &amp; booker information</h3>
                <p class="m-0 text-xs text-slate-500">Event title, purpose, and homeowner or guest contact details.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-ui.input id="{{ $prefix }}-reservation-title" label="Event title / activity" wire:model="form.fields.event_title" required maxlength="255" placeholder="e.g. Phase 1 Inter-Street Basketball Friendly" wrapperClass="m-0" />
            <x-ui.select id="{{ $prefix }}-reservation-purpose" label="Event purpose" wire:model="form.fields.purpose" required wrapperClass="m-0">
                <option value="sports">Sports &amp; Recreation</option>
                <option value="assembly">HOA Assembly / Meeting</option>
                <option value="private_event">Private Celebration / Event</option>
                <option value="community_program">Community Program</option>
                <option value="other">General Reservation</option>
            </x-ui.select>

            <x-ui.select id="{{ $prefix }}-reservation-booker-type" label="Booker classification" wire:model.live="form.fields.booker_type" required wrapperClass="m-0">
                <option value="resident">Homeowner / Resident</option>
                <option value="non_member">Non-Member / Guest</option>
                <option value="hoa_official">HOA Board / Committee (Fee Waived)</option>
            </x-ui.select>

            <x-ui.select id="{{ $prefix }}-reservation-user" label="Link resident account (optional)" wire:model.live="form.fields.user_id" wrapperClass="m-0">
                <option value="">Walk-in / manual entry</option>
                @foreach ($residents as $residentOption)
                    <option value="{{ $residentOption->id }}">{{ $residentOption->name }} ({{ $residentOption->house_no }} {{ $residentOption->street_name }})</option>
                @endforeach
            </x-ui.select>

            <x-ui.input id="{{ $prefix }}-reservation-booker-name" label="Booked by (full name)" wire:model="form.fields.booked_by_name" required maxlength="255" wrapperClass="m-0" />
            <x-ui.input id="{{ $prefix }}-reservation-booker-phone" label="Contact number" wire:model="form.fields.booked_by_phone" required maxlength="50" wrapperClass="m-0" />
            <x-ui.input id="{{ $prefix }}-reservation-house" label="Block & lot / house no." wire:model="form.fields.house_no" maxlength="100" wrapperClass="m-0" />
            <x-ui.input id="{{ $prefix }}-reservation-street" label="Street name" wire:model="form.fields.street_name" maxlength="150" wrapperClass="m-0" />
        </div>
    </div>

    <div class="flex flex-col gap-4 rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
        <div class="flex items-center gap-2 border-b border-slate-200/70 pb-3">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <x-ui.icon name="wallet" :size="15" />
            </span>
            <div>
                <h3 class="m-0 text-sm font-semibold text-slate-950">Fees, payment &amp; approval status</h3>
                <p class="m-0 text-xs text-slate-500">Automatic fee calculation based on the selected facility's rate schedule.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="sm:col-span-3 flex items-center rounded-xl border border-slate-200/80 bg-white px-3.5 py-2.5">
                <x-ui.checkbox id="{{ $prefix }}-reservation-lighting" label="Include evening floodlights / auxiliary lighting" helper="Adds the facility's configured lighting fee to the total." wire:model.live="form.fields.with_lighting" />
            </div>

            <x-ui.select id="{{ $prefix }}-reservation-status" label="Approval status" wire:model="form.fields.status" required wrapperClass="m-0">
                <option value="pending">Pending Review</option>
                <option value="approved">Approved</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
                <option value="rejected">Rejected</option>
            </x-ui.select>

            <x-ui.select id="{{ $prefix }}-reservation-payment" label="Payment status" wire:model="form.fields.payment_status" required wrapperClass="m-0">
                <option value="unpaid">Unpaid</option>
                <option value="partial">Partial Payment</option>
                <option value="paid">Paid</option>
                <option value="waived">Fee Waived</option>
                <option value="refunded">Refunded</option>
            </x-ui.select>

            <x-ui.input id="{{ $prefix }}-reservation-or" label="Official Receipt (OR) no." wire:model="form.fields.or_number" maxlength="100" placeholder="e.g. OR-2026-1055" wrapperClass="m-0" />
        </div>

        <div class="grid grid-cols-2 gap-3 rounded-xl border border-slate-200/80 bg-white p-3.5 sm:grid-cols-4">
            <div>
                <span class="block text-[11px] text-slate-500">Base rental fee</span>
                <span class="text-sm font-bold text-slate-900">₱{{ number_format((float) ($feePreview['base_fee'] ?? 0), 2) }}</span>
            </div>
            <div>
                <span class="block text-[11px] text-slate-500">Lighting fee</span>
                <span class="text-sm font-bold text-slate-900">₱{{ number_format((float) ($feePreview['lighting_fee'] ?? 0), 2) }}</span>
            </div>
            <div>
                <span class="block text-[11px] text-slate-500">Security deposit</span>
                <span class="text-sm font-bold text-slate-900">₱{{ number_format((float) ($feePreview['security_deposit'] ?? 0), 2) }}</span>
            </div>
            <div>
                <span class="block text-[11px] text-slate-500">Total amount ({{ number_format((float) ($feePreview['duration_hours'] ?? 0), 1) }} hrs)</span>
                <span class="text-sm font-bold text-primary">₱{{ number_format((float) ($feePreview['total_amount'] ?? 0), 2) }}</span>
            </div>
        </div>

        <x-ui.textarea id="{{ $prefix }}-reservation-notes" label="Administrative notes / special instructions (optional)" wire:model="form.fields.notes" rows="2" maxlength="2000" wrapperClass="m-0" />
    </div>
</div>

