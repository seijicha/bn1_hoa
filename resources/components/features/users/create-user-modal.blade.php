<x-ui.modal id="create-user-modal" title="Create user account" size="lg" wire:ignore.self>
    <form wire:submit="saveUser" class="flex flex-col gap-5">
        <x-features.users.user-form prefix="create" />
        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-4">
            <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
            <x-ui.button type="submit" icon="user-plus" wire:loading.attr="disabled" wire:target="saveUser">Create account</x-ui.button>
        </div>
    </form>
</x-ui.modal>
