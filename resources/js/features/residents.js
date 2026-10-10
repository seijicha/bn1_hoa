/**
 * Homeowners & Tenants Module Interactions, Modals & AJAX State Management
 * Barangay Bagong Nayon 1 HOA Service Portal
 */

import { Toast } from '../core/toast';

export function initResidentManagement() {
    const $csrfToken = $('meta[name="csrf-token"]').attr('content');

    function closeDropdowns() {
        $('[data-dropdown-menu]').addClass('hidden');
    }

    // =========================================================================
    // 1. Populate & Open View Resident Modal
    // =========================================================================
    $(document).on('click', '[data-action="view-resident"]', function (e) {
        e.preventDefault();
        e.stopPropagation();
        closeDropdowns();

        const $btn = $(this);
        const name = $btn.attr('data-resident-name') || $btn.data('resident-name') || 'Resident';
        const typeLabel = $btn.attr('data-resident-type-label') || $btn.data('resident-type-label') || 'Resident';
        const typeRaw = $btn.attr('data-resident-type') || $btn.data('resident-type') || 'homeowner';
        const isActive = $btn.attr('data-resident-active') === '1' || $btn.data('resident-active') == '1';
        const isVerified = $btn.attr('data-resident-verified') === '1' || $btn.data('resident-verified') == '1';

        $('#view-resident-avatar').text($btn.attr('data-resident-avatar') || $btn.data('resident-avatar') || 'R');
        $('#view-resident-name').text(name);

        const username = $btn.attr('data-resident-username') || $btn.data('resident-username');
        $('#view-resident-username').text(username ? '@' + username : 'No username');

        $('#view-resident-email').text($btn.attr('data-resident-email') || $btn.data('resident-email') || 'N/A');
        $('#view-resident-mobile').text($btn.attr('data-resident-mobile') || $btn.data('resident-mobile') || 'N/A');

        // Status Badge / Text
        const $statusWrapper = $('#view-resident-status-wrapper');
        const $statusText = $('#view-resident-status-text');
        if (isActive) {
            $statusWrapper.removeClass('text-slate-500').addClass('text-emerald-700');
            $statusText.text(isVerified ? 'Active (Verified)' : 'Active');
        } else {
            $statusWrapper.removeClass('text-emerald-700').addClass('text-slate-500');
            $statusText.text('Suspended');
        }

        // Account & Role Details
        $('#view-resident-role').text('Resident');
        $('#view-resident-id').text('#' + ($btn.attr('data-resident-id') || $btn.data('resident-id') || '0'));
        $('#view-resident-created-at').text($btn.attr('data-resident-created') || $btn.data('resident-created') || 'N/A');

        // Residence & Household Details
        $('#view-resident-residency').text(typeLabel);
        $('#view-resident-house').text($btn.attr('data-resident-house') || $btn.data('resident-house') || 'N/A');
        $('#view-resident-street').text($btn.attr('data-resident-street') || $btn.data('resident-street') || 'N/A');
        $('#view-resident-emergency-name').text($btn.attr('data-resident-emergency-name') || $btn.data('resident-emergency-name') || 'N/A');
        $('#view-resident-emergency-phone').text($btn.attr('data-resident-emergency-phone') || $btn.data('resident-emergency-phone') || 'N/A');
        $('#view-resident-move-in-date').text($btn.attr('data-resident-move-in') || $btn.data('resident-move-in') || 'N/A');

        // Open Modal
        $('#view-resident-modal').removeClass('hidden').addClass('flex show');
        $('body').css('overflow', 'hidden');
    });

    // =========================================================================
    // 2. Populate & Open Edit Resident Modal
    // =========================================================================
    $(document).on('click', '[data-action="edit-resident"]', function (e) {
        e.preventDefault();
        e.stopPropagation();
        closeDropdowns();

        const $btn = $(this);
        const residentId = $btn.attr('data-resident-id') || $btn.data('resident-id');
        const updateUrl = '/api/residents/' + residentId;

        const $form = $('#edit-resident-form');
        $form.attr('action', updateUrl);
        $form.data('resident-id', residentId);

        $('#edit_resident_name').val($btn.attr('data-resident-name') || $btn.data('resident-name') || '');
        $('#edit_resident_email').val($btn.attr('data-resident-email') || $btn.data('resident-email') || '');
        $('#edit_resident_mobile').val($btn.attr('data-resident-mobile') || $btn.data('resident-mobile') || '');
        $('#edit_resident_username').val($btn.attr('data-resident-username') || $btn.data('resident-username') || '');
        $('#edit_residency_type').val($btn.attr('data-resident-type') || $btn.data('resident-type') || 'homeowner').trigger('change');
        $('#edit_resident_house_no').val($btn.attr('data-resident-house') || $btn.data('resident-house') || '');
        $('#edit_resident_street_name').val($btn.attr('data-resident-street') || $btn.data('resident-street') || '').trigger('change');
        $('#edit_resident_emergency_name').val($btn.attr('data-resident-emergency-name') || $btn.data('resident-emergency-name') || '');
        $('#edit_resident_emergency_phone').val($btn.attr('data-resident-emergency-phone') || $btn.data('resident-emergency-phone') || '');
        $('#edit_resident_move_in_date').val($btn.attr('data-resident-move-in-raw') || $btn.data('resident-move-in-raw') || '');
        $('#edit_resident_password').val('');

        const isActive = $btn.attr('data-resident-active') === '1';
        const isVerified = $btn.attr('data-resident-verified') === '1';
        $('#edit_resident_is_active').prop('checked', isActive);
        $('#edit_resident_is_verified').prop('checked', isVerified);

        $('#edit-resident-modal').removeClass('hidden').addClass('flex show');
        $('body').css('overflow', 'hidden');
    });

    // =========================================================================
    // 3. Populate & Open Delete Resident Modal
    // =========================================================================
    $(document).on('click', '[data-action="delete-resident"]', function (e) {
        e.preventDefault();
        e.stopPropagation();
        closeDropdowns();

        const $btn = $(this);
        const residentId = $btn.attr('data-resident-id') || $btn.data('resident-id');
        const residentName = $btn.attr('data-resident-name') || $btn.data('resident-name') || 'Resident';

        $('#delete-resident-form').attr('action', '/api/residents/' + residentId);
        $('#delete-target-resident-name').text(residentName);

        $('#delete-resident-modal').removeClass('hidden').addClass('flex show');
        $('body').css('overflow', 'hidden');
    });

    // =========================================================================
    // 4. AJAX Edit Resident Form Submission
    // =========================================================================
    $(document).on('submit', '#edit-resident-form', function (e) {
        e.preventDefault();
        const $form = $(this);
        const actionUrl = $form.attr('action');
        const residentId = $form.data('resident-id');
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
            success: function (response) {
                $('#edit-resident-modal').addClass('hidden').removeClass('flex show');
                $('body').css('overflow', '');
                $submitBtn.prop('disabled', false).removeClass('opacity-70');

                const resident = response.resident;
                if (resident) {
                    const targetId = resident.id || residentId;
                    const $row = $(`[data-resident-row="${targetId}"]`);
                    if ($row.length) {
                        const initial = resident.name ? resident.name.charAt(0).toUpperCase() : 'R';
                        $row.find('.w-10.h-10').text(initial);

                        const $nameBtn = $row.find('[data-resident-name-display]');
                        $nameBtn.text(resident.name);

                        const $infoBlock = $nameBtn.closest('.flex-col');
                        if (resident.username) {
                            $infoBlock.find('.font-medium').text('@' + resident.username);
                        }
                        $infoBlock.find('.truncate').text(resident.email);

                        if (resident.mobile_number) {
                            $infoBlock.find('.font-mono').text(resident.mobile_number);
                        }

                        // Update Residency badge
                        const typeKey = resident.residency_type || 'homeowner';
                        const typeLabels = {
                            homeowner: 'Homeowner',
                            tenant: 'Tenant',
                            dependent: 'Dependent'
                        };
                        const $badgeWrapper = $row.find('td:nth-child(2)');
                        $badgeWrapper.find('span').text(typeLabels[typeKey] || 'Resident');

                        // Update Property / Address
                        $row.find('td:nth-child(3) .font-semibold').text(resident.house_no || 'Lot Unassigned');
                        $row.find('td:nth-child(3) .text-slate-500').text(resident.street_name || 'Bagong Nayon 1');

                        // Update Emergency Contact
                        if (resident.emergency_contact_name) {
                            $row.find('td:nth-child(4)').html(`
                                <div class="font-medium text-slate-800">${resident.emergency_contact_name}</div>
                                ${resident.emergency_contact_phone ? `<div class="text-slate-400 font-mono mt-0.5">${resident.emergency_contact_phone}</div>` : ''}
                            `);
                        }

                        // Update Status
                        const $dot = $row.find('[data-resident-status-dot]');
                        const $text = $row.find('[data-resident-status-text]');
                        const $statusWrapper = $row.find('[data-resident-status-wrapper]');
                        const $icon = $row.find('[data-resident-status-toggle-btn] svg, [data-resident-status-toggle-btn] i');

                        if (resident.is_active) {
                            $dot.removeClass('bg-slate-400').addClass('bg-emerald-500');
                            $text.text('Active');
                            $statusWrapper.removeClass('text-slate-500').addClass('text-emerald-700');
                            $icon.removeClass('text-slate-400').addClass('text-emerald-600');
                            $row.find('[data-resident-status-toggle-btn]').attr('title', 'Click to deactivate resident account');
                        } else {
                            $dot.removeClass('bg-emerald-500').addClass('bg-slate-400');
                            $text.text('Suspended');
                            $statusWrapper.removeClass('text-emerald-700').addClass('text-slate-500');
                            $icon.removeClass('text-emerald-600').addClass('text-slate-400');
                            $row.find('[data-resident-status-toggle-btn]').attr('title', 'Click to activate resident account');
                        }

                        // Update Verification Badge
                        const $verificationWrapper = $row.find('[data-resident-verification-wrapper]');
                        if ($verificationWrapper.length) {
                            if (resident.is_verified) {
                                $verificationWrapper.html(`
                                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-emerald-700" data-resident-verification-badge>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-circle inline-block shrink-0 align-middle text-emerald-600" data-icon="check-circle"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><path d="m9 11 3 3L22 4"></path></svg>
                                        Verified
                                    </span>
                                `);
                            } else {
                                $verificationWrapper.html(`
                                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-amber-700" data-resident-verification-badge>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock inline-block shrink-0 align-middle text-amber-600" data-icon="clock"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                        Unverified
                                    </span>
                                `);
                            }
                        }

                        // Update Action button datasets
                        $row.find('[data-action="view-resident"], [data-action="edit-resident"]').each(function () {
                            const $b = $(this);
                            $b.attr('data-resident-name', resident.name).data('resident-name', resident.name);
                            $b.attr('data-resident-username', resident.username || '').data('resident-username', resident.username || '');
                            $b.attr('data-resident-email', resident.email).data('resident-email', resident.email);
                            $b.attr('data-resident-mobile', resident.mobile_number || '').data('resident-mobile', resident.mobile_number || '');
                            $b.attr('data-resident-type', resident.residency_type).data('resident-type', resident.residency_type);
                            $b.attr('data-resident-type-label', typeLabels[typeKey] || 'Resident').data('resident-type-label', typeLabels[typeKey] || 'Resident');
                            $b.attr('data-resident-house', resident.house_no).data('resident-house', resident.house_no);
                            $b.attr('data-resident-street', resident.street_name).data('resident-street', resident.street_name);
                            $b.attr('data-resident-full-address', resident.full_address || '').data('resident-full-address', resident.full_address || '');
                            $b.attr('data-resident-emergency-name', resident.emergency_contact_name || '').data('resident-emergency-name', resident.emergency_contact_name || '');
                            $b.attr('data-resident-emergency-phone', resident.emergency_contact_phone || '').data('resident-emergency-phone', resident.emergency_contact_phone || '');
                            $b.attr('data-resident-move-in-raw', resident.move_in_date || '').data('resident-move-in-raw', resident.move_in_date || '');
                            $b.attr('data-resident-active', resident.is_active ? '1' : '0').data('resident-active', resident.is_active ? '1' : '0');
                            $b.attr('data-resident-verified', resident.is_verified ? '1' : '0').data('resident-verified', resident.is_verified ? '1' : '0');
                            $b.attr('data-resident-avatar', initial).data('resident-avatar', initial);
                        });
                    }
                }

                Toast.success(response.message || 'Resident updated successfully.', 'Resident Updated');
            },
            error: function (xhr) {
                $submitBtn.prop('disabled', false).removeClass('opacity-70');
                const errors = xhr.responseJSON?.errors;
                let msg = xhr.responseJSON?.message || 'Failed to update resident details.';
                if (errors) {
                    msg = Object.values(errors).flat().join('<br>');
                }
                Toast.error(msg, 'Error');
            }
        });
    });

    // Handle Create Resident modal trigger password resets
    $(document).on('click', '[data-modal-target="#create-resident-modal"]', function () {
        $('[data-dropdown-menu]').addClass('hidden');
        $('#create_resident_password').val('');
        $('#create_resident_password_confirmation').val('');
    });

    // =========================================================================
    // 5. AJAX Create Resident Form Submission
    // =========================================================================
    $(document).on('submit', '#create-resident-form', function (e) {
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
            success: function (response) {
                $('#create-resident-modal').addClass('hidden').removeClass('flex show');
                $('body').css('overflow', '');
                $submitBtn.prop('disabled', false).removeClass('opacity-70');

                Toast.success(response.message || 'Resident registered successfully.', 'Registration Complete');

                setTimeout(function () {
                    window.location.reload();
                }, 600);
            },
            error: function (xhr) {
                $submitBtn.prop('disabled', false).removeClass('opacity-70');
                const errors = xhr.responseJSON?.errors;
                let msg = xhr.responseJSON?.message || 'Failed to register resident.';
                if (errors) {
                    msg = Object.values(errors).flat().join('<br>');
                }
                Toast.error(msg, 'Error');
            }
        });
    });

    // =========================================================================
    // 6. AJAX Delete Resident Form Submission
    // =========================================================================
    $(document).on('submit', '#delete-resident-form', function (e) {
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
            success: function (response) {
                $('#delete-resident-modal').addClass('hidden').removeClass('flex show');
                $('body').css('overflow', '');
                $submitBtn.prop('disabled', false).removeClass('opacity-70');

                Toast.success(response.message || 'Resident profile removed.', 'Resident Removed');

                setTimeout(function () {
                    window.location.reload();
                }, 600);
            },
            error: function (xhr) {
                $submitBtn.prop('disabled', false).removeClass('opacity-70');
                const errors = xhr.responseJSON?.errors;
                let msg = xhr.responseJSON?.message || 'Failed to remove resident.';
                if (errors) {
                    msg = Object.values(errors).flat().join('<br>');
                }
                Toast.error(msg, 'Error');
            }
        });
    });

    // =========================================================================
    // 7. Toggle Resident Status (AJAX)
    // =========================================================================
    $(document).on('submit', '[data-resident-status-toggle-form]', function (e) {
        e.preventDefault();
        const $form = $(this);
        const actionUrl = $form.attr('action');
        const $button = $form.find('button[type="submit"], [data-resident-status-toggle-btn]');
        const $row = $form.closest('[data-resident-row]');
        const $dot = $row.find('[data-resident-status-dot]');
        const $text = $row.find('[data-resident-status-text]');
        const $icon = $form.find('svg, [data-lucide]');

        $button.prop('disabled', true).addClass('opacity-50');

        $.ajax({
            url: actionUrl,
            type: 'POST',
            data: $form.serialize(),
            headers: {
                'X-CSRF-TOKEN': $csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            success: function (response) {
                const resident = response.resident;
                const isActive = resident.is_active;

                if (isActive) {
                    $dot.removeClass('bg-slate-400').addClass('bg-emerald-500');
                    $text.text('Active');
                    $row.find('[data-resident-status-wrapper]').removeClass('text-slate-500').addClass('text-emerald-700');
                    $icon.removeClass('text-slate-400').addClass('text-emerald-600');
                    $button.attr('title', 'Click to deactivate resident account');
                } else {
                    $dot.removeClass('bg-emerald-500').addClass('bg-slate-400');
                    $text.text('Suspended');
                    $row.find('[data-resident-status-wrapper]').removeClass('text-emerald-700').addClass('text-slate-500');
                    $icon.removeClass('text-emerald-600').addClass('text-slate-400');
                    $button.attr('title', 'Click to activate resident account');
                }

                $row.find('[data-action="view-resident"], [data-action="edit-resident"]')
                    .attr('data-resident-active', isActive ? '1' : '0')
                    .data('resident-active', isActive ? '1' : '0');

                Toast.success(response.message || `Status updated to ${isActive ? 'Active' : 'Suspended'}.`, 'Status Updated');
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.message || 'Failed to update resident status.';
                Toast.error(msg, 'Error');
            },
            complete: function () {
                $button.prop('disabled', false).removeClass('opacity-50');
            }
        });
    });
}
