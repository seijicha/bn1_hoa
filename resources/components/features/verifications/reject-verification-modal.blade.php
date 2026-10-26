@props(['verification' => null])

<x-ui.modal id="reject-verification-modal" title="Reject account verification?" wire:ignore.self>
    <form wire:submit="rejectVerification" class="space-y-5" x-data="{ preset: '' }" x-on:ui-modal-open.window="if ($event.detail.id === 'reject-verification-modal') preset = ''" x-on:change="if ($event.target.id === 'verification-reason-preset') $wire.form.rejection_reason = $event.target.value">
        <p class="m-0 text-sm leading-relaxed text-slate-700">Reject the application for <strong>{{ $verification?->user?->name }}</strong> and deactivate their resident account. Record a clear reason for your decision.</p>
        <x-ui.select id="verification-reason-preset" label="Common rejection templates" x-model="preset" wrapperClass="mb-0">
            <option value="">Choose a template or write your own reason</option>
            <option value="Uploaded proof of residency document is blurred, unreadable, or missing essential details. Please upload a clear photo or PDF scan.">Blurred / illegible document</option>
            <option value="Declared street and house/lot number do not match the official Bagong Nayon 1 HOA master lot records. Please review your address details.">Address does not match BN1 records</option>
            <option value="Submitted lease agreement has expired or lacks homeowner signature/notarization. Please upload a valid, notarized tenancy contract.">Expired or invalid lease agreement</option>
            <option value="The name on the submitted valid ID does not match the registered resident account profile name.">Name mismatch on ID</option>
            <option value="The submitted file is not an accepted proof of residency. Please provide a government-issued ID with BN1 address, Meralco/Water bill, or Barangay Certificate.">Invalid document type</option>
        </x-ui.select>
        <x-ui.textarea id="verification-rejection-reason" label="Reason for rejection" wire:model="form.rejection_reason" required rows="4" helper="At least 5 characters. Include what needs to be corrected." wrapperClass="mb-0" />
        <x-ui.textarea id="reject-verification-notes" label="Internal HOA notes (optional)" wire:model="form.admin_notes" rows="2" wrapperClass="mb-0" />
        @error('reviewAction')<x-ui.alert type="danger" :dismissible="false">{{ $message }}</x-ui.alert>@enderror
        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-4">
            <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
            <x-ui.button type="submit" variant="danger" wire:loading.attr="disabled" wire:target="rejectVerification">Confirm rejection</x-ui.button>
        </div>
    </form>
</x-ui.modal>
