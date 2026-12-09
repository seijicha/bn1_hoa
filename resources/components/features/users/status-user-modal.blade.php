@props(['user' => null])

<x-ui.modal id="status-user-modal" :title="$user?->is_active ? 'Deactivate account?' : 'Activate account?'" size="sm" wire:ignore.self>
    <div class="flex flex-col gap-4">
        <p class="m-0 text-sm leading-relaxed text-slate-700">{{ $user?->is_active ? 'Suspend portal access for' : 'Restore portal access for' }} <strong>{{ $user?->name }}</strong>?</p>
        @if ($user)
            <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200/80 bg-slate-50/70 p-3">
                <div class="flex min-w-0 flex-col">
                    <span class="truncate text-xs font-semibold text-slate-900">{{ $user->name }}</span>
                    <span class="truncate text-[11px] text-slate-600">{{ $user->email }}</span>
                </div>
                <x-ui.badge :variant="$user->is_active ? 'success' : 'warning'" dot>{{ $user->is_active ? 'Active' : 'Inactive' }}</x-ui.badge>
            </div>
        @endif
        @error('userAction')<x-ui.alert type="danger">{{ $message }}</x-ui.alert>@enderror
    </div>
    <x-slot:footer>
        <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
        <x-ui.button wire:click="toggleStatus" wire:loading.attr="disabled" wire:target="toggleStatus">{{ $user?->is_active ? 'Deactivate' : 'Activate' }}</x-ui.button>
    </x-slot:footer>
</x-ui.modal>
