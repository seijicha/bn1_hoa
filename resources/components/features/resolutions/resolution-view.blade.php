@props([
    'resolutions',
    'metrics' => [],
    'categories' => [],
    'years' => [],
])

@php
    $currentStatus = request('status');
    $isAllActive = empty($currentStatus) || $currentStatus === 'all';

    $tabItems = [
        [
            'label' => 'All Resolutions',
            'count' => $metrics['total'] ?? $resolutions->total(),
            'href' => route('admin.resolutions.index', array_filter(array_merge(request()->except(['page']), ['status' => null]))),
            'active' => $isAllActive,
        ],
        [
            'label' => 'Approved & Enacted',
            'count' => $metrics['approved'] ?? 0,
            'href' => route('admin.resolutions.index', array_filter(array_merge(request()->except(['page']), ['status' => 'approved']))),
            'active' => $currentStatus === 'approved',
        ],
        [
            'label' => 'Drafts',
            'count' => $metrics['draft'] ?? 0,
            'href' => route('admin.resolutions.index', array_filter(array_merge(request()->except(['page']), ['status' => 'draft']))),
            'active' => $currentStatus === 'draft',
        ],
        [
            'label' => 'Repealed',
            'count' => $metrics['repealed'] ?? 0,
            'href' => route('admin.resolutions.index', array_filter(array_merge(request()->except(['page']), ['status' => 'repealed']))),
            'active' => $currentStatus === 'repealed',
        ],
    ];
@endphp

<div class="space-y-6" data-resolutions-module>
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-display m-0">Board Resolutions & Minutes</h1>
            <p class="text-sm text-slate-500 mt-1 mb-0">
                Official HOA Board of Directors resolutions, policy enactments, budget appropriations, and bylaws repository.
            </p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <x-ui.button
                type="button"
                variant="primary"
                icon="plus"
                data-action="create-resolution"
                data-modal-target="#create-resolution-modal"
            >
                Draft Resolution
            </x-ui.button>
        </div>
    </div>

    <!-- Stat Metrics Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-ui.stat-card
            title="Total Resolutions"
            :value="(string) ($metrics['total'] ?? 0)"
            icon="file-check"
            variant="brand"
            trend="All resolutions recorded"
            trend-icon="layers"
            trend-variant="neutral"
        />
        <x-ui.stat-card
            title="Approved & Enacted"
            :value="(string) ($metrics['approved'] ?? 0)"
            icon="check-circle"
            variant="brand"
            trend="Active community policies"
            trend-icon="shield-check"
            trend-variant="success"
        />
        <x-ui.stat-card
            title="Draft Formulations"
            :value="(string) ($metrics['draft'] ?? 0)"
            icon="file-text"
            variant="warning"
            trend="Pending board review"
            trend-icon="clock"
            trend-variant="warning"
        />
        <x-ui.stat-card
            title="Repealed / Superseded"
            :value="(string) ($metrics['repealed'] ?? 0)"
            icon="archive"
            variant="neutral"
            trend="Decommissioned policies"
            trend-icon="history"
            trend-variant="neutral"
        />
    </div>

    <!-- Filter Tabs Component -->
    <x-ui.tabs :items="$tabItems" />

    <!-- Search & Multi-Filter Controls Component -->
    <x-commons.search-filter
        :action="route('admin.resolutions.index')"
        searchName="q"
        :searchValue="request('q')"
        placeholder="Search by resolution number, title, summary, or signatories..."
        :resetUrl="route('admin.resolutions.index')"
    >
        <x-slot:filters>
            @if(request()->filled('status') && request('status') !== 'all')
                <input type="hidden" name="status" value="{{ request('status') }}" />
            @endif

            <!-- Category Filter -->
            <div class="w-full sm:w-48">
                <x-ui.select name="category" :value="request('category', 'all')" wrapperClass="m-0">
                    <option value="all" {{ request('category') === 'all' || !request('category') ? 'selected' : '' }}>All Categories</option>
                    <option value="policy" {{ request('category') === 'policy' ? 'selected' : '' }}>Policy & House Rules</option>
                    <option value="finance" {{ request('category') === 'finance' ? 'selected' : '' }}>Finance & Appropriations</option>
                    <option value="infrastructure" {{ request('category') === 'infrastructure' ? 'selected' : '' }}>Infrastructure & Maintenance</option>
                    <option value="administrative" {{ request('category') === 'administrative' ? 'selected' : '' }}>Administrative & Governance</option>
                    <option value="special" {{ request('category') === 'special' ? 'selected' : '' }}>Special Directives</option>
                </x-ui.select>
            </div>

            <!-- Series Year Filter -->
            <div class="w-full sm:w-36">
                <x-ui.select name="series_year" :value="request('series_year', 'all')" wrapperClass="m-0">
                    <option value="all" {{ request('series_year') === 'all' || !request('series_year') ? 'selected' : '' }}>All Years</option>
                    @foreach($years as $year)
                        <option value="{{ $year }}" {{ request('series_year') == $year ? 'selected' : '' }}>Series {{ $year }}</option>
                    @endforeach
                </x-ui.select>
            </div>

            <!-- Meeting Type Filter -->
            <div class="w-full sm:w-44">
                <x-ui.select name="meeting_type" :value="request('meeting_type', 'all')" wrapperClass="m-0">
                    <option value="all" {{ request('meeting_type') === 'all' || !request('meeting_type') ? 'selected' : '' }}>All Meeting Types</option>
                    <option value="regular_board" {{ request('meeting_type') === 'regular_board' ? 'selected' : '' }}>Regular Board Meeting</option>
                    <option value="special_board" {{ request('meeting_type') === 'special_board' ? 'selected' : '' }}>Special Board Meeting</option>
                    <option value="general_assembly" {{ request('meeting_type') === 'general_assembly' ? 'selected' : '' }}>General Assembly</option>
                </x-ui.select>
            </div>
        </x-slot:filters>
    </x-commons.search-filter>

    <!-- Resolutions Data Table Card -->
    <x-ui.card class="p-0 shadow-xs">
        <x-features.resolutions.resolution-table :resolutions="$resolutions" />
    </x-ui.card>

    <!-- Modal Elements Registry -->
    <x-features.resolutions.create-resolution-modal />
    <x-features.resolutions.edit-resolution-modal />
    <x-features.resolutions.view-resolution-modal />
    <x-features.resolutions.delete-resolution-modal />
</div>
