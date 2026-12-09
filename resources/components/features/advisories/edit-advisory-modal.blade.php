<x-ui.modal id="edit-advisory-modal" title="Edit Community Advisory" size="lg" wire:ignore.self>
    <form wire:submit="saveAdvisory" class="flex flex-col gap-5">
        <x-features.advisories.advisory-form prefix="edit" />
        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-4">
            <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
            <x-ui.button type="submit" icon="check" wire:loading.attr="disabled" wire:target="saveAdvisory">Save changes</x-ui.button>
        </div>
    </form>
</x-ui.modal>
