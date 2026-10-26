@props(['verifications'])

<x-ui.table :headers="['Applicant', 'Residency / Address', 'Proof of Residency', 'Application Status', 'Review Details', 'Actions']" data-verification-table-wrapper>
    @forelse ($verifications as $verification)
        @php($applicant = $verification->user)
        <tr wire:key="verification-{{ $verification->id }}" data-verification-row="{{ $verification->id }}">
            <td class="min-w-56 px-4 py-4">
                @if ($applicant?->isResident())
                    <button type="button" wire:click="showVerification({{ $verification->id }})" class="cursor-pointer border-0 bg-transparent p-0 text-left text-sm font-semibold text-slate-950 hover:text-primary hover:underline focus-visible:outline-2 focus-visible:outline-primary">{{ $applicant->name }}</button>
                @else
                    <span class="text-sm font-semibold text-slate-700">Resident account unavailable</span>
                @endif
                <p class="m-0 mt-1 break-all text-xs text-slate-600">{{ $applicant?->email }}</p>
                <p class="m-0 mt-1 text-xs text-slate-600">#{{ $verification->id }} · {{ $verification->submitted_at?->timezone('Asia/Manila')->format('M j, Y · h:i A') ?? 'Submission date unavailable' }}</p>
            </td>
            <td class="min-w-44 px-4 py-4">
                <span class="text-sm font-medium text-slate-900">{{ $applicant?->residency_type ? $applicant->residencyTypeLabel() : 'Classification not provided' }}</span>
                <p class="m-0 mt-1 text-xs text-slate-600">{{ trim(($applicant?->house_no ?? '').' '.($applicant?->street_name ?? '')) ?: 'Address not provided' }}</p>
            </td>
            <td class="min-w-40 px-4 py-4">
                <span class="block text-sm text-slate-700">{{ $verification->documentTypeLabel() }}</span>
                <span class="mt-1 block text-xs text-slate-600">{{ $verification->document_path ? 'Attachment recorded' : 'No attachment recorded' }}</span>
            </td>
            <td class="px-4 py-4"><x-ui.badge :variant="$verification->statusBadgeVariant()">{{ $verification->status === 'approved' ? 'Approved' : $verification->statusLabel() }}</x-ui.badge></td>
            <td class="min-w-40 px-4 py-4 text-xs text-slate-600">
                @if ($verification->reviewed_at)
                    <span class="block font-medium text-slate-800">{{ $verification->reviewer?->name ?? 'Reviewer unavailable' }}</span>
                    <time class="mt-1 block" datetime="{{ $verification->reviewed_at->toIso8601String() }}">{{ $verification->reviewed_at->timezone('Asia/Manila')->format('M j, Y · h:i A') }}</time>
                @else
                    Awaiting review
                @endif
            </td>
            <td class="px-4 py-4">
                <div class="flex justify-end gap-2">
                    <x-ui.button variant="white" size="sm" icon="eye" wire:click="showVerification({{ $verification->id }})" :disabled="!$applicant?->isResident()" aria-label="Review application for {{ $applicant?->name ?? 'unavailable resident' }}" />
                    <x-ui.dropdown align="right">
                        <x-slot:trigger><x-ui.button variant="white" size="sm" icon="ellipsis" aria-label="More actions for application {{ $verification->id }}" :disabled="!$applicant?->isResident()" /></x-slot:trigger>
                        @if (!$verification->isApproved())
                            <x-ui.button variant="white" class="w-full justify-start" icon="check" wire:click="confirmReview({{ $verification->id }}, 'approve')" x-on:click="close(true)">Approve application</x-ui.button>
                        @endif
                        @if (!$verification->isRejected())
                            <x-ui.button variant="white" class="w-full justify-start" icon="x" wire:click="confirmReview({{ $verification->id }}, 'reject')" x-on:click="close(true)">Reject application</x-ui.button>
                        @endif
                        <x-ui.button variant="white" class="w-full justify-start" icon="trash-2" wire:click="confirmReview({{ $verification->id }}, 'delete')" x-on:click="close(true)">Delete ticket</x-ui.button>
                    </x-ui.dropdown>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="px-6 py-14 text-center">
            <x-ui.icon name="clipboard-list" :size="28" class="mx-auto mb-3 text-slate-500" />
            <h2 class="m-0 text-base font-semibold text-slate-900">No applications match your filters</h2>
            <p class="mb-4 mt-2 text-sm text-slate-600">Try another applicant name, status or street.</p>
            <x-ui.button variant="subtle" wire:click="clearFilters">Clear filters</x-ui.button>
        </td></tr>
    @endforelse
</x-ui.table>
