@props(['resident' => null])

<x-ui.modal id="delete-resident-modal" title="Delete resident?" size="sm" wire:ignore.self>
    <div class="flex flex-col gap-4">
        <p class="m-0 text-sm leading-relaxed text-slate-700">Permanently delete the resident account for <strong>{{ $resident?->name }}</strong>? This action cannot be undone.</p>
        @if ($resident)
            <div class="flex items-center gap-3 rounded-xl border border-red-200/80 bg-red-50/50 p-3">
                <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-red-100 text-xs font-bold uppercase text-red-700" aria-hidden="true">{{ mb_substr($resident->name, 0, 1) }}</span>
                <div class="flex min-w-0 flex-col">
                    <span class="truncate text-xs font-semibold text-slate-900">{{ $resident->name }}</span>
                    <span class="truncate text-[11px] text-slate-600">{{ trim(($resident->house_no ?? '').' '.($resident->street_name ?? '')) ?: $resident->email }}</span>
                </div>
            </div>
        @endif
    </div>
    <x-slot:footer>
        <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
        <x-ui.button variant="danger" wire:click="deleteResident" wire:loading.attr="disabled" wire:target="deleteResident">Delete resident</x-ui.button>
    </x-slot:footer>
</x-ui.modal>
