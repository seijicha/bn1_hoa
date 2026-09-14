@extends('layouts.guest')

@section('title', 'Community Advisories & Announcements — Barangay Bagong Nayon 1 HOA')

@section('content')
<div class="container py-8">
    <div class="section-header">
        <div class="section-badge">Official Bulletins</div>
        <h1 class="section-title">Community Advisories &amp; Announcements</h1>
        <p class="section-subtitle">Official memorandums, maintenance schedules, security notices, and assembly notices from the BN1 HOA Administration</p>
    </div>

    <!-- Search & Category Filters -->
    <x-public.advisories.advisory-filter />

    <!-- Advisories List -->
    <x-public.advisories.advisory-list />

    <!-- Full Announcement Modal -->
    <x-public.advisories.advisory-modal />
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('advisorySearch');
        const filterButtons = document.querySelectorAll('#advisoryCategoryFilters .btn-filter');
        const advisoryItems = document.querySelectorAll('#advisoriesList .advisory-item');

        let currentCategory = 'all';
        let currentSearchQuery = '';

        function filterAdvisories() {
            let visibleCount = 0;
            advisoryItems.forEach(item => {
                const category = item.dataset.category || '';
                const text = item.textContent.toLowerCase();

                const matchesCategory = (currentCategory === 'all' || category === currentCategory);
                const matchesSearch = (!currentSearchQuery || text.includes(currentSearchQuery));

                if (matchesCategory && matchesSearch) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });
        }

        // Category click
        filterButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                filterButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                currentCategory = this.dataset.category;
                filterAdvisories();
            });
        });

        // Search input
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                currentSearchQuery = this.value.trim().toLowerCase();
                filterAdvisories();
            });
        }

        // Modal handling
        const modal = document.getElementById('advisoryDetailsModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalCategory = document.getElementById('modalCategory');
        const modalMeta = document.getElementById('modalMeta');
        const modalSchedule = document.getElementById('modalSchedule');
        const modalVenue = document.getElementById('modalVenue');
        const modalAffected = document.getElementById('modalAffected');
        const modalContent = document.getElementById('modalContent');
        const modalSignoffOffice = document.getElementById('modalSignoffOffice');

        document.querySelectorAll('.view-advisory-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                modalTitle.textContent = this.dataset.title;
                modalCategory.textContent = this.dataset.category;
                modalMeta.textContent = this.dataset.office + ' • ' + this.dataset.date;
                modalSchedule.textContent = this.dataset.schedule || 'N/A';
                modalVenue.textContent = this.dataset.venue || 'N/A';
                modalAffected.textContent = this.dataset.affected || 'General Community';
                modalContent.innerHTML = this.dataset.content;
                modalSignoffOffice.textContent = this.dataset.office;

                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            });
        });

        function closeModal() {
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = '';
            }
        }

        const closeBtn = document.getElementById('closeAdvisoryModalBtn');
        const closeFooterBtn = document.getElementById('closeAdvisoryModalFooterBtn');

        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (closeFooterBtn) closeFooterBtn.addEventListener('click', closeModal);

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
