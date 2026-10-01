@extends('layouts.guest')

@section('title', 'Official Community Announcements and Notices — Barangay Bagong Nayon 1 HOA')

@section('content')
<!-- Page Header Banner -->
<x-ui.page-hero
    tag="ADVISORIES"
    title="Official community<br>announcements and notices"
    subtitle="All advisories issued by the Board, committees, and the security office are posted here. Emergency and urgent notices appear first."
/>

<div class="w-full max-w-6xl mx-auto px-4 sm:px-6 pt-12 sm:pt-16 pb-20">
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
        const $searchInput = $('#advisorySearch');
        const $filterButtons = $('#advisoryCategoryFilters [data-filter-pill]');
        const $advisoryItems = $('#advisoriesList [data-advisory-item]');
        const $countBadge = $('#advisoryCountBadge');
        const $noAdvisoriesFound = $('#noAdvisoriesFound');

        let currentCategory = 'all';
        let currentSearchQuery = '';

        function filterAdvisories() {
            let visibleCount = 0;
            $advisoryItems.each(function () {
                const $item = $(this);
                const category = $item.data('category') || '';
                const text = $item.text().toLowerCase();

                const matchesCategory = (currentCategory === 'all' || category === currentCategory);
                const matchesSearch = (!currentSearchQuery || text.includes(currentSearchQuery));

                if (matchesCategory && matchesSearch) {
                    $item.show();
                    visibleCount++;
                } else {
                    $item.hide();
                }
            });

            if ($countBadge.length) {
                $countBadge.text(`${visibleCount} ${visibleCount === 1 ? 'advisory' : 'advisories'}`);
            }

            if ($noAdvisoriesFound.length) {
                $noAdvisoriesFound.toggle(visibleCount === 0);
            }
        }

        // Category Filter Click
        $filterButtons.on('click', function () {
            $filterButtons.removeClass('bg-primary text-white border-primary').addClass('bg-white text-slate-600 border-slate-300').attr('data-active', 'false').attr('aria-pressed', 'false');
            $(this).addClass('bg-primary text-white border-primary').removeClass('bg-white text-slate-600 border-slate-300').attr('data-active', 'true').attr('aria-pressed', 'true');
            currentCategory = $(this).data('category');
            filterAdvisories();
        });

        // Search Input
        $searchInput.on('input', function () {
            currentSearchQuery = $(this).val().trim().toLowerCase();
            filterAdvisories();
        });

        // Modal Handling
        const $modal = $('#advisoryDetailsModal');
        const $modalTitle = $('#modalTitle');
        const $modalCategory = $('#modalCategory');
        const $modalRefCode = $('#modalRefCode');
        const $modalDate = $('#modalDate');
        const $modalOffice = $('#modalOffice');
        const $modalSchedule = $('#modalSchedule');
        const $modalAffected = $('#modalAffected');
        const $modalContent = $('#modalContent');
        const $modalSignoffOffice = $('#modalSignoffOffice');

        $(document).on('click', '[data-action="view-advisory"], .view-advisory-btn', function () {
            const $btn = $(this);
            const categoryType = $btn.data('categoryType') || 'general';

            if ($modalCategory.length) {
                $modalCategory.text($btn.data('category') || 'Announcement');
                $modalCategory.attr('class', 'inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full border ');
                if (categoryType === 'emergency') {
                    $modalCategory.addClass('bg-red-100 text-red-700 border-red-200');
                } else if (categoryType === 'security' || categoryType === 'event' || categoryType === 'maintenance') {
                    $modalCategory.addClass('bg-primary-light text-primary border-emerald-200');
                } else {
                    $modalCategory.addClass('bg-slate-100 text-slate-600 border-slate-200');
                }
            }

            $modalTitle.text($btn.data('title') || '');
            $modalRefCode.text($btn.data('ref') || 'adv-2026-000');
            $modalDate.text($btn.data('date') || '');
            $modalOffice.text($btn.data('office') || 'HOA Administration Office');
            $modalSchedule.text($btn.data('schedule') || 'N/A');
            $modalAffected.text($btn.data('affected') || 'General Community');
            $modalContent.html($btn.data('content') || '');
            $modalSignoffOffice.text($btn.data('office') || 'HOA Administration Office');

            $modal.removeClass('hidden').addClass('flex');
            $('body').addClass('overflow-hidden');
        });

        function closeModal() {
            $modal.addClass('hidden').removeClass('flex');
            $('body').removeClass('overflow-hidden');
        }

        $('#closeAdvisoryModalBtn').on('click', closeModal);

        $modal.on('click', function (e) {
            if (e.target === this) {
                closeModal();
            }
        });
    });
</script>
@endpush
