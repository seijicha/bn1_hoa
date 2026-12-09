@props(['reservation' => null, 'action' => ''])

@php
    $actionLabel = match ($action) {
        'approved' => 'Approve reservation',
        'rejected' => 'Reject reservation',
        'completed' => 'Mark reservation completed',
        'cancelled' => 'Cancel reservation',
        default => 'Delete reservation',
    };
@endphp

<x-ui.modal id="delete-reservation-modal" :title="$actionLabel.'?'" size="sm" wire:ignore.self>
    <form wire:submit="applyReservationAction" class="flex flex-col gap-4">
        @if ($reservation)
            <div class="flex flex-col gap-1 rounded-xl border {{ in_array($action, ['delete', 'rejected'], true) ? 'border-red-200/80 bg-red-50/50' : 'border-slate-200/80 bg-slate-50/70' }} p-3">
                <div class="flex items-center gap-1.5">
                    <code class="rounded bg-white px-1.5 py-0.5 font-mono text-[11px] font-medium text-slate-600 ring-1 ring-slate-200/80">{{ $reservation->reference_code }}</code>
                    <span class="text-[11px] font-medium text-slate-600">{{ $reservation->facility?->name }}</span>
                </div>
                <p class="m-0 text-sm font-semibold leading-snug text-slate-950"><strong>{{ $reservation->event_title }}</strong></p>
                <p class="m-0 text-xs text-slate-500">{{ $reservation->formatted_schedule }}</p>
            </div>
        @endif

        @if (in_array($action, ['rejected', 'cancelled'], true))
            <x-ui.textarea id="action-rejection-reason" label="Reason / remarks (optional)" wire:model="form.fields.rejection_reason" rows="2" maxlength="2000" wrapperClass="m-0" />
        @endif

        <p class="m-0 text-sm leading-relaxed text-slate-600">
            {{ match ($action) {
                'approved' => 'This confirms the time slot on the facility calendar and blocks overlapping bookings.',
                'rejected' => 'This marks the reservation request as rejected and frees the time slot.',
                'completed' => 'This records the reservation as completed.',
                'cancelled' => 'This cancels the reservation and releases the time slot for other residents.',
                default => 'This permanently removes the reservation record. This action cannot be undone.',
            } }}
        </p>

        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-4">
            <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
            <x-ui.button type="submit" :variant="in_array($action, ['delete', 'rejected'], true) ? 'danger' : 'primary'" wire:loading.attr="disabled" wire:target="applyReservationAction">{{ $actionLabel }}</x-ui.button>
        </div>
    </form>
</x-ui.modal>

