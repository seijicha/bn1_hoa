/**
 * User Management Module Interactions & Modals Linker
 */

export function initUserManagement() {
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

    // Populate View User Modal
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
        const $statusDot = $('#view-user-status-dot');
        const $statusText = $('#view-user-status-text');
        if (isActive) {
            $statusWrapper.removeClass('text-slate-500').addClass('text-emerald-700');
            $statusDot.removeClass('bg-slate-400').addClass('bg-emerald-500');
            $statusText.text('Active');
        } else {
            $statusWrapper.removeClass('text-emerald-700').addClass('text-slate-500');
            $statusDot.removeClass('bg-emerald-500').addClass('bg-slate-400');
            $statusText.text('Suspended');
        }

        $('#view-user-modal').removeClass('hidden').addClass('flex show');
        $('body').css('overflow', 'hidden');
    });

    // Populate Edit User Modal
    $(document).on('click', '[data-edit-user]', function(e) {
        e.preventDefault();
        e.stopPropagation();

        // Close any open dropdowns
        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        const updateUrl = $btn.attr('data-update-url') || $btn.data('update-url');
        const role = $btn.attr('data-user-role') || $btn.data('user-role');

        $('#edit-user-form').attr('action', updateUrl);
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

    // Populate Delete User Modal
    $(document).on('click', '[data-delete-user]', function(e) {
        e.preventDefault();
        e.stopPropagation();

        // Close any open dropdowns
        $('[data-dropdown-menu]').addClass('hidden');

        const $btn = $(this);
        const deleteUrl = $btn.attr('data-delete-url') || $btn.data('delete-url');
        const userName = $btn.attr('data-user-name') || $btn.data('user-name');

        $('#delete-user-form').attr('action', deleteUrl);
        $('#delete-target-user-name').text(userName);

        $('#delete-user-modal').removeClass('hidden').addClass('flex show');
        $('body').css('overflow', 'hidden');
    });
}
