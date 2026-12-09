@props(['receipt' => null])

@php
    $words = $receipt ? \App\Services\OfficialReceiptService::amountInWords((float) $receipt->amount) : '';
@endphp

<x-ui.modal id="view-receipt-modal" title="Official Receipt" size="lg" wire:ignore.self>
    @if ($receipt)
        <div id="printable-receipt-voucher" class="flex flex-col gap-4">
            <!-- Receipt Paper Container -->
            <div class="relative overflow-hidden rounded-xl border border-slate-300 bg-white p-6 shadow-sm font-sans text-slate-800 print:border-none print:shadow-none print:p-0">
                <!-- Void Watermark if voided -->
                @if ($receipt->status === 'voided')
                    <div class="pointer-events-none absolute inset-0 flex items-center justify-center opacity-10 select-none z-10" aria-hidden="true">
                        <span class="text-7xl sm:text-8xl font-black uppercase tracking-widest text-rose-600 rotate-[-25deg]">
                            VOIDED
                        </span>
                    </div>
                @endif

                <!-- Association Header -->
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 border-b border-slate-200 pb-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('logo.png') }}" alt="BN1 HOA Logo" class="h-12 w-auto object-contain shrink-0">
                        <div class="flex flex-col">
                            <h2 class="m-0 font-serif text-base font-bold text-slate-900 leading-tight">
                                Barangay Bagong Nayon 1 Homeowners Association
                            </h2>
                            <p class="m-0 text-xs text-slate-500">Antipolo City, Rizal, Philippines</p>
                            <p class="m-0 text-[11px] text-slate-400 font-mono">TIN: 004-819-201-000 &middot; HLURB Reg. No: 04-1892</p>
                        </div>
                    </div>

                    <div class="flex flex-col sm:items-end text-left sm:text-right">
                        <span class="font-serif text-xs font-bold tracking-widest uppercase text-primary">OFFICIAL RECEIPT</span>
                        <span class="font-mono text-base font-bold text-slate-950 mt-0.5">{{ $receipt->or_number }}</span>
                        <span class="text-xs text-slate-500">Date: {{ $receipt->payment_date?->format('F d, Y') }}</span>
                    </div>
                </div>

                <!-- Payor Box -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-4 border-b border-slate-200 text-xs">
                    <div>
                        <span class="font-semibold text-slate-500 uppercase tracking-wider block text-[10px]">Received From:</span>
                        <span class="text-sm font-bold text-slate-900 block mt-0.5">{{ $receipt->payor_name }}</span>
                        @if ($receipt->user)
                            <span class="text-emerald-700 text-[11px] block mt-0.5 font-medium">Registered HOA Member</span>
                        @endif
                    </div>
                    <div>
                        <span class="font-semibold text-slate-500 uppercase tracking-wider block text-[10px]">Property / Address:</span>
                        <span class="text-xs font-medium text-slate-800 block mt-0.5">{{ $receipt->full_property_address }}</span>
                    </div>
                </div>

                <!-- Particulars Table -->
                <div class="py-4 border-b border-slate-200">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-500 font-semibold uppercase text-[10px]">
                                <th class="py-2">Particulars / Collection Category</th>
                                <th class="py-2 text-right">Amount (PHP)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr>
                                <td class="py-3 align-top">
                                    <div class="flex flex-col gap-1">
                                        <span class="font-bold text-slate-900 text-xs">{{ $receipt->category_label }}</span>
                                        @if ($receipt->facilityReservation)
                                            <span class="text-slate-600 text-[11px]">
                                                Booking: {{ $receipt->facilityReservation->event_title }} &middot; {{ $receipt->facilityReservation->facility?->name }} [{{ $receipt->facilityReservation->reference_code }}]
                                            </span>
                                        @endif
                                        @if ($receipt->notes)
                                            <span class="text-slate-500 text-[11px]">{{ $receipt->notes }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3 text-right font-mono font-bold text-sm text-slate-900 align-top">
                                    {{ $receipt->formatted_amount }}
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="border-t-2 border-slate-300 font-bold">
                                <td class="pt-3 text-xs uppercase tracking-wider text-slate-700">Total Received</td>
                                <td class="pt-3 text-right font-mono text-base text-primary">{{ $receipt->formatted_amount }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Amount in Words -->
                <div class="py-3 border-b border-slate-200 text-xs bg-slate-50/70 -mx-6 px-6">
                    <span class="font-semibold text-slate-500 text-[10px] uppercase tracking-wider block">Amount in Words:</span>
                    <p class="m-0 mt-0.5 font-serif italic text-slate-900 font-medium leading-relaxed">
                        {{ $words }}
                    </p>
                </div>

                <!-- Payment Details & Signatures -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 text-xs">
                    <div class="flex flex-col gap-1.5">
                        <span class="font-semibold text-slate-500 uppercase tracking-wider text-[10px]">Mode of Payment</span>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-slate-900">{{ $receipt->payment_method_label }}</span>
                            @if ($receipt->reference_number)
                                <span class="font-mono text-slate-600 text-[11px] bg-slate-100 px-1.5 py-0.5 rounded">
                                    Ref: {{ $receipt->reference_number }}
                                </span>
                            @endif
                        </div>
                        @if ($receipt->check_bank_name)
                            <span class="text-slate-500 text-[11px]">Drawee Bank: {{ $receipt->check_bank_name }}</span>
                        @endif
                    </div>

                    <div class="flex flex-col items-start sm:items-end sm:text-right">
                        <span class="font-semibold text-slate-500 uppercase tracking-wider text-[10px]">Received &amp; Certified By</span>
                        <div class="mt-6 border-t border-slate-400 pt-1 w-48 text-center sm:text-right">
                            <span class="block font-bold text-xs text-slate-900">{{ $receipt->issuedBy?->name ?? 'HOA Cashier / Officer' }}</span>
                            <span class="block text-[10px] text-slate-500">Authorized HOA Officer</span>
                        </div>
                    </div>
                </div>

                <!-- Void Information Banner if applicable -->
                @if ($receipt->status === 'voided')
                    <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-xs text-rose-800">
                        <div class="flex items-center gap-1.5 font-bold">
                            <x-ui.icon name="ban" :size="14" class="text-rose-600" />
                            <span>RECEIPT VOIDED</span>
                        </div>
                        <p class="m-0 mt-1 text-[11px] leading-relaxed">
                            <strong>Reason:</strong> {{ $receipt->void_reason }}
                        </p>
                        <p class="m-0 mt-0.5 text-[10px] text-rose-600">
                            Voided on {{ $receipt->voided_at?->format('M d, Y h:i A') }} by {{ $receipt->voidedBy?->name ?? 'Administrator' }}
                        </p>
                    </div>
                @endif
            </div>
        </div>
    @else
        <p class="m-0 text-sm text-slate-600">The selected official receipt is not available.</p>
    @endif

    <x-slot:footer>
        <div class="flex w-full items-center justify-between">
            <x-ui.button
                variant="outline"
                icon="printer"
                onclick="window.print()">
                Print Official Receipt
            </x-ui.button>
            <x-ui.button variant="subtle" data-modal-close>Close</x-ui.button>
        </div>
    </x-slot:footer>
</x-ui.modal>

