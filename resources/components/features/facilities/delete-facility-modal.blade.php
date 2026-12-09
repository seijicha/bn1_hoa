@props(['facility' => null])

<x-ui.modal id="delete-facility-modal" title="Delete facility?" size="sm" wire:ignore.self>
    <form wire:submit="deleteFacility" class="flex flex-col gap-4">
        @if ($facility)
            <div class="flex flex-col gap-1 rounded-xl border border-red-200/80 bg-red-50/50 p-3">
                <div class="flex items-center gap-1.5">
                    <code class="rounded bg-white px-1.5 py-0.5 font-mono text-[11px] font-medium text-slate-600 ring-1 ring-slate-200/80">{{ $facility->code }}</code>
                    <span class="text-[11px] font-medium text-slate-500">{{ $facility->category_label }}</span>
                </div>
                <p class="m-0 text-sm font-semibold leading-snug text-slate-950"><strong>{{ $facility->name }}</strong></p>
            </div>
        @endif
        <p class="m-0 text-sm leading-relaxed text-slate-600">This permanently removes the facility and its availability schedule from the directory. This action cannot be undone.</p>
        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-4">
            <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
            <x-ui.button type="submit" variant="danger" wire:loading.attr="disabled" wire:target="deleteFacility">Delete facility</x-ui.button>
        </div>
    </form>
</x-ui.modal>
