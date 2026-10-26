<x-ui.modal id="edit-resident-modal" title="Edit resident" size="lg" wire:ignore.self>
    <form wire:submit="saveResident" class="space-y-6">
        <x-features.residents.resident-form prefix="edit" editing />
        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-5">
            <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
            <x-ui.button type="submit" wire:loading.attr="disabled" wire:target="saveResident">Save changes</x-ui.button>
        </div>
    </form>
</x-ui.modal>
