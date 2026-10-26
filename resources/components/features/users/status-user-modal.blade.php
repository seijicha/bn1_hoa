@props(['user' => null])

<x-ui.modal id="status-user-modal" :title="$user?->is_active ? 'Deactivate account?' : 'Activate account?'" size="sm" wire:ignore.self>
    <p class="m-0 text-sm leading-relaxed text-slate-700">{{ $user?->is_active ? 'Suspend portal access for' : 'Restore portal access for' }} <strong>{{ $user?->name }}</strong>?</p>
    @error('userAction')<x-ui.alert type="danger" class="mt-4">{{ $message }}</x-ui.alert>@enderror
    <x-slot:footer>
        <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
        <x-ui.button wire:click="toggleStatus" wire:loading.attr="disabled" wire:target="toggleStatus">{{ $user?->is_active ? 'Deactivate' : 'Activate' }}</x-ui.button>
    </x-slot:footer>
</x-ui.modal>
