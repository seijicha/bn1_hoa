@props(['verification' => null])

<x-ui.modal id="delete-verification-modal" title="Delete verification ticket?" size="sm" wire:ignore.self>
    <p class="m-0 text-sm leading-relaxed text-slate-700">Permanently delete application <strong>#{{ $verification?->id }}</strong> for <strong>{{ $verification?->user?->name }}</strong>? The resident account will be retained. This action cannot be undone.</p>
    @error('reviewAction')<x-ui.alert type="danger" class="mt-4" :dismissible="false">{{ $message }}</x-ui.alert>@enderror
    <x-slot:footer>
        <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
        <x-ui.button variant="danger" wire:click="deleteVerification" wire:loading.attr="disabled" wire:target="deleteVerification">Delete ticket</x-ui.button>
    </x-slot:footer>
</x-ui.modal>
