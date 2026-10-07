<x-ui.modal id="edit-role-modal" title="Edit Role Details" size="lg">
    <form action="" method="POST" id="edit-role-form" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Role Display Title -->
            <div class="sm:col-span-1">
                <x-ui.input
                    label="Role Title / Display Name"
                    id="edit_role_display_name"
                    name="display_name"
                    required
                    wrapperClass="m-0"
                />
            </div>

            <!-- Role Slug Identifier -->
            <div class="sm:col-span-1">
                <x-ui.input
                    label="Role Key / Identifier"
                    id="edit_role_name"
                    name="name"
                    required
                    wrapperClass="m-0"
                />
            </div>

            <!-- Description -->
            <div class="sm:col-span-2">
                <x-ui.textarea
                    label="Description & Operational Scope"
                    id="edit_role_description"
                    name="description"
                    rows="2"
                    wrapperClass="m-0"
                />
            </div>
        </div>

        <x-slot:footer>
            <div class="flex items-center justify-end gap-3 w-full">
                <x-ui.button
                    type="button"
                    variant="outline"
                    data-modal-close
                >
                    Cancel
                </x-ui.button>
                <x-ui.button
                    type="submit"
                    variant="primary"
                    icon="check"
                >
                    Update Role
                </x-ui.button>
            </div>
        </x-slot:footer>
    </form>
</x-ui.modal>
