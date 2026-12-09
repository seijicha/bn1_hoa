@props(['verification' => null, 'documentAvailable' => false])

<x-ui.modal id="view-verification-modal" title="Account Verification Details" size="lg" wire:ignore.self>
    @if ($verification)
    @php($applicant = $verification->user)
    <div class="flex flex-col gap-4">
        <div
            class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-200/80 bg-slate-50/80 p-4">
            <div class="flex min-w-0 items-center gap-3.5">
                <span
                    class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-primary/10 font-display text-lg font-bold uppercase text-primary ring-1 ring-primary/15"
                    aria-hidden="true">
                    {{ $applicant ? mb_substr($applicant->name, 0, 1) : '?' }}
                </span>
                <div class="flex min-w-0 flex-col gap-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="m-0 font-display text-lg font-bold text-slate-950">
                            {{ $applicant?->name ?? 'Resident account unavailable' }}</h2>
                        <code
                            class="rounded bg-white px-2 py-0.5 font-mono text-xs font-medium text-slate-600 ring-1 ring-slate-200/80">#{{ $verification->id }}</code>
                    </div>
                    <p class="m-0 break-all text-xs text-slate-600">{{ $applicant?->email }}</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <x-ui.badge :variant="$verification->statusBadgeVariant()"
                    dot>{{ $verification->status === 'approved' ? 'Approved application' : $verification->statusLabel() }}</x-ui.badge>
                <x-ui.badge :variant="$applicant?->is_active ? 'success' : 'neutral'">{{ $applicant?->is_active ? 'Account active' : 'Account inactive' }}</x-ui.badge>
            </div>
        </div>

        <div class="flex flex-col gap-3 rounded-xl border border-slate-200/80 bg-white p-4">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-2.5">
                <x-ui.icon name="user" :size="15" class="text-primary" />
                <h3 class="m-0 text-xs font-bold uppercase tracking-wider text-slate-700">Applicant &amp; Residency
                    Profile</h3>
            </div>
            <dl class="m-0 grid grid-cols-1 gap-x-6 gap-y-3.5 sm:grid-cols-2">
                @foreach ([
                        'Residency classification' => $applicant?->residency_type ? $applicant->residencyTypeLabel() : null,
                        'Address' => trim(($applicant?->house_no ?? '') . ' ' . ($applicant?->street_name ?? '')),
                        'Mobile number' => $applicant?->mobile_number,
                        'Username' => $applicant?->username,
                        'Move-in date' => $applicant?->move_in_date?->format('M j, Y'),
                        'Emergency contact' => trim(($applicant?->emergency_contact_name ?? '') . ' ' . ($applicant?->emergency_contact_phone ?? '')),
                    ] as $label => $value)
                    <div>
                        <dt class="text-xs text-slate-500">{{ $label }}</dt>
                        <dd class="m-0 mt-0.5 break-words text-sm font-medium text-slate-950">{{ $value ?: 'Not recorded' }}
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <div class="flex flex-col gap-3 rounded-xl border border-slate-200/80 bg-white p-4">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-2.5">
                <x-ui.icon name="clipboard-list" :size="15" class="text-primary" />
                <h3 class="m-0 text-xs font-bold uppercase tracking-wider text-slate-700">Application &amp; Review
                    Timeline</h3>
            </div>
            <dl class="m-0 grid grid-cols-1 gap-x-6 gap-y-3.5 sm:grid-cols-2">
                @foreach ([
                        'Application' => '#' . $verification->id,
                        'Submitted (Philippine time)' => $verification->submitted_at?->timezone('Asia/Manila')->format('M j, Y · h:i A'),
                        'Reviewer' => $verification->reviewer?->name,
                        'Reviewed (Philippine time)' => $verification->reviewed_at?->timezone('Asia/Manila')->format('M j, Y · h:i A'),
                    ] as $label => $value)
                    <div>
                        <dt class="text-xs text-slate-500">{{ $label }}</dt>
                        <dd class="m-0 mt-0.5 break-words text-sm font-medium text-slate-950">{{ $value ?: 'Not recorded' }}
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <section class="flex flex-col gap-3 rounded-xl border border-slate-200/80 bg-slate-50/50 p-4"
            aria-labelledby="verification-document-heading">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span
                        class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                        <x-ui.icon name="file-text" :size="16" />
                    </span>
                    <div>
                        <h3 id="verification-document-heading" class="m-0 text-sm font-semibold text-slate-950">Proof of
                            residency</h3>
                        <p class="m-0 text-xs text-slate-600">{{ $verification->documentTypeLabel() }}</p>
                    </div>
                </div>
                @if ($documentAvailable)
                    <x-ui.button :href="route('admin.verifications.document', $verification)" variant="white" size="sm"
                        icon="file-text" target="_blank" rel="noopener">View proof document</x-ui.button>
                @endif
            </div>
            @if (!$documentAvailable)
                <x-ui.alert type="warning"
                    :dismissible="false">{{ $verification->document_path ? 'The recorded attachment is unavailable. Contact the resident or check the original records.' : 'No proof document was uploaded with this application.' }}</x-ui.alert>
            @endif
        </section>

        @if ($verification->rejection_reason)
            <section class="flex flex-col gap-1.5 rounded-xl border border-red-200/80 bg-red-50/50 p-4">
                <h3 class="m-0 text-xs font-bold uppercase tracking-wider text-red-800">Rejection reason</h3>
                <p class="m-0 whitespace-pre-wrap break-words text-sm leading-relaxed text-red-950">
                    {{ $verification->rejection_reason }}</p>
            </section>
        @endif

        @if ($verification->admin_notes)
            <section class="flex flex-col gap-1.5 rounded-xl border border-slate-200/80 bg-slate-50/60 p-4">
                <h3 class="m-0 text-xs font-bold uppercase tracking-wider text-slate-700">Internal HOA notes</h3>
                <p class="m-0 whitespace-pre-wrap break-words text-sm leading-relaxed text-slate-800">
                    {{ $verification->admin_notes }}</p>
            </section>
        @endif
    </div>
    @endif
    <x-slot:footer>
        <x-ui.button variant="subtle" data-modal-close>Close</x-ui.button>
        @if ($verification && $verification->user?->isResident())
            @if (!$verification->isRejected())<x-ui.button variant="white"
            wire:click="confirmReview({{ $verification->id }}, 'reject')">Reject</x-ui.button>@endif
            @if (!$verification->isApproved())<x-ui.button
            wire:click="confirmReview({{ $verification->id }}, 'approve')">Approve</x-ui.button>@endif
        @endif
    </x-slot:footer>
</x-ui.modal>