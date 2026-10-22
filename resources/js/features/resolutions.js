/**
 * Board Resolutions & Governance State Management & Interactions
 * Barangay Bagong Nayon 1 HOA Service Portal
 */

import { Toast } from '../core/toast';

/**
 * Administrative Board Resolutions Management Interactions
 * Handles resolution drafting, editing, details viewing, status transitions, and deletions.
 */
export function initResolutionManagement() {
    const $module = $('[data-resolutions-module]');
    const $tableWrapper = $('[data-resolution-table-wrapper]');

    if (!$module.length && !$tableWrapper.length) {
        return;
    }

    const $csrfToken = $('meta[name="csrf-token"]').attr('content') || '';

    // Create Board Resolution Form Submission
    $(document).on('submit', '#create-resolution-form', function (e) {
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
                Toast.success(res.message || 'Board resolution recorded successfully.');
                $('#create-resolution-modal').addClass('hidden').removeClass('flex show');
                $('body').css('overflow', '');
                setTimeout(() => window.location.reload(), 300);
            },
            error: function (xhr) {
                $submitBtn.prop('disabled', false).removeClass('opacity-50').html(originalBtnHtml);
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    const firstError = Object.values(xhr.responseJSON.errors)[0][0];
                    Toast.error(firstError);
                } else {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message)
                        ? xhr.responseJSON.message
                        : 'Failed to record resolution. Please check your inputs.';
                    Toast.error(msg);
                }
            },
        });
    });

    // View Resolution Details Modal Population
    $(document).on('click', '[data-action="view-resolution"]', function (e) {
        e.preventDefault();
        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        const number = $btn.data('number') || '';
        const title = $btn.data('title') || '';
        const year = $btn.data('year') || '';
        const category = $btn.data('category') || 'policy';
        const categoryLabel = $btn.data('categoryLabel') || 'Policy & House Rules';
        const summary = $btn.data('summary') || '';
        const content = $btn.data('content') || '';
        const status = $btn.data('status') || 'approved';
        const statusLabel = $btn.data('statusLabel') || 'Approved & Enacted';
        const meetingTypeLabel = $btn.data('meetingTypeLabel') || 'Regular Board Meeting';
        const votingResult = $btn.data('votingResult') || 'N/A';
        const signatories = $btn.data('signatories') || 'HOA Board of Directors';
        const adoptedDate = $btn.data('adoptedDate') || 'Not Yet Adopted';
        const effectiveDate = $btn.data('effectiveDate') || 'Immediate';
        const author = $btn.data('author') || 'Board Secretariat';

        $('[data-view-number]').text(number);
        $('[data-view-title]').text(title);
        $('[data-view-year]').text(year);
        $('[data-view-meeting-type]').text(meetingTypeLabel);
        $('[data-view-adopted-date]').text(adoptedDate);
        $('[data-view-effective-date]').text(effectiveDate);
        $('[data-view-voting-result]').text(votingResult);
        $('[data-view-signatories]').text(signatories);
        $('[data-view-summary]').text(summary);
        $('[data-view-content]').html(content);
        $('[data-view-author]').text(author);

        // Classification badge style
        const $catBadge = $('[data-view-category]');
        $catBadge.text(categoryLabel).attr('class', 'text-xs font-semibold px-2.5 py-0.5 rounded-full ');
        if (category === 'policy') {
            $catBadge.addClass('bg-emerald-50 text-emerald-700 border border-emerald-200');
        } else if (category === 'finance') {
            $catBadge.addClass('bg-blue-50 text-blue-700 border border-blue-200');
        } else if (category === 'infrastructure') {
            $catBadge.addClass('bg-amber-50 text-amber-700 border border-amber-200');
        } else if (category === 'administrative') {
            $catBadge.addClass('bg-purple-50 text-purple-700 border border-purple-200');
        } else {
            $catBadge.addClass('bg-slate-100 text-slate-700 border border-slate-200');
        }

        // Status badge style
        const $statusBadgeContainer = $('[data-view-status-badge]');
        $('[data-view-status-text]').text(statusLabel);
        if (status === 'approved') {
            $statusBadgeContainer.html(`
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>${statusLabel}</span>
                </span>
            `);
        } else if (status === 'draft') {
            $statusBadgeContainer.html(`
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span>${statusLabel}</span>
                </span>
            `);
        } else if (status === 'repealed') {
            $statusBadgeContainer.html(`
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    <span>${statusLabel}</span>
                </span>
            `);
        } else {
            $statusBadgeContainer.html(`
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                    <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                    <span>${statusLabel}</span>
                </span>
            `);
        }
    });

    // Edit Resolution Modal Population
    $(document).on('click', '[data-action="edit-resolution"]', function (e) {
        e.preventDefault();
        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        const id = $btn.data('id');
        const number = $btn.data('number') || '';
        const title = $btn.data('title') || '';
        const year = $btn.data('year') || '';
        const category = $btn.data('category') || 'policy';
        const meetingType = $btn.data('meetingType') || 'regular_board';
        const status = $btn.data('status') || 'approved';
        const votingResult = $btn.data('votingResult') || '';
        const signatories = $btn.data('signatories') || '';
        const adoptedAt = $btn.data('adoptedAt') || '';
        const effectiveDate = $btn.data('effectiveDate') || '';
        const summary = $btn.data('summary') || '';
        const content = $btn.data('content') || '';

        $('#edit_resolution_id').val(id);
        $('#edit-resolution-form').attr('action', `/api/resolutions/${id}`);

        $('#edit_resolution_title').val(title);
        $('#edit_resolution_number').val(number);
        $('#edit_resolution_year').val(year);
        $('#edit_resolution_category').val(category).trigger('change');
        $('#edit_resolution_meeting_type').val(meetingType).trigger('change');
        $('#edit_resolution_status').val(status).trigger('change');
        $('#edit_resolution_voting_result').val(votingResult);
        $('#edit_resolution_signatories').val(signatories);
        $('#edit_resolution_adopted_at').val(adoptedAt);
        $('#edit_resolution_effective_date').val(effectiveDate);
        $('#edit_resolution_summary').val(summary);
        $('#edit_resolution_content').val(content);
    });

    // Edit Resolution Form Submission
    $(document).on('submit', '#edit-resolution-form', function (e) {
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
                Toast.success(res.message || 'Board resolution updated successfully.');
                $('#edit-resolution-modal').addClass('hidden').removeClass('flex show');
                $('body').css('overflow', '');
                setTimeout(() => window.location.reload(), 300);
            },
            error: function (xhr) {
                $submitBtn.prop('disabled', false).removeClass('opacity-50').html(originalBtnHtml);
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    const firstError = Object.values(xhr.responseJSON.errors)[0][0];
                    Toast.error(firstError);
                } else {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message)
                        ? xhr.responseJSON.message
                        : 'Failed to update resolution. Please check your inputs.';
                    Toast.error(msg);
                }
            },
        });
    });

    // Quick Status Transition Actions (e.g. Approve or Repeal)
    $(document).on('click', '[data-action="set-status"]', function (e) {
        e.preventDefault();
        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        const id = $btn.data('id');
        const newStatus = $btn.data('status');
        const number = $btn.data('number');

        $.ajax({
            url: `/api/resolutions/${id}/status`,
            method: 'PATCH',
            data: {
                status: newStatus,
            },
            headers: {
                'X-CSRF-TOKEN': $csrfToken,
                'Accept': 'application/json',
            },
            success: function (res) {
                Toast.success(res.message || `Resolution ${number} updated to ${newStatus}.`);
                setTimeout(() => window.location.reload(), 300);
            },
            error: function (xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message)
                    ? xhr.responseJSON.message
                    : 'Failed to update resolution status.';
                Toast.error(msg);
            },
        });
    });

    // Delete Resolution Preparation & Confirmation
    let deleteTargetId = null;

    $(document).on('click', '[data-action="delete-resolution"]', function (e) {
        e.preventDefault();
        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        deleteTargetId = $btn.data('id');
        const number = $btn.data('number');
        const title = $btn.data('title');

        $('#delete_resolution_number').text(number);
        $('#delete_resolution_title').text(title);
    });

    $(document).on('click', '#confirm-delete-resolution-btn', function (e) {
        e.preventDefault();
        if (!deleteTargetId) return;

        const $btn = $(this);
        const originalHtml = $btn.html();
        $btn.prop('disabled', true).addClass('opacity-50');

        $.ajax({
            url: `/api/resolutions/${deleteTargetId}`,
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $csrfToken,
                'Accept': 'application/json',
            },
            success: function (res) {
                Toast.success(res.message || 'Board resolution deleted successfully.');
                $('#delete-resolution-modal').addClass('hidden').removeClass('flex show');
                $('body').css('overflow', '');
                setTimeout(() => window.location.reload(), 300);
            },
            error: function (xhr) {
                $btn.prop('disabled', false).removeClass('opacity-50').html(originalHtml);
                const msg = (xhr.responseJSON && xhr.responseJSON.message)
                    ? xhr.responseJSON.message
                    : 'Failed to delete resolution.';
                Toast.error(msg);
            },
        });
    });
}
