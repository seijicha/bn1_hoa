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
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="flex flex-col gap-1.5">
                <h1 class="m-0 font-display text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Public Advisories &amp; Notices</h1>
                <p class="m-0 max-w-2xl text-sm leading-relaxed text-slate-600">Manage community announcements, publishing status and priority notices.</p>
            </div>
            <div class="flex shrink-0 items-center">
                <x-ui.button icon="plus" wire:click="createAdvisory">Post Advisory</x-ui.button>
            </div>
        </header>

        @if ($this->notice)<span class="sr-only" role="status">{{ $this->notice }}</span>@endif

        <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
            <x-commons.stat-card compact label="Total advisories" :value="number_format($metrics['total'] ?? 0)" icon="megaphone" description="All notices recorded" />
            <x-commons.stat-card compact label="Published" :value="number_format($metrics['published'] ?? 0)" icon="globe" iconVariant="emerald" description="Visible on public portal" />
            <x-commons.stat-card compact label="Pinned notices" :value="number_format($metrics['pinned'] ?? 0)" icon="pin" iconVariant="amber" description="Prioritized at the top" />
            <x-commons.stat-card compact label="Draft notices" :value="number_format($metrics['draft'] ?? 0)" icon="file-text" iconVariant="blue" description="Saved for review" />
        </div>

        <x-ui.tabs :items="$tabs" />

        <x-commons.search-filter :stacked="true" :filterColumns="2" searchId="advisory-search" searchLabel="Search advisories" wire:model.live.debounce.300ms="search" placeholder="Search title, reference, area or issuing office…" resetAction="clearFilters" wire:submit="resetPage">
            <x-slot:filters>
                <x-ui.select id="advisory-category" label="Category" wire:model.live="category" wrapperClass="m-0">
                    <option value="all">All categories</option><option value="emergency">Emergency</option><option value="security">Security</option><option value="maintenance">Maintenance</option><option value="events">Community Event</option><option value="general">General Announcement</option>
                </x-ui.select>
                <x-ui.select id="advisory-pinned" label="Pinned priority" wire:model.live="pinned" wrapperClass="m-0">
                    <option value="all">All notices</option><option value="1">Pinned only</option><option value="0">Unpinned only</option>
                </x-ui.select>
            </x-slot:filters>
        </x-commons.search-filter>

        <x-ui.card bodyClass="p-0" wire:loading.class="opacity-60">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 bg-slate-50/50 px-4 py-2.5">
                <div class="flex items-center gap-2">
                    <x-ui.icon name="megaphone" :size="15" class="text-slate-500" />
                    <span class="text-xs font-semibold text-slate-700">Advisories Directory</span>
                    <span class="rounded-full bg-slate-200/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700">{{ number_format($advisories->total()) }}</span>
                </div>
                <p class="m-0 inline-flex items-center gap-1.5 text-xs font-medium text-primary" role="status" wire:loading.delay>
                    <span class="size-1.5 animate-pulse rounded-full bg-primary" aria-hidden="true"></span>
                    Updating advisories…
                </p>
            </div>
            <x-features.advisories.advisory-table :advisories="$advisories" />
            {{ $advisories->links('vendor.pagination.tailwind', ['reactive' => true]) }}
        </x-ui.card>
    </div>

    <x-features.advisories.create-advisory-modal />
    <x-features.advisories.edit-advisory-modal />
    <x-features.advisories.view-advisory-modal :advisory="$selectedAdvisory" />
    <x-features.advisories.delete-advisory-modal :advisory="$selectedAdvisory" :action="$this->pendingAction" />
</div>
