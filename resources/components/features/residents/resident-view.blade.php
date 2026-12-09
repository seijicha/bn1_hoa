@props(['residents', 'metrics' => [], 'streets' => [], 'selectedResident' => null])

@php
    $tabs = [['label' => 'All residents', 'count' => $metrics['total'] ?? 0, 'active' => $this->residencyType === 'all', 'attributes' => ['wire:click' => "\$set('residencyType', 'all')"]]];
    foreach (['homeowner' => 'Homeowners', 'tenant' => 'Tenants', 'dependent' => 'Dependents'] as $value => $label) {
        $tabs[] = ['label' => $label, 'count' => $metrics[strtolower($label)] ?? 0, 'active' => $this->residencyType === $value, 'attributes' => ['wire:click' => "\$set('residencyType', ".json_encode($value).')']];
    }
@endphp

<div data-residents-module>
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="flex flex-col gap-1.5">
                <h1 class="m-0 font-display text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Homeowners &amp; Tenants Directory</h1>
                <p class="m-0 max-w-2xl text-sm leading-relaxed text-slate-600">Manage resident accounts, household addresses and emergency contact details in Bagong Nayon 1.</p>
            </div>
            <div class="flex shrink-0 items-center">
                <x-ui.button icon="user-plus" wire:click="createResident">Register Resident</x-ui.button>
            </div>
        </header>

        <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
            <x-commons.stat-card compact label="Total Residents" :value="number_format($metrics['total'] ?? 0)" icon="users" description="All resident accounts" />
            <x-commons.stat-card compact label="Active Accounts" :value="number_format($metrics['active'] ?? 0)" icon="user-check" iconVariant="emerald" description="Accounts with portal access" />
            <x-commons.stat-card compact label="Verified Accounts" :value="number_format($metrics['verified'] ?? 0)" icon="badge-check" iconVariant="blue" description="Accounts marked as verified" />
            <x-commons.stat-card compact label="Inactive Accounts" :value="number_format($metrics['inactive'] ?? 0)" icon="user-x" iconVariant="amber" description="Portal access suspended" />
        </div>

        @if ($this->notice)<span class="sr-only" role="status">{{ $this->notice }}</span>@endif

        <x-ui.tabs :items="$tabs" />

        <x-commons.search-filter stacked :filterColumns="3" searchId="resident-search" searchLabel="Search residents" placeholder="Search name, email, mobile or address…" wire:model.live.debounce.350ms="search" wire:submit="resetPage" resetAction="clearFilters">
            <x-slot:filters>
                <x-ui.select id="resident-status" label="Account status" wire:model.live="status" wrapperClass="w-full m-0">
                    <option value="all">All statuses</option><option value="active">Active</option><option value="inactive">Inactive</option>
                </x-ui.select>
                <x-ui.select id="resident-verification" label="Account verification" wire:model.live="verification" wrapperClass="w-full m-0">
                    <option value="all">All accounts</option><option value="verified">Verified</option><option value="unverified">Unverified</option>
                </x-ui.select>
                <x-ui.select id="resident-street" label="Street" wire:model.live="street" wrapperClass="w-full m-0">
                    <option value="all">All streets</option>
                    @foreach ($streets as $street)<option value="{{ $street }}">{{ $street }}</option>@endforeach
                </x-ui.select>
            </x-slot:filters>
        </x-commons.search-filter>

        <x-ui.card bodyClass="p-0" wire:loading.class="opacity-60">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 bg-slate-50/50 px-4 py-2.5">
                <div class="flex items-center gap-2">
                    <x-ui.icon name="users" :size="15" class="text-slate-500" />
                    <span class="text-xs font-semibold text-slate-700">Residents Directory</span>
                    <span class="rounded-full bg-slate-200/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700">{{ number_format($residents->total()) }}</span>
                </div>
                <p class="m-0 inline-flex items-center gap-1.5 text-xs font-medium text-primary" role="status" wire:loading.delay>
                    <span class="size-1.5 animate-pulse rounded-full bg-primary" aria-hidden="true"></span>
                    Updating residents…
                </p>
            </div>
            <x-features.residents.resident-table :residents="$residents" />
            {{ $residents->links('vendor.pagination.tailwind', ['reactive' => true]) }}
        </x-ui.card>
    </div>

    <x-features.residents.create-resident-modal />
    <x-features.residents.edit-resident-modal />
    <x-features.residents.view-resident-modal :resident="$selectedResident" />
    <x-features.residents.delete-resident-modal :resident="$selectedResident" />
    <x-features.residents.status-resident-modal :resident="$selectedResident" />
</div>
