/**
 * Roles & Permissions Module Interactions & AJAX State Management
 * Barangay Bagong Nayon 1 HOA Service Portal
 */

import { Toast } from '../core/toast';

export function initRoleManagement() {
    const $csrfToken = $('meta[name="csrf-token"]').attr('content');

    // =========================================================================
    // 1. AJAX Role Tab Switching (No full page reload)
    // =========================================================================
    $(document).on('click', '[data-role-tab]', function(e) {
        e.preventDefault();
        const $tab = $(this);
        const roleName = $tab.data('role-tab') || $tab.attr('data-role-tab');
        const showUrl = $tab.data('show-url') || $tab.attr('data-show-url');
        const syncUrl = $tab.data('sync-url') || $tab.attr('data-sync-url');
        const roleHref = $tab.attr('href');

        if (!roleName || !showUrl) return;

        // Update UI Tab Active Classes
        const $allTabs = $('[data-role-tab]');
        $allTabs.removeClass('border-primary text-primary font-semibold')
            .addClass('border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300 font-medium')
            .removeAttr('aria-current');

        $allTabs.find('span.rounded-full')
            .removeClass('bg-primary/10 text-primary font-semibold')
            .addClass('bg-slate-100 text-slate-600 font-medium group-hover:bg-slate-200 group-hover:text-slate-800');

        $tab.addClass('border-primary text-primary font-semibold')
            .removeClass('border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300 font-medium')
            .attr('aria-current', 'page');

        $tab.find('span.rounded-full')
            .addClass('bg-primary/10 text-primary font-semibold')
            .removeClass('bg-slate-100 text-slate-600 font-medium group-hover:bg-slate-200 group-hover:text-slate-800');

        // Update Matrix Form Action URL
        const $form = $('#permissions-matrix-form');
        if ($form.length && syncUrl) {
            $form.attr('action', syncUrl);
        }

        // Fetch Role Permissions via AJAX and update toggles
        const $matrixContainer = $('#permissions-matrix');
        $matrixContainer.addClass('opacity-60 transition-opacity duration-150');

        $.ajax({
            url: showUrl,
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': $csrfToken
            },
            success: function(response) {
                const grantedIds = new Set((response.permission_ids || []).map(Number));

                // Update each toggle in the matrix
                $('[data-perm-checkbox] input[type="checkbox"], input[name="permissions[]"]').each(function() {
                    const permId = parseInt($(this).val(), 10);
                    const isGranted = grantedIds.has(permId);
                    this.checked = isGranted;
                    $(this).trigger('change');
                });

                // Update browser history without reload
                if (roleHref && window.history && window.history.pushState) {
                    window.history.pushState(null, '', roleHref);
                }
            },
            error: function() {
                Toast.error('Failed to load permissions for the selected role.', 'Error');
            },
            complete: function() {
                $matrixContainer.removeClass('opacity-60');
            }
        });
    });

    // =========================================================================
    // 2. Accordion Header & Batch Toggle
    // =========================================================================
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

    // =========================================================================
    // 3. AJAX Permissions Matrix Sync (Save)
    // =========================================================================
    $(document).on('submit', '#permissions-matrix-form', function(e) {
        e.preventDefault();
        const $form = $(this);
        const actionUrl = $form.attr('action');

        if (!actionUrl) return;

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
                'X-CSRF-TOKEN': $csrfToken
            },
            success: function(response) {
                const msg = response.message || 'Permissions updated successfully.';
                Toast.success(msg, 'Permissions Saved');

                // Update active tab badge count with currently selected count
                const checkedCount = $form.find('input[name="permissions[]"]:checked').length;
                const $activeTabBadge = $('[data-role-tab][aria-current="page"] span.rounded-full');
                if ($activeTabBadge.length) {
                    $activeTabBadge.text(checkedCount);
                }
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

    // =========================================================================
    // 4. AJAX Create Role
    // =========================================================================
    $(document).on('submit', '#create-role-form', function(e) {
        e.preventDefault();
        const $form = $(this);
        const actionUrl = $form.attr('action');
        const $submitBtn = $form.find('button[type="submit"]');
        const originalBtnHtml = $submitBtn.html();

        $submitBtn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed');

        $.ajax({
            url: actionUrl,
            method: 'POST',
            data: $form.serialize(),
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': $csrfToken
            },
            success: function(response) {
                const role = response.role;
                Toast.success(response.message || 'Role created successfully.', 'Role Created');

                // Close modal & reset form
                $('#create-role-modal').addClass('hidden').removeClass('flex show');
                $('body').css('overflow', '');
                $form[0].reset();

                // Dynamically add row to Roles Table if not already there
                if (role && role.id) {
                    const newRowHtml = `
                        <tr class="transition duration-100 hover:bg-slate-50/70" data-role-row="${role.id}">
                            <td class="px-4 py-3.5">
                                <span class="font-semibold text-slate-900 text-sm" data-role-row-display-name>
                                    ${role.display_name}
                                </span>
                            </td>
                            <td class="px-3.5 py-3.5">
                                <code class="text-xs font-mono bg-slate-100 text-slate-700 px-2 py-0.5 rounded border border-slate-200" data-role-row-name>
                                    ${role.name}
                                </code>
                            </td>
                            <td class="px-3.5 py-3.5 text-xs text-slate-600">
                                <span data-role-row-description>${role.description || 'No description provided.'}</span>
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button type="button"
                                        class="p-1.5 rounded-md text-slate-500 hover:text-primary hover:bg-slate-100 transition duration-150 border-0 bg-transparent cursor-pointer inline-flex items-center justify-center"
                                        title="Edit Role" data-edit-role data-role-id="${role.id}"
                                        data-role-name="${role.name}" data-role-display-name="${role.display_name}"
                                        data-role-description="${role.description || ''}"
                                        data-update-url="/api/roles/${role.id}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <button type="button"
                                        class="p-1.5 rounded-md text-slate-500 hover:text-red-600 hover:bg-red-50 transition duration-150 border-0 bg-transparent cursor-pointer inline-flex items-center justify-center"
                                        title="Delete Role" data-delete-role data-role-id="${role.id}"
                                        data-role-name="${role.display_name}" data-delete-url="/api/roles/${role.id}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                    $('#roles-directory-table tbody').append(newRowHtml);

                    // Dynamically append tab to permissions tabs
                    const newTabHtml = `
                        <a href="/roles?active_role=${role.name}#permissions-matrix"
                            class="group inline-flex items-center gap-2 py-3 px-1 border-b-2 text-sm transition duration-150 no-underline whitespace-nowrap cursor-pointer select-none border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300 font-medium"
                            data-role-tab="${role.name}"
                            data-role-id="${role.id}"
                            data-role-display-name="${role.display_name}"
                            data-sync-url="/api/roles/${role.id}/permissions"
                            data-show-url="/api/roles/${role.id}">
                            <span>${role.display_name}</span>
                            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-full text-xs transition duration-150 bg-slate-100 text-slate-600 font-medium group-hover:bg-slate-200 group-hover:text-slate-800">
                                0
                            </span>
                        </a>
                    `;
                    $('[data-ui-tabs] nav').append(newTabHtml);
                }
            },
            error: function(xhr) {
                let errorMsg = 'Failed to create role. Please check your inputs.';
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
    // 5. AJAX Edit Role
    // =========================================================================
    $(document).on('click', '[data-edit-role]', function(e) {
        e.preventDefault();
        const $btn = $(this);
        const roleId = $btn.data('role-id') || $btn.attr('data-role-id');
        const roleName = $btn.data('role-name') || $btn.attr('data-role-name');
        const displayName = $btn.data('role-display-name') || $btn.attr('data-role-display-name');
        const description = $btn.data('role-description') || $btn.attr('data-role-description');
        const updateUrl = $btn.data('update-url') || $btn.attr('data-update-url');

        const $form = $('#edit-role-form');
        if ($form.length && updateUrl) {
            $form.attr('action', updateUrl);
            $form.data('role-id', roleId);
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

    $(document).on('submit', '#edit-role-form', function(e) {
        e.preventDefault();
        const $form = $(this);
        const actionUrl = $form.attr('action');
        const roleId = $form.data('role-id');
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
                const role = response.role;
                Toast.success(response.message || 'Role updated successfully.', 'Role Updated');

                // Close modal
                $('#edit-role-modal').addClass('hidden').removeClass('flex show');
                $('body').css('overflow', '');

                // Update Table Row
                if (role) {
                    const $row = $(`[data-role-row="${role.id || roleId}"]`);
                    if ($row.length) {
                        $row.find('[data-role-row-display-name]').text(role.display_name);
                        $row.find('[data-role-row-name]').text(role.name);
                        $row.find('[data-role-row-description]').text(role.description || 'No description provided.');

                        const $editBtn = $row.find('[data-edit-role]');
                        $editBtn.attr('data-role-name', role.name);
                        $editBtn.attr('data-role-display-name', role.display_name);
                        $editBtn.attr('data-role-description', role.description || '');
                    }

                    // Update Tab label
                    const $tab = $(`[data-role-tab="${role.name}"], [data-role-id="${role.id || roleId}"]`);
                    if ($tab.length) {
                        $tab.find('span:first-child').text(role.display_name);
                    }
                }
            },
            error: function(xhr) {
                let errorMsg = 'Failed to update role.';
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
    // 6. AJAX Delete Role
    // =========================================================================
    $(document).on('click', '[data-delete-role]', function(e) {
        e.preventDefault();
        const $btn = $(this);
        const roleId = $btn.data('role-id') || $btn.attr('data-role-id');
        const roleName = $btn.data('role-name') || $btn.attr('data-role-name');
        const deleteUrl = $btn.data('delete-url') || $btn.attr('data-delete-url');

        if (!deleteUrl) return;

        if (!confirm(`Are you sure you want to permanently delete the role '${roleName}'?`)) {
            return;
        }

        $.ajax({
            url: deleteUrl,
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': $csrfToken
            },
            success: function(response) {
                Toast.success(response.message || 'Role was removed.', 'Role Deleted');

                // Animate and remove table row
                $(`[data-role-row="${roleId}"]`).fadeOut(200, function() {
                    $(this).remove();
                });

                // Remove tab
                $(`[data-role-id="${roleId}"]`).fadeOut(200, function() {
                    $(this).remove();
                });
            },
            error: function(xhr) {
                let errorMsg = 'Failed to delete role.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                Toast.error(errorMsg, 'Deletion Blocked');
            }
        });
    });
}
