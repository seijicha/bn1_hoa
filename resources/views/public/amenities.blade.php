@extends('layouts.guest')

@section('title', 'Community Facilities Open to Residents and Their Guests — Barangay Bagong Nayon 1 HOA')

@section('content')
    <!-- Page Header Banner -->
    <x-ui.page-hero tag="AMENITIES & RENTALS" title="Community facilities open to<br>residents and their guests"
        subtitle="Browse the association's halls, courts, and open spaces — including capacity, rates, house rules, and current availability — then reserve a slot through the Resident Portal." />

    <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 pt-12 sm:pt-16 pb-20">
        <!-- 1. Our Facilities Grid -->
        <x-public.amenities.facility-showcase />

        <!-- 2. Reservation Checker & Requirements -->
        <x-public.amenities.reservation-checker />
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const facilitySelect = document.getElementById('rentalFacilitySelect');
            const durationSelect = document.getElementById('rentalDurationSelect');
            const slotButtons = document.querySelectorAll('#timeSlotsGroup [data-slot]');
            const previewHeadline = document.getElementById('previewHeadline');
            const previewNote = document.getElementById('previewNote');
            const previewRate = document.getElementById('previewRate');

            let currentSlot = '6:00 AM – 10:00 AM';

            function updatePreview() {
                if (!facilitySelect) return;
                const selectedOption = facilitySelect.options[facilitySelect.selectedIndex];
                const facilityName = selectedOption.dataset.name || 'Main Clubhouse';
                const rate = selectedOption.dataset.rate || 'PHP 3,500 per 4 hours (members) • PHP 5,500 (non-members)';
                const note = selectedOption.dataset.note || 'Open slots on weekdays; weekends booked until October 5';
                const duration = durationSelect ? durationSelect.value : '4 hours';

                if (previewHeadline) {
                    previewHeadline.innerHTML = `${facilityName} &middot; ${currentSlot} &middot; ${duration}`;
                }
                if (previewNote) {
                    previewNote.textContent = note;
                }
                if (previewRate) {
                    previewRate.innerHTML = rate;
                }
            }

            if (facilitySelect) {
                facilitySelect.addEventListener('change', updatePreview);
            }

            if (durationSelect) {
                durationSelect.addEventListener('change', updatePreview);
            }

            slotButtons.forEach(btn => {
                btn.addEventListener('click', function () {
                    slotButtons.forEach(b => {
                        b.classList.remove('bg-primary', 'border-primary', 'text-white', 'font-semibold');
                        b.classList.add('bg-white', 'border-slate-200', 'text-slate-700', 'font-medium');
                        b.setAttribute('data-active', 'false');
                    });
                    this.classList.remove('bg-white', 'border-slate-200', 'text-slate-700', 'font-medium');
                    this.classList.add('bg-primary', 'border-primary', 'text-white', 'font-semibold');
                    this.setAttribute('data-active', 'true');
                    currentSlot = this.dataset.slot || this.textContent.trim();
                    updatePreview();
                });
            });

            // "Check availability" button on cards pre-selects facility and scrolls to checker
            document.querySelectorAll('[data-action="check-facility"]').forEach(btn => {
                btn.addEventListener('click', function () {
                    const facilityKey = this.dataset.facility;
                    if (facilitySelect && facilityKey) {
                        facilitySelect.value = facilityKey;
                        updatePreview();
                    }

                    const checkerSection = document.getElementById('reservation-checker');
                    if (checkerSection) {
                        checkerSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });

            updatePreview();
        });
    </script>
@endpush