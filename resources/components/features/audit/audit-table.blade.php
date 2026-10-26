@props(['logs'])

<x-ui.table :headers="['Timestamp', 'Actor', 'Module / Event', 'Activity Description', 'IP & Device']">
    @forelse ($logs as $log)
        <tr wire:key="audit-{{ $log->id }}" data-audit-row="{{ $log->id }}">
            <td class="whitespace-nowrap px-4 py-4 text-xs">
                <time datetime="{{ $log->created_at->toIso8601String() }}" class="block font-semibold text-slate-900">{{ $log->created_at->timezone('Asia/Manila')->format('M j, Y · h:i A') }}</time>
                <span class="mt-1 block text-slate-600">{{ $log->created_at->diffForHumans() }}</span>
            </td>
            <td class="px-4 py-4">
                <span class="block text-sm font-semibold text-slate-900">{{ $log->user_name ?? 'System' }}</span>
                <span class="text-xs capitalize text-slate-600">{{ $log->user_role ?? 'Guest' }}</span>
            </td>
            <td class="px-4 py-4">
                <x-ui.badge :variant="$log->module === 'Authentication' ? 'success' : 'brand'">{{ $log->module }}</x-ui.badge>
                <code class="mt-2 block whitespace-nowrap text-xs text-slate-600">{{ $log->action }}</code>
            </td>
            <td class="min-w-64 px-4 py-4"><p class="m-0 max-w-lg text-sm leading-relaxed text-slate-700">{{ $log->description }}</p></td>
            <td class="px-4 py-4 text-xs">
                <span class="whitespace-nowrap font-mono text-slate-700">{{ $log->ip_address ?: 'Not recorded' }}</span>
                @if ($log->user_agent)
                    <details class="mt-2 max-w-56 text-slate-600">
                        <summary class="cursor-pointer rounded focus-visible:outline-2 focus-visible:outline-primary">Device details</summary>
                        <p class="m-0 mt-2 break-words leading-relaxed">{{ $log->user_agent }}</p>
                    </details>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="px-6 py-14 text-center">
            <x-ui.icon name="search-x" :size="28" class="mx-auto mb-3 text-slate-500" />
            <h2 class="m-0 text-base font-semibold text-slate-900">No audit events found</h2>
            <p class="mb-4 mt-2 text-sm text-slate-600">Try another keyword or clear your filters.</p>
            <x-ui.button variant="subtle" wire:click="clearFilters">Clear filters</x-ui.button>
        </td></tr>
    @endforelse
</x-ui.table>
