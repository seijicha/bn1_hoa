@extends('layouts.guest')

@section('title', 'Community Amenities, Facilities & Rentals — Barangay Bagong Nayon 1 HOA')

@section('content')
<div class="container py-8">
    <div class="section-header">
        <div class="section-badge">Community Facilities</div>
        <h1 class="section-title">Amenities Showcase &amp; Rental Guidelines</h1>
        <p class="section-subtitle">Explore community venues, check live slot availability, review official rental fees, and reserve facilities for your family celebrations and sports events</p>
    </div>

    <!-- 1. Detailed Facility Showcase -->
    <x-public.amenities.facility-showcase />

    <!-- 2. Official Fee Schedule Comparison Table -->
    <x-public.amenities.fee-table />

    <!-- 3. Live Availability Checker & Reservation Section -->
    <x-public.amenities.reservation-checker />

    <!-- 4. General Booking Rules & Code of Conduct -->
    <div class="mt-8">
        <h3 class="subsection-title mb-4">Rental Policies &amp; General Code of Conduct</h3>
        <x-public.guideline-rules />
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const facilitySelect = document.getElementById('check_facility');
        const dateInput = document.getElementById('check_date');
        const slotSelect = document.getElementById('check_slot');
        const checkAvailBtn = document.getElementById('checkAvailBtn');
        const proceedBookingBtn = document.getElementById('proceedBookingBtn');
        const availStatusTitle = document.getElementById('availStatusTitle');
        const availStatusDesc = document.getElementById('availStatusDesc');

        const authModal = document.getElementById('authRequiredModal');
        const modalSelectedFacility = document.getElementById('modalSelectedFacility');
        const modalSelectedDate = document.getElementById('modalSelectedDate');
        const modalSelectedSlot = document.getElementById('modalSelectedSlot');
        const closeAuthModalBtn = document.getElementById('closeAuthModalBtn');
        const cancelAuthModalBtn = document.getElementById('cancelAuthModalBtn');

        // Check availability simulated trigger
        function updateAvailability() {
            const facilityName = facilitySelect.options[facilitySelect.selectedIndex].getAttribute('data-name');
            const dateVal = dateInput.value;
            const slotText = slotSelect.options[slotSelect.selectedIndex].text;

            availStatusTitle.textContent = "Slot Open for " + facilityName;
            availStatusDesc.textContent = "No conflicting bookings registered for " + dateVal + " (" + slotText + "). You may proceed to reservation.";
        }

        if (checkAvailBtn) {
            checkAvailBtn.addEventListener('click', updateAvailability);
        }

        if (facilitySelect) facilitySelect.addEventListener('change', updateAvailability);
        if (dateInput) dateInput.addEventListener('change', updateAvailability);
        if (slotSelect) slotSelect.addEventListener('change', updateAvailability);

        // "Proceed to Reserve" click -> Prompts resident auth modal
        if (proceedBookingBtn) {
            proceedBookingBtn.addEventListener('click', function () {
                const facilityName = facilitySelect.options[facilitySelect.selectedIndex].getAttribute('data-name');
                const dateVal = dateInput.value;
                const slotText = slotSelect.options[slotSelect.selectedIndex].text;

                if (modalSelectedFacility) modalSelectedFacility.textContent = facilityName;
                if (modalSelectedDate) modalSelectedDate.textContent = dateVal;
                if (modalSelectedSlot) modalSelectedSlot.textContent = slotText;

                if (authModal) {
                    authModal.style.display = 'flex';
                    document.body.style.overflow = 'hidden';
                }
            });
        }

        // Quick button triggers from facility cards
        document.querySelectorAll('.reserve-facility-btn').forEach(btn => {
            btn.addEventListener('click', function (e) {
                const facilityCode = this.getAttribute('data-facility');
                if (facilitySelect) {
                    facilitySelect.value = facilityCode;
                    updateAvailability();
                }
            });
        });

        function closeAuthModal() {
            if (authModal) {
                authModal.style.display = 'none';
                document.body.style.overflow = '';
            }
        }

        if (closeAuthModalBtn) closeAuthModalBtn.addEventListener('click', closeAuthModal);
        if (cancelAuthModalBtn) cancelAuthModalBtn.addEventListener('click', closeAuthModal);

        if (authModal) {
            authModal.addEventListener('click', function (e) {
                if (e.target === authModal) {
                    closeAuthModal();
                }
            });
        }
    });
</script>
@endpush
