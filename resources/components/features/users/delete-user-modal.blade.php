@props(['user' => null])

<x-ui.modal id="delete-user-modal" title="Delete user account?" size="sm" wire:ignore.self>
    <div class="flex flex-col gap-4">
        <p class="m-0 text-sm leading-relaxed text-slate-700">Permanently delete <strong>{{ $user?->name }}</strong>? This action cannot be undone.</p>
        @if ($user)
            <div class="flex items-center gap-3 rounded-xl border border-red-200/80 bg-red-50/50 p-3">
                <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-red-100 text-xs font-bold uppercase text-red-700" aria-hidden="true">{{ mb_substr($user->name, 0, 1) }}</span>
                <div class="flex min-w-0 flex-col">
                    <span class="truncate text-xs font-semibold text-slate-900">{{ $user->name }}</span>
                    <span class="truncate text-[11px] text-slate-600">{{ $user->email }} &middot; {{ $user->roleLabel() }}</span>
                </div>
            </div>
        @endif
        @error('userAction')<x-ui.alert type="danger">{{ $message }}</x-ui.alert>@enderror
    </div>
    <x-slot:footer>
        <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
        <x-ui.button variant="danger" wire:click="deleteUser" wire:loading.attr="disabled" wire:target="deleteUser">Delete account</x-ui.button>
    </x-slot:footer>
</x-ui.modal>
