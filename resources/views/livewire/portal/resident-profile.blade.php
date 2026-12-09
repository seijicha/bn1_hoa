<div>
    <div class="flex flex-col gap-6">
        <!-- Page Header -->
        <div>
            <h1 class="m-0 font-serif text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                My Profile &amp; Residency Verification
            </h1>
            <p class="m-0 mt-1 text-sm text-slate-600">
                Manage your contact details, account security, and HOA residency verification status.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Left Column: Profile & Password Forms -->
            <div class="lg:col-span-7 flex flex-col gap-6">
                <x-ui.card title="Contact & Emergency Details" subtitle="Registered identity and address are managed by the HOA Secretariat" bodyClass="p-5 sm:p-6">
                    <div class="mb-5 grid grid-cols-1 sm:grid-cols-2 gap-4 rounded-xl bg-slate-50 border border-slate-200/80 p-4 text-xs sm:text-sm">
                        <div>
                            <span class="block text-slate-500">Full Name</span>
                            <span class="font-semibold text-slate-900">{{ $resident->name }}</span>
                        </div>
                        <div>
                            <span class="block text-slate-500">Classification</span>
                            <span class="font-semibold text-slate-900">{{ $resident->residencyTypeLabel() }}</span>
                        </div>
                        <div>
                            <span class="block text-slate-500">Email Address</span>
                            <span class="font-semibold text-slate-900 break-all">{{ $resident->email }}</span>
                        </div>
                        <div>
                            <span class="block text-slate-500">Registered Address</span>
                            <span class="font-semibold text-slate-900">{{ $resident->house_no }} {{ $resident->street_name }}</span>
                        </div>
                    </div>

                    <form wire:submit="saveProfile" class="flex flex-col gap-5">
                        <x-ui.input
                            id="profile-mobile"
                            name="mobileNumber"
                            type="tel"
                            label="Mobile Number"
                            required
                            wire:model="mobileNumber"
                            wrapperClass="m-0"
                        />

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                            <x-ui.input
                                id="profile-emergency-name"
                                name="emergencyContactName"
                                label="Emergency Contact Name"
                                wire:model="emergencyContactName"
                                wrapperClass="m-0"
                            />
                            <x-ui.input
                                id="profile-emergency-phone"
                                name="emergencyContactPhone"
                                type="tel"
                                label="Emergency Contact Phone"
                                wire:model="emergencyContactPhone"
                                wrapperClass="m-0"
                            />
                        </div>

                        <div class="flex justify-end">
                            <x-ui.button type="submit" icon="save">
                                Save Changes
                            </x-ui.button>
                        </div>
                    </form>
                </x-ui.card>

                <x-ui.card title="Change Account Password" subtitle="Use at least 8 characters with uppercase, lowercase, and numbers" bodyClass="p-5 sm:p-6">
                    <form wire:submit="updatePassword" class="flex flex-col gap-5">
                        <x-ui.input
                            id="current-password"
                            name="currentPassword"
                            type="password"
                            label="Current Password"
                            required
                            wire:model="currentPassword"
                            wrapperClass="m-0"
                        />
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                            <x-ui.input
                                id="new-password"
                                name="newPassword"
                                type="password"
                                label="New Password"
                                required
                                wire:model="newPassword"
                                wrapperClass="m-0"
                            />
                            <x-ui.input
                                id="new-password-confirmation"
                                name="newPasswordConfirmation"
                                type="password"
                                label="Confirm New Password"
                                required
                                wire:model="newPasswordConfirmation"
                                wrapperClass="m-0"
                            />
                        </div>
                        <div class="flex justify-end">
                            <x-ui.button type="submit" variant="outline" icon="key-round">
                                Update Password
                            </x-ui.button>
                        </div>
                    </form>
                </x-ui.card>
            </div>

            <!-- Right Column: Verification Status & Resubmission -->
            <div class="lg:col-span-5 flex flex-col gap-6">
                <x-ui.card title="Residency Verification Status" subtitle="Verification records reviewed by HOA Administration" bodyClass="p-5 sm:p-6 flex flex-col gap-5">
                    @if ($latestVerification)
                        <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <div>
                                <div class="text-xs text-slate-500">Latest Submission</div>
                                <div class="font-semibold text-sm text-slate-900 mt-0.5">{{ $latestVerification->document_type_label }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">Submitted {{ $latestVerification->submitted_at?->format('M d, Y') }}</div>
                            </div>
                            <x-ui.badge :variant="$latestVerification->status_badge_variant">
                                {{ $latestVerification->status_label }}
                            </x-ui.badge>
                        </div>

                        @if ($latestVerification->status === \App\Models\AccountVerification::STATUS_REJECTED && $latestVerification->rejection_reason)
                            <x-commons.notice-box variant="danger" title="Rejection Rationale" class="m-0">
                                {{ $latestVerification->rejection_reason }}
                            </x-commons.notice-box>
                        @endif
                    @else
                        <x-commons.notice-box variant="info" title="No verification ticket on file" class="m-0">
                            You may submit a proof of residency document below for HOA recordkeeping.
                        </x-commons.notice-box>
                    @endif

                    @if ($canResubmitVerification)
                        <form wire:submit="submitVerification" class="flex flex-col gap-4 border-t border-slate-200 pt-4">
                            <x-ui.select
                                id="verification-doc-type"
                                name="documentType"
                                label="Document Type"
                                required
                                wire:model="documentType"
                                wrapperClass="m-0"
                                :options="[
                                    ['value' => 'barangay_cert', 'label' => 'Barangay Residency Certificate'],
                                    ['value' => 'title_deed', 'label' => 'Transfer Certificate of Title / Deed'],
                                    ['value' => 'utility_bill', 'label' => 'Recent Utility Bill'],
                                    ['value' => 'lease_contract', 'label' => 'Notarized Lease Contract'],
                                    ['value' => 'government_id', 'label' => 'Government-Issued ID with BN1 Address'],
                                ]"
                            />
                            <div class="flex flex-col gap-1.5">
                                <label for="verification-proof-file" class="text-sm font-semibold text-slate-700">
                                    Proof of Residency File (PDF, JPG, PNG — max 5MB)
                                </label>
                                <input
                                    id="verification-proof-file"
                                    type="file"
                                    accept=".pdf,.jpg,.jpeg,.png"
                                    wire:model="proofDocument"
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 file:mr-3 file:rounded-md file:border-0 file:bg-primary-light file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-primary hover:file:bg-primary/15"
                                />
                                @error('proofDocument')
                                    <p class="m-0 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <x-ui.button type="submit" icon="upload" class="w-full justify-center">
                                Submit Verification Document
                            </x-ui.button>
                        </form>
                    @endif

                    @if ($verifications->count() > 1)
                        <div class="border-t border-slate-200 pt-4">
                            <h3 class="m-0 mb-3 text-xs font-bold uppercase tracking-wider text-slate-500">Submission History</h3>
                            <div class="flex flex-col gap-2.5">
                                @foreach ($verifications as $ticket)
                                    <div class="flex items-center justify-between gap-2 text-xs">
                                        <span class="text-slate-700">{{ $ticket->document_type_label }} &middot; {{ $ticket->submitted_at?->format('M d, Y') }}</span>
                                        <x-ui.badge :variant="$ticket->status_badge_variant">{{ $ticket->status_label }}</x-ui.badge>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </x-ui.card>
            </div>
        </div>
    </div>
</div>
