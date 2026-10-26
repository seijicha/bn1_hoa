@props(['user' => null])

<x-ui.modal id="password-user-modal" title="Reset account password" size="sm" wire:ignore.self>
    <div x-data="{ temporaryPassword: '' }" x-on:user-password-generated.window="temporaryPassword = $event.detail.password" x-on:ui-modal-open.window="if ($event.detail.id === 'password-user-modal') temporaryPassword = ''" x-on:ui-modal-close.window="temporaryPassword = ''" x-on:ui-overlays-close.window="temporaryPassword = ''" class="space-y-4">
        <p class="m-0 text-sm leading-relaxed text-slate-700">Generate a temporary password for <strong>{{ $user?->name }}</strong>. Their current password will stop working immediately.</p>
        <div x-show="temporaryPassword" x-cloak wire:ignore class="space-y-2">
            <p class="m-0 text-sm text-slate-700" role="status">Copy this password before closing, then share it securely with the account holder.</p>
            <x-ui.input label="Temporary password" x-bind:value="temporaryPassword" readonly autocomplete="off" />
        </div>
        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-4">
            <x-ui.button variant="subtle" data-modal-close>Close</x-ui.button>
            <x-ui.button wire:click="resetPassword" wire:loading.attr="disabled" wire:target="resetPassword" x-bind:disabled="!!temporaryPassword">Reset password</x-ui.button>
        </div>
    </div>
</x-ui.modal>
