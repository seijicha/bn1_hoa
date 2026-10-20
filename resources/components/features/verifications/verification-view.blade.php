@props([
    'verifications',
    'metrics' => [],
    'streets' => [],
])

@php
    $currentStatus = request('status');
    $currentType = request('residency_type');
    $currentStreet = request('street');
    $isAllActive = empty($currentStatus) || $currentStatus === 'all';

    $tabItems = [
        [
            'label' => 'All Applications',
            'count' => $metrics['total'] ?? $verifications->total(),
            'href' => route('admin.verifications.index', array_filter(array_merge(request()->except(['page']), ['status' => null]))),
            'active' => $isAllActive,
        ],
        [
            'label' => 'Pending Review',
            'count' => $metrics['pending'] ?? 0,
            'href' => route('admin.verifications.index', array_filter(array_merge(request()->except(['page']), ['status' => 'pending']))),
            'active' => $currentStatus === 'pending',
        ],
        [
            'label' => 'Verified / Approved',
            'count' => $metrics['approved'] ?? 0,
            'href' => route('admin.verifications.index', array_filter(array_merge(request()->except(['page']), ['status' => 'approved']))),
            'active' => $currentStatus === 'approved',
        ],
        [
            'label' => 'Rejected / Flagged',
            'count' => $metrics['rejected'] ?? 0,
            'href' => route('admin.verifications.index', array_filter(array_merge(request()->except(['page']), ['status' => 'rejected']))),
            'active' => $currentStatus === 'rejected',
        ],
    ];
@endphp

<div class="space-y-6" data-verifications-module>
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-display m-0">Account Verifications</h1>
            <p class="text-sm text-slate-500 mt-1 mb-0">
                Review resident registration submissions, inspect uploaded proofs of residency, and approve or decline portal access.
            </p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-50 text-amber-800 text-xs font-semibold border border-amber-200">
                <x-ui.icon name="clock" class="w-3.5 h-3.5 text-amber-600" />
                <span>{{ $metrics['pending'] ?? 0 }} Pending Review</span>
            </span>
        </div>
    </div>

    <!-- Stat Metrics Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-ui.stat-card
            title="Total Applications"
            :value="(string) ($metrics['total'] ?? 0)"
            icon="clipboard-list"
            variant="brand"
            trend="All-time registrations"
            trend-icon="layers"
            trend-variant="neutral"
        />
        <x-ui.stat-card
            title="Pending Review"
            :value="(string) ($metrics['pending'] ?? 0)"
            icon="clock"
            variant="warning"
            trend="{{ ($metrics['today'] ?? 0) . ' submitted today' }}"
            trend-icon="alert-circle"
            trend-variant="warning"
        />
        <x-ui.stat-card
            title="Verified Accounts"
            :value="(string) ($metrics['approved'] ?? 0)"
            icon="user-check"
            variant="brand"
            trend="Active portal access"
            trend-icon="check-circle"
            trend-variant="success"
        />
        <x-ui.stat-card
            title="Rejected Requests"
            :value="(string) ($metrics['rejected'] ?? 0)"
            icon="user-x"
            variant="danger"
            trend="Action required"
            trend-icon="x-circle"
            trend-variant="danger"
        />
    </div>

    <!-- Filter Tabs Component -->
    <x-ui.tabs :items="$tabItems" />

    <!-- Search & Multi-Filter Controls Component -->
    <x-commons.search-filter
        :action="route('admin.verifications.index')"
        searchName="q"
        :searchValue="request('q')"
        placeholder="Search applicant name, username, email, phone, street, house..."
        :resetUrl="route('admin.verifications.index')"
    >
        <x-slot:filters>
            @if(request()->filled('status') && request('status') !== 'all')
                <input type="hidden" name="status" value="{{ request('status') }}" />
            @endif

            <!-- Residency Classification Filter -->
            <div class="w-full sm:w-44">
                <x-ui.select name="residency_type" :value="request('residency_type', 'all')" wrapperClass="m-0">
                    <option value="all" {{ request('residency_type') === 'all' || !request('residency_type') ? 'selected' : '' }}>All Classifications</option>
                    <option value="homeowner" {{ request('residency_type') === 'homeowner' ? 'selected' : '' }}>Homeowners</option>
                    <option value="tenant" {{ request('residency_type') === 'tenant' ? 'selected' : '' }}>Tenants</option>
                    <option value="dependent" {{ request('residency_type') === 'dependent' ? 'selected' : '' }}>Dependents</option>
                </x-ui.select>
            </div>

            <!-- Street Filter -->
            <div class="w-full sm:w-44">
                <x-ui.select name="street" :value="request('street', 'all')" wrapperClass="m-0">
                    <option value="all" {{ request('street') === 'all' || !request('street') ? 'selected' : '' }}>All Streets</option>
                    @foreach($streets as $street)
                        <option value="{{ $street }}" {{ request('street') === $street ? 'selected' : '' }}>{{ $street }}</option>
                    @endforeach
                </x-ui.select>
            </div>
        </x-slot:filters>
    </x-commons.search-filter>

    <!-- Verifications Data Table Card -->
    <x-ui.card class="p-0 shadow-xs">
        <x-features.verifications.verification-table :verifications="$verifications" />
    </x-ui.card>

    <!-- Modal Elements Registry -->
    <x-features.verifications.view-verification-modal />
    <x-features.verifications.approve-verification-modal />
    <x-features.verifications.reject-verification-modal />
    <x-features.verifications.delete-verification-modal />
</div>
