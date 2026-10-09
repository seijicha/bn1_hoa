@props([
    'logs',
    'metrics' => [],
    'modules' => [],
    'actions' => [],
])

@php
    $currentModule = request('module');
    $currentAction = request('action');
    $dateFrom = request('date_from');
    $dateTo = request('date_to');
    $searchTerm = request('q');
@endphp

<div class="space-y-6" data-audit-module>
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-display m-0">System Audit Trail</h1>
            <p class="text-sm text-slate-500 mt-1 mb-0">
                Immutable activity log tracking administrator actions, security changes, role adjustments, and authentication events.
            </p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <!-- Date Filter (Replaces Logging Active badge) -->
            <div class="flex items-center gap-1.5 bg-white p-1 rounded-xl border border-slate-200 shadow-2xs">
                <x-ui.date
                    name="date_from"
                    id="audit-date-from"
                    :value="$dateFrom"
                    size="sm"
                    form="audit-search-filter-form"
                    placeholder="From Date"
                    title="Filter records from date"
                />
                <span class="text-xs text-slate-400 font-medium px-0.5">to</span>
                <x-ui.date
                    name="date_to"
                    id="audit-date-to"
                    :value="$dateTo"
                    size="sm"
                    form="audit-search-filter-form"
                    placeholder="To Date"
                    title="Filter records to date"
                />
            </div>
        </div>
    </div>

    <!-- Summary Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-commons.stat-card
            label="Total Audited Events"
            :value="number_format($metrics['total'] ?? 0)"
            icon="shield-check"
            iconVariant="primary"
            description="Total recorded system events"
        />
        <x-commons.stat-card
            label="Admin Operations"
            :value="number_format($metrics['admin_events'] ?? 0)"
            icon="settings"
            iconVariant="blue"
            description="Account & role modifications"
        />
        <x-commons.stat-card
            label="Auth Events"
            :value="number_format($metrics['auth_events'] ?? 0)"
            icon="key"
            iconVariant="amber"
            description="Sign-ins, sign-outs & registers"
        />
        <x-commons.stat-card
            label="Recorded Today"
            :value="number_format($metrics['today'] ?? 0)"
            icon="calendar"
            iconVariant="emerald"
            description="Events created today"
        />
    </div>

    <!-- Search & Filter Controls Component -->
    <x-commons.search-filter
        formId="audit-search-filter-form"
        :action="route('admin.audit.index')"
        searchName="q"
        :searchValue="$searchTerm"
        placeholder="Search by action, description, user, or IP address..."
        :resetUrl="route('admin.audit.index')"
    >
        <x-slot:filters>
            <!-- Module Filter -->
            <div class="w-full sm:w-48">
                <x-ui.select name="module" :value="$currentModule ?? 'all'" wrapperClass="m-0">
                    <option value="all" {{ empty($currentModule) || $currentModule === 'all' ? 'selected' : '' }}>All Modules</option>
                    @foreach($modules as $mod)
                        <option value="{{ $mod }}" {{ $currentModule === $mod ? 'selected' : '' }}>{{ $mod }}</option>
                    @endforeach
                </x-ui.select>
            </div>

            <!-- Action Filter -->
            <div class="w-full sm:w-48">
                <x-ui.select name="action" :value="$currentAction ?? 'all'" wrapperClass="m-0">
                    <option value="all" {{ empty($currentAction) || $currentAction === 'all' ? 'selected' : '' }}>All Actions</option>
                    @foreach($actions as $act)
                        <option value="{{ $act }}" {{ $currentAction === $act ? 'selected' : '' }}>{{ $act }}</option>
                    @endforeach
                </x-ui.select>
            </div>
        </x-slot:filters>
    </x-commons.search-filter>

    <!-- Audit Logs Table -->
    <x-ui.card class="overflow-hidden p-0 shadow-xs">
        <x-ui.table
            :headers="[
                'Timestamp',
                'Actor',
                'Module / Event',
                'Activity Description',
                'IP & Device',
            ]"
            :hover="true"
        >
            @forelse($logs as $log)
                @php
                    $moduleBadgeColor = match ($log->module) {
                        'Authentication' => 'emerald',
                        'Administration' => 'primary',
                        'Security' => 'red',
                        default => 'secondary',
                    };

                @endphp
                <tr class="transition duration-100 hover:bg-slate-50/70" data-audit-row="{{ $log->id }}">
                    <!-- Timestamp -->
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <div class="flex flex-col">
                            <span class="text-xs font-bold text-slate-800">
                                {{ $log->created_at->timezone('Asia/Manila')->format('M j, Y — h:i A') }}
                            </span>
                            <span class="text-xs text-slate-400 mt-0.5">
                                {{ $log->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </td>

                    <!-- Actor Details -->
                    <td class="px-4 py-3.5">
                        <div class="flex flex-col min-w-0">
                            <span class="text-xs font-semibold text-slate-900 truncate">
                                {{ $log->user_name ?? 'System' }}
                            </span>
                            <span class="text-[11px] text-slate-500 uppercase tracking-wider font-medium">
                                {{ $log->user_role ?? 'guest' }}
                            </span>
                        </div>
                    </td>

                    <!-- Module / Action -->
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <div class="flex flex-col gap-1 items-start">
                            <x-ui.badge :variant="$moduleBadgeColor" size="sm">
                                {{ $log->module }}
                            </x-ui.badge>
                            <span class="font-mono text-[11px] font-semibold text-slate-600 bg-slate-100 px-2 py-0.5 rounded border border-slate-200">
                                {{ $log->action }}
                            </span>
                        </div>
                    </td>

                    <!-- Description -->
                    <td class="px-4 py-3.5">
                        <p class="text-xs text-slate-700 font-medium m-0 max-w-md leading-relaxed">
                            {{ $log->description }}
                        </p>
                    </td>

                    <!-- IP Address & User Agent -->
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <div class="flex flex-col">
                            <span class="font-mono text-xs text-slate-700">
                                {{ $log->ip_address ?? '127.0.0.1' }}
                            </span>
                            @if($log->user_agent)
                                <span class="text-[10px] text-slate-400 truncate max-w-[150px]" title="{{ $log->user_agent }}">
                                    {{ Str::limit($log->user_agent, 28) }}
                                </span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center max-w-sm mx-auto">
                            <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                                <x-ui.icon name="search-x" :size="24" />
                            </div>
                            <h3 class="text-sm font-bold text-slate-800 m-0">No Audit Events Found</h3>
                            <p class="text-xs text-slate-500 mt-1 mb-0">
                                No system activity matched your current search filters or date range.
                            </p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </x-ui.table>

        <!-- Pagination Footer -->
        @if($logs->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between">
                <div class="text-xs text-slate-500">
                    Showing <span class="font-medium text-slate-700">{{ $logs->firstItem() }}</span> to <span class="font-medium text-slate-700">{{ $logs->lastItem() }}</span> of <span class="font-medium text-slate-700">{{ $logs->total() }}</span> audit events
                </div>
                <div>
                    {{ $logs->links() }}
                </div>
            </div>
        @endif
    </x-ui.card>
</div>

