@props([
    'permissions' => [],
])

<x-ui.modal id="create-role-modal" title="Add New Role" size="lg">
    <form action="{{ route('api.roles.store') }}" method="POST" id="create-role-form" class="space-y-4">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Role Display Title -->
            <div class="sm:col-span-1">
                <x-ui.input
                    label="Role Title / Display Name"
                    id="create_display_name"
                    name="display_name"
                    required
                    placeholder="e.g. Maintenance Supervisor"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Role Slug Identifier -->
            <div class="sm:col-span-1">
                <x-ui.input
                    label="Role Key / Identifier"
                    id="create_role_name"
                    name="name"
                    required
                    placeholder="e.g. maintenance_supervisor"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Description -->
            <div class="sm:col-span-2">
                <x-ui.textarea
                    label="Description & Operational Scope"
                    id="create_role_description"
                    name="description"
                    rows="2"
                    placeholder="Describe the duties, authorization scope, and responsibilities for this role..."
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
                    icon="plus"
                >
                    Create Role
                </x-ui.button>
            </div>
        </x-slot:footer>
    </form>
</x-ui.modal>
