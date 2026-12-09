<x-ui.modal id="create-facility-modal" title="Add Community Facility" size="lg" wire:ignore.self>
    <form wire:submit="saveFacility" class="flex flex-col gap-5">
        <x-features.facilities.facility-form prefix="create" />
        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-4">
            <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
            <x-ui.button type="submit" icon="plus" wire:loading.attr="disabled" wire:target="saveFacility">Save facility</x-ui.button>
        </div>
    </form>
</x-ui.modal>

