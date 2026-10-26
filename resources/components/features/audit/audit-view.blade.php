@props(['logs', 'metrics' => [], 'modules' => [], 'actions' => []])

<div class="space-y-6" data-audit-module>
    <header class="space-y-2">
        <h1 class="m-0 font-display text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">System Audit Trail</h1>
        <p class="m-0 max-w-3xl text-sm leading-relaxed text-slate-600">Review administrator actions, security changes and authentication events. Times are shown in Philippine Standard Time.</p>
    </header>

    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        <x-commons.stat-card compact label="Total Audited Events" :value="number_format($metrics['total'] ?? 0)" icon="shield-check" description="All recorded system events" />
        <x-commons.stat-card compact label="Admin Operations" :value="number_format($metrics['admin_events'] ?? 0)" icon="settings" iconVariant="blue" description="Account and role changes" />
        <x-commons.stat-card compact label="Auth Events" :value="number_format($metrics['auth_events'] ?? 0)" icon="key" iconVariant="amber" description="Sign-ins, sign-outs and registrations" />
        <x-commons.stat-card compact label="Recorded Today" :value="number_format($metrics['today'] ?? 0)" icon="calendar" iconVariant="emerald" description="Today in the Philippines" />
    </div>

    <x-commons.search-filter stacked formId="audit-search-filter-form" searchId="audit-search" placeholder="Search events, people or IP addresses…" searchLabel="Search audit events" wire:model.live.debounce.350ms="search" wire:submit="resetPage" resetAction="clearFilters">
        <x-slot:filters>
            <x-ui.select id="audit-module" label="Module" wire:model.live="module" wrapperClass="w-full mb-0">
                <option value="all">All modules</option>
                @foreach ($modules as $module)<option value="{{ $module }}">{{ $module }}</option>@endforeach
            </x-ui.select>
            <x-ui.select id="audit-action" label="Event" wire:model.live="action" wrapperClass="w-full mb-0">
                <option value="all">All events</option>
                @foreach ($actions as $action)<option value="{{ $action }}">{{ $action }}</option>@endforeach
            </x-ui.select>
            <x-ui.input id="audit-date-from" type="date" label="From date" wire:model.live="dateFrom" wrapperClass="w-full mb-0" />
            <x-ui.input id="audit-date-to" type="date" label="To date" wire:model.live="dateTo" wrapperClass="w-full mb-0" />
        </x-slot:filters>
    </x-commons.search-filter>

    @if ($errors->has('dateFrom') || $errors->has('dateTo'))
        <x-ui.alert type="warning">Choose a valid date range to apply the date filter. Other filters remain applied.</x-ui.alert>
    @endif
    <p class="m-0 text-sm text-slate-600" wire:loading.delay role="status">Updating audit events…</p>
    <x-ui.card bodyClass="p-0" wire:loading.class="opacity-60">
        <x-features.audit.audit-table :logs="$logs" />
        {{ $logs->links('vendor.pagination.tailwind', ['reactive' => true]) }}
    </x-ui.card>
</div>
