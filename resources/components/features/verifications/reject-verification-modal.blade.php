<x-ui.modal id="reject-verification-modal" title="Decline Account Verification" size="md">
    <form id="reject-verification-form" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" id="reject-verification-id" name="verification_id" value="">

        <div class="p-3.5 bg-red-50/80 border border-red-200 rounded-xl text-xs text-red-900 leading-relaxed flex items-start gap-2.5">
            <x-ui.icon name="alert-triangle" class="w-5 h-5 text-red-600 shrink-0 mt-0.5" />
            <div>
                <p class="font-semibold text-red-950 m-0">Decline Application</p>
                <p class="text-red-800 m-0 mt-1">
                    You are declining the registration verification for
                    <span id="reject-verification-applicant-name" class="font-bold underline">Resident Name</span>.
                    The account will remain inactive until a valid resubmission is processed.
                </p>
            </div>
        </div>

        <!-- Quick Reason Selector -->
        <div>
            <label for="reject_reason_preset" class="block text-xs font-semibold text-slate-700 mb-1.5">
                Common Rejection Templates
            </label>
            <select
                id="reject_reason_preset"
                class="w-full px-3.5 py-2 text-xs bg-white border border-slate-200 rounded-lg text-slate-700 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition cursor-pointer"
            >
                <option value="">-- Choose a standard template or type below --</option>
                <option value="Uploaded proof of residency document is blurred, unreadable, or missing essential details. Please upload a clear photo or PDF scan.">Blurred / Illegible Document</option>
                <option value="Declared street and house/lot number do not match the official Bagong Nayon 1 HOA master lot records. Please review your address details.">Address Does Not Match BN1 Master Records</option>
                <option value="Submitted lease agreement has expired or lacks homeowner signature/notarization. Please upload a valid, notarized tenancy contract.">Expired or Invalid Lease Agreement</option>
                <option value="The name on the submitted valid ID does not match the registered resident account profile name.">Name Mismatch on ID</option>
                <option value="The submitted file is not an accepted proof of residency. Please provide a government-issued ID with BN1 address, Meralco/Water bill, or Barangay Certificate.">Invalid Document Type</option>
            </select>
        </div>

        <!-- Rejection Reason Textarea (Required) -->
        <div>
            <label for="reject_rejection_reason" class="block text-xs font-semibold text-slate-700 mb-1.5">
                Reason for Rejection <span class="text-red-500 ml-0.5" aria-hidden="true">*</span>
            </label>
            <textarea
                id="reject_rejection_reason"
                name="rejection_reason"
                rows="3"
                required
                class="w-full px-3.5 py-2.5 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/20 transition resize-none"
                placeholder="State the reason why this application cannot be verified at this time..."
            ></textarea>
        </div>

        <!-- Optional Internal Notes -->
        <div>
            <label for="reject_admin_notes" class="block text-xs font-semibold text-slate-700 mb-1.5">
                Internal HOA Notes <span class="text-slate-400 font-normal ml-1">(Optional)</span>
            </label>
            <textarea
                id="reject_admin_notes"
                name="admin_notes"
                rows="2"
                class="w-full px-3.5 py-2 text-xs bg-white border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition resize-none"
                placeholder="Optional notes for staff records..."
            ></textarea>
        </div>

        <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-3">
            <x-ui.button type="button" variant="subtle" data-modal-close>
                Cancel
            </x-ui.button>
            <x-ui.button type="submit" variant="danger">
                Confirm Rejection
            </x-ui.button>
        </div>
    </form>
</x-ui.modal>
