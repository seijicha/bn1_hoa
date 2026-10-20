/**
 * Account Verifications Module Interactions, Modals & AJAX State Management
 * Barangay Bagong Nayon 1 HOA Service Portal
 */

import { Toast } from '../core/toast';

export function initVerificationManagement() {
    const $csrfToken = $('meta[name="csrf-token"]').attr('content');

    // Preset dropdown auto-fill for rejection reason
    $(document).on('change', '#reject_reason_preset', function() {
        const val = $(this).val();
        if (val) {
            $('#reject_rejection_reason').val(val);
        }
    });

    // Handle View / Inspect Verification Dossier modal trigger
    $(document).on('click', '[data-action="view-verification"]', function(e) {
        e.preventDefault();
        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        const id = $btn.attr('data-verification-id') || $btn.data('verification-id');
        const name = $btn.attr('data-applicant-name') || $btn.data('applicant-name') || 'Applicant';
        const username = $btn.attr('data-applicant-username') || $btn.data('applicant-username') || '';
        const email = $btn.attr('data-applicant-email') || $btn.data('applicant-email') || '';
        const mobile = $btn.attr('data-applicant-mobile') || $btn.data('applicant-mobile') || 'N/A';
        const residencyType = $btn.attr('data-applicant-type') || $btn.data('applicant-type') || 'homeowner';
        const residencyLabel = $btn.attr('data-applicant-type-label') || $btn.data('applicant-type-label') || 'Resident';
        const house = $btn.attr('data-applicant-house') || $btn.data('applicant-house') || 'N/A';
        const street = $btn.attr('data-applicant-street') || $btn.data('applicant-street') || 'N/A';
        const emergencyName = $btn.attr('data-applicant-emergency-name') || $btn.data('applicant-emergency-name') || 'None Declared';
        const emergencyPhone = $btn.attr('data-applicant-emergency-phone') || $btn.data('applicant-emergency-phone') || 'N/A';
        const moveIn = $btn.attr('data-applicant-move-in') || $btn.data('applicant-move-in') || 'N/A';
        const status = $btn.attr('data-verification-status') || $btn.data('verification-status') || 'pending';
        const statusLabel = $btn.attr('data-verification-status-label') || $btn.data('verification-status-label') || 'Pending Review';
        const docTypeLabel = $btn.attr('data-document-type-label') || $btn.data('document-type-label') || 'Proof of Residency Document';
        const hasDoc = ($btn.attr('data-has-document') || $btn.data('has-document')) == '1';
        const adminNotes = $btn.attr('data-admin-notes') || $btn.data('admin-notes') || '';
        const rejectionReason = $btn.attr('data-rejection-reason') || $btn.data('rejection-reason') || '';
        const reviewer = $btn.attr('data-reviewer-name') || $btn.data('reviewer-name') || 'Pending Review';
        const reviewedAt = $btn.attr('data-reviewed-at') || $btn.data('reviewed-at') || 'N/A';
        const submittedAt = $btn.attr('data-submitted-at') || $btn.data('submitted-at') || 'N/A';
        const initial = name ? name.charAt(0).toUpperCase() : '?';

        // Populate header
        $('#view-verification-avatar').text(initial);
        $('#view-verification-name').text(name);
        $('#view-verification-username').text('@' + username);
        $('#view-verification-email').text(email);
        $('#view-verification-mobile').text(mobile);

        // Status badge
        const $statusBadge = $('#view-verification-status-badge');
        $statusBadge.removeClass('bg-emerald-50 text-emerald-800 border-emerald-200 bg-red-50 text-red-800 border-red-200 bg-amber-50 text-amber-800 border-amber-200');
        if (status === 'approved') {
            $statusBadge.addClass('bg-emerald-50 text-emerald-800 border-emerald-200').text('Verified / Approved');
        } else if (status === 'rejected') {
            $statusBadge.addClass('bg-red-50 text-red-800 border-red-200').text('Rejected / Action Required');
        } else {
            $statusBadge.addClass('bg-amber-50 text-amber-800 border-amber-200').text('Pending Review');
        }

        // Residency & details
        $('#view-verification-residency').text(residencyLabel);
        $('#view-verification-house').text(house);
        $('#view-verification-street').text(street);
        $('#view-verification-move-in').text(moveIn);
        $('#view-verification-emergency-name').text(emergencyName);
        $('#view-verification-emergency-phone').text(emergencyPhone);

        // Ticket details
        $('#view-verification-id').text('#' + id);
        $('#view-verification-submitted-at').text(submittedAt);
        $('#view-verification-doc-type').text(docTypeLabel);
        $('#view-verification-reviewer').text(reviewer);
        $('#view-verification-reviewed-at').text(reviewedAt);

        // Document section
        if (hasDoc) {
            $('#view-verification-doc-present').removeClass('hidden');
            $('#view-verification-doc-missing').addClass('hidden');
            $('#view-verification-doc-name').text(docTypeLabel);
        } else {
            $('#view-verification-doc-present').addClass('hidden');
            $('#view-verification-doc-missing').removeClass('hidden');
        }

        // Rejection notes
        if (rejectionReason) {
            $('#view-verification-notes-box').removeClass('hidden');
            $('#view-verification-rejection-text').text(rejectionReason);
        } else {
            $('#view-verification-notes-box').addClass('hidden');
        }

        // Admin notes
        if (adminNotes) {
            $('#view-verification-admin-notes-box').removeClass('hidden');
            $('#view-verification-admin-notes-text').text(adminNotes);
        } else {
            $('#view-verification-admin-notes-box').addClass('hidden');
        }

        // Action buttons inside view modal
        const $approveBtn = $('#view-modal-approve-btn');
        const $rejectBtn = $('#view-modal-reject-btn');
        if (status === 'pending') {
            $approveBtn.removeClass('hidden').attr('data-verification-id', id).attr('data-applicant-name', name);
            $rejectBtn.removeClass('hidden').attr('data-verification-id', id).attr('data-applicant-name', name);
        } else {
            $approveBtn.addClass('hidden');
            $rejectBtn.addClass('hidden');
        }
    });

    // Handle Approve Verification modal trigger
    $(document).on('click', '[data-action="approve-verification"]', function(e) {
        e.preventDefault();
        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        const id = $btn.attr('data-verification-id') || $btn.data('verification-id');
        const name = $btn.attr('data-applicant-name') || $btn.data('applicant-name') || 'Resident';

        $('#approve-verification-id').val(id);
        $('#approve-verification-applicant-name').text(name);
        $('#approve_admin_notes').val('');

        // If triggered from inside view modal, close view modal
        $('#view-verification-modal').removeClass('flex show').addClass('hidden');
    });

    // Handle Reject Verification modal trigger
    $(document).on('click', '[data-action="reject-verification"]', function(e) {
        e.preventDefault();
        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        const id = $btn.attr('data-verification-id') || $btn.data('verification-id');
        const name = $btn.attr('data-applicant-name') || $btn.data('applicant-name') || 'Resident';

        $('#reject-verification-id').val(id);
        $('#reject-verification-applicant-name').text(name);
        $('#reject_reason_preset').val('');
        $('#reject_rejection_reason').val('');
        $('#reject_admin_notes').val('');

        // If triggered from inside view modal, close view modal
        $('#view-verification-modal').removeClass('flex show').addClass('hidden');
    });

    // Handle Delete Verification modal trigger
    $(document).on('click', '[data-action="delete-verification"]', function(e) {
        e.preventDefault();
        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        const id = $btn.attr('data-verification-id') || $btn.data('verification-id');
        const name = $btn.attr('data-applicant-name') || $btn.data('applicant-name') || 'Applicant';

        $('#delete-verification-id').val(id);
        $('#delete-verification-applicant-name').text(name);
    });

    // =========================================================================
    // AJAX Form Submissions
    // =========================================================================

    // Approve Verification Form Handler
    $('#approve-verification-form').on('submit', function(e) {
        e.preventDefault();
        const $form = $(this);
        const id = $('#approve-verification-id').val();
        const $submitBtn = $form.find('button[type="submit"]');

        $submitBtn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed');

        $.ajax({
            url: `/api/verifications/${id}/approve`,
            type: 'POST',
            data: {
                _token: $csrfToken,
                admin_notes: $('#approve_admin_notes').val(),
            },
            headers: {
                'X-CSRF-TOKEN': $csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            success: function(response) {
                $submitBtn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed');
                $('#approve-verification-modal').removeClass('flex show').addClass('hidden');
                $('body').css('overflow', '');

                Toast.success(response.message || 'Resident verification approved.', 'Account Verified');
                setTimeout(() => window.location.reload(), 600);
            },
            error: function(xhr) {
                $submitBtn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed');
                const errors = xhr.responseJSON?.errors;
                let msg = xhr.responseJSON?.message || 'Failed to approve verification.';
                if (errors) {
                    msg = Object.values(errors).flat().join('<br>');
                }
                Toast.error(msg, 'Approval Error');
            },
        });
    });

    // Reject Verification Form Handler
    $('#reject-verification-form').on('submit', function(e) {
        e.preventDefault();
        const $form = $(this);
        const id = $('#reject-verification-id').val();
        const $submitBtn = $form.find('button[type="submit"]');

        $submitBtn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed');

        $.ajax({
            url: `/api/verifications/${id}/reject`,
            type: 'POST',
            data: {
                _token: $csrfToken,
                rejection_reason: $('#reject_rejection_reason').val(),
                admin_notes: $('#reject_admin_notes').val(),
            },
            headers: {
                'X-CSRF-TOKEN': $csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            success: function(response) {
                $submitBtn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed');
                $('#reject-verification-modal').removeClass('flex show').addClass('hidden');
                $('body').css('overflow', '');

                Toast.success(response.message || 'Verification request has been declined.', 'Application Declined');
                setTimeout(() => window.location.reload(), 600);
            },
            error: function(xhr) {
                $submitBtn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed');
                const errors = xhr.responseJSON?.errors;
                let msg = xhr.responseJSON?.message || 'Failed to reject verification.';
                if (errors) {
                    msg = Object.values(errors).flat().join('<br>');
                }
                Toast.error(msg, 'Rejection Error');
            },
        });
    });

    // Delete Verification Form Handler
    $('#delete-verification-form').on('submit', function(e) {
        e.preventDefault();
        const $form = $(this);
        const id = $('#delete-verification-id').val();
        const $submitBtn = $form.find('button[type="submit"]');

        $submitBtn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed');

        $.ajax({
            url: `/api/verifications/${id}`,
            type: 'DELETE',
            data: {
                _token: $csrfToken,
            },
            headers: {
                'X-CSRF-TOKEN': $csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            success: function(response) {
                $submitBtn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed');
                $('#delete-verification-modal').removeClass('flex show').addClass('hidden');
                $('body').css('overflow', '');

                Toast.success(response.message || 'Verification ticket removed.', 'Ticket Deleted');
                setTimeout(() => window.location.reload(), 600);
            },
            error: function(xhr) {
                $submitBtn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed');
                const msg = xhr.responseJSON?.message || 'Failed to delete verification ticket.';
                Toast.error(msg, 'Error');
            },
        });
    });
}
