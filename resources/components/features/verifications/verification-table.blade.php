@props([
    'verifications',
])

<div data-verification-table-wrapper class="w-full min-w-0 max-w-full overflow-x-auto">
    <x-ui.table
        :headers="[
            'Applicant',
            'Residency & Address',
            'Proof Document',
            'Submitted',
            'Status',
            'Reviewer',
            'Actions',
        ]"
        :hover="true"
    >
        @forelse($verifications as $verification)
            @php
                $applicant = $verification->user;
                $initial = $applicant ? strtoupper(substr($applicant->name, 0, 1)) : '?';
                $statusVariant = $verification->statusBadgeVariant();
                $statusLabel = $verification->statusLabel();
                $residencyType = $applicant?->residency_type ?? 'homeowner';
                $residencyLabel = $applicant?->residencyTypeLabel() ?? 'Resident';
                $hasDoc = ! empty($verification->document_path);
                $isPending = $verification->isPending();
                $isApproved = $verification->isApproved();
                $isRejected = $verification->isRejected();
                $submittedFormatted = $verification->submitted_at ? $verification->submitted_at->format('M d, Y h:i A') : 'N/A';
                $reviewedFormatted = $verification->reviewed_at ? $verification->reviewed_at->format('M d, Y h:i A') : null;
            @endphp

            <tr class="hover:bg-slate-50/70 transition duration-100" data-verification-row="{{ $verification->id }}">
                <!-- Applicant Name & Contact -->
                <td class="px-4 py-3 text-xs">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-primary-light text-primary flex items-center justify-center font-bold text-xs shrink-0 select-none">
                            {{ $initial }}
                        </div>
                        <div class="min-w-0">
                            <span class="font-bold text-slate-900 block truncate text-xs">{{ $applicant?->name ?? 'Unknown Applicant' }}</span>
                            <span class="text-slate-400 block text-xs">
                                {{ '@' . ($applicant?->username ?? 'user') }} &bull; {{ $applicant?->email ?? 'No email' }}
                            </span>
                            @if($applicant?->mobile_number)
                                <span class="text-slate-500 block text-xs mt-0.5">{{ $applicant->mobile_number }}</span>
                            @endif
                        </div>
                    </div>
                </td>

                <!-- Residency Classification & Address -->
                <td class="px-4 py-3 text-xs">
                    <div class="space-y-1">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold
                            @if($residencyType === 'homeowner') bg-emerald-50 text-emerald-700 border border-emerald-200
                            @elseif($residencyType === 'tenant') bg-blue-50 text-blue-700 border border-blue-200
                            @else bg-purple-50 text-purple-700 border border-purple-200
                            @endif">
                            {{ $residencyLabel }}
                        </span>
                        <div class="text-slate-700 font-medium truncate max-w-xs text-xs">
                            {{ $applicant?->house_no }}, {{ $applicant?->street_name }}
                        </div>
                    </div>
                </td>

                <!-- Proof Document -->
                <td class="px-4 py-3 text-xs">
                    @if($hasDoc)
                        <div class="flex items-center gap-1.5">
                            <x-ui.icon name="file-check" class="w-4 h-4 text-emerald-600 shrink-0" />
                            <span class="font-medium text-slate-800 truncate max-w-xs block text-xs" title="{{ $verification->documentTypeLabel() }}">
                                {{ $verification->documentTypeLabel() }}
                            </span>
                        </div>
                    @else
                        <div class="flex items-center gap-1.5 text-slate-400">
                            <x-ui.icon name="file-x" class="w-4 h-4 text-slate-400 shrink-0" />
                            <span class="italic text-xs">No file attached</span>
                        </div>
                    @endif
                </td>

                <!-- Submitted Date -->
                <td class="px-4 py-3 text-xs whitespace-nowrap">
                    <span class="text-slate-800 font-medium block text-xs">{{ $verification->submitted_at?->format('M d, Y') ?? 'N/A' }}</span>
                    <span class="text-slate-400 text-xs">{{ $verification->submitted_at?->format('h:i A') ?? '' }}</span>
                </td>

                <!-- Verification Status Badge -->
                <td class="px-4 py-3 text-xs whitespace-nowrap" data-verification-status-cell>
                    <x-ui.badge :variant="$statusVariant" class="gap-1">
                        @if($isApproved)
                            <x-ui.icon name="check-circle" class="w-3 h-3 text-emerald-600" />
                        @elseif($isRejected)
                            <x-ui.icon name="alert-triangle" class="w-3 h-3 text-red-600" />
                        @else
                            <x-ui.icon name="clock" class="w-3 h-3 text-amber-600" />
                        @endif
                        <span>{{ $statusLabel }}</span>
                    </x-ui.badge>
                </td>

                <!-- Reviewer & Review Date -->
                <td class="px-4 py-3 text-xs whitespace-nowrap">
                    @if($verification->reviewer)
                        <span class="font-semibold text-slate-800 block text-xs">{{ $verification->reviewer->name }}</span>
                        <span class="text-slate-400 text-xs">{{ $reviewedFormatted }}</span>
                    @else
                        <span class="text-slate-400 italic text-xs">Pending Review</span>
                    @endif
                </td>

                <!-- Actions Menu -->
                <td class="px-4 py-3.5 text-right">
                    <div class="flex items-center justify-end">
                        <x-ui.dropdown align="right" width="w-44">
                            <x-slot:trigger>
                                <button
                                    type="button"
                                    class="p-1.5 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition duration-150 border-0 bg-transparent cursor-pointer inline-flex items-center justify-center"
                                    aria-label="Verification actions"
                                >
                                    <x-ui.icon name="more-horizontal" :size="16" />
                                </button>
                            </x-slot:trigger>

                            <div class="p-1 space-y-0.5">
                                <button
                                    type="button"
                                    class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                    data-modal-target="#view-verification-modal"
                                    data-action="view-verification"
                                    data-verification-id="{{ $verification->id }}"
                                    data-applicant-name="{{ $applicant?->name }}"
                                    data-applicant-username="{{ $applicant?->username }}"
                                    data-applicant-email="{{ $applicant?->email }}"
                                    data-applicant-mobile="{{ $applicant?->mobile_number }}"
                                    data-applicant-type="{{ $residencyType }}"
                                    data-applicant-type-label="{{ $residencyLabel }}"
                                    data-applicant-house="{{ $applicant?->house_no }}"
                                    data-applicant-street="{{ $applicant?->street_name }}"
                                    data-applicant-full-address="{{ $applicant?->formattedAddress() }}"
                                    data-applicant-emergency-name="{{ $applicant?->emergency_contact_name }}"
                                    data-applicant-emergency-phone="{{ $applicant?->emergency_contact_phone }}"
                                    data-applicant-move-in="{{ $applicant?->move_in_date?->format('M d, Y') }}"
                                    data-verification-status="{{ $verification->status }}"
                                    data-verification-status-label="{{ $statusLabel }}"
                                    data-document-type="{{ $verification->document_type }}"
                                    data-document-type-label="{{ $verification->documentTypeLabel() }}"
                                    data-document-path="{{ $verification->document_path }}"
                                    data-has-document="{{ $hasDoc ? '1' : '0' }}"
                                    data-admin-notes="{{ $verification->admin_notes }}"
                                    data-rejection-reason="{{ $verification->rejection_reason }}"
                                    data-reviewer-name="{{ $verification->reviewer?->name }}"
                                    data-reviewed-at="{{ $reviewedFormatted }}"
                                    data-submitted-at="{{ $submittedFormatted }}"
                                >
                                    <x-ui.icon name="file-text" :size="14" class="text-slate-400" />
                                    <span>Review Dossier</span>
                                </button>

                                @if(! $isApproved)
                                    <button
                                        type="button"
                                        class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-emerald-700 hover:bg-emerald-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                        data-modal-target="#approve-verification-modal"
                                        data-action="approve-verification"
                                        data-verification-id="{{ $verification->id }}"
                                        data-applicant-name="{{ $applicant?->name }}"
                                    >
                                        <x-ui.icon name="check-circle" :size="14" class="text-emerald-600" />
                                        <span>Approve Account</span>
                                    </button>
                                @endif

                                @if(! $isRejected)
                                    <button
                                        type="button"
                                        class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-amber-700 hover:bg-amber-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                        data-modal-target="#reject-verification-modal"
                                        data-action="reject-verification"
                                        data-verification-id="{{ $verification->id }}"
                                        data-applicant-name="{{ $applicant?->name }}"
                                    >
                                        <x-ui.icon name="x-circle" :size="14" class="text-amber-600" />
                                        <span>Reject Request</span>
                                    </button>
                                @endif

                                <div class="my-1 border-t border-slate-100"></div>

                                <button
                                    type="button"
                                    class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                    data-modal-target="#delete-verification-modal"
                                    data-action="delete-verification"
                                    data-verification-id="{{ $verification->id }}"
                                    data-applicant-name="{{ $applicant?->name }}"
                                >
                                    <x-ui.icon name="trash-2" :size="14" class="text-red-500" />
                                    <span>Delete Ticket</span>
                                </button>
                            </div>
                        </x-ui.dropdown>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="px-6 py-12 text-center">
                    <div class="flex flex-col items-center justify-center max-w-sm mx-auto text-slate-400">
                        <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center mb-3 text-slate-400">
                            <x-ui.icon name="inbox" :size="24" />
                        </div>
                        <h4 class="text-sm font-bold text-slate-800 m-0 font-display">No Verification Records</h4>
                        <p class="text-xs text-slate-500 mt-1 mb-0">
                            There are no resident verification applications matching your selected filters.
                        </p>
                    </div>
                </td>
            </tr>
        @endforelse
    </x-ui.table>

    <!-- Pagination Footer -->
    <div class="px-4 sm:px-6 py-4 border-t border-slate-200 bg-slate-50/50">
        {{ $verifications->links() }}
    </div>
</div>
