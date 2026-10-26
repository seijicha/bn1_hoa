@props(['role' => null])

<x-ui.modal id="delete-role-modal" title="Delete role?" size="sm" wire:ignore.self>
    <p class="m-0 text-sm leading-relaxed text-slate-700">Permanently delete <strong>{{ $role?->display_name }}</strong> and its permission assignments? This action cannot be undone.</p>
    @error('roleAction')<x-ui.alert type="danger" class="mt-4">{{ $message }}</x-ui.alert>@enderror
    <x-slot:footer>
        <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
        <x-ui.button variant="danger" wire:click="deleteRole" wire:loading.attr="disabled" wire:target="deleteRole">Delete role</x-ui.button>
    </x-slot:footer>
</x-ui.modal>
