@props(['resident' => null])

<x-ui.modal id="status-resident-modal" :title="$resident?->is_active ? 'Deactivate resident account?' : 'Activate resident account?'" size="sm" wire:ignore.self>
    <div class="flex flex-col gap-4">
        <p class="m-0 text-sm leading-relaxed text-slate-700">{{ $resident?->is_active ? 'Suspend portal access for' : 'Restore portal access for' }} <strong>{{ $resident?->name }}</strong>?</p>
        @if ($resident)
            <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200/80 bg-slate-50/70 p-3">
                <div class="flex min-w-0 flex-col">
                    <span class="truncate text-xs font-semibold text-slate-900">{{ $resident->name }}</span>
                    <span class="truncate text-[11px] text-slate-600">{{ trim(($resident->house_no ?? '').' '.($resident->street_name ?? '')) ?: $resident->email }}</span>
                </div>
                <x-ui.badge :variant="$resident->is_active ? 'success' : 'warning'" dot>{{ $resident->is_active ? 'Active' : 'Inactive' }}</x-ui.badge>
            </div>
        @endif
    </div>
    <x-slot:footer>
        <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
        <x-ui.button wire:click="toggleStatus" wire:loading.attr="disabled" wire:target="toggleStatus">{{ $resident?->is_active ? 'Deactivate' : 'Activate' }}</x-ui.button>
    </x-slot:footer>
</x-ui.modal>
