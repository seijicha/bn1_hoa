<div>
    <x-features.reservations.reservation-view
        :reservations="$reservations"
        :metrics="$metrics"
        :facilities="$facilities"
        :reservableFacilities="$reservableFacilities"
        :calendarDays="$calendarDays"
        :currentMonthValue="$currentMonthValue"
        :currentMonthLabel="$currentMonthLabel"
        :selectedReservation="$selectedReservation"
        :residents="$residents"
        :activeFormFacility="$activeFormFacility"
        :feePreview="$feePreview"
    />
</div>

