/**
 * Roles & Permissions Module Interactions & AJAX Toast Linker
 * Barangay Bagong Nayon 1 HOA Service Portal
 */

import { Toast } from '../core/toast';

export function initRoleManagement() {
    // Edit Role Modal populate
    $(document).on('click', '[data-edit-role]', function(e) {
        e.preventDefault();
        const $btn = $(this);
        const roleName = $btn.data('role-name') || $btn.attr('data-role-name');
        const displayName = $btn.data('role-display-name') || $btn.attr('data-role-display-name');
        const description = $btn.data('role-description') || $btn.attr('data-role-description');
        const updateUrl = $btn.data('update-url') || $btn.attr('data-update-url');

        const $form = $('#edit-role-form');
        if ($form.length && updateUrl) {
            $form.attr('action', updateUrl);
            $('#edit_role_name').val(roleName || '');
            $('#edit_role_display_name').val(displayName || '');
            $('#edit_role_description').val(description || '');

            const $modal = $('#edit-role-modal');
            if ($modal.length) {
                $modal.removeClass('hidden').addClass('flex show');
                $('body').css('overflow', 'hidden');
            }
        }
    });

    // Accordion Header Toggle
    $(document).on('click', '[data-accordion-header]', function(e) {
        if ($(e.target).closest('[data-toggle-module-perms]').length) {
            return;
        }

        const moduleSlug = $(this).data('accordion-header') || $(this).attr('data-accordion-header');
        const $rows = $(`[data-accordion-row="${moduleSlug}"]`);
        const $icon = $(`[data-accordion-icon="${moduleSlug}"]`);

        if (!$rows.length) return;

        const isCollapsed = $rows.first().hasClass('hidden');

        if (isCollapsed) {
            $rows.removeClass('hidden');
            $icon.removeClass('-rotate-90').addClass('rotate-0');
        } else {
            $rows.addClass('hidden');
            $icon.removeClass('rotate-0').addClass('-rotate-90');
        }
    });

    // Module Batch Toggle
    $(document).on('click', '[data-toggle-module-perms]', function(e) {
        e.stopPropagation();
        const moduleSlug = $(this).data('toggle-module-perms') || $(this).attr('data-toggle-module-perms');
        const $inputs = $(`[data-perm-checkbox="${moduleSlug}"]`);
        if (!$inputs.length) return;

        const anyUnchecked = $inputs.toArray().some(input => !input.checked);
        $inputs.each(function() {
            this.checked = anyUnchecked;
            $(this).trigger('change');
        });

        Toast.info(anyUnchecked ? `Selected all capabilities for module` : `Cleared all capabilities for module`, 'Matrix Updated', 2000);
    });

    // Handle AJAX Permissions Matrix Sync
    $(document).on('submit', '#permissions-matrix-form', function(e) {
        const $form = $(this);
        const actionUrl = $form.attr('action');

        if (!actionUrl) return;

        // If user is doing normal form submission or wants AJAX
        e.preventDefault();
        const $submitBtn = $('button[form="permissions-matrix-form"]');
        const originalBtnHtml = $submitBtn.html();

        $submitBtn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed');

        $.ajax({
            url: actionUrl,
            method: 'POST',
            data: $form.serialize(),
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                const msg = response.message || 'Permissions updated successfully.';
                Toast.success(msg, 'Permissions Saved');
            },
            error: function(xhr) {
                let errorMsg = 'Failed to save permissions. Please try again.';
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
}
