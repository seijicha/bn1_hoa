@props(['user' => null])

<x-ui.modal id="password-user-modal" title="Reset account password" size="sm" wire:ignore.self>
    <div x-data="{ temporaryPassword: '' }" x-on:user-password-generated.window="temporaryPassword = $event.detail.password" x-on:ui-modal-open.window="if ($event.detail.id === 'password-user-modal') temporaryPassword = ''" x-on:ui-modal-close.window="temporaryPassword = ''" x-on:ui-overlays-close.window="temporaryPassword = ''" class="flex flex-col gap-4">
        <p class="m-0 text-sm leading-relaxed text-slate-700">Generate a temporary password for <strong>{{ $user?->name }}</strong>. Their current password will stop working immediately.</p>
        @if ($user)
            <div class="flex items-center gap-3 rounded-xl border border-slate-200/80 bg-slate-50/70 p-3">
                <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                    <x-ui.icon name="key-round" :size="15" />
                </span>
                <div class="flex min-w-0 flex-col">
                    <span class="truncate text-xs font-semibold text-slate-900">{{ $user->name }}</span>
                    <span class="truncate text-[11px] text-slate-600">{{ $user->email }}</span>
                </div>
            </div>
        @endif
        <div x-show="temporaryPassword" x-cloak wire:ignore class="flex flex-col gap-2 rounded-xl border border-emerald-200/80 bg-emerald-50/50 p-3.5">
            <p class="m-0 text-xs font-medium text-emerald-900" role="status">Copy this password before closing, then share it securely with the account holder.</p>
            <x-ui.input label="Temporary password" x-bind:value="temporaryPassword" readonly autocomplete="off" wrapperClass="m-0" />
        </div>
        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-4">
            <x-ui.button variant="subtle" data-modal-close>Close</x-ui.button>
            <x-ui.button wire:click="resetPassword" wire:loading.attr="disabled" wire:target="resetPassword" x-bind:disabled="!!temporaryPassword">Reset password</x-ui.button>
        </div>
    </div>
</x-ui.modal>
