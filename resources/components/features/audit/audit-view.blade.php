@props(['logs', 'metrics' => [], 'modules' => [], 'actions' => []])

<div class="flex flex-col gap-6" data-audit-module>
    <header class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div class="flex flex-col gap-1.5">
            <h1 class="m-0 font-display text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">System Audit Trail</h1>
            <p class="m-0 max-w-3xl text-sm leading-relaxed text-slate-600">Review administrator actions, security changes and authentication events. Times are shown in Philippine Standard Time.</p>
        </div>
        <div class="inline-flex items-center gap-2 self-start rounded-lg border border-slate-200/80 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 shadow-2xs">
            <x-ui.icon name="clock" :size="14" class="shrink-0 text-primary" />
            <span>PHT (UTC+8)</span>
        </div>
    </header>

    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        <x-commons.stat-card compact label="Total Audited Events" :value="number_format($metrics['total'] ?? 0)" icon="shield-check" description="All recorded system events" />
        <x-commons.stat-card compact label="Admin Operations" :value="number_format($metrics['admin_events'] ?? 0)" icon="settings" iconVariant="blue" description="Account and role changes" />
        <x-commons.stat-card compact label="Auth Events" :value="number_format($metrics['auth_events'] ?? 0)" icon="key" iconVariant="amber" description="Sign-ins, sign-outs and registrations" />
        <x-commons.stat-card compact label="Recorded Today" :value="number_format($metrics['today'] ?? 0)" icon="calendar" iconVariant="emerald" description="Today in the Philippines" />
    </div>

    <x-commons.search-filter stacked formId="audit-search-filter-form" searchId="audit-search" placeholder="Search events, people or IP addresses…" searchLabel="Search audit events" wire:model.live.debounce.350ms="search" wire:submit="resetPage" resetAction="clearFilters">
        <x-slot:filters>
            <x-ui.select id="audit-module" label="Module" wire:model.live="module" wrapperClass="w-full m-0">
                <option value="all">All modules</option>
                @foreach ($modules as $module)<option value="{{ $module }}">{{ $module }}</option>@endforeach
            </x-ui.select>
            <x-ui.select id="audit-action" label="Event" wire:model.live="action" wrapperClass="w-full m-0">
                <option value="all">All events</option>
                @foreach ($actions as $action)<option value="{{ $action }}">{{ $action }}</option>@endforeach
            </x-ui.select>
            <x-ui.date id="audit-date-from" label="From date" wire:model.live="dateFrom" wrapperClass="w-full m-0" />
            <x-ui.date id="audit-date-to" label="To date" wire:model.live="dateTo" wrapperClass="w-full m-0" />
        </x-slot:filters>
    </x-commons.search-filter>

    @if ($errors->has('dateFrom') || $errors->has('dateTo'))
        <x-ui.alert type="warning">Choose a valid date range to apply the date filter. Other filters remain applied.</x-ui.alert>
    @endif

    <x-ui.card bodyClass="p-0" overflow="hidden" wire:loading.class="opacity-60">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 bg-slate-50/50 px-4 py-2.5">
            <div class="flex items-center gap-2">
                <x-ui.icon name="shield-check" :size="15" class="text-slate-500" />
                <span class="text-xs font-semibold text-slate-700">System Audit Log</span>
                <span class="rounded-full bg-slate-200/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700">{{ number_format($logs->total()) }}</span>
            </div>
            <p class="m-0 inline-flex items-center gap-1.5 text-xs font-medium text-primary" role="status" wire:loading.delay>
                <span class="size-1.5 animate-pulse rounded-full bg-primary" aria-hidden="true"></span>
                Updating audit events…
            </p>
        </div>
        <x-features.audit.audit-table :logs="$logs" />
        {{ $logs->links('vendor.pagination.tailwind', ['reactive' => true]) }}
    </x-ui.card>
</div>
