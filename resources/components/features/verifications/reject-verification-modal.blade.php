@props(['verification' => null])

<x-ui.modal id="reject-verification-modal" title="Reject account verification?" wire:ignore.self>
    <form wire:submit="rejectVerification" class="flex flex-col gap-4" x-data="{ preset: '' }" x-on:ui-modal-open.window="if ($event.detail.id === 'reject-verification-modal') preset = ''" x-on:change="if ($event.target.id === 'verification-reason-preset') $wire.form.rejection_reason = $event.target.value">
        <p class="m-0 text-sm leading-relaxed text-slate-700">Reject the application for <strong>{{ $verification?->user?->name }}</strong> and deactivate their resident account. Record a clear reason for your decision.</p>
        @if ($verification)
            <div class="flex items-center justify-between gap-3 rounded-xl border border-amber-200/80 bg-amber-50/50 p-3">
                <div class="flex min-w-0 flex-col">
                    <span class="truncate text-xs font-semibold text-slate-900">{{ $verification->user?->name }}</span>
                    <span class="truncate text-[11px] text-slate-600">{{ $verification->documentTypeLabel() }}</span>
                </div>
                <code class="shrink-0 rounded bg-white px-2 py-0.5 font-mono text-xs font-medium text-amber-800 ring-1 ring-amber-200/80">#{{ $verification->id }}</code>
            </div>
        @endif
        <x-ui.select id="verification-reason-preset" label="Common rejection templates" x-model="preset" wrapperClass="m-0">
            <option value="">Choose a template or write your own reason</option>
            <option value="Uploaded proof of residency document is blurred, unreadable, or missing essential details. Please upload a clear photo or PDF scan.">Blurred / illegible document</option>
            <option value="Declared street and house/lot number do not match the official Bagong Nayon 1 HOA master lot records. Please review your address details.">Address does not match BN1 records</option>
            <option value="Submitted lease agreement has expired or lacks homeowner signature/notarization. Please upload a valid, notarized tenancy contract.">Expired or invalid lease agreement</option>
            <option value="The name on the submitted valid ID does not match the registered resident account profile name.">Name mismatch on ID</option>
            <option value="The submitted file is not an accepted proof of residency. Please provide a government-issued ID with BN1 address, Meralco/Water bill, or Barangay Certificate.">Invalid document type</option>
        </x-ui.select>
        <x-ui.textarea id="verification-rejection-reason" label="Reason for rejection" wire:model="form.rejection_reason" required rows="4" helper="At least 5 characters. Include what needs to be corrected." wrapperClass="m-0" />
        <x-ui.textarea id="reject-verification-notes" label="Internal HOA notes (optional)" wire:model="form.admin_notes" rows="2" wrapperClass="m-0" />
        @error('reviewAction')<x-ui.alert type="danger" :dismissible="false">{{ $message }}</x-ui.alert>@enderror
        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-4">
            <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
            <x-ui.button type="submit" variant="danger" wire:loading.attr="disabled" wire:target="rejectVerification">Confirm rejection</x-ui.button>
        </div>
    </form>
</x-ui.modal>
