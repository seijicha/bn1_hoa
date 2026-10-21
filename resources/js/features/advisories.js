/**
 * Public Advisories & Admin Governance State Management & Interactions
 * Barangay Bagong Nayon 1 HOA Service Portal
 */

import { Toast } from '../core/toast';

/**
 * Public Community Advisories Portal Interactions
 * Handles search filtering, category pills, and details modal view.
 */
export function initPublicAdvisories() {
    const $searchInput = $('#advisorySearch');
    const $filterButtons = $('#advisoryCategoryFilters [data-filter-pill]');
    const $advisoryItems = $('#advisoriesList [data-advisory-item]');
    const $countBadge = $('#advisoryCountBadge');
    const $noAdvisoriesFound = $('#noAdvisoriesFound');
    const $modal = $('#advisoryDetailsModal');

    if (!$searchInput.length && !$filterButtons.length && !$modal.length) {
        return;
    }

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
        $filterButtons
            .removeClass('bg-primary text-white border-primary')
            .addClass('bg-white text-slate-600 border-slate-300')
            .attr('data-active', 'false')
            .attr('aria-pressed', 'false');

        $(this)
            .addClass('bg-primary text-white border-primary')
            .removeClass('bg-white text-slate-600 border-slate-300')
            .attr('data-active', 'true')
            .attr('aria-pressed', 'true');

        currentCategory = $(this).data('category');
        filterAdvisories();
    });

    // Debounced Search Input
    let searchDebounceTimer = null;
    $searchInput.on('input', function () {
        clearTimeout(searchDebounceTimer);
        const val = $(this).val().trim().toLowerCase();
        searchDebounceTimer = setTimeout(() => {
            currentSearchQuery = val;
            filterAdvisories();
        }, 150);
    });

    // Public Modal Opening
    const $modalTitle = $('#modalTitle');
    const $modalCategory = $('#modalCategory');
    const $modalRefCode = $('#modalRefCode');
    const $modalDate = $('#modalDate');
    const $modalOffice = $('#modalOffice');
    const $modalSchedule = $('#modalSchedule');
    const $modalAffected = $('#modalAffected');
    const $modalContent = $('#modalContent');
    const $modalSignoffOffice = $('#modalSignoffOffice');

    $(document).on('click', '#advisoriesList [data-action="view-advisory"], #advisoriesList .view-advisory-btn', function () {
        const $btn = $(this);
        const categoryType = $btn.data('categoryType') || 'general';

        if ($modalCategory.length) {
            $modalCategory.text($btn.data('category') || 'Announcement');
            $modalCategory.attr('class', 'inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full border ');
            if (categoryType === 'emergency') {
                $modalCategory.addClass('bg-red-100 text-red-700 border-red-200');
            } else if (['security', 'event', 'events', 'maintenance'].includes(categoryType)) {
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

    function closePublicModal() {
        $modal.addClass('hidden').removeClass('flex');
        $('body').removeClass('overflow-hidden');
    }

    $('#closeAdvisoryModalBtn').on('click', closePublicModal);

    $modal.on('click', function (e) {
        if (e.target === this) {
            closePublicModal();
        }
    });
}

/**
 * Admin Governance Advisories Management Interactions
 * Handles CRUD, Status transitions, Pinning, and Modals.
 */
export function initAdvisoryManagement() {
    const $csrfToken = $('meta[name="csrf-token"]').attr('content');

    // Create Advisory AJAX Form
    $(document).on('submit', '#create-advisory-form', function (e) {
        e.preventDefault();
        const $form = $(this);
        const $submitBtn = $form.find('button[type="submit"]');
        const originalBtnHtml = $submitBtn.html();

        $submitBtn.prop('disabled', true).addClass('opacity-50');

        $.ajax({
            url: $form.attr('action'),
            method: 'POST',
            data: $form.serialize(),
            headers: {
                'X-CSRF-TOKEN': $csrfToken,
                'Accept': 'application/json',
            },
            success: function (res) {
                Toast.success(res.message || 'Advisory created successfully.');
                $('#create-advisory-modal').addClass('hidden').removeClass('flex show');
                $('body').css('overflow', '');
                setTimeout(() => window.location.reload(), 300);
            },
            error: function (xhr) {
                $submitBtn.prop('disabled', false).removeClass('opacity-50').html(originalBtnHtml);
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    const firstError = Object.values(xhr.responseJSON.errors)[0][0];
                    Toast.error(firstError);
                } else {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to post advisory. Please check your inputs.';
                    Toast.error(msg);
                }
            },
        });
    });

    // View Advisory Modal Population in Admin Table
    $(document).on('click', '[data-advisory-table-wrapper] [data-action="view-advisory"]', function (e) {
        e.preventDefault();
        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        const id = $btn.data('id');
        const ref = $btn.data('ref');
        const title = $btn.data('title');
        const category = $btn.data('category');
        const categoryType = $btn.data('categoryType');
        const date = $btn.data('date');
        const office = $btn.data('office');
        const schedule = $btn.data('schedule');
        const affected = $btn.data('affected');
        const summary = $btn.data('summary');
        const content = $btn.data('content');
        const isPinned = $btn.data('isPinned') == '1';
        const isUrgent = $btn.data('isUrgent') == '1';
        const status = $btn.data('status');

        $('#view_advisory_ref').text(ref);
        $('#view_advisory_title').text(title);
        $('#view_advisory_date').text('Published on ' + date);
        $('#view_advisory_office').text(office);
        $('#view_advisory_affected').text(affected);
        $('#view_advisory_schedule').text(schedule || 'N/A');
        $('#view_advisory_summary').text(summary);
        $('#view_advisory_content').html(content);

        // Category Badge
        const $catBadge = $('#view_advisory_category');
        $catBadge.text(category).attr('class', 'inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full border ');
        if (categoryType === 'emergency') {
            $catBadge.addClass('bg-red-50 text-red-700 border-red-200');
        } else if (['security', 'maintenance', 'events'].includes(categoryType)) {
            $catBadge.addClass('bg-primary-light text-primary border-emerald-200');
        } else {
            $catBadge.addClass('bg-slate-100 text-slate-700 border-slate-200');
        }

        // Pinned & Urgent Badges
        $('#view_advisory_pinned').toggleClass('hidden', !isPinned);
        $('#view_advisory_urgent').toggleClass('hidden', !isUrgent);

        // Status Badge
        const $statusBadge = $('#view_advisory_status');
        $statusBadge.attr('class', 'inline-flex items-center text-xs font-medium px-2 py-0.5 rounded ');
        if (status === 'published') {
            $statusBadge.addClass('bg-emerald-50 text-emerald-700 border border-emerald-200').text('Published');
        } else if (status === 'draft') {
            $statusBadge.addClass('bg-amber-50 text-amber-700 border border-amber-200').text('Draft');
        } else {
            $statusBadge.addClass('bg-slate-100 text-slate-600 border border-slate-200').text('Archived');
        }

        // Store ID on the "Edit Notice" button inside view modal
        $('#view_advisory_edit_btn').data('targetId', id);
    });

    // Trigger edit from inside view modal
    $(document).on('click', '#view_advisory_edit_btn', function () {
        const id = $(this).data('targetId');
        $('#view-advisory-modal').addClass('hidden').removeClass('flex show');
        $('body').css('overflow', '');

        const $editTrigger = $(`[data-action="edit-advisory"][data-id="${id}"]`);
        if ($editTrigger.length) {
            $editTrigger.trigger('click');
        }
    });

    // Edit Advisory Modal Population
    $(document).on('click', '[data-action="edit-advisory"]', function (e) {
        e.preventDefault();
        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        const id = $btn.data('id');
        const ref = $btn.data('ref');
        const title = $btn.data('title');
        const category = $btn.data('category');
        const office = $btn.data('office');
        const schedule = $btn.data('schedule');
        const affected = $btn.data('affected');
        const summary = $btn.data('summary');
        const content = $btn.data('content');
        const isPinned = $btn.data('isPinned') == '1';
        const isUrgent = $btn.data('isUrgent') == '1';
        const status = $btn.data('status');

        $('#edit_advisory_id').val(id);
        $('#edit_advisory_ref_display').text(ref);
        $('#edit_advisory_title').val(title);
        $('#edit_advisory_category').val(category).trigger('change');
        $('#edit_advisory_office').val(office);
        $('#edit_advisory_affected').val(affected);
        $('#edit_advisory_schedule').val(schedule);
        $('#edit_advisory_summary').val(summary);
        $('#edit_advisory_content').val(content);
        $('#edit_advisory_status').val(status).trigger('change');
        $('#edit_advisory_pinned').prop('checked', isPinned);
        $('#edit_advisory_urgent').prop('checked', isUrgent);

        $('#edit-advisory-form').attr('action', `/api/advisories/${id}`);
    });

    // Edit Advisory AJAX Form Submission
    $(document).on('submit', '#edit-advisory-form', function (e) {
        e.preventDefault();
        const $form = $(this);
        const id = $('#edit_advisory_id').val();
        const $submitBtn = $form.find('button[type="submit"]');
        const originalBtnHtml = $submitBtn.html();

        $submitBtn.prop('disabled', true).addClass('opacity-50');

        $.ajax({
            url: `/api/advisories/${id}`,
            method: 'POST',
            data: $form.serialize(),
            headers: {
                'X-CSRF-TOKEN': $csrfToken,
                'Accept': 'application/json',
            },
            success: function (res) {
                Toast.success(res.message || 'Advisory updated successfully.');
                $('#edit-advisory-modal').addClass('hidden').removeClass('flex show');
                $('body').css('overflow', '');
                setTimeout(() => window.location.reload(), 300);
            },
            error: function (xhr) {
                $submitBtn.prop('disabled', false).removeClass('opacity-50').html(originalBtnHtml);
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    const firstError = Object.values(xhr.responseJSON.errors)[0][0];
                    Toast.error(firstError);
                } else {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to update advisory.';
                    Toast.error(msg);
                }
            },
        });
    });

    // Toggle Pin AJAX Action
    $(document).on('click', '[data-action="toggle-pin-advisory"]', function (e) {
        e.preventDefault();
        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        const id = $btn.data('id');

        $.ajax({
            url: `/api/advisories/${id}/toggle-pin`,
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': $csrfToken,
                'Accept': 'application/json',
            },
            success: function (res) {
                Toast.success(res.message || 'Pinned priority updated.');
                setTimeout(() => window.location.reload(), 250);
            },
            error: function () {
                Toast.error('Could not toggle pin priority.');
            },
        });
    });

    // Set Status AJAX Action
    $(document).on('click', '[data-action="set-status-advisory"]', function (e) {
        e.preventDefault();
        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        const id = $btn.data('id');
        const newStatus = $btn.data('status');

        $.ajax({
            url: `/api/advisories/${id}/status`,
            method: 'PATCH',
            data: { status: newStatus },
            headers: {
                'X-CSRF-TOKEN': $csrfToken,
                'Accept': 'application/json',
            },
            success: function (res) {
                Toast.success(res.message || `Advisory marked as ${newStatus}.`);
                setTimeout(() => window.location.reload(), 250);
            },
            error: function () {
                Toast.error('Could not update advisory status.');
            },
        });
    });

    // Delete Advisory Confirmation Preparation
    let advisoryToDeleteId = null;
    $(document).on('click', '[data-action="delete-advisory"]', function (e) {
        e.preventDefault();
        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        advisoryToDeleteId = $btn.data('id');
        $('#delete_advisory_title').text($btn.data('title'));
        $('#delete_advisory_ref').text($btn.data('ref'));
    });

    // Confirm Delete Action
    $(document).on('click', '#confirm-delete-advisory-btn', function (e) {
        e.preventDefault();
        if (!advisoryToDeleteId) return;

        const $btn = $(this);
        $btn.prop('disabled', true).addClass('opacity-50');

        $.ajax({
            url: `/api/advisories/${advisoryToDeleteId}`,
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $csrfToken,
                'Accept': 'application/json',
            },
            success: function (res) {
                Toast.success(res.message || 'Advisory deleted permanently.');
                $('#delete-advisory-modal').addClass('hidden').removeClass('flex show');
                $('body').css('overflow', '');
                setTimeout(() => window.location.reload(), 300);
            },
            error: function () {
                $btn.prop('disabled', false).removeClass('opacity-50');
                Toast.error('Failed to delete advisory notice.');
            },
        });
    });
}
