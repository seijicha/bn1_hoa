@props(['verification' => null])

<x-ui.modal id="approve-verification-modal" title="Approve account verification?" wire:ignore.self>
    <form wire:submit="approveVerification" class="space-y-5">
        <p class="m-0 text-sm leading-relaxed text-slate-700">Approve the application for <strong>{{ $verification?->user?->name }}</strong> and activate their resident account?</p>
        <x-ui.textarea id="approve-verification-notes" label="Approval remarks / inspection notes (optional)" wire:model="form.admin_notes" rows="3" wrapperClass="mb-0" />
        @error('reviewAction')<x-ui.alert type="danger" :dismissible="false">{{ $message }}</x-ui.alert>@enderror
        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-4">
            <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
            <x-ui.button type="submit" wire:loading.attr="disabled" wire:target="approveVerification">Approve &amp; activate</x-ui.button>
        </div>
    </form>
</x-ui.modal>
