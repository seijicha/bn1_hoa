@props([
    'modules' => [],
])

<x-ui.modal id="create-permission-modal" title="Add New Permission" size="lg">
    <form action="{{ route('admin.permissions.store') }}" method="POST" id="create-permission-form" class="space-y-4">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Display Title -->
            <div class="sm:col-span-1">
                <x-ui.input
                    label="Permission Title"
                    id="create_perm_display_name"
                    name="display_name"
                    required
                    placeholder="e.g. Export Audit Reports"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Permission Key / Slug -->
            <div class="sm:col-span-1">
                <x-ui.input
                    label="Permission Key / Slug"
                    id="create_perm_name"
                    name="name"
                    required
                    placeholder="e.g. audit.export"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Module / Functional Category -->
            <div class="sm:col-span-2">
                <x-ui.input
                    label="Module / Feature Category"
                    id="create_perm_module"
                    name="module"
                    required
                    placeholder="e.g. User Management, Community Advisories, Finance & Dues"
                    wrapperClass="m-0"
                />
            </div>

            <!-- Description -->
            <div class="sm:col-span-2">
                <x-ui.textarea
                    label="Description of Authorization Scope"
                    id="create_perm_description"
                    name="description"
                    rows="2"
                    placeholder="Describe what actions or resources this permission grants access to..."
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
                    Create Permission
                </x-ui.button>
            </div>
        </x-slot:footer>
    </form>
</x-ui.modal>
