@props([
    'advisories',
    'metrics' => [],
    'categories' => [],
])

@php
    $currentStatus = request('status');
    $currentCategory = request('category');
    $isAllActive = empty($currentStatus) || $currentStatus === 'all';

    $tabItems = [
        [
            'label' => 'All Notices',
            'count' => $metrics['total'] ?? $advisories->total(),
            'href' => route('admin.advisories.index', array_filter(array_merge(request()->except(['page']), ['status' => null]))),
            'active' => $isAllActive,
        ],
        [
            'label' => 'Published',
            'count' => $metrics['published'] ?? 0,
            'href' => route('admin.advisories.index', array_filter(array_merge(request()->except(['page']), ['status' => 'published']))),
            'active' => $currentStatus === 'published',
        ],
        [
            'label' => 'Drafts',
            'count' => $metrics['draft'] ?? 0,
            'href' => route('admin.advisories.index', array_filter(array_merge(request()->except(['page']), ['status' => 'draft']))),
            'active' => $currentStatus === 'draft',
        ],
        [
            'label' => 'Archived',
            'count' => ($metrics['total'] ?? 0) - (($metrics['published'] ?? 0) + ($metrics['draft'] ?? 0)),
            'href' => route('admin.advisories.index', array_filter(array_merge(request()->except(['page']), ['status' => 'archived']))),
            'active' => $currentStatus === 'archived',
        ],
    ];
@endphp

<div class="space-y-6" data-advisories-module>
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-display m-0">Public Advisories & Notices</h1>
            <p class="text-sm text-slate-500 mt-1 mb-0">
                Manage community announcements, water interruption bulletins, security updates, and public notices.
            </p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <x-ui.button
                type="button"
                variant="primary"
                icon="plus"
                data-action="create-advisory"
                data-modal-target="#create-advisory-modal"
            >
                Post Advisory
            </x-ui.button>
        </div>
    </div>

    <!-- Stat Metrics Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-ui.stat-card
            title="Total Advisories"
            :value="(string) ($metrics['total'] ?? 0)"
            icon="megaphone"
            variant="brand"
            trend="All notices recorded"
            trend-icon="layers"
            trend-variant="neutral"
        />
        <x-ui.stat-card
            title="Active Published"
            :value="(string) ($metrics['published'] ?? 0)"
            icon="check-circle"
            variant="brand"
            trend="Live on public portal"
            trend-icon="globe"
            trend-variant="success"
        />
        <x-ui.stat-card
            title="Pinned / Urgent"
            :value="(string) ($metrics['pinned'] ?? 0)"
            icon="pin"
            variant="warning"
            trend="Top priority broadcasts"
            trend-icon="alert-triangle"
            trend-variant="warning"
        />
        <x-ui.stat-card
            title="Draft Notices"
            :value="(string) ($metrics['draft'] ?? 0)"
            icon="file-text"
            variant="neutral"
            trend="Awaiting review & publish"
            trend-icon="clock"
            trend-variant="neutral"
        />
    </div>

    <!-- Filter Tabs Component -->
    <x-ui.tabs :items="$tabItems" />

    <!-- Search & Multi-Filter Controls Component -->
    <x-commons.search-filter
        :action="route('admin.advisories.index')"
        searchName="q"
        :searchValue="request('q')"
        placeholder="Search by title, reference code, topic, affected area, or issuing office..."
        :resetUrl="route('admin.advisories.index')"
    >
        <x-slot:filters>
            @if(request()->filled('status') && request('status') !== 'all')
                <input type="hidden" name="status" value="{{ request('status') }}" />
            @endif

            <!-- Category Filter -->
            <div class="w-full sm:w-48">
                <x-ui.select name="category" :value="request('category', 'all')" wrapperClass="m-0">
                    <option value="all" {{ request('category') === 'all' || !request('category') ? 'selected' : '' }}>All Categories</option>
                    <option value="emergency" {{ request('category') === 'emergency' ? 'selected' : '' }}>Emergency</option>
                    <option value="security" {{ request('category') === 'security' ? 'selected' : '' }}>Security</option>
                    <option value="maintenance" {{ request('category') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    <option value="events" {{ request('category') === 'events' ? 'selected' : '' }}>Community Event</option>
                    <option value="general" {{ request('category') === 'general' ? 'selected' : '' }}>General Announcement</option>
                </x-ui.select>
            </div>

            <!-- Pinned Filter -->
            <div class="w-full sm:w-40">
                <x-ui.select name="is_pinned" :value="request('is_pinned', 'all')" wrapperClass="m-0">
                    <option value="all" {{ request('is_pinned') === 'all' || !request('is_pinned') ? 'selected' : '' }}>All Priority</option>
                    <option value="1" {{ request('is_pinned') === '1' ? 'selected' : '' }}>Pinned Only</option>
                    <option value="0" {{ request('is_pinned') === '0' ? 'selected' : '' }}>Unpinned</option>
                </x-ui.select>
            </div>
        </x-slot:filters>
    </x-commons.search-filter>

    <!-- Advisories Data Table Card -->
    <x-ui.card class="p-0 shadow-xs">
        <x-features.advisories.advisory-table :advisories="$advisories" />
    </x-ui.card>

    <!-- Modal Elements Registry -->
    <x-features.advisories.create-advisory-modal />
    <x-features.advisories.edit-advisory-modal />
    <x-features.advisories.view-advisory-modal />
    <x-features.advisories.delete-advisory-modal />
</div>
