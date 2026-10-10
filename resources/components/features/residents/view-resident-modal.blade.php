<x-ui.modal id="view-resident-modal" title="Resident Profile & Dossier" size="lg">
    <div class="space-y-5">
        <!-- Resident Profile Header Section -->
        <div class="flex items-center gap-4 p-4 bg-slate-50 border border-slate-200 rounded-2xl">
            <div id="view-resident-avatar"
                class="w-14 h-14 rounded-2xl bg-primary/10 text-primary font-extrabold text-xl flex items-center justify-center border border-primary/20 shrink-0 font-display">
                R
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h3 id="view-resident-name" class="text-lg font-bold text-slate-900 m-0 font-display truncate">
                        Resident Name
                    </h3>
                    <span id="view-resident-status-wrapper"
                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                        <span id="view-resident-status-text">Active</span>
                    </span>
                </div>
                <div class="flex items-center gap-2 text-xs text-slate-500 mt-1 flex-wrap">
                    <span id="view-resident-username" class="font-medium text-slate-700">@username</span>
                    <span>&bull;</span>
                    <span id="view-resident-email" class="truncate">email@example.com</span>
                </div>
            </div>
        </div>

        <!-- Resident Information Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Account & Role Details -->
            <div class="p-4 bg-white border border-slate-200 rounded-xl space-y-3">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider m-0">Account Information</h4>
                <dl class="space-y-2 text-xs m-0">
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">Assigned Role</dt>
                        <dd id="view-resident-role" class="text-slate-800 font-semibold m-0 capitalize">Resident</dd>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">Mobile Number</dt>
                        <dd id="view-resident-mobile" class="text-slate-800 font-mono font-medium m-0">N/A</dd>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">Account ID</dt>
                        <dd id="view-resident-id" class="text-slate-800 font-mono font-semibold m-0">#0</dd>
                    </div>
                    <div class="flex items-center justify-between py-1">
                        <dt class="text-slate-500 font-medium">Registered Date</dt>
                        <dd id="view-resident-created-at" class="text-slate-800 font-medium m-0">N/A</dd>
                    </div>
                </dl>
            </div>

            <!-- Residence & Location Details -->
            <div class="p-4 bg-white border border-slate-200 rounded-xl space-y-3">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider m-0">Residence & Household Details</h4>
                <dl class="space-y-2 text-xs m-0">
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">Residency Classification</dt>
                        <dd id="view-resident-residency" class="text-slate-800 font-semibold m-0 capitalize">Homeowner</dd>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">House / Block & Lot</dt>
                        <dd id="view-resident-house" class="text-slate-800 font-medium m-0">N/A</dd>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">Street Name</dt>
                        <dd id="view-resident-street" class="text-slate-800 font-medium m-0">N/A</dd>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">Emergency Contact</dt>
                        <dd id="view-resident-emergency-name" class="text-slate-800 font-medium m-0">N/A</dd>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">Emergency Phone</dt>
                        <dd id="view-resident-emergency-phone" class="text-slate-800 font-mono font-medium m-0">N/A</dd>
                    </div>
                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">Move-In Date</dt>
                        <dd id="view-resident-move-in-date" class="text-slate-800 font-medium m-0">N/A</dd>
                    </div>
                    <div class="flex items-center justify-between py-1">
                        <dt class="text-slate-500 font-medium">Subdivision</dt>
                        <dd class="text-slate-800 font-medium m-0">Brgy. Bagong Nayon 1</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-3">
            <x-ui.button type="button" variant="subtle" data-modal-close>
                Close
            </x-ui.button>
        </div>
    </div>
</x-ui.modal>
