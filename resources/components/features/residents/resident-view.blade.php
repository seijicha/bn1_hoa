@props(['residents', 'metrics' => [], 'streets' => [], 'selectedResident' => null])

@php
    $tabs = [['label' => 'All residents', 'count' => $metrics['total'] ?? 0, 'active' => $this->residencyType === 'all', 'attributes' => ['wire:click' => "\$set('residencyType', 'all')"]]];
    foreach (['homeowner' => 'Homeowners', 'tenant' => 'Tenants', 'dependent' => 'Dependents'] as $value => $label) {
        $tabs[] = ['label' => $label, 'count' => $metrics[strtolower($label)] ?? 0, 'active' => $this->residencyType === $value, 'attributes' => ['wire:click' => "\$set('residencyType', ".json_encode($value).')']];
    }
@endphp

<div data-residents-module>
    <div class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="space-y-2">
                <h1 class="m-0 font-display text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Homeowners &amp; Tenants Directory</h1>
                <p class="m-0 max-w-2xl text-sm leading-relaxed text-slate-600">Manage resident accounts, household addresses and emergency contact details in Bagong Nayon 1.</p>
            </div>
            <x-ui.button icon="user-plus" wire:click="createResident">Register Resident</x-ui.button>
        </header>
        <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
            <x-commons.stat-card compact label="Total Residents" :value="number_format($metrics['total'] ?? 0)" icon="users" description="All resident accounts" />
            <x-commons.stat-card compact label="Active Accounts" :value="number_format($metrics['active'] ?? 0)" icon="user-check" iconVariant="emerald" description="Accounts with portal access" />
            <x-commons.stat-card compact label="Verified Accounts" :value="number_format($metrics['verified'] ?? 0)" icon="badge-check" description="Accounts marked as verified" />
            <x-commons.stat-card compact label="Inactive Accounts" :value="number_format($metrics['inactive'] ?? 0)" icon="user-x" iconVariant="amber" description="Portal access suspended" />
        </div>
        @if ($this->notice)<x-ui.alert type="success" role="status">{{ $this->notice }}</x-ui.alert>@endif
        <x-ui.tabs :items="$tabs" />
        <x-commons.search-filter stacked :filterColumns="3" searchId="resident-search" searchLabel="Search residents" placeholder="Search name, email, mobile or address…" wire:model.live.debounce.350ms="search" wire:submit="resetPage" resetAction="clearFilters">
            <x-slot:filters>
                <x-ui.select id="resident-status" label="Account status" wire:model.live="status" wrapperClass="w-full mb-0">
                    <option value="all">All statuses</option><option value="active">Active</option><option value="inactive">Inactive</option>
                </x-ui.select>
                <x-ui.select id="resident-verification" label="Account verification" wire:model.live="verification" wrapperClass="w-full mb-0">
                    <option value="all">All accounts</option><option value="verified">Verified</option><option value="unverified">Unverified</option>
                </x-ui.select>
                <x-ui.select id="resident-street" label="Street" wire:model.live="street" wrapperClass="w-full mb-0">
                    <option value="all">All streets</option>
                    @foreach ($streets as $street)<option value="{{ $street }}">{{ $street }}</option>@endforeach
                </x-ui.select>
            </x-slot:filters>
        </x-commons.search-filter>
        <p class="m-0 text-sm text-slate-600" role="status" wire:loading.delay>Updating residents…</p>
        <x-ui.card bodyClass="p-0" wire:loading.class="opacity-60">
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
