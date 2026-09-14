@extends('layouts.guest')

@section('title', 'Contact Us & Emergency Hotlines — Barangay Bagong Nayon 1 HOA')

@section('content')
<div class="container py-8">
    <div class="section-header text-center mb-8">
        <div class="section-badge">Help Desk &amp; Inquiries</div>
        <h1 class="section-title">Contact Barangay Bagong Nayon 1 HOA</h1>
        <p class="section-subtitle max-w-2xl mx-auto">
            Connect with our administration office, access round-the-clock emergency numbers, browse frequent community questions, or send us a message online
        </p>
    </div>

    <!-- 1. HOA Physical Office & Schedule -->
    <x-public.contact.office-info />

    <!-- 2. Emergency & Security Hotlines -->
    <x-public.contact.hotlines />

    <!-- 3. Frequently Asked Questions (Accordion) -->
    <x-public.contact.faq-accordion />

    <!-- 4. Public Inquiry Form -->
    <x-public.contact.inquiry-form />
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // FAQ Accordion Toggle
        const faqToggles = document.querySelectorAll('.faq-toggle-btn');
        faqToggles.forEach(btn => {
            btn.addEventListener('click', function () {
                const content = this.nextElementSibling;
                const icon = this.querySelector('.faq-icon');
                const isExpanded = content.style.display === 'block';

                // Close all other FAQs
                document.querySelectorAll('.faq-content').forEach(c => c.style.display = 'none');
                document.querySelectorAll('.faq-icon').forEach(i => i.textContent = '+');

                if (!isExpanded) {
                    content.style.display = 'block';
                    if (icon) icon.textContent = '−';
                }
            });
        });

        // Inquiry Form Modal
        const inquiryForm = document.getElementById('publicInquiryForm');
        const submitInquiryBtn = document.getElementById('submitInquiryBtn');
        const inquiryModal = document.getElementById('inquirySubmittedModal');
        const closeInquiryModalBtn = document.getElementById('closeInquiryModalBtn');
        const dismissInquiryModalBtn = document.getElementById('dismissInquiryModalBtn');

        if (submitInquiryBtn && inquiryForm) {
            submitInquiryBtn.addEventListener('click', function () {
                const name = document.getElementById('inq_name').value.trim();
                const email = document.getElementById('inq_email').value.trim();
                const subject = document.getElementById('inq_subject').value.trim();
                const message = document.getElementById('inq_message').value.trim();

                if (!name || !email || !subject || !message) {
                    alert('Please complete all required fields (Name, Email, Subject, and Message).');
                    return;
                }

                if (inquiryModal) {
                    inquiryModal.style.display = 'flex';
                    document.body.style.overflow = 'hidden';
                }
            });
        }

        function closeInquiryModal() {
            if (inquiryModal) {
                inquiryModal.style.display = 'none';
                document.body.style.overflow = '';
                if (inquiryForm) inquiryForm.reset();
            }
        }

        if (closeInquiryModalBtn) closeInquiryModalBtn.addEventListener('click', closeInquiryModal);
        if (dismissInquiryModalBtn) dismissInquiryModalBtn.addEventListener('click', closeInquiryModal);

        if (inquiryModal) {
            inquiryModal.addEventListener('click', function (e) {
                if (e.target === inquiryModal) {
                    closeInquiryModal();
                }
            });
        }
    });
</script>
@endpush
