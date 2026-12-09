@props(['prefix' => 'create'])

@php
    $weekdays = \App\Models\Facility::WEEKDAYS;
    $selectedDays = is_array($this->form->fields['available_days'] ?? null)
        ? $this->form->fields['available_days']
        : [];
@endphp

<div class="flex flex-col gap-5">
    <div class="flex flex-col gap-4 rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
        <div class="flex items-center gap-2 border-b border-slate-200/70 pb-3">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <x-ui.icon name="building-2" :size="15" />
            </span>
            <div>
                <h3 class="m-0 text-sm font-semibold text-slate-950">Facility identity &amp; capacity</h3>
                <p class="m-0 text-xs text-slate-500">Venue name, category, location in the subdivision, and maximum occupancy.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-ui.input id="{{ $prefix }}-facility-name" label="Facility name" wire:model="form.fields.name" required maxlength="255" placeholder="e.g. Phase 1 Covered Basketball Court" wrapperClass="m-0" />
            </div>
            <x-ui.select id="{{ $prefix }}-facility-category" label="Facility category" wire:model="form.fields.category" required wrapperClass="m-0">
                <option value="court">Sports Court</option>
                <option value="hall">Function Hall</option>
                <option value="clubhouse">Clubhouse</option>
                <option value="park">Park &amp; Pavilion</option>
                <option value="pool">Swimming Pool</option>
                <option value="other">Other Community Facility</option>
            </x-ui.select>
            <x-ui.input id="{{ $prefix }}-facility-location" label="Subdivision location / address" wire:model="form.fields.location" required maxlength="255" placeholder="e.g. Phase 1 Central Plaza, Narra Street" wrapperClass="m-0" />
            <x-ui.input type="number" id="{{ $prefix }}-facility-capacity-seated" label="Seated capacity (pax)" wire:model="form.fields.capacity_seated" required min="1" max="5000" wrapperClass="m-0" />
            <x-ui.input type="number" id="{{ $prefix }}-facility-capacity-standing" label="Standing capacity (pax)" wire:model="form.fields.capacity_standing" required min="1" max="5000" wrapperClass="m-0" />
        </div>
    </div>

    <div class="flex flex-col gap-4 rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
        <div class="flex items-center gap-2 border-b border-slate-200/70 pb-3">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <x-ui.icon name="calendar-clock" :size="15" />
            </span>
            <div>
                <h3 class="m-0 text-sm font-semibold text-slate-950">Reservation status &amp; date/time availability</h3>
                <p class="m-0 text-xs text-slate-500">Control whether this facility is open for reservation and define its allowed booking dates, days, and hours.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-ui.select id="{{ $prefix }}-facility-status" label="Operational status" wire:model="form.fields.status" required wrapperClass="m-0">
                <option value="open">Operational</option>
                <option value="maintenance">Under Maintenance</option>
                <option value="closed">Temporarily Closed</option>
            </x-ui.select>
            <div class="flex items-center rounded-xl border border-slate-200/80 bg-white px-3.5 py-2.5">
                <x-ui.checkbox id="{{ $prefix }}-facility-open" label="Open for reservation" helper="Allow homeowners and residents to book available time slots." wire:model="form.fields.is_open_for_reservation" />
            </div>
            <x-ui.date id="{{ $prefix }}-facility-from-date" label="Available from date (optional)" wire:model="form.fields.available_from_date" helper="Leave blank if immediately open." wrapperClass="m-0" />
            <x-ui.date id="{{ $prefix }}-facility-until-date" label="Available until date (optional)" wire:model="form.fields.available_until_date" helper="Leave blank for ongoing year-round availability." wrapperClass="m-0" />
            <x-ui.input type="time" id="{{ $prefix }}-facility-opening-time" label="Daily opening time" wire:model="form.fields.opening_time" required wrapperClass="m-0" />
            <x-ui.input type="time" id="{{ $prefix }}-facility-closing-time" label="Daily closing time" wire:model="form.fields.closing_time" required wrapperClass="m-0" />
        </div>

        <div class="flex flex-col gap-2">
            <span class="text-xs font-semibold text-slate-700">Available days of the week <span class="text-red-600">*</span></span>
            <div class="flex flex-wrap gap-2">
                @foreach ($weekdays as $dayKey => $dayLabel)
                    @php
                        $isSelected = in_array($dayKey, $selectedDays, true);
                    @endphp
                    <button
                        type="button"
                        wire:click="toggleWeekday('{{ $dayKey }}')"
                        class="cursor-pointer rounded-lg border px-3 py-1.5 text-xs font-semibold transition {{ $isSelected ? 'border-primary bg-primary text-white shadow-xs' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300 hover:bg-slate-50' }}"
                        aria-pressed="{{ $isSelected ? 'true' : 'false' }}"
                    >
                        {{ $dayLabel }}
                    </button>
                @endforeach
            </div>
            @error('fields.available_days')
                <p class="m-0 text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <x-ui.input type="number" id="{{ $prefix }}-facility-min-hours" label="Min booking hours" wire:model="form.fields.min_booking_hours" required min="1" max="24" wrapperClass="m-0" />
            <x-ui.input type="number" id="{{ $prefix }}-facility-max-hours" label="Max booking hours" wire:model="form.fields.max_booking_hours" required min="1" max="24" wrapperClass="m-0" />
            <x-ui.input type="number" id="{{ $prefix }}-facility-lead-days" label="Advance lead days" wire:model="form.fields.advance_lead_days" required min="0" max="90" wrapperClass="m-0" />
        </div>

        <x-ui.textarea id="{{ $prefix }}-facility-unavailable-dates" label="Blackout / unavailable dates (optional)" wire:model="form.fields.unavailable_dates" rows="2" placeholder="One YYYY-MM-DD date per line (e.g. 2026-11-15 for scheduled repainting)" helper="Enter specific dates (YYYY-MM-DD, one per line) when reservations are blocked." wrapperClass="m-0" />
    </div>

    <div class="flex flex-col gap-4 rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
        <div class="flex items-center gap-2 border-b border-slate-200/70 pb-3">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <x-ui.icon name="wallet" :size="15" />
            </span>
            <div>
                <h3 class="m-0 text-sm font-semibold text-slate-950">Rates, amenities &amp; booking rules</h3>
                <p class="m-0 text-xs text-slate-500">Member pricing, included equipment, and house rules.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-ui.input type="number" step="0.01" id="{{ $prefix }}-facility-member-rate" label="Member rate (₱)" wire:model="form.fields.member_rate" required min="0" max="999999" wrapperClass="m-0" />
            <x-ui.select id="{{ $prefix }}-facility-rate-unit" label="Billing unit" wire:model="form.fields.rate_unit" required wrapperClass="m-0">
                <option value="per_4_hours">Per 4 Hours</option>
                <option value="per_hour">Per Hour</option>
                <option value="flat_rate">Flat Rate</option>
                <option value="free_resident">Free for Residents</option>
            </x-ui.select>
        </div>
        <x-ui.textarea id="{{ $prefix }}-facility-description" label="Facility overview" wire:model="form.fields.description" required rows="2" maxlength="2000" wrapperClass="m-0" />
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-ui.textarea id="{{ $prefix }}-facility-amenities" label="Included amenities (one per line)" wire:model="form.fields.amenities" rows="3" maxlength="3000" wrapperClass="m-0" />
            <x-ui.textarea id="{{ $prefix }}-facility-rules" label="Reservation & house rules (one per line)" wire:model="form.fields.rules" rows="3" maxlength="3000" wrapperClass="m-0" />
        </div>
    </div>
</div>
