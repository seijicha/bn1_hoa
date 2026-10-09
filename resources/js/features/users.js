/**
 * User Management Module Interactions, Modals & AJAX State Management
 * Barangay Bagong Nayon 1 HOA Service Portal
 */

import { Toast } from '../core/toast';

export function initUserManagement() {
    const $csrfToken = $('meta[name="csrf-token"]').attr('content');

    // Role change conditional address display in Create / Edit forms
    function toggleResidentFields(type, roleVal) {
        const $fields = $(`[data-resident-fields="${type}"]`);
        if (roleVal === 'resident') {
            $fields.slideDown(150);
        } else {
            $fields.slideUp(150);
        }
    }

    $(document).on('change', '[data-role-selector="create"]', function() {
        toggleResidentFields('create', $(this).val());
    });

    $(document).on('change', '[data-role-selector="edit"]', function() {
        toggleResidentFields('edit', $(this).val());
    });

    // Handle Create User modal trigger
    $(document).on('click', '[data-modal-target="#create-user-modal"], [data-create-user]', function() {
        $('[data-dropdown-menu]').addClass('hidden');
        $('#create_password').val('');
        $('#create_password_confirmation').val('');
        const role = $('#create_role').val() || 'resident';
        toggleResidentFields('create', role);
    });

    // =========================================================================
    // 1. Populate & Open View User Modal (Client-Side State)
    // =========================================================================
    $(document).on('click', '[data-view-user]', function(e) {
        e.preventDefault();
        e.stopPropagation();

        // Close any open dropdowns
        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        const isActive = $btn.attr('data-user-active') === '1' || $btn.data('user-active') == '1';

        $('#view-user-avatar').text($btn.attr('data-user-avatar') || $btn.data('user-avatar') || 'U');
        $('#view-user-name').text($btn.attr('data-user-name') || $btn.data('user-name') || 'User');
        
        const username = $btn.attr('data-user-username') || $btn.data('user-username');
        $('#view-user-username').text(username ? '@' + username : 'No username');
        
        $('#view-user-email').text($btn.attr('data-user-email') || $btn.data('user-email') || 'N/A');
        $('#view-user-mobile').text($btn.attr('data-user-phone') || $btn.data('user-phone') || 'N/A');
        $('#view-user-role').text($btn.attr('data-user-role') || $btn.data('user-role') || 'Resident');
        $('#view-user-id').text('#' + ($btn.attr('data-user-id') || $btn.data('user-id') || '0'));
        $('#view-user-last-login').text($btn.attr('data-user-last-login') || $btn.data('user-last-login') || 'Never logged in');
        $('#view-user-residency').text($btn.attr('data-user-residency') || $btn.data('user-residency') || 'Homeowner');
        $('#view-user-house').text($btn.attr('data-user-house') || $btn.data('user-house') || 'N/A');
        $('#view-user-street').text($btn.attr('data-user-street') || $btn.data('user-street') || 'N/A');

        const $statusWrapper = $('#view-user-status-wrapper');
        const $statusText = $('#view-user-status-text');
        if (isActive) {
            $statusWrapper.removeClass('text-slate-500').addClass('text-emerald-700');
            $statusText.text('Active');
        } else {
            $statusWrapper.removeClass('text-emerald-700').addClass('text-slate-500');
            $statusText.text('Suspended');
        }

        $('#view-user-modal').removeClass('hidden').addClass('flex show');
        $('body').css('overflow', 'hidden');
    });

    // =========================================================================
    // 2. Populate & Open Edit User Modal
    // =========================================================================
    $(document).on('click', '[data-edit-user]', function(e) {
        e.preventDefault();
        e.stopPropagation();

        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        const userId = $btn.attr('data-user-id') || $btn.data('user-id');
        const updateUrl = $btn.attr('data-update-url') || $btn.data('update-url');
        const role = $btn.attr('data-user-role') || $btn.data('user-role');

        const $form = $('#edit-user-form');
        $form.attr('action', updateUrl);
        $form.data('user-id', userId);
        $('#edit_name').val($btn.attr('data-user-name') || $btn.data('user-name'));
        $('#edit_username').val($btn.attr('data-user-username') || $btn.data('user-username'));
        $('#edit_email').val($btn.attr('data-user-email') || $btn.data('user-email'));
        $('#edit_mobile').val($btn.attr('data-user-phone') || $btn.data('user-phone'));
        $('#edit_role').val(role).trigger('change');
        $('#edit_residency_type').val($btn.attr('data-user-residency') || $btn.data('user-residency') || 'homeowner').trigger('change');
        $('#edit_house_no').val($btn.attr('data-user-house') || $btn.data('user-house'));
        $('#edit_street_name').val($btn.attr('data-user-street') || $btn.data('user-street'));
        $('#edit_is_active').prop('checked', ($btn.attr('data-user-active') == '1' || $btn.data('user-active') == '1'));
        $('#edit_password').val('');
        $('#edit_password_confirmation').val('');

        toggleResidentFields('edit', role);

        $('#edit-user-modal').removeClass('hidden').addClass('flex show');
        $('body').css('overflow', 'hidden');
    });

    // =========================================================================
    // 3. AJAX Edit User Submission
    // =========================================================================
    $(document).on('submit', '#edit-user-form', function(e) {
        e.preventDefault();
        const $form = $(this);
        const actionUrl = $form.attr('action');
        const userId = $form.data('user-id');
        const $submitBtn = $form.find('button[type="submit"]');
        const originalBtnHtml = $submitBtn.html();

        $submitBtn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed');

        $.ajax({
            url: actionUrl,
            method: 'PUT',
            data: $form.serialize(),
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': $csrfToken
            },
            success: function(response) {
                Toast.success(response.message || 'User account updated successfully.', 'User Updated');

                // Close modal
                $('#edit-user-modal').addClass('hidden').removeClass('flex show');
                $('body').css('overflow', '');

                const user = response.user;
                if (user) {
                    const $row = $(`[data-user-row="${user.id || userId}"]`);
                    if ($row.length) {
                        $row.find('[data-user-row-name]').text(user.name);
                        $row.find('[data-user-row-email]').text(user.email);
                        $row.find('[data-user-row-role]').text(user.role);

                        // Update buttons dataset
                        const $viewBtn = $row.find('[data-view-user]');
                        const $editBtn = $row.find('[data-edit-user]');

                        [$viewBtn, $editBtn].forEach($btn => {
                            $btn.attr('data-user-name', user.name);
                            $btn.attr('data-user-username', user.username || '');
                            $btn.attr('data-user-email', user.email);
                            $btn.attr('data-user-phone', user.mobile_number || '');
                            $btn.attr('data-user-role', user.role);
                            $btn.attr('data-user-residency', user.residency_type || 'Homeowner');
                            $btn.attr('data-user-house', user.house_no || '');
                            $btn.attr('data-user-street', user.street_name || '');
                            $btn.attr('data-user-active', user.is_active ? '1' : '0');
                        });
                    }
                }
            },
            error: function(xhr) {
                let errorMsg = 'Failed to update user account.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                Toast.error(errorMsg, 'Error');
            },
            complete: function() {
                $submitBtn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed').html(originalBtnHtml);
            }
        });
    });

    // =========================================================================
    // 4. AJAX Delete User
    // =========================================================================
    $(document).on('click', '[data-delete-user]', function(e) {
        e.preventDefault();
        e.stopPropagation();

        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        const deleteUrl = $btn.attr('data-delete-url') || $btn.data('delete-url');
        const userName = $btn.attr('data-user-name') || $btn.data('user-name');
        const userId = $btn.attr('data-user-id') || $btn.data('user-id');

        const $form = $('#delete-user-form');
        $form.attr('action', deleteUrl);
        $form.data('user-id', userId);
        $('#delete-target-user-name').text(userName);

        $('#delete-user-modal').removeClass('hidden').addClass('flex show');
        $('body').css('overflow', 'hidden');
    });

    $(document).on('submit', '#delete-user-form', function(e) {
        e.preventDefault();
        const $form = $(this);
        const actionUrl = $form.attr('action');
        const userId = $form.data('user-id');
        const $submitBtn = $form.find('button[type="submit"]');
        const originalBtnHtml = $submitBtn.html();

        $submitBtn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed');

        $.ajax({
            url: actionUrl,
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': $csrfToken
            },
            success: function(response) {
                Toast.success(response.message || 'User account deleted successfully.', 'User Deleted');

                $('#delete-user-modal').addClass('hidden').removeClass('flex show');
                $('body').css('overflow', '');

                // Remove table row with fade animation
                if (userId) {
                    $(`[data-user-row="${userId}"]`).fadeOut(200, function() {
                        $(this).remove();
                    });
                }
            },
            error: function(xhr) {
                let errorMsg = 'Failed to delete user account.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                Toast.error(errorMsg, 'Error');
            },
            complete: function() {
                $submitBtn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed').html(originalBtnHtml);
            }
        });
    });

    // =========================================================================
    // 5. AJAX Status Toggle (Active / Suspended)
    // =========================================================================
    $(document).on('submit', '[data-status-toggle-form]', function(e) {
        e.preventDefault();
        const $form = $(this);
        const actionUrl = $form.attr('action');
        const $button = $form.find('button[type="submit"], [data-status-toggle-btn]');

        $button.prop('disabled', true).addClass('opacity-50');

        $.ajax({
            url: actionUrl,
            method: 'PATCH',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': $csrfToken
            },
            success: function(response) {
                const isActive = Boolean(response.is_active);
                const statusText = isActive ? 'Active' : 'Suspended';
                Toast.success(response.message || `Account is now ${statusText}.`, 'Status Updated');

                const $row = $form.closest('tr');
                const $wrapper = $row.find('[data-user-status-wrapper]');
                const $dot = $row.find('[data-user-status-dot]');
                const $text = $row.find('[data-user-status-text]');

                if (isActive) {
                    $wrapper.removeClass('text-slate-500').addClass('text-emerald-700');
                    $dot.removeClass('bg-slate-400').addClass('bg-emerald-500');
                    $text.text('Active');
                    $button.find('svg, i').removeClass('text-slate-400').addClass('text-emerald-600');
                    $button.attr('title', 'Click to deactivate account');
                } else {
                    $wrapper.removeClass('text-emerald-700').addClass('text-slate-500');
                    $dot.removeClass('bg-emerald-500').addClass('bg-slate-400');
                    $text.text('Suspended');
                    $button.find('svg, i').removeClass('text-emerald-600').addClass('text-slate-400');
                    $button.attr('title', 'Click to activate account');
                }

                // Keep view and edit modals in sync
                $row.find('[data-view-user], [data-edit-user]').attr('data-user-active', isActive ? '1' : '0');
            },
            error: function(xhr) {
                let errorMsg = 'Failed to toggle account status.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                Toast.error(errorMsg, 'Error');
            },
            complete: function() {
                $button.prop('disabled', false).removeClass('opacity-50');
            }
        });
    });
}
