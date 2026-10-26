@props(['user' => null])

<x-ui.modal id="delete-user-modal" title="Delete user account?" size="sm" wire:ignore.self>
    <p class="m-0 text-sm leading-relaxed text-slate-700">Permanently delete <strong>{{ $user?->name }}</strong>? This action cannot be undone.</p>
    @error('userAction')<x-ui.alert type="danger" class="mt-4">{{ $message }}</x-ui.alert>@enderror
    <x-slot:footer>
        <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
        <x-ui.button variant="danger" wire:click="deleteUser" wire:loading.attr="disabled" wire:target="deleteUser">Delete account</x-ui.button>
    </x-slot:footer>
</x-ui.modal>
