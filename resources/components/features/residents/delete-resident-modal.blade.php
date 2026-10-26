@props(['resident' => null])

<x-ui.modal id="delete-resident-modal" title="Delete resident?" size="sm" wire:ignore.self>
    <p class="m-0 text-sm leading-relaxed text-slate-700">Permanently delete the resident account for <strong>{{ $resident?->name }}</strong>? This action cannot be undone.</p>
    <x-slot:footer>
        <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
        <x-ui.button variant="danger" wire:click="deleteResident" wire:loading.attr="disabled" wire:target="deleteResident">Delete resident</x-ui.button>
    </x-slot:footer>
</x-ui.modal>
