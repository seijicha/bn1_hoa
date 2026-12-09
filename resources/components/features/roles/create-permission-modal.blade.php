<x-ui.modal id="create-permission-modal" title="Create permission" wire:ignore.self>
    <form wire:submit="savePermission" class="flex flex-col gap-5">
        <x-ui.input id="permission-display" label="Display name" wire:model="permissionForm.display_name" required wrapperClass="m-0" />
        <x-ui.input id="permission-name" label="Permission key" wire:model="permissionForm.name" required helper="Use a unique key, such as administration.reports." wrapperClass="m-0" />
        <x-ui.input id="permission-module" label="Module" wire:model="permissionForm.module" required wrapperClass="m-0" />
        <x-ui.textarea id="permission-description" label="Description" wire:model="permissionForm.description" rows="3" wrapperClass="m-0" />
        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-5">
            <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
            <x-ui.button type="submit" wire:loading.attr="disabled" wire:target="savePermission">Create permission</x-ui.button>
        </div>
    </form>
</x-ui.modal>
