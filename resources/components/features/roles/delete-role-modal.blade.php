<x-ui.modal id="delete-role-modal" title="Remove Role Definition" size="sm">
    <form action="" method="POST" id="delete-role-form" class="space-y-4">
        @csrf
        @method('DELETE')

        <div class="flex items-center gap-3 p-3 bg-red-50 border border-red-200 rounded-xl text-red-800 text-xs">
            <x-ui.icon name="alert-triangle" :size="24" class="text-red-600 shrink-0" />
            <div>
                <strong class="font-bold block">Permanent Deletion Warning</strong>
                <span>Are you sure you want to remove role <strong id="delete-target-role-name">Role</strong>? This action cannot be undone.</span>
            </div>
        </div>

        <div class="pt-3 flex items-center justify-end gap-3">
            <x-ui.button
                type="button"
                variant="subtle"
                data-modal-close
            >
                Cancel
            </x-ui.button>
            <x-ui.button
                type="submit"
                variant="danger"
            >
                Confirm Delete
            </x-ui.button>
        </div>
    </form>
</x-ui.modal>
