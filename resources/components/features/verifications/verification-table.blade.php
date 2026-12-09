@props(['verifications'])

<x-ui.table :headers="['Applicant', 'Residency / Address', 'Proof of Residency', 'Application Status', 'Review Details', 'Actions']" data-verification-table-wrapper>
    @forelse ($verifications as $verification)
        @php
            $applicant = $verification->user;
            $residencyVariant = match ($applicant?->residency_type) {
                'homeowner' => 'success',
                'tenant' => 'info',
                default => 'neutral',
            };
            $address = trim(($applicant?->house_no ? $applicant->house_no.', ' : '').($applicant?->street_name ?? ''), ', ');
        @endphp
        <tr wire:key="verification-{{ $verification->id }}" data-verification-row="{{ $verification->id }}" class="transition-colors hover:bg-slate-50/70">
            <td class="min-w-60 px-4 py-3.5 align-middle">
                <div class="flex items-center gap-3">
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-xs font-bold uppercase text-primary ring-1 ring-primary/15" aria-hidden="true">
                        {{ $applicant ? mb_substr($applicant->name, 0, 1) : '?' }}
                    </span>
                    <div class="flex min-w-0 flex-col gap-0.5">
                        <div class="flex flex-wrap items-center gap-1.5">
                            @if ($applicant?->isResident())
                                <button type="button" wire:click="showVerification({{ $verification->id }})" class="cursor-pointer border-0 bg-transparent p-0 text-left text-sm font-semibold text-slate-950 hover:text-primary hover:underline focus-visible:outline-2 focus-visible:outline-primary">{{ $applicant->name }}</button>
                            @else
                                <span class="text-sm font-semibold text-slate-700">Resident account unavailable</span>
                            @endif
                            <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] font-medium text-slate-600">#{{ $verification->id }}</code>
                        </div>
                        <p class="m-0 break-all text-xs text-slate-600">{{ $applicant?->email }}</p>
                        <p class="m-0 text-[11px] text-slate-500">Submitted {{ $verification->submitted_at?->timezone('Asia/Manila')->format('M j, Y · h:i A') ?? 'Submission date unavailable' }}</p>
                    </div>
                </div>
            </td>
            <td class="min-w-44 px-4 py-3.5 align-middle">
                <div class="flex flex-col items-start gap-1.5">
                    @if ($applicant?->residency_type)
                        <x-ui.badge :variant="$residencyVariant" size="sm">{{ $applicant->residencyTypeLabel() }}</x-ui.badge>
                    @else
                        <span class="text-xs italic text-slate-400">Classification not provided</span>
                    @endif
                    <div class="flex items-start gap-1.5">
                        <x-ui.icon name="map-pin" :size="13" class="mt-0.5 shrink-0 text-slate-400" />
                        <span class="text-xs font-medium leading-snug text-slate-700">{{ $address !== '' ? $address : 'Address not provided' }}</span>
                    </div>
                </div>
            </td>
            <td class="min-w-44 px-4 py-3.5 align-middle">
                <div class="flex flex-col items-start gap-1">
                    <div class="flex items-center gap-1.5">
                        <x-ui.icon name="file-text" :size="14" class="shrink-0 text-slate-400" />
                        <span class="text-xs font-semibold text-slate-800">{{ $verification->documentTypeLabel() }}</span>
                    </div>
                    <span class="inline-flex items-center gap-1 rounded-md border px-2 py-0.5 text-[11px] font-medium {{ $verification->document_path ? 'border-emerald-200/80 bg-emerald-50/70 text-emerald-800' : 'border-slate-200/80 bg-slate-50 text-slate-500' }}">
                        {{ $verification->document_path ? 'Attachment recorded' : 'No attachment recorded' }}
                    </span>
                </div>
            </td>
            <td class="whitespace-nowrap px-4 py-3.5 align-middle">
                <x-ui.badge :variant="$verification->statusBadgeVariant()" dot>{{ $verification->status === 'approved' ? 'Approved' : $verification->statusLabel() }}</x-ui.badge>
            </td>
            <td class="min-w-40 px-4 py-3.5 align-middle text-xs text-slate-600">
                @if ($verification->reviewed_at)
                    <div class="flex flex-col gap-0.5">
                        <span class="font-semibold text-slate-800">{{ $verification->reviewer?->name ?? 'Reviewer unavailable' }}</span>
                        <time class="text-[11px] text-slate-500" datetime="{{ $verification->reviewed_at->toIso8601String() }}">{{ $verification->reviewed_at->timezone('Asia/Manila')->format('M j, Y · h:i A') }}</time>
                    </div>
                @else
                    <span class="inline-flex items-center gap-1 rounded-md border border-slate-200/80 bg-slate-50 px-2 py-0.5 text-xs text-slate-500">
                        <x-ui.icon name="clock" :size="12" class="text-slate-400" />
                        Awaiting review
                    </span>
                @endif
            </td>
            <td class="min-w-44 px-4 py-3.5 align-middle text-right">
                <div class="flex items-center justify-end gap-1.5">
                    <x-ui.button variant="ghost" size="sm" icon="eye" wire:click="showVerification({{ $verification->id }})" :disabled="!$applicant?->isResident()" aria-label="Review application for {{ $applicant?->name ?? 'unavailable resident' }}" title="Review application">Review</x-ui.button>
                    <x-ui.dropdown align="right" width="w-48">
                        <x-slot:trigger><x-ui.button variant="outline" size="sm" icon="ellipsis" aria-label="More actions for application {{ $verification->id }}" :disabled="!$applicant?->isResident()">More</x-ui.button></x-slot:trigger>
                        <div class="flex flex-col gap-1 p-1.5">
                            @if (!$verification->isApproved())
                                <x-ui.button variant="white" size="sm" class="w-full justify-start border-0 shadow-none" icon="check" wire:click="confirmReview({{ $verification->id }}, 'approve')" x-on:click="close(true)">Approve application</x-ui.button>
                            @endif
                            @if (!$verification->isRejected())
                                <x-ui.button variant="white" size="sm" class="w-full justify-start border-0 shadow-none" icon="x" wire:click="confirmReview({{ $verification->id }}, 'reject')" x-on:click="close(true)">Reject application</x-ui.button>
                            @endif
                            <x-ui.button variant="white" size="sm" class="w-full justify-start border-0 text-red-700 shadow-none hover:bg-red-50 hover:text-red-800" icon="trash-2" wire:click="confirmReview({{ $verification->id }}, 'delete')" x-on:click="close(true)">Delete ticket</x-ui.button>
                        </div>
                    </x-ui.dropdown>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="px-6 py-14 text-center">
            <div class="mx-auto mb-3 flex size-11 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                <x-ui.icon name="clipboard-list" :size="22" />
            </div>
            <h2 class="m-0 text-base font-semibold text-slate-900">No applications match your filters</h2>
            <p class="mb-4 mt-1.5 text-sm text-slate-600">Try another applicant name, status or street.</p>
            <x-ui.button variant="subtle" wire:click="clearFilters">Clear filters</x-ui.button>
        </td></tr>
    @endforelse
</x-ui.table>
