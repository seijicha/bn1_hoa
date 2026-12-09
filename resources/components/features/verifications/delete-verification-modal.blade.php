@props(['verification' => null])

<x-ui.modal id="delete-verification-modal" title="Delete verification ticket?" size="sm" wire:ignore.self>
    <div class="flex flex-col gap-4">
        <p class="m-0 text-sm leading-relaxed text-slate-700">Permanently delete application <strong>#{{ $verification?->id }}</strong> for <strong>{{ $verification?->user?->name }}</strong>? The resident account will be retained. This action cannot be undone.</p>
        @if ($verification)
            <div class="flex items-center justify-between gap-3 rounded-xl border border-red-200/80 bg-red-50/50 p-3">
                <div class="flex min-w-0 flex-col">
                    <span class="truncate text-xs font-semibold text-slate-900">{{ $verification->user?->name ?? 'Resident account unavailable' }}</span>
                    <span class="truncate text-[11px] text-slate-600">{{ $verification->documentTypeLabel() }}</span>
                </div>
                <code class="shrink-0 rounded bg-white px-2 py-0.5 font-mono text-xs font-medium text-red-800 ring-1 ring-red-200/80">#{{ $verification->id }}</code>
            </div>
        @endif
        @error('reviewAction')<x-ui.alert type="danger" :dismissible="false">{{ $message }}</x-ui.alert>@enderror
    </div>
    <x-slot:footer>
        <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
        <x-ui.button variant="danger" wire:click="deleteVerification" wire:loading.attr="disabled" wire:target="deleteVerification">Delete ticket</x-ui.button>
    </x-slot:footer>
</x-ui.modal>
