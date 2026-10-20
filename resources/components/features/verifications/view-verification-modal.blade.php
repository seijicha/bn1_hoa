<x-ui.modal id="view-verification-modal" title="Account Verification Dossier" size="lg">
    <div class="space-y-5">
        <!-- Applicant Profile Header Section -->
        <div class="flex items-center gap-4 p-4 bg-slate-50 border border-slate-200 rounded-2xl">
            <div id="view-verification-avatar"
                class="w-14 h-14 rounded-2xl bg-primary-light text-primary font-extrabold text-xl flex items-center justify-center border border-primary/20 shrink-0 font-display">
                ?
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h3 id="view-verification-name" class="text-lg font-bold text-slate-900 m-0 font-display truncate">
                        Applicant Name
                    </h3>
                    <div id="view-verification-status-wrapper">
                        <span id="view-verification-status-badge" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                            Pending Review
                        </span>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-xs text-slate-500 mt-1 flex-wrap">
                    <span id="view-verification-username" class="font-medium text-slate-700">@username</span>
                    <span>&bull;</span>
                    <span id="view-verification-email" class="truncate">email@example.com</span>
                    <span>&bull;</span>
                    <span id="view-verification-mobile" class="font-mono">09170000000</span>
                </div>
            </div>
        </div>

        <!-- Details Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Residency & Property Information -->
            <div class="p-4 bg-white border border-slate-200 rounded-xl space-y-3">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider m-0">Residency & Property</h4>
                <dl class="space-y-2 text-xs m-0">
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">Classification</dt>
                        <dd id="view-verification-residency" class="text-slate-800 font-semibold m-0 capitalize">Homeowner</dd>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">House / Block & Lot</dt>
                        <dd id="view-verification-house" class="text-slate-800 font-medium m-0">N/A</dd>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">Street in BN1</dt>
                        <dd id="view-verification-street" class="text-slate-800 font-medium m-0">N/A</dd>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">Move-In / Occupancy</dt>
                        <dd id="view-verification-move-in" class="text-slate-800 font-medium m-0">N/A</dd>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">Emergency Contact</dt>
                        <dd id="view-verification-emergency-name" class="text-slate-800 font-medium m-0">N/A</dd>
                    </div>
                    <div class="flex items-center justify-between py-1">
                        <dt class="text-slate-500 font-medium">Emergency Phone</dt>
                        <dd id="view-verification-emergency-phone" class="text-slate-800 font-mono font-medium m-0">N/A</dd>
                    </div>
                </dl>
            </div>

            <!-- Verification Ticket & Document Details -->
            <div class="p-4 bg-white border border-slate-200 rounded-xl space-y-3">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider m-0">Verification Review</h4>
                <dl class="space-y-2 text-xs m-0">
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">Ticket ID</dt>
                        <dd id="view-verification-id" class="text-slate-800 font-mono font-semibold m-0">#0</dd>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">Submitted At</dt>
                        <dd id="view-verification-submitted-at" class="text-slate-800 font-medium m-0">N/A</dd>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">Declared Document</dt>
                        <dd id="view-verification-doc-type" class="text-slate-800 font-medium m-0 text-right truncate max-w-xs">N/A</dd>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">Reviewed By</dt>
                        <dd id="view-verification-reviewer" class="text-slate-800 font-medium m-0">Pending Review</dd>
                    </div>
                    <div class="flex items-center justify-between py-1">
                        <dt class="text-slate-500 font-medium">Reviewed At</dt>
                        <dd id="view-verification-reviewed-at" class="text-slate-800 font-medium m-0">N/A</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Document Attachment Section -->
        <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-2">
            <h4 class="text-xs font-bold text-slate-600 uppercase tracking-wider m-0 flex items-center justify-between">
                <span>Proof of Residency Attachment</span>
                <span id="view-verification-doc-badge" class="text-xs font-normal text-slate-500"></span>
            </h4>
            <div id="view-verification-doc-container" class="pt-1">
                <div id="view-verification-doc-present" class="hidden flex items-center justify-between p-3 bg-white border border-slate-200 rounded-lg">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <x-ui.icon name="file-text" class="w-5 h-5 text-primary shrink-0" />
                        <span id="view-verification-doc-name" class="text-xs font-semibold text-slate-800 truncate">
                            Proof Document
                        </span>
                    </div>
                    <span id="view-verification-doc-status" class="text-xs text-emerald-600 font-medium">
                        Document Uploaded
                    </span>
                </div>
                <div id="view-verification-doc-missing" class="p-3 bg-amber-50/50 border border-amber-200 rounded-lg text-xs text-amber-800 flex items-center gap-2">
                    <x-ui.icon name="alert-circle" class="w-4 h-4 text-amber-600 shrink-0" />
                    <span>No proof document was uploaded during registration. Review master records or contact resident.</span>
                </div>
            </div>
        </div>

        <!-- Rejection Reason / Admin Notes Section (Conditional via JS) -->
        <div id="view-verification-notes-box" class="hidden p-4 bg-red-50/80 border border-red-200 rounded-xl space-y-1 text-xs">
            <div class="font-bold text-red-900 flex items-center gap-1.5">
                <x-ui.icon name="alert-triangle" class="w-4 h-4 text-red-600" />
                <span>Rejection Reason:</span>
            </div>
            <p id="view-verification-rejection-text" class="text-red-800 m-0 leading-relaxed font-medium"></p>
        </div>

        <div id="view-verification-admin-notes-box" class="hidden p-4 bg-slate-100 border border-slate-200 rounded-xl space-y-1 text-xs">
            <div class="font-bold text-slate-700">Administrator Remarks:</div>
            <p id="view-verification-admin-notes-text" class="text-slate-600 m-0 leading-relaxed"></p>
        </div>

        <!-- Footer Actions -->
        <div class="pt-3 border-t border-slate-200 flex items-center justify-between gap-3">
            <x-ui.button type="button" variant="subtle" data-modal-close>
                Close
            </x-ui.button>
            <div class="flex items-center gap-2">
                <button
                    type="button"
                    id="view-modal-reject-btn"
                    class="hidden px-3.5 py-2 text-xs font-semibold text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 rounded-lg transition duration-150 cursor-pointer"
                    data-modal-target="#reject-verification-modal"
                    data-action="reject-verification"
                >
                    Reject Application
                </button>
                <button
                    type="button"
                    id="view-modal-approve-btn"
                    class="hidden px-3.5 py-2 text-xs font-semibold text-white bg-primary hover:bg-primary-hover rounded-lg transition duration-150 cursor-pointer"
                    data-modal-target="#approve-verification-modal"
                    data-action="approve-verification"
                >
                    Approve &amp; Activate
                </button>
            </div>
        </div>
    </div>
</x-ui.modal>
