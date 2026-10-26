@props(['advisory' => null, 'action' => ''])

@php
    $actionLabel = match ($action) { 'published' => 'Publish notice', 'draft' => 'Move to drafts', 'archived' => 'Archive notice', default => 'Delete advisory' };
@endphp
<x-ui.modal id="delete-advisory-modal" :title="$actionLabel.'?'" size="sm" wire:ignore.self>
    <form wire:submit="applyAdvisoryAction" class="space-y-5">
        <p class="m-0 text-sm leading-relaxed text-slate-700"><strong>{{ $advisory?->title }}</strong></p>
        <p class="m-0 text-sm leading-relaxed text-slate-600">{{ match ($action) { 'published' => 'This notice will be available on the public portal.', 'draft' => 'This notice will be saved as a draft and hidden from the public portal.', 'archived' => 'This notice will be archived and hidden from the public portal.', default => 'This permanently removes the advisory. This action cannot be undone.' } }}</p>
        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-4">
            <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
            <x-ui.button type="submit" :variant="$action === 'delete' ? 'danger' : 'primary'" wire:loading.attr="disabled" wire:target="applyAdvisoryAction">{{ $actionLabel }}</x-ui.button>
        </div>
    </form>
</x-ui.modal>
