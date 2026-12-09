@props([
    'receipts',
    'metrics' => [],
    'categories' => [],
    'paymentMethods' => [],
    'nextOrNumber' => '',
    'residents' => [],
    'reservations' => [],
    'selectedReceipt' => null,
    'search' => '',
    'category' => 'all',
    'paymentMethod' => 'all',
    'status' => 'all',
    'dateFrom' => '',
    'dateTo' => '',
    'voidReason' => '',
    'form' => null,
])

@php
    $tabs = [
        ['label' => 'All Receipts', 'count' => $metrics['total_receipts_count'] ?? 0, 'value' => 'all'],
        ['label' => 'Issued', 'count' => $metrics['issued_count'] ?? 0, 'value' => 'issued'],
        ['label' => 'Voided', 'count' => $metrics['voided_count'] ?? 0, 'value' => 'voided'],
    ];
    $tabs = array_map(fn ($tab) => [
        ...$tab,
        'active' => $this->status === $tab['value'],
        'attributes' => ['wire:click' => "\$set('status', '{$tab['value']}')"],
    ], $tabs);
@endphp

<div data-official-receipts-module>
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="flex flex-col gap-1.5">
                <h1 class="m-0 font-display text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Official Receipts (OR)</h1>
                <p class="m-0 max-w-2xl text-sm leading-relaxed text-slate-600">Issue official receipts, track collections, and audit facility revenues.</p>
            </div>
            <div class="flex shrink-0 items-center">
                <x-ui.button icon="plus" wire:click="createReceipt">Issue Official Receipt</x-ui.button>
            </div>
        </header>

        @if ($this->notice)<span class="sr-only" role="status">{{ $this->notice }}</span>@endif

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4">
            <x-commons.stat-card compact label="Total Collections" :value="$metrics['formatted_total_collections'] ?? '₱0.00'" icon="banknote" description="Cumulative issued receipts" />
            <x-commons.stat-card compact label="Today's Collections" :value="$metrics['formatted_today_collections'] ?? '₱0.00'" icon="calendar" iconVariant="emerald" description="Issued on current date" />
        </div>

        <x-ui.tabs :items="$tabs" />

        <x-commons.search-filter
            :stacked="true"
            :filterColumns="4"
            searchId="receipt-search"
            searchLabel="Search official receipts"
            wire:model.live.debounce.300ms="search"
            placeholder="Search OR #, payor name, property, reference #…"
            resetAction="clearFilters"
            wire:submit="resetPage">
            <x-slot:filters>
                <x-ui.select id="receipt-category" label="Category" wire:model.live="category" wrapperClass="m-0">
                    <option value="all">All categories</option>
                    @foreach ($categories as $catValue => $catLabel)
                        <option value="{{ $catValue }}">{{ $catLabel }}</option>
                    @endforeach
                </x-ui.select>

                <x-ui.select id="receipt-payment-method" label="Payment method" wire:model.live="paymentMethod" wrapperClass="m-0">
                    <option value="all">All payment methods</option>
                    @foreach ($paymentMethods as $methValue => $methLabel)
                        <option value="{{ $methValue }}">{{ $methLabel }}</option>
                    @endforeach
                </x-ui.select>

                <x-ui.date
                    id="receipt-date-from"
                    label="Date from"
                    wire:model.live="dateFrom"
                    wrapperClass="m-0"
                />

                <x-ui.date
                    id="receipt-date-to"
                    label="Date to"
                    wire:model.live="dateTo"
                    wrapperClass="m-0"
                />
            </x-slot:filters>
        </x-commons.search-filter>

        <x-ui.card bodyClass="p-0" wire:loading.class="opacity-60">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 bg-slate-50/50 px-4 py-2.5">
                <div class="flex items-center gap-2">
                    <x-ui.icon name="receipt" :size="15" class="text-slate-500" />
                    <span class="text-xs font-semibold text-slate-700">Official Receipts Registry</span>
                    <span class="rounded-full bg-slate-200/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700">{{ number_format($receipts->total()) }}</span>
                </div>
                <p class="m-0 inline-flex items-center gap-1.5 text-xs font-medium text-primary" role="status" wire:loading.delay>
                    <span class="size-1.5 animate-pulse rounded-full bg-primary" aria-hidden="true"></span>
                    Updating receipts…
                </p>
            </div>
            <x-features.receipts.receipt-table :receipts="$receipts" />
            {{ $receipts->links('vendor.pagination.tailwind', ['reactive' => true]) }}
        </x-ui.card>
    </div>

    <x-features.receipts.create-receipt-modal
        :nextOrNumber="$nextOrNumber"
        :residents="$residents"
        :reservations="$reservations"
        :categories="$categories"
        :paymentMethods="$paymentMethods"
        :form="$form"
    />

    <x-features.receipts.view-receipt-modal :receipt="$selectedReceipt" />

    <x-features.receipts.void-receipt-modal :receipt="$selectedReceipt" :voidReason="$voidReason" />
</div>

