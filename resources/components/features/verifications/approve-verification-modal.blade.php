<x-ui.modal id="approve-verification-modal" title="Approve Account Verification" size="md">
    <form id="approve-verification-form" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" id="approve-verification-id" name="verification_id" value="">

        <div class="p-3.5 bg-emerald-50/80 border border-emerald-200 rounded-xl text-xs text-emerald-900 leading-relaxed flex items-start gap-2.5">
            <x-ui.icon name="check-circle" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" />
            <div>
                <p class="font-semibold text-emerald-950 m-0">Confirm Account Verification</p>
                <p class="text-emerald-800 m-0 mt-1">
                    Approving this application will immediately activate the resident account for
                    <span id="approve-verification-applicant-name" class="font-bold underline">Resident Name</span>.
                    The user will gain full access to community services and facility reservations.
                </p>
            </div>
        </div>

        <div>
            <label for="approve_admin_notes" class="block text-xs font-semibold text-slate-700 mb-1.5">
                Approval Remarks / Inspection Notes <span class="text-slate-400 font-normal ml-1">(Optional)</span>
            </label>
            <textarea
                id="approve_admin_notes"
                name="admin_notes"
                rows="3"
                class="w-full px-3.5 py-2.5 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition resize-none"
                placeholder="e.g. Cross-referenced with BN1 Phase Master Lot Registry. All submitted proof documents valid."
            ></textarea>
        </div>

        <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-3">
            <x-ui.button type="button" variant="subtle" data-modal-close>
                Cancel
            </x-ui.button>
            <x-ui.button type="submit" variant="primary">
                Confirm &amp; Activate Account
            </x-ui.button>
        </div>
    </form>
</x-ui.modal>
