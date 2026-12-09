@props(['role' => null])

<x-ui.modal id="edit-role-modal" title="Edit role" wire:ignore.self>
    <form wire:submit="saveRole" class="flex flex-col gap-5">
        <x-features.roles.role-form prefix="edit" :lockedIdentifier="$role && ($role->isSystem() || $role->users()->exists())" />
        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-5">
            <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
            <x-ui.button type="submit" wire:loading.attr="disabled" wire:target="saveRole">Save changes</x-ui.button>
        </div>
    </form>
</x-ui.modal>
