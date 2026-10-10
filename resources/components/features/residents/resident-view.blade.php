@props([
    'residents',
    'metrics' => [],
])

@php
    $currentType = request('residency_type');
    $currentStatus = request('status');
    $currentStreet = request('street');
    $currentVerification = request('verification');
    $isAllActive = (empty($currentType) || $currentType === 'all') && $currentStatus !== 'inactive';

    $tabItems = [
        [
            'label' => 'All Residents',
            'count' => $metrics['total'] ?? $residents->total(),
            'href' => route('admin.residents.index', array_filter(array_merge(request()->except(['page']), ['residency_type' => null, 'status' => null]))),
            'active' => $isAllActive,
        ],
        [
            'label' => 'Homeowners',
            'count' => $metrics['homeowners'] ?? 0,
            'href' => route('admin.residents.index', array_filter(array_merge(request()->except(['page']), ['residency_type' => 'homeowner', 'status' => null]))),
            'active' => $currentType === 'homeowner' && $currentStatus !== 'inactive',
        ],
        [
            'label' => 'Tenants',
            'count' => $metrics['tenants'] ?? 0,
            'href' => route('admin.residents.index', array_filter(array_merge(request()->except(['page']), ['residency_type' => 'tenant', 'status' => null]))),
            'active' => $currentType === 'tenant' && $currentStatus !== 'inactive',
        ],
        [
            'label' => 'Dependents',
            'count' => $metrics['dependents'] ?? 0,
            'href' => route('admin.residents.index', array_filter(array_merge(request()->except(['page']), ['residency_type' => 'dependent', 'status' => null]))),
            'active' => $currentType === 'dependent' && $currentStatus !== 'inactive',
        ],
        [
            'label' => 'Archived / Inactive',
            'count' => $metrics['inactive'] ?? 0,
            'href' => route('admin.residents.index', array_filter(array_merge(request()->except(['page', 'residency_type']), ['status' => 'inactive']))),
            'active' => $currentStatus === 'inactive',
        ],
    ];
@endphp

<div class="space-y-6" data-residents-module>
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-display m-0">Homeowners & Tenants Directory</h1>
            <p class="text-sm text-slate-500 mt-1 mb-0">
                Browse and manage resident profiles, verified homeowners, active tenants, and household records in Barangay Bagong Nayon 1.
            </p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <x-ui.button
                type="button"
                variant="primary"
                size="md"
                icon="user-plus"
                data-modal-target="#create-resident-modal"
            >
                Register Resident
            </x-ui.button>
        </div>
    </div>

    <!-- Filter Tabs Component -->
    <x-ui.tabs :items="$tabItems" />

    <!-- Search & Multi-Filter Controls Component -->
    <x-commons.search-filter
        :action="route('admin.residents.index')"
        searchName="q"
        :searchValue="request('q')"
        placeholder="Search resident name, username, email, phone, street, house..."
        :resetUrl="route('admin.residents.index')"
    >
        <x-slot:filters>
            @if(request()->filled('residency_type') && request('residency_type') !== 'all')
                <input type="hidden" name="residency_type" value="{{ request('residency_type') }}" />
            @endif

            <!-- Status Filter Select -->
            <div class="w-full sm:w-44">
                <x-ui.select name="status" :value="request('status', 'all')" wrapperClass="m-0">
                    <option value="all" {{ request('status') === 'all' || !request('status') ? 'selected' : '' }}>All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive / Suspended</option>
                </x-ui.select>
            </div>

            <!-- Verification Filter Select -->
            <div class="w-full sm:w-44">
                <x-ui.select name="verification" :value="request('verification', 'all')" wrapperClass="m-0">
                    <option value="all" {{ request('verification') === 'all' || !request('verification') ? 'selected' : '' }}>All Verifications</option>
                    <option value="verified" {{ request('verification') === 'verified' ? 'selected' : '' }}>Verified Only</option>
                    <option value="unverified" {{ request('verification') === 'unverified' ? 'selected' : '' }}>Unverified Only</option>
                </x-ui.select>
            </div>
        </x-slot:filters>
    </x-commons.search-filter>

    <!-- Residents Data Table Card -->
    <x-ui.card class="p-0 shadow-xs">
        <x-features.residents.resident-table :residents="$residents" />
    </x-ui.card>


    <!-- Modal Elements Registry -->
    <x-features.residents.create-resident-modal />
    <x-features.residents.view-resident-modal />
    <x-features.residents.edit-resident-modal />
    <x-features.residents.delete-resident-modal />
</div>
