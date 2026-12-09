@props([
    'nextOrNumber' => '',
    'residents' => [],
    'reservations' => [],
    'categories' => [],
    'paymentMethods' => [],
    'form' => null,
])

<x-ui.modal id="create-receipt-modal" title="Issue Official Receipt" size="lg" wire:ignore.self>
    <form wire:submit.prevent="saveReceipt" class="flex flex-col gap-5">
        <div class="rounded-xl border border-primary/20 bg-primary-light/20 p-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <x-ui.icon name="file-text" :size="16" class="text-primary" />
                    <span class="text-xs font-bold uppercase tracking-wider text-primary">Barangay Bagong Nayon 1 HOA</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-medium text-slate-600">Receipt Sequence:</span>
                    <code class="rounded bg-white px-2 py-0.5 font-mono text-xs font-bold text-primary ring-1 ring-primary/20">
                        {{ $form?->fields['or_number'] ?? $nextOrNumber }}
                    </code>
                </div>
            </div>
        </div>

        <!-- Optional Quick Auto-Fill Helpers -->
        <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-4">
            <p class="m-0 mb-3 text-xs font-bold uppercase tracking-wider text-slate-600">Quick Auto-Fill (Optional)</p>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div>
                    <label for="quick-resident-select" class="block text-xs font-medium text-slate-700 mb-1">
                        Registered Resident
                    </label>
                    <select
                        id="quick-resident-select"
                        wire:model="form.fields.user_id"
                        wire:change="onResidentSelect($event.target.value)"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 focus:border-primary focus:ring-1 focus:ring-primary">
                        <option value="">-- Non-resident / External Payor --</option>
                        @foreach ($residents as $resident)
                            <option value="{{ $resident->id }}">
                                {{ $resident->name }} ({{ $resident->house_no ? $resident->house_no . ', ' . $resident->street_name : 'No Address' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="quick-reservation-select" class="block text-xs font-medium text-slate-700 mb-1">
                        Unpaid Facility Reservation
                    </label>
                    <select
                        id="quick-reservation-select"
                        wire:model="form.fields.facility_reservation_id"
                        wire:change="onReservationSelect($event.target.value)"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 focus:border-primary focus:ring-1 focus:ring-primary">
                        <option value="">-- None / General Collection --</option>
                        @foreach ($reservations as $res)
                            <option value="{{ $res->id }}">
                                [{{ $res->reference_code }}] {{ $res->event_title }} — {{ $res->facility?->name }} (₱{{ number_format((float) $res->total_amount, 2) }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Payor Information -->
        <div class="flex flex-col gap-3">
            <h3 class="m-0 text-xs font-bold uppercase tracking-wider text-slate-700">Payor Information</h3>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <div class="sm:col-span-1">
                    <x-ui.input
                        id="receipt-payor-name"
                        label="Payor Full Name"
                        wire:model="form.fields.payor_name"
                        required
                        placeholder="e.g. Juan Dela Cruz"
                    />
                </div>
                <div>
                    <x-ui.input
                        id="receipt-house-no"
                        label="House / Lot No."
                        wire:model="form.fields.house_no"
                        placeholder="e.g. Blk 12 Lot 4"
                    />
                </div>
                <div>
                    <x-ui.input
                        id="receipt-street-name"
                        label="Street Name"
                        wire:model="form.fields.street_name"
                        placeholder="e.g. Maharlika Blvd"
                    />
                </div>
            </div>
        </div>

        <!-- Payment Particulars -->
        <div class="flex flex-col gap-3">
            <h3 class="m-0 text-xs font-bold uppercase tracking-wider text-slate-700">Payment Particulars</h3>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <div>
                    <x-ui.select
                        id="receipt-category-select"
                        label="Payment Category"
                        wire:model="form.fields.category"
                        required>
                        @foreach ($categories as $catKey => $catName)
                            <option value="{{ $catKey }}">{{ $catName }}</option>
                        @endforeach
                    </x-ui.select>
                </div>

                <div>
                    <x-ui.input
                        id="receipt-amount"
                        label="Amount (PHP ₱)"
                        type="number"
                        step="0.01"
                        min="0.01"
                        wire:model="form.fields.amount"
                        required
                        placeholder="0.00"
                    />
                </div>

                <div>
                    <x-ui.date
                        id="receipt-payment-date"
                        label="Payment Date"
                        wire:model="form.fields.payment_date"
                        required
                    />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <div>
                    <x-ui.select
                        id="receipt-method-select"
                        label="Payment Method"
                        wire:model="form.fields.payment_method"
                        required>
                        @foreach ($paymentMethods as $methKey => $methName)
                            <option value="{{ $methKey }}">{{ $methName }}</option>
                        @endforeach
                    </x-ui.select>
                </div>

                <div>
                    <x-ui.input
                        id="receipt-reference-no"
                        label="Transaction / Reference #"
                        wire:model="form.fields.reference_number"
                        placeholder="GCash ref, BDO trace, check #"
                    />
                </div>

                <div>
                    <x-ui.input
                        id="receipt-bank-name"
                        label="Drawee Bank (if Check)"
                        wire:model="form.fields.check_bank_name"
                        placeholder="e.g. BPI Antipolo"
                    />
                </div>
            </div>

            <div>
                <x-ui.textarea
                    id="receipt-notes"
                    label="Notes & Assessment Coverage"
                    wire:model="form.fields.notes"
                    rows="2"
                    placeholder="e.g. Covered court booking fee; clubhouse reservation downpayment…"
                />
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
            <x-ui.button type="button" variant="subtle" data-modal-close>Cancel</x-ui.button>
            <x-ui.button type="submit" icon="check" wire:loading.attr="disabled">
                <span wire:loading.remove>Issue Official Receipt</span>
                <span wire:loading>Processing…</span>
            </x-ui.button>
        </div>
    </form>
</x-ui.modal>

