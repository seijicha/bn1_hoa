@props(['actor', 'capabilities', 'metrics', 'pendingApplications', 'recentResidents', 'advisories', 'draftCount', 'activity'])

<div class="space-y-6" data-dashboard>
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
        <div>
            <h1 class="m-0 font-display text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">{{ $actor->role === 'admin' ? 'Dashboard' : 'Staff workspace' }}</h1>
            <p class="mb-0 mt-2 text-sm leading-relaxed text-slate-600">Welcome, {{ $actor->name }}. {{ now('Asia/Manila')->format('l, M j, Y') }} · Philippine time</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <x-ui.button variant="subtle" icon="refresh-cw" wire:click="$refresh" wire:loading.attr="disabled">Refresh overview</x-ui.button>
            @if ($capabilities['advisories'])<x-ui.button :href="route('admin.advisories.index')" icon="megaphone">Manage advisories</x-ui.button>@endif
        </div>
    </div>
    <p class="m-0 text-sm text-slate-600" wire:loading.delay role="status">Refreshing overview…</p>
    @if (count($metrics))
        <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
            @foreach ($metrics as $metric)
                <x-ui.stat-card wire:key="metric-{{ $loop->index }}" :title="$metric['title']" :value="$metric['value']" :icon="$metric['icon']" :variant="$metric['variant']" compact>
                    <p class="m-0 text-xs leading-relaxed text-slate-600">{{ $metric['context'] }}</p>
                </x-ui.stat-card>
            @endforeach
        </div>
    @else
        <x-ui.alert type="info" :dismissible="false">Your workspace shows public notices. Contact the HOA administrator if you need access to a management module.</x-ui.alert>
    @endif
    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-2">
        @if ($capabilities['verifications'])
            <x-ui.card title="Applications awaiting review" subtitle="Oldest submissions first" bodyClass="p-0">
                <x-slot:headerAction><x-ui.button variant="subtle" size="sm" :href="route('admin.verifications.index', ['status' => 'pending'])">Review applications</x-ui.button></x-slot:headerAction>
                <ul class="m-0 list-none divide-y divide-slate-100 p-0">
                    @forelse ($pendingApplications as $application)
                        <li wire:key="pending-{{ $application->id }}" class="flex flex-wrap items-center justify-between gap-3 px-4 py-4">
                            <div class="min-w-0"><p class="m-0 break-words text-sm font-semibold text-slate-900">{{ $application->user->name }}</p><p class="mb-0 mt-1 text-xs text-slate-600">{{ $application->user->residencyTypeLabel() }} · {{ $application->submitted_at?->timezone('Asia/Manila')->format('M j, Y · h:i A') ?? 'Date unrecorded' }}</p></div>
                            <x-ui.badge variant="warning">Pending review</x-ui.badge>
                        </li>
                    @empty
                        <li class="px-4 py-8 text-sm text-slate-600">No applications are awaiting review.</li>
                    @endforelse
                </ul>
            </x-ui.card>
        @endif
        @if ($capabilities['residents'])
            <x-ui.card title="Recent resident accounts" subtitle="Latest registrations in the directory" bodyClass="p-0">
                <x-slot:headerAction><x-ui.button variant="subtle" size="sm" :href="route('admin.residents.index')">Open directory</x-ui.button></x-slot:headerAction>
                <ul class="m-0 list-none divide-y divide-slate-100 p-0">
                    @forelse ($recentResidents as $resident)
                        <li wire:key="recent-resident-{{ $resident->id }}" class="flex items-start justify-between gap-3 px-4 py-4">
                            <div class="min-w-0"><p class="m-0 break-words text-sm font-semibold text-slate-900">{{ $resident->name }}</p><p class="mb-0 mt-1 text-xs leading-relaxed text-slate-600">{{ trim(($resident->house_no ?? '').' '.($resident->street_name ?? '')) ?: 'Address not provided' }}</p></div>
                            <x-ui.badge :variant="$resident->is_active ? 'success' : 'neutral'">{{ $resident->is_active ? 'Active' : 'Inactive' }}</x-ui.badge>
                        </li>
                    @empty
                        <li class="px-4 py-8 text-sm text-slate-600">No resident accounts have been registered.</li>
                    @endforelse
                </ul>
            </x-ui.card>
        @endif
        <x-ui.card title="Community advisories" subtitle="Published notices from the public portal" bodyClass="p-0">
            <x-slot:headerAction><x-ui.button variant="subtle" size="sm" :href="route('public.advisories')">View notices</x-ui.button></x-slot:headerAction>
            <ul class="m-0 list-none divide-y divide-slate-100 p-0">
                @forelse ($advisories as $advisory)
                    <li wire:key="dashboard-advisory-{{ $advisory->id }}" class="space-y-2 px-4 py-4">
                        <div class="flex flex-wrap items-center gap-2"><x-ui.badge variant="neutral">{{ $advisory->category_label }}</x-ui.badge>@if ($advisory->is_urgent)<x-ui.badge variant="danger">Urgent</x-ui.badge>@endif</div>
                        <h2 class="m-0 text-sm font-semibold leading-relaxed text-slate-900">{{ $advisory->title }}</h2>
                        <p class="m-0 line-clamp-2 text-sm leading-relaxed text-slate-600">{{ $advisory->summary }}</p>
                        <p class="m-0 text-xs text-slate-600">{{ $advisory->published_at?->timezone('Asia/Manila')->format('M j, Y') }} · {{ $advisory->issuing_office }}</p>
                    </li>
                @empty
                    <li class="px-4 py-8 text-sm text-slate-600">No community advisories are published yet.</li>
                @endforelse
            </ul>
            @if ($draftCount !== null)
                <x-slot:footer><span class="text-xs text-slate-600">{{ $draftCount }} {{ $draftCount === 1 ? 'draft notice awaits' : 'draft notices await' }} publication.</span></x-slot:footer>
            @endif
        </x-ui.card>
        @if ($capabilities['audit'])
            <x-commons.feed-panel title="Recent system activity" icon="activity" :count="$activity->count()">
                @forelse ($activity as $event)
                    <div wire:key="activity-{{ $event->id }}" class="border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                        <p class="m-0 break-words text-sm leading-relaxed text-slate-800">{{ $event->description }}</p>
                        <p class="mb-0 mt-1 text-xs leading-relaxed text-slate-600">{{ $event->user_name ?: ($event->user?->name ?? 'System') }} · {{ $event->module }} · {{ $event->created_at->timezone('Asia/Manila')->format('M j, Y · h:i A') }}</p>
                    </div>
                @empty
                    <p class="m-0 text-sm text-slate-600">No system activity has been recorded yet.</p>
                @endforelse
                <x-slot:footer><x-ui.button variant="subtle" size="sm" :href="route('admin.audit.index')">Open audit trail</x-ui.button></x-slot:footer>
            </x-commons.feed-panel>
        @endif
    </div>
    <p class="m-0 text-xs leading-relaxed text-slate-600">Finance, reservations and security dispatch are not available in this workspace yet.</p>
</div>
