@props(['advisory' => null, 'action' => ''])

@php
    $actionLabel = match ($action) { 'published' => 'Publish notice', 'draft' => 'Move to drafts', 'archived' => 'Archive notice', default => 'Delete advisory' };
@endphp
<x-ui.modal id="delete-advisory-modal" :title="$actionLabel.'?'" size="sm" wire:ignore.self>
    <form wire:submit="applyAdvisoryAction" class="flex flex-col gap-4">
        @if ($advisory)
            <div class="flex flex-col gap-1 rounded-xl border {{ $action === 'delete' ? 'border-red-200/80 bg-red-50/50' : 'border-slate-200/80 bg-slate-50/70' }} p-3">
                <div class="flex items-center gap-1.5">
                    <code class="rounded bg-white px-1.5 py-0.5 font-mono text-[11px] font-medium text-slate-600 ring-1 ring-slate-200/80">{{ $advisory->reference_code }}</code>
                    <span class="text-[11px] font-medium text-slate-500">{{ $advisory->category_label }}</span>
                </div>
                <p class="m-0 text-sm font-semibold leading-snug text-slate-950"><strong>{{ $advisory->title }}</strong></p>
            </div>
        @endif
        <p class="m-0 text-sm leading-relaxed text-slate-600">{{ match ($action) { 'published' => 'This notice will be available on the public portal.', 'draft' => 'This notice will be saved as a draft and hidden from the public portal.', 'archived' => 'This notice will be archived and hidden from the public portal.', default => 'This permanently removes the advisory. This action cannot be undone.' } }}</p>
        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-4">
            <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
            <x-ui.button type="submit" :variant="$action === 'delete' ? 'danger' : 'primary'" wire:loading.attr="disabled" wire:target="applyAdvisoryAction">{{ $actionLabel }}</x-ui.button>
        </div>
    </form>
</x-ui.modal>
