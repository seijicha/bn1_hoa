<x-ui.modal id="delete-verification-modal" title="Delete Verification Ticket" size="md">
    <form id="delete-verification-form" method="POST" class="space-y-4">
        @csrf
        @method('DELETE')
        <input type="hidden" id="delete-verification-id" name="verification_id" value="">

        <div class="p-3.5 bg-red-50/80 border border-red-200 rounded-xl text-xs text-red-900 leading-relaxed flex items-start gap-2.5">
            <x-ui.icon name="trash-2" class="w-5 h-5 text-red-600 shrink-0 mt-0.5" />
            <div>
                <p class="font-semibold text-red-950 m-0">Confirm Ticket Deletion</p>
                <p class="text-red-800 m-0 mt-1">
                    Are you sure you want to delete the verification ticket for
                    <span id="delete-verification-applicant-name" class="font-bold underline">Resident Name</span>?
                    This action will be logged in the system audit trail and cannot be undone.
                </p>
            </div>
        </div>

        <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-3">
            <x-ui.button type="button" variant="subtle" data-modal-close>
                Cancel
            </x-ui.button>
            <x-ui.button type="submit" variant="danger">
                Delete Ticket
            </x-ui.button>
        </div>
    </form>
</x-ui.modal>
