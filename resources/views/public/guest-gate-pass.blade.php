@extends('layouts.guest')

@section('title', 'Guest & Visitor Gate Pass System — Barangay Bagong Nayon 1 HOA')

@section('content')
<div class="container py-8">
    <div class="section-header text-center mb-8">
        <div class="section-badge">Security &amp; Access Control</div>
        <h1 class="section-title">Digital Guest &amp; Visitor Gate Pass</h1>
        <p class="section-subtitle max-w-2xl mx-auto">
            Learn how visitor clearance works at Barangay Bagong Nayon 1, inspect official digital pass requirements, and pre-register guests for expedited entry at Gate 1 and Gate 2
        </p>
    </div>

    <!-- 1. The 5-Step Process -->
    <x-public.gate-pass.process-steps />

    <!-- 2. System Purpose & Regulations -->
    <x-public.gate-pass.rules-guidelines />

    <!-- 3. Official Digital Gate Pass Sample Preview -->
    <x-public.gate-pass.pass-sample />

    <!-- 4. Visitor Pre-Registration Form -->
    <x-public.gate-pass.request-form />
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const submitBtn = document.getElementById('submitGatePassBtn');
        const modal = document.getElementById('gatePassSubmittedModal');
        const closeBtn = document.getElementById('closePassSubmittedModalBtn');
        const dismissBtn = document.getElementById('dismissPassModalBtn');
        const form = document.getElementById('publicGatePassForm');

        if (submitBtn && form) {
            submitBtn.addEventListener('click', function () {
                const visitorName = document.getElementById('visitor_name').value.trim();
                const contactNumber = document.getElementById('contact_number').value.trim();
                const hostName = document.getElementById('host_name').value.trim();
                const hostBlock = document.getElementById('host_block_lot').value.trim();

                if (!visitorName || !contactNumber || !hostName || !hostBlock) {
                    alert('Please fill out all required visitor and host household fields.');
                    return;
                }

                if (modal) {
                    modal.style.display = 'flex';
                    document.body.style.overflow = 'hidden';
                }
            });
        }

        function closeModal() {
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = '';
            }
        }

        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (dismissBtn) dismissBtn.addEventListener('click', closeModal);

        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    closeModal();
                }
            });
        }
    });
</script>
@endpush
