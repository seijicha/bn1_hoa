@props(['receipts'])

<x-ui.table :headers="['OR # & Date', 'Payor & Property', 'Collection Details', 'Amount & Method', 'Status', 'Actions']" data-receipt-table-wrapper>
    @forelse ($receipts as $receipt)
        @php
            $catBadgeVariant = match ($receipt->category) {
                'facility_rental' => 'info',
                default => 'neutral',
            };
            $catIcon = match ($receipt->category) {
                'facility_rental' => 'calendar',
                default => 'receipt',
            };
        @endphp
        <tr wire:key="receipt-{{ $receipt->id }}" class="transition-colors hover:bg-slate-50/70">
            <td class="min-w-44 px-4 py-3.5 align-top">
                <div class="flex flex-col gap-1">
                    <button
                        type="button"
                        wire:click="showReceipt({{ $receipt->id }})"
                        class="cursor-pointer border-0 bg-transparent p-0 text-left font-mono text-xs font-bold text-primary hover:text-primary-hover hover:underline focus-visible:outline-2 focus-visible:outline-primary">
                        {{ $receipt->or_number }}
                    </button>
                    <span class="text-xs text-slate-500">
                        {{ $receipt->payment_date?->format('M d, Y') }}
                    </span>
                </div>
            </td>

            <td class="min-w-56 px-4 py-3.5 align-top">
                <div class="flex flex-col gap-1">
                    <span class="text-sm font-semibold text-slate-900 leading-snug">
                        {{ $receipt->payor_name }}
                    </span>
                    <div class="flex items-center gap-1.5 text-xs text-slate-600">
                        <x-ui.icon name="map-pin" :size="13" class="shrink-0 text-slate-400" />
                        <span class="truncate">{{ $receipt->full_property_address }}</span>
                    </div>
                    @if ($receipt->user_id)
                        <span class="inline-flex items-center gap-1 text-[11px] font-medium text-emerald-700">
                            <x-ui.icon name="badge-check" :size="12" class="text-emerald-500" />
                            Registered Resident
                        </span>
                    @endif
                </div>
            </td>

            <td class="min-w-48 px-4 py-3.5 align-top">
                <div class="flex flex-col gap-1.5">
                    <div>
                        <x-ui.badge :variant="$catBadgeVariant" :icon="$catIcon" size="sm">
                            {{ $receipt->category_label }}
                        </x-ui.badge>
                    </div>
                    @if ($receipt->facilityReservation)
                        <span class="text-xs text-slate-600 line-clamp-1" title="{{ $receipt->facilityReservation->event_title }}">
                            {{ $receipt->facilityReservation->facility?->name }} ({{ $receipt->facilityReservation->reference_code }})
                        </span>
                    @elseif ($receipt->notes)
                        <span class="text-xs text-slate-500 line-clamp-1" title="{{ $receipt->notes }}">
                            {{ $receipt->notes }}
                        </span>
                    @endif
                </div>
            </td>

            <td class="min-w-44 px-4 py-3.5 align-top">
                <div class="flex flex-col gap-0.5">
                    <span class="font-mono text-sm font-bold {{ $receipt->status === 'voided' ? 'line-through text-slate-400' : 'text-slate-950' }}">
                        {{ $receipt->formatted_amount }}
                    </span>
                    <div class="flex items-center gap-1 text-xs text-slate-600">
                        <span class="font-medium">{{ $receipt->payment_method_label }}</span>
                        @if ($receipt->reference_number)
                            <span class="text-slate-400">&middot;</span>
                            <span class="font-mono text-[11px] text-slate-500" title="Ref/Check #">{{ $receipt->reference_number }}</span>
                        @endif
                    </div>
                </div>
            </td>

            <td class="min-w-28 px-4 py-3.5 align-top">
                <div class="flex flex-col items-start gap-1">
                    <x-ui.badge :variant="$receipt->status_badge_variant" :dot="$receipt->status === 'issued'">
                        {{ $receipt->status_label }}
                    </x-ui.badge>
                    @if ($receipt->status === 'voided' && $receipt->voided_at)
                        <span class="text-[11px] text-slate-500" title="Voided at">
                            {{ $receipt->voided_at->format('M d, Y') }}
                        </span>
                    @endif
                </div>
            </td>

            <td class="min-w-36 px-4 py-3.5 align-top text-right">
                <div class="flex items-center justify-end gap-1.5">
                    <x-ui.button
                        variant="ghost"
                        size="sm"
                        icon="receipt"
                        wire:click="showReceipt({{ $receipt->id }})"
                        title="View & Print Receipt">
                        View
                    </x-ui.button>

                    @if ($receipt->status === 'issued')
                        <x-ui.button
                            variant="outline"
                            size="sm"
                            icon="ban"
                            class="text-rose-600 hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700"
                            wire:click="confirmVoidReceipt({{ $receipt->id }})"
                            title="Void Official Receipt">
                            Void
                        </x-ui.button>
                    @endif
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="px-4 py-12 text-center">
                <div class="mx-auto flex max-w-sm flex-col items-center gap-3">
                    <div class="flex size-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                        <x-ui.icon name="receipt" :size="24" />
                    </div>
                    <div class="flex flex-col gap-1">
                        <p class="m-0 text-sm font-semibold text-slate-900">No official receipts found</p>
                        <p class="m-0 text-xs text-slate-500">No receipts match your search terms or active filters.</p>
                    </div>
                    <x-ui.button variant="outline" size="sm" wire:click="clearFilters">Clear filters</x-ui.button>
                </div>
            </td>
        </tr>
    @endforelse
</x-ui.table>

