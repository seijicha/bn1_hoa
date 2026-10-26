@props(['advisories', 'metrics' => [], 'categories' => [], 'selectedAdvisory' => null])

@php
    $tabs = [
        ['label' => 'All notices', 'count' => $metrics['total'], 'value' => 'all'],
        ['label' => 'Published', 'count' => $metrics['published'], 'value' => 'published'],
        ['label' => 'Drafts', 'count' => $metrics['draft'], 'value' => 'draft'],
        ['label' => 'Archived', 'count' => $metrics['total'] - $metrics['published'] - $metrics['draft'], 'value' => 'archived'],
    ];
    $tabs = array_map(fn ($tab) => [...$tab, 'active' => $this->status === $tab['value'], 'attributes' => ['wire:click' => "\$set('status', '{$tab['value']}')"]], $tabs);
@endphp

<div data-advisories-module>
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
            <div>
                <h1 class="m-0 text-2xl font-bold tracking-tight text-slate-950">Public Advisories &amp; Notices</h1>
                <p class="mb-0 mt-2 text-sm leading-relaxed text-slate-600">Manage community announcements, publishing status and priority notices.</p>
            </div>
            <x-ui.button icon="plus" wire:click="createAdvisory" class="shrink-0">Post Advisory</x-ui.button>
        </div>
        @if ($this->notice)<x-ui.alert type="success" :dismissible="false" role="status">{{ $this->notice }}</x-ui.alert>@endif
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4 lg:gap-4">
            <x-ui.stat-card title="Total advisories" :value="$metrics['total']" icon="megaphone" variant="brand" compact><p class="m-0 text-xs leading-relaxed text-slate-600">All notices recorded</p></x-ui.stat-card>
            <x-ui.stat-card title="Published" :value="$metrics['published']" icon="globe" variant="success" compact><p class="m-0 text-xs leading-relaxed text-slate-600">Published status</p></x-ui.stat-card>
            <x-ui.stat-card title="Pinned notices" :value="$metrics['pinned']" icon="pin" variant="warning" compact><p class="m-0 text-xs leading-relaxed text-slate-600">Prioritized in the list</p></x-ui.stat-card>
            <x-ui.stat-card title="Draft notices" :value="$metrics['draft']" icon="file-text" variant="neutral" compact><p class="m-0 text-xs leading-relaxed text-slate-600">Not visible to residents</p></x-ui.stat-card>
        </div>
        <x-ui.tabs :items="$tabs" />
        <x-commons.search-filter :stacked="true" :filterColumns="2" searchId="advisory-search" searchLabel="Search advisories" wire:model.live.debounce.300ms="search" placeholder="Search title, reference, area or issuing office…" resetAction="clearFilters" wire:submit="resetPage">
            <x-slot:filters>
                <x-ui.select id="advisory-category" label="Category" wire:model.live="category" wrapperClass="mb-0">
                    <option value="all">All categories</option><option value="emergency">Emergency</option><option value="security">Security</option><option value="maintenance">Maintenance</option><option value="events">Community Event</option><option value="general">General Announcement</option>
                </x-ui.select>
                <x-ui.select id="advisory-pinned" label="Pinned priority" wire:model.live="pinned" wrapperClass="mb-0">
                    <option value="all">All notices</option><option value="1">Pinned only</option><option value="0">Unpinned only</option>
                </x-ui.select>
            </x-slot:filters>
        </x-commons.search-filter>
        <p class="m-0 text-sm text-slate-600" role="status" wire:loading.delay>Updating advisories…</p>
        <x-ui.card bodyClass="p-0" wire:loading.class="opacity-60">
            <x-features.advisories.advisory-table :advisories="$advisories" />
            {{ $advisories->links('vendor.pagination.tailwind', ['reactive' => true]) }}
        </x-ui.card>
    </div>
    <x-features.advisories.create-advisory-modal />
    <x-features.advisories.edit-advisory-modal />
    <x-features.advisories.view-advisory-modal :advisory="$selectedAdvisory" />
    <x-features.advisories.delete-advisory-modal :advisory="$selectedAdvisory" :action="$this->pendingAction" />
</div>
