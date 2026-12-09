@props(['verifications', 'metrics' => [], 'streets' => [], 'selectedVerification' => null, 'documentAvailable' => false])

@php
    $tabs = [];
    foreach (['all' => ['All applications', 'total'], 'pending' => ['Pending review', 'pending'], 'approved' => ['Approved', 'approved'], 'rejected' => ['Rejected', 'rejected']] as $value => [$label, $metric]) {
        $tabs[] = ['label' => $label, 'count' => $metrics[$metric] ?? 0, 'active' => $this->status === $value, 'attributes' => ['wire:click' => "\$set('status', ".json_encode($value).')']];
    }
@endphp

<div data-verifications-module>
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="flex flex-col gap-1.5">
                <h1 class="m-0 font-display text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Account Verifications</h1>
                <p class="m-0 max-w-3xl text-sm leading-relaxed text-slate-600">Review residency applications and supporting documents, then record an approval or rejection. Times are shown in Philippine Standard Time.</p>
            </div>
            <div class="flex shrink-0 items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200/80 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 shadow-2xs">
                    <x-ui.icon name="clock" :size="14" class="text-primary" />
                    Philippine Standard Time (UTC+8)
                </span>
            </div>
        </header>

        <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
            <x-commons.stat-card compact label="Total Applications" :value="number_format($metrics['total'] ?? 0)" icon="clipboard-list" description="All submitted applications" />
            <x-commons.stat-card compact label="Pending Review" :value="number_format($metrics['pending'] ?? 0)" icon="clock" iconVariant="amber" :description="($metrics['today'] ?? 0).' submitted today'" />
            <x-commons.stat-card compact label="Approved" :value="number_format($metrics['approved'] ?? 0)" icon="user-check" iconVariant="emerald" description="Applications approved" />
            <x-commons.stat-card compact label="Rejected" :value="number_format($metrics['rejected'] ?? 0)" icon="user-x" iconVariant="red" description="Applications rejected" />
        </div>

        @if ($this->notice)<span class="sr-only" role="status">{{ $this->notice }}</span>@endif

        <x-ui.tabs :items="$tabs" />

        <x-commons.search-filter stacked :filterColumns="2" searchId="verification-search" searchLabel="Search applications" placeholder="Search applicant, address or review notes…" wire:model.live.debounce.350ms="search" wire:submit="resetPage" resetAction="clearFilters">
            <x-slot:filters>
                <x-ui.select id="verification-type" label="Residency classification" wire:model.live="residencyType" wrapperClass="w-full m-0">
                    <option value="all">All classifications</option><option value="homeowner">Homeowner</option><option value="tenant">Tenant</option><option value="dependent">Dependent</option>
                </x-ui.select>
                <x-ui.select id="verification-street" label="Street" wire:model.live="street" wrapperClass="w-full m-0">
                    <option value="all">All streets</option>
                    @foreach ($streets as $street)<option value="{{ $street }}">{{ $street }}</option>@endforeach
                </x-ui.select>
            </x-slot:filters>
        </x-commons.search-filter>

        <x-ui.card bodyClass="p-0" wire:loading.class="opacity-60">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 bg-slate-50/50 px-4 py-2.5">
                <div class="flex items-center gap-2">
                    <x-ui.icon name="clipboard-list" :size="15" class="text-slate-500" />
                    <span class="text-xs font-semibold text-slate-700">Verification Queue</span>
                    <span class="rounded-full bg-slate-200/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700">{{ number_format($verifications->total()) }}</span>
                </div>
                <p class="m-0 inline-flex items-center gap-1.5 text-xs font-medium text-primary" role="status" wire:loading.delay>
                    <span class="size-1.5 animate-pulse rounded-full bg-primary" aria-hidden="true"></span>
                    Updating applications…
                </p>
            </div>
            <x-features.verifications.verification-table :verifications="$verifications" />
            {{ $verifications->links('vendor.pagination.tailwind', ['reactive' => true]) }}
        </x-ui.card>
    </div>

    <x-features.verifications.view-verification-modal :verification="$selectedVerification" :documentAvailable="$documentAvailable" />
    <x-features.verifications.approve-verification-modal :verification="$selectedVerification" />
    <x-features.verifications.reject-verification-modal :verification="$selectedVerification" />
    <x-features.verifications.delete-verification-modal :verification="$selectedVerification" />
</div>
