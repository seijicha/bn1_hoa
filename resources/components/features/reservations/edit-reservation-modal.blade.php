@props([
    'facilities' => collect(),
    'residents' => collect(),
    'activeFormFacility' => null,
    'feePreview' => [],
])

<x-ui.modal id="edit-reservation-modal" title="Edit Facility Reservation" size="lg" wire:ignore.self>
    <form wire:submit="saveReservation" class="flex flex-col gap-5">
        <x-features.reservations.reservation-form
            prefix="edit"
            :facilities="$facilities"
            :residents="$residents"
            :activeFormFacility="$activeFormFacility"
            :feePreview="$feePreview"
        />
        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-4">
            <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
            <x-ui.button type="submit" icon="check" wire:loading.attr="disabled" wire:target="saveReservation">Update reservation</x-ui.button>
        </div>
    </form>
</x-ui.modal>

