@extends('layouts.guest')

@section('title', 'Reach the HOA Office, Guardhouse, or Department — Barangay Bagong Nayon 1 HOA')

@section('content')
<!-- Hero Header Banner -->
<x-ui.page-hero
    tag="CONTACT US"
    title="Reach the HOA office, the<br>guardhouse, or a specific<br>department"
    subtitle="Walk in during office hours, call the hotlines, or send an inquiry online. Emergency and security lines are answered 24 hours a day."
/>

<div class="w-full max-w-6xl mx-auto px-4 sm:px-6 pt-14 pb-20">
    <!-- 1. 4-Column Quick Contact Cards -->
    <x-public.contact.office-info />

    <!-- 2. Split 2-Column Section: Inquiry Form & FAQs -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
        <x-public.contact.inquiry-form />
        <x-public.contact.faq-accordion />
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // FAQ Accordion Toggle (using data-* attributes and Tailwind 'hidden' utility)
        const faqToggles = document.querySelectorAll('[data-accordion-trigger]');
        faqToggles.forEach(btn => {
            btn.addEventListener('click', function () {
                const item = this.closest('[data-accordion-item]');
                const content = item ? item.querySelector('[data-accordion-content]') : this.nextElementSibling;
                const icon = this.querySelector('[data-accordion-icon]');
                const isExpanded = content && !content.classList.contains('hidden');

                // Close all other FAQs
                document.querySelectorAll('[data-accordion-content]').forEach(c => c.classList.add('hidden'));
                document.querySelectorAll('[data-accordion-icon]').forEach(i => i.textContent = '+');
                document.querySelectorAll('[data-accordion-trigger]').forEach(b => b.setAttribute('aria-expanded', 'false'));

                if (!isExpanded && content) {
                    content.classList.remove('hidden');
                    this.setAttribute('aria-expanded', 'true');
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
                const message = document.getElementById('inq_message').value.trim();

                if (!name || !email || !message) {
                    alert('Please complete all required fields (Full name, Email address, and Message).');
                    return;
                }

                if (inquiryModal) {
                    inquiryModal.classList.remove('hidden');
                    inquiryModal.classList.add('flex');
                    document.body.classList.add('overflow-hidden');
                }
            });
        }

        function closeInquiryModal() {
            if (inquiryModal) {
                inquiryModal.classList.add('hidden');
                inquiryModal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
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
