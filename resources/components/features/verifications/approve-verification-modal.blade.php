@props(['verification' => null])

<x-ui.modal id="approve-verification-modal" title="Approve account verification?" wire:ignore.self>
    <form wire:submit="approveVerification" class="flex flex-col gap-4">
        <p class="m-0 text-sm leading-relaxed text-slate-700">Approve the application for <strong>{{ $verification?->user?->name }}</strong> and activate their resident account?</p>
        @if ($verification)
            <div class="flex items-center justify-between gap-3 rounded-xl border border-emerald-200/80 bg-emerald-50/50 p-3">
                <div class="flex min-w-0 flex-col">
                    <span class="truncate text-xs font-semibold text-slate-900">{{ $verification->user?->name }}</span>
                    <span class="truncate text-[11px] text-slate-600">{{ trim(($verification->user?->house_no ?? '').' '.($verification->user?->street_name ?? '')) ?: 'Address not provided' }}</span>
                </div>
                <code class="shrink-0 rounded bg-white px-2 py-0.5 font-mono text-xs font-medium text-emerald-800 ring-1 ring-emerald-200/80">#{{ $verification->id }}</code>
            </div>
        @endif
        <x-ui.textarea id="approve-verification-notes" label="Approval remarks / inspection notes (optional)" wire:model="form.admin_notes" rows="3" wrapperClass="m-0" />
        @error('reviewAction')<x-ui.alert type="danger" :dismissible="false">{{ $message }}</x-ui.alert>@enderror
        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-4">
            <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
            <x-ui.button type="submit" wire:loading.attr="disabled" wire:target="approveVerification">Approve &amp; activate</x-ui.button>
        </div>
    </form>
</x-ui.modal>
