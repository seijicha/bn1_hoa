@props(['resident' => null])

<x-ui.modal id="status-resident-modal" :title="$resident?->is_active ? 'Deactivate resident account?' : 'Activate resident account?'" size="sm" wire:ignore.self>
    <p class="m-0 text-sm leading-relaxed text-slate-700">{{ $resident?->is_active ? 'Suspend portal access for' : 'Restore portal access for' }} <strong>{{ $resident?->name }}</strong>?</p>
    <x-slot:footer>
        <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
        <x-ui.button wire:click="toggleStatus" wire:loading.attr="disabled" wire:target="toggleStatus">{{ $resident?->is_active ? 'Deactivate' : 'Activate' }}</x-ui.button>
    </x-slot:footer>
</x-ui.modal>
