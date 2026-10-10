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
        const normalized = (roleVal || '').toString().toLowerCase();
        if (normalized === 'resident') {
            $fields.removeClass('hidden').show();
        } else {
            $fields.hide();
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
        $('#create_name').val('');
        $('#create_username').val('');
        $('#create_email').val('');
        $('#create_mobile').val('');
        $('#create_password').val('');
        $('#create_password_confirmation').val('');
        $('#create_house_no').val('');
        $('#create_street_name').val('');
        $('#create_emergency_contact_name').val('');
        $('#create_emergency_contact_phone').val('');
        $('#create_move_in_date').val('');
        $('#create_is_active').prop('checked', true);

        const role = $('#create_role').val() || 'resident';
        toggleResidentFields('create', role);
    });

    // =========================================================================
    // 1. AJAX Create User Submission
    // =========================================================================
    $(document).on('submit', '#create-user-form', function(e) {
        e.preventDefault();
        const $form = $(this);
        const actionUrl = $form.attr('action');
        const $submitBtn = $form.find('button[type="submit"]');

        $submitBtn.prop('disabled', true).addClass('opacity-70');

        $.ajax({
            url: actionUrl,
            type: 'POST',
            data: $form.serialize(),
            headers: {
                'X-CSRF-TOKEN': $csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            success: function(response) {
                $('#create-user-modal').addClass('hidden').removeClass('flex show');
                $('body').css('overflow', '');
                $submitBtn.prop('disabled', false).removeClass('opacity-70');

                Toast.success(response.message || 'User account created successfully.', 'User Created');

                setTimeout(function() {
                    window.location.reload();
                }, 500);
            },
            error: function(xhr) {
                $submitBtn.prop('disabled', false).removeClass('opacity-70');
                const errors = xhr.responseJSON?.errors;
                let msg = xhr.responseJSON?.message || 'Failed to create user account.';
                if (errors) {
                    msg = Object.values(errors).flat().join('<br>');
                }
                Toast.error(msg, 'Error');
            }
        });
    });

    // =========================================================================
    // 2. Populate & Open View User Modal (Client-Side State)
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
        $('#view-user-role').text($btn.attr('data-user-role-label') || $btn.attr('data-user-role') || 'Resident');
        $('#view-user-id').text('#' + ($btn.attr('data-user-id') || $btn.data('user-id') || '0'));
        $('#view-user-last-login').text($btn.attr('data-user-last-login') || $btn.data('user-last-login') || 'Never logged in');
        $('#view-user-residency').text($btn.attr('data-user-residency-label') || $btn.attr('data-user-residency') || 'Homeowner');
        $('#view-user-house').text($btn.attr('data-user-house') || $btn.data('user-house') || 'N/A');
        $('#view-user-street').text($btn.attr('data-user-street') || $btn.data('user-street') || 'N/A');
        $('#view-user-emergency-name').text($btn.attr('data-user-emergency-name') || $btn.data('user-emergency-name') || 'N/A');
        $('#view-user-emergency-phone').text($btn.attr('data-user-emergency-phone') || $btn.data('user-emergency-phone') || 'N/A');
        $('#view-user-move-in-date').text($btn.attr('data-user-move-in-display') || $btn.data('user-move-in-display') || 'N/A');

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
    // 3. Populate & Open Edit User Modal
    // =========================================================================
    $(document).on('click', '[data-edit-user]', function(e) {
        e.preventDefault();
        e.stopPropagation();

        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        const userId = $btn.attr('data-user-id') || $btn.data('user-id');
        const updateUrl = $btn.attr('data-update-url') || $btn.data('update-url') || ('/api/users/' + userId);
        const rawRole = $btn.attr('data-user-role') || $btn.data('user-role') || 'resident';
        const role = rawRole.toString().toLowerCase();
        const rawResidency = $btn.attr('data-user-residency') || $btn.data('user-residency') || 'homeowner';
        const residency = rawResidency.toString().toLowerCase();

        const $form = $('#edit-user-form');
        $form.attr('action', updateUrl);
        $form.data('user-id', userId);
        $('#edit_name').val($btn.attr('data-user-name') || $btn.data('user-name') || '');
        $('#edit_username').val($btn.attr('data-user-username') || $btn.data('user-username') || '');
        $('#edit_email').val($btn.attr('data-user-email') || $btn.data('user-email') || '');
        $('#edit_mobile').val($btn.attr('data-user-phone') || $btn.data('user-phone') || '');
        $('#edit_role').val(role).trigger('change');
        $('#edit_residency_type').val(residency).trigger('change');
        $('#edit_house_no').val($btn.attr('data-user-house') || $btn.data('user-house') || '');
        $('#edit_street_name').val($btn.attr('data-user-street') || $btn.data('user-street') || '');
        $('#edit_emergency_contact_name').val($btn.attr('data-user-emergency-name') || $btn.data('user-emergency-name') || '');
        $('#edit_emergency_contact_phone').val($btn.attr('data-user-emergency-phone') || $btn.data('user-emergency-phone') || '');
        $('#edit_move_in_date').val($btn.attr('data-user-move-in-date') || $btn.data('user-move-in-date') || '');
        $('#edit_is_active').prop('checked', $btn.attr('data-user-active') === '1');
        $('#edit_password').val('');
        $('#edit_password_confirmation').val('');

        toggleResidentFields('edit', role);

        $('#edit-user-modal').removeClass('hidden').addClass('flex show');
        $('body').css('overflow', 'hidden');
    });

    // =========================================================================
    // 4. AJAX Edit User Submission
    // =========================================================================
    $(document).on('submit', '#edit-user-form', function(e) {
        e.preventDefault();
        const $form = $(this);
        const actionUrl = $form.attr('action');
        const userId = $form.data('user-id');
        const $submitBtn = $form.find('button[type="submit"]');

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
                $('#edit-user-modal').addClass('hidden').removeClass('flex show');
                $('body').css('overflow', '');
                $submitBtn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed');

                const user = response.user;
                if (user) {
                    const targetId = user.id || userId;
                    const $row = $(`[data-user-row="${targetId}"]`);
                    if ($row.length) {
                        const initial = user.name ? user.name.charAt(0).toUpperCase() : 'U';
                        $row.find('.w-10.h-10').text(initial);

                        const $nameBtn = $row.find('[data-user-name-display]');
                        $nameBtn.text(user.name);

                        const $infoBlock = $nameBtn.closest('.flex-col');
                        if (user.username) {
                            $infoBlock.find('.font-medium').text('@' + user.username);
                        }
                        $infoBlock.find('.truncate').text(user.email);

                        if (user.mobile_number) {
                            $infoBlock.find('.font-mono').text(user.mobile_number);
                        }

                        // Role
                        $row.find('td:nth-child(2) span').text(user.role_label || user.role);

                        // Location
                        if (user.role === 'resident' && (user.house_no || user.street_name)) {
                            $row.find('td:nth-child(3)').html(`
                                <div class="font-medium text-slate-800">${user.house_no ? 'House #' + user.house_no + ', ' : ''}${user.street_name || ''}</div>
                                <span class="text-slate-400 text-xs">Brgy. Bagong Nayon 1</span>
                            `);
                        }

                        // Status
                        const $dot = $row.find('[data-user-status-dot]');
                        const $text = $row.find('[data-user-status-text]');
                        const $statusWrapper = $row.find('[data-user-status-wrapper]');
                        const $button = $row.find('[data-user-status-toggle-btn]');

                        if (user.is_active) {
                            $statusWrapper.removeClass('text-slate-500').addClass('text-emerald-700');
                            $dot.removeClass('bg-slate-400').addClass('bg-emerald-500');
                            $text.text('Active');
                            $button.find('svg, i').removeClass('text-slate-400').addClass('text-emerald-600');
                            $button.attr('title', 'Click to deactivate account');
                        } else {
                            $statusWrapper.removeClass('text-emerald-700').addClass('text-slate-500');
                            $dot.removeClass('bg-emerald-500').addClass('bg-slate-400');
                            $text.text('Suspended');
                            $button.find('svg, i').removeClass('text-emerald-600').addClass('text-slate-400');
                            $button.attr('title', 'Click to activate account');
                        }

                        // Action datasets
                        const $viewBtns = $row.find('[data-view-user]');
                        const $editBtns = $row.find('[data-edit-user]');

                        $viewBtns.add($editBtns).each(function() {
                            const $b = $(this);
                            $b.attr('data-user-name', user.name).data('user-name', user.name);
                            $b.attr('data-user-username', user.username || '').data('user-username', user.username || '');
                            $b.attr('data-user-email', user.email).data('user-email', user.email);
                            $b.attr('data-user-phone', user.mobile_number || '').data('user-phone', user.mobile_number || '');
                            $b.attr('data-user-role', user.role).data('user-role', user.role);
                            $b.attr('data-user-role-label', user.role_label || user.role).data('user-role-label', user.role_label || user.role);
                            $b.attr('data-user-residency', user.residency_type || 'homeowner').data('user-residency', user.residency_type || 'homeowner');
                            $b.attr('data-user-residency-label', user.residency_type_label || 'Homeowner').data('user-residency-label', user.residency_type_label || 'Homeowner');
                            $b.attr('data-user-house', user.house_no || '').data('user-house', user.house_no || '');
                            $b.attr('data-user-street', user.street_name || '').data('user-street', user.street_name || '');
                            $b.attr('data-user-emergency-name', user.emergency_contact_name || '').data('user-emergency-name', user.emergency_contact_name || '');
                            $b.attr('data-user-emergency-phone', user.emergency_contact_phone || '').data('user-emergency-phone', user.emergency_contact_phone || '');
                            $b.attr('data-user-move-in-date', user.move_in_date || '').data('user-move-in-date', user.move_in_date || '');
                            $b.attr('data-user-move-in-display', user.move_in_date || 'N/A').data('user-move-in-display', user.move_in_date || 'N/A');
                            $b.attr('data-user-active', user.is_active ? '1' : '0').data('user-active', user.is_active ? '1' : '0');
                            $b.attr('data-user-avatar', initial).data('user-avatar', initial);
                        });
                    }
                }

                Toast.success(response.message || 'User account updated successfully.', 'User Updated');
            },
            error: function(xhr) {
                $submitBtn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed');
                const errors = xhr.responseJSON?.errors;
                let msg = xhr.responseJSON?.message || 'Failed to update user account.';
                if (errors) {
                    msg = Object.values(errors).flat().join('<br>');
                }
                Toast.error(msg, 'Error');
            }
        });
    });

    // =========================================================================
    // 5. AJAX Delete User
    // =========================================================================
    $(document).on('click', '[data-delete-user]', function(e) {
        e.preventDefault();
        e.stopPropagation();

        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        const deleteUrl = $btn.attr('data-delete-url') || $btn.data('delete-url');
        const userName = $btn.attr('data-user-name') || $btn.data('user-name') || 'User';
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
        const $submitBtn = $form.find('button[type="submit"]');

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
                $submitBtn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed');

                setTimeout(function() {
                    window.location.reload();
                }, 500);
            },
            error: function(xhr) {
                $submitBtn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed');
                const errors = xhr.responseJSON?.errors;
                let msg = xhr.responseJSON?.message || 'Failed to delete user account.';
                if (errors) {
                    msg = Object.values(errors).flat().join('<br>');
                }
                Toast.error(msg, 'Error');
            }
        });
    });

    // =========================================================================
    // 6. AJAX Status Toggle (Active / Suspended)
    // =========================================================================
    $(document).on('submit', '[data-user-status-toggle-form]', function(e) {
        e.preventDefault();
        const $form = $(this);
        const actionUrl = $form.attr('action');
        const $button = $form.find('button[type="submit"], [data-user-status-toggle-btn]');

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
                $row.find('[data-view-user], [data-edit-user]')
                    .attr('data-user-active', isActive ? '1' : '0')
                    .data('user-active', isActive ? '1' : '0');
            },
            error: function(xhr) {
                const errors = xhr.responseJSON?.errors;
                let msg = xhr.responseJSON?.message || 'Failed to toggle account status.';
                if (errors) {
                    msg = Object.values(errors).flat().join('<br>');
                }
                Toast.error(msg, 'Error');
            },
            complete: function() {
                $button.prop('disabled', false).removeClass('opacity-50');
            }
        });
    });
}
