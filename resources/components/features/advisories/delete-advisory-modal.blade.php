<x-ui.modal id="delete-advisory-modal" title="Confirm Deletion" size="md">
    <div class="space-y-4">
        <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                <x-ui.icon name="alert-triangle" :size="20" />
            </div>
            <div>
                <h4 class="text-sm font-bold text-slate-900 m-0">Delete Community Advisory?</h4>
                <p class="text-xs text-slate-500 mt-1 mb-0 leading-relaxed">
                    Are you sure you want to delete notice <strong id="delete_advisory_title" class="text-slate-800"></strong> [<span id="delete_advisory_ref" class="font-mono"></span>]?
                    This action will permanently remove it from both the admin governance register and the public resident portal.
                </p>
            </div>
        </div>

        <div class="p-3 bg-red-50/50 rounded-lg border border-red-100 text-xs text-red-700">
            <strong>Audit Telemetry:</strong> This action is logged to the system audit trail with your user account ID.
        </div>

        <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-200">
            <x-ui.button type="button" variant="subtle" data-modal-close>
                Cancel
            </x-ui.button>
            <x-ui.button type="button" variant="danger" id="confirm-delete-advisory-btn" icon="trash-2">
                Delete Permanently
            </x-ui.button>
        </div>
    </div>
</x-ui.modal>
