@props(['verification' => null, 'documentAvailable' => false])

<x-ui.modal id="view-verification-modal" title="Account Verification Details" size="lg" wire:ignore.self>
    @if ($verification)
        @php($applicant = $verification->user)
        <div class="space-y-6">
            <div class="space-y-2">
                <h2 class="m-0 font-display text-xl font-bold text-slate-950">{{ $applicant?->name ?? 'Resident account unavailable' }}</h2>
                <p class="m-0 break-all text-sm text-slate-600">{{ $applicant?->email }}</p>
                <div class="flex flex-wrap gap-2">
                    <x-ui.badge :variant="$verification->statusBadgeVariant()">{{ $verification->status === 'approved' ? 'Approved application' : $verification->statusLabel() }}</x-ui.badge>
                    <x-ui.badge :variant="$applicant?->is_active ? 'success' : 'neutral'">{{ $applicant?->is_active ? 'Account active' : 'Account inactive' }}</x-ui.badge>
                </div>
            </div>
            <dl class="m-0 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-2">
                @foreach ([
                    'Application' => '#'.$verification->id,
                    'Submitted (Philippine time)' => $verification->submitted_at?->timezone('Asia/Manila')->format('M j, Y · h:i A'),
                    'Residency classification' => $applicant?->residency_type ? $applicant->residencyTypeLabel() : null,
                    'Address' => trim(($applicant?->house_no ?? '').' '.($applicant?->street_name ?? '')),
                    'Mobile number' => $applicant?->mobile_number, 'Username' => $applicant?->username,
                    'Move-in date' => $applicant?->move_in_date?->format('M j, Y'),
                    'Emergency contact' => trim(($applicant?->emergency_contact_name ?? '').' '.($applicant?->emergency_contact_phone ?? '')),
                    'Reviewer' => $verification->reviewer?->name,
                    'Reviewed (Philippine time)' => $verification->reviewed_at?->timezone('Asia/Manila')->format('M j, Y · h:i A'),
                ] as $label => $value)
                    <div class="border-t border-slate-100 pt-3"><dt class="text-xs text-slate-600">{{ $label }}</dt><dd class="m-0 mt-1 break-words text-sm font-medium text-slate-950">{{ $value ?: 'Not recorded' }}</dd></div>
                @endforeach
            </dl>
            <section class="space-y-3 border-t border-slate-200 pt-5" aria-labelledby="verification-document-heading">
                <h3 id="verification-document-heading" class="m-0 text-sm font-semibold text-slate-950">Proof of residency</h3>
                <p class="m-0 text-sm text-slate-600">{{ $verification->documentTypeLabel() }}</p>
                @if ($documentAvailable)
                    <x-ui.button :href="route('admin.verifications.document', $verification)" variant="white" icon="file-text" target="_blank" rel="noopener">View proof document</x-ui.button>
                @else
                    <x-ui.alert type="warning" :dismissible="false">{{ $verification->document_path ? 'The recorded attachment is unavailable. Contact the resident or check the original records.' : 'No proof document was uploaded with this application.' }}</x-ui.alert>
                @endif
            </section>
            @if ($verification->rejection_reason)
                <section class="space-y-2 border-t border-slate-200 pt-5"><h3 class="m-0 text-sm font-semibold text-slate-950">Rejection reason</h3><p class="m-0 whitespace-pre-wrap break-words text-sm text-slate-700">{{ $verification->rejection_reason }}</p></section>
            @endif
            @if ($verification->admin_notes)
                <section class="space-y-2 border-t border-slate-200 pt-5"><h3 class="m-0 text-sm font-semibold text-slate-950">Internal HOA notes</h3><p class="m-0 whitespace-pre-wrap break-words text-sm text-slate-700">{{ $verification->admin_notes }}</p></section>
            @endif
        </div>
    @endif
    <x-slot:footer>
        <x-ui.button variant="subtle" data-modal-close>Close</x-ui.button>
        @if ($verification && $verification->user?->isResident())
            @if (!$verification->isRejected())<x-ui.button variant="white" wire:click="confirmReview({{ $verification->id }}, 'reject')">Reject</x-ui.button>@endif
            @if (!$verification->isApproved())<x-ui.button wire:click="confirmReview({{ $verification->id }}, 'approve')">Approve</x-ui.button>@endif
        @endif
    </x-slot:footer>
</x-ui.modal>
