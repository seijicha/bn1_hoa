@props(['users', 'metrics' => [], 'roles', 'selectedUser' => null])

@php
    $roleTabs = [['label' => 'All accounts', 'count' => $metrics['total'] ?? 0, 'active' => $this->role === 'all', 'attributes' => ['wire:click' => "\$set('role', 'all')"]]];
    foreach ($roles as $roleOption) {
        $roleTabs[] = ['label' => $roleOption->display_name, 'count' => $metrics[$roleOption->name] ?? 0, 'active' => $this->role === $roleOption->name, 'attributes' => ['wire:click' => "\$set('role', ".json_encode($roleOption->name).')']];
    }
@endphp

<div data-users-module>
    <div class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="space-y-2">
                <h1 class="m-0 font-display text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">User Accounts Management</h1>
                <p class="m-0 max-w-2xl text-sm leading-relaxed text-slate-600">Manage community accounts, contact details and access to the portal.</p>
            </div>
            <x-ui.button icon="user-plus" wire:click="createUser">Add New User</x-ui.button>
        </header>

        <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
            <x-commons.stat-card compact label="Total Accounts" :value="number_format($metrics['total'] ?? 0)" icon="users" description="All registered accounts" />
            <x-commons.stat-card compact label="Active Accounts" :value="number_format($metrics['active'] ?? 0)" icon="user-check" iconVariant="emerald" description="Accounts with portal access" />
            <x-commons.stat-card compact label="Staff & Security" :value="number_format($metrics['staff_total'] ?? 0)" icon="shield-check" iconVariant="blue" description="Administrators, staff and guards" />
            <x-commons.stat-card compact label="Inactive Accounts" :value="number_format($metrics['inactive'] ?? 0)" icon="user-x" iconVariant="amber" description="Portal access suspended" />
        </div>

        @if ($this->notice)<x-ui.alert type="success" role="status">{{ $this->notice }}</x-ui.alert>@endif
        <x-ui.tabs :items="$roleTabs" />
        <x-commons.search-filter searchId="user-search" searchLabel="Search user accounts" placeholder="Search name, email, mobile or address…" wire:model.live.debounce.350ms="search" wire:submit="resetPage" resetAction="clearFilters">
            <x-slot:filters>
                <x-ui.select id="user-status" wire:model.live="status" aria-label="Account status" wrapperClass="w-full sm:w-48 mb-0">
                    <option value="all">All statuses</option><option value="active">Active</option><option value="inactive">Inactive</option>
                </x-ui.select>
            </x-slot:filters>
        </x-commons.search-filter>
        <p class="m-0 text-sm text-slate-600" wire:loading.delay role="status">Updating accounts…</p>
        <x-ui.card bodyClass="p-0" wire:loading.class="opacity-60">
            <x-features.users.user-table :users="$users" />
            {{ $users->links('vendor.pagination.tailwind', ['reactive' => true]) }}
        </x-ui.card>

    </div>
    <x-features.users.create-user-modal />
    <x-features.users.update-user-modal />
    <x-features.users.view-user-modal :user="$selectedUser" />
    <x-features.users.delete-user-modal :user="$selectedUser" />
    <x-features.users.status-user-modal :user="$selectedUser" />
    <x-features.users.reset-password-user-modal :user="$selectedUser" />
</div>
