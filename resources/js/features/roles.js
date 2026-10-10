/**
 * Roles & Permissions Module Interactions & AJAX State Management
 * Barangay Bagong Nayon 1 HOA Service Portal
 */

import { Toast } from '../core/toast';

export function initRoleManagement() {
    const $csrfToken = $('meta[name="csrf-token"]').attr('content');
    let isSwitchingTabs = false;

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

        const isAdmin = roleName === 'admin';
        isSwitchingTabs = true;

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

        // Toggle admin notice banner and toggle-all buttons visibility
        if (isAdmin) {
            $('[data-admin-notice]').removeClass('hidden');
            $('[data-toggle-module-perms]').addClass('hidden');
        } else {
            $('[data-admin-notice]').addClass('hidden');
            $('[data-toggle-module-perms]').removeClass('hidden');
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

                // Update each toggle in the matrix without firing synthetic change events
                $('[data-perm-checkbox] input[type="checkbox"], input[name="permissions[]"]').each(function() {
                    const permId = parseInt($(this).val(), 10);
                    this.checked = isAdmin || grantedIds.has(permId);
                    $(this).prop('disabled', isAdmin);

                    const $toggle = $(this).closest('[data-toggle]');
                    if (isAdmin) {
                        $toggle.addClass('cursor-not-allowed opacity-60 pointer-events-none').removeClass('cursor-pointer');
                    } else {
                        $toggle.removeClass('cursor-not-allowed opacity-60 pointer-events-none').addClass('cursor-pointer');
                    }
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
                setTimeout(function() {
                    isSwitchingTabs = false;
                }, 100);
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

    // Debounced automatic permissions matrix sync
    let syncPermissionsDebounce;

    function autoSyncPermissions() {
        if (isSwitchingTabs) return;

        const currentRole = $('[data-role-tab][aria-current="page"]').data('role-tab');
        if (currentRole === 'admin') return;

        clearTimeout(syncPermissionsDebounce);
        syncPermissionsDebounce = setTimeout(function() {
            if (isSwitchingTabs) return;

            const $form = $('#permissions-matrix-form');
            const actionUrl = $form.attr('action');
            if (!$form.length || !actionUrl) return;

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
                    Toast.success(msg, 'Permissions Saved', 2500);

                    // Update active tab badge count with currently selected count
                    const checkedCount = $form.find('input[name="permissions[]"]:checked').length;
                    const $activeTabBadge = $('[data-role-tab][aria-current="page"] span.rounded-full, [data-role-tab].border-primary span.rounded-full');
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
                }
            });
        }, 300);
    }

    $(document).on('click', '[data-toggle-module-perms]', function(e) {
        e.stopPropagation();

        const currentRole = $('[data-role-tab][aria-current="page"]').data('role-tab');
        if (currentRole === 'admin') return;

        const moduleSlug = $(this).data('toggle-module-perms') || $(this).attr('data-toggle-module-perms');
        const $inputs = $(`[data-perm-checkbox="${moduleSlug}"] input[type="checkbox"], [data-perm-checkbox="${moduleSlug}"]`);
        if (!$inputs.length) return;

        const anyUnchecked = $inputs.toArray().some(input => !input.checked);
        $inputs.each(function() {
            this.checked = anyUnchecked;
            $(this).trigger('change');
        });

        autoSyncPermissions();
    });

    // =========================================================================
    // 3. Automatic Permissions Matrix Sync on Toggle Change
    // =========================================================================
    $(document).on('change', '#permissions-matrix-form input[name="permissions[]"], [data-perm-checkbox] input[type="checkbox"]', function() {
        if (!isSwitchingTabs) {
            autoSyncPermissions();
        }
    });

    $(document).on('submit', '#permissions-matrix-form', function(e) {
        e.preventDefault();
        autoSyncPermissions();
    });

    // =========================================================================
    // 4. AJAX Create Role Modal & Form
    // =========================================================================
    $(document).on('click', '[data-modal-target="#create-role-modal"]', function() {
        $('#create_display_name').val('');
        $('#create_role_name').val('');
        $('#create_role_description').val('');
    });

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

                // Remove empty state row if present
                $('#roles-directory-table tbody tr:has(td[colspan])').remove();

                // Dynamically add row to Roles Table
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
                                <div class="flex items-center justify-end">
                                    <div class="relative inline-block text-left" data-dropdown>
                                        <div data-dropdown-toggle class="cursor-pointer">
                                            <button type="button" class="p-1.5 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition duration-150 border-0 bg-transparent cursor-pointer inline-flex items-center justify-center" aria-label="Role actions">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"></path></svg>
                                            </button>
                                        </div>
                                        <div class="hidden absolute right-0 z-50 mt-1.5 w-44 rounded-xl bg-white shadow-xl border border-slate-200 ring-1 ring-black/5 focus:outline-none origin-top-right transition duration-150" data-dropdown-menu>
                                            <div class="p-1 space-y-0.5">
                                                <button type="button" class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer" data-modal-target="#edit-role-modal" data-edit-role data-role-id="${role.id}" data-role-name="${role.name}" data-role-display-name="${role.display_name}" data-role-description="${role.description || ''}" data-update-url="/api/roles/${role.id}">
                                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                    <span>Edit Details</span>
                                                </button>
                                                <div class="my-1 border-t border-slate-100"></div>
                                                <button type="button" class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer" data-modal-target="#delete-role-modal" data-action="delete-role" data-delete-role data-role-id="${role.id}" data-role-name="${role.display_name}" data-assigned-users="0" data-is-system="false" data-delete-url="/api/roles/${role.id}">
                                                    <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    <span>Delete Role</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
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
                    $('[data-ui-tabs] nav, nav[aria-label="Tabs"]').append(newTabHtml);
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
    // 5. AJAX Edit Role Modal & Form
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
                        $editBtn.attr('data-role-name', role.name).data('role-name', role.name);
                        $editBtn.attr('data-role-display-name', role.display_name).data('role-display-name', role.display_name);
                        $editBtn.attr('data-role-description', role.description || '').data('role-description', role.description || '');

                        const $delBtn = $row.find('[data-action="delete-role"], [data-delete-role]');
                        $delBtn.attr('data-role-name', role.display_name).data('role-name', role.display_name);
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
    // 6. AJAX Delete Role Modal & Submission
    // =========================================================================
    $(document).on('click', '[data-action="delete-role"], [data-delete-role]', function(e) {
        e.preventDefault();
        const $btn = $(this);

        const roleId = $btn.data('role-id') || $btn.attr('data-role-id');
        const roleName = $btn.data('role-name') || $btn.attr('data-role-name') || 'Role';
        const deleteUrl = $btn.data('delete-url') || $btn.attr('data-delete-url');
        const assignedUsers = parseInt($btn.data('assigned-users') || $btn.attr('data-assigned-users') || 0, 10);
        const isSystem = $btn.data('is-system') === true || $btn.data('is-system') === 'true' || $btn.attr('data-is-system') === 'true';

        if (isSystem) {
            Toast.error(`The '${roleName}' role is a protected system default role and cannot be deleted.`, 'Deletion Blocked');
            return;
        }

        if (assignedUsers > 0) {
            Toast.error(`Cannot delete role '${roleName}' because ${assignedUsers} active user account(s) are currently assigned to it.`, 'Deletion Blocked');
            return;
        }

        const $form = $('#delete-role-form');
        if ($form.length && deleteUrl) {
            $form.attr('action', deleteUrl);
            $form.data('role-id', roleId);
            $('#delete-target-role-name').text(roleName);

            const $modal = $('#delete-role-modal');
            if ($modal.length) {
                $modal.removeClass('hidden').addClass('flex show');
                $('body').css('overflow', 'hidden');
            }
        }
    });

    $(document).on('submit', '#delete-role-form', function(e) {
        e.preventDefault();
        const $form = $(this);
        const actionUrl = $form.attr('action');
        const roleId = $form.data('role-id');
        const $submitBtn = $form.find('button[type="submit"]');
        const originalBtnHtml = $submitBtn.html();

        if (!actionUrl) return;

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
                Toast.success(response.message || 'Role was deleted successfully.', 'Role Deleted');

                // Close modal
                $('#delete-role-modal').addClass('hidden').removeClass('flex show');
                $('body').css('overflow', '');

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
            },
            complete: function() {
                $submitBtn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed').html(originalBtnHtml);
            }
        });
    });

    // =========================================================================
    // 7. AJAX Create Permission Modal & Form
    // =========================================================================
    $(document).on('click', '[data-modal-target="#create-permission-modal"]', function() {
        $('#create_perm_display_name').val('');
        $('#create_perm_name').val('');
        $('#create_perm_module').val('');
        $('#create_perm_description').val('');
    });

    $(document).on('submit', '#create-permission-form', function(e) {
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
                const perm = response.permission;
                Toast.success(response.message || 'Permission created successfully.', 'Permission Added');

                // Close modal & reset form
                $('#create-permission-modal').addClass('hidden').removeClass('flex show');
                $('body').css('overflow', '');
                $form[0].reset();

                // Live dynamic DOM update in matrix if permissions table exists
                if (perm && perm.id) {
                    const moduleSlug = (perm.module || '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
                    const $headerRow = $(`[data-accordion-header="${moduleSlug}"]`);

                    const newRowHtml = `
                        <tr class="transition duration-100 hover:bg-slate-50/70 border-b border-slate-100" data-accordion-row="${moduleSlug}">
                            <td class="px-4 py-3.5 pl-10">
                                <div class="flex flex-col">
                                    <span class="font-semibold text-slate-900 text-sm">
                                        ${perm.display_name}
                                    </span>
                                    <span class="text-xs text-slate-500 mt-0.5">
                                        ${perm.description || 'Enables access to ' + perm.name}
                                    </span>
                                </div>
                            </td>
                            <td class="px-3.5 py-3.5">
                                <code class="text-xs font-mono bg-slate-100 text-slate-700 px-2 py-0.5 rounded border border-slate-200">
                                    ${perm.name}
                                </code>
                            </td>
                            <td class="px-3.5 py-3.5 text-xs text-slate-600 font-medium">
                                ${perm.module}
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <div class="flex items-center justify-end">
                                    <div class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="permissions[]" value="${perm.id}" class="sr-only peer" data-perm-checkbox="${moduleSlug}">
                                        <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary"></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    `;

                    if ($headerRow.length) {
                        // Module header exists; find last row of this module or insert after header
                        const $existingRows = $(`[data-accordion-row="${moduleSlug}"]`);
                        if ($existingRows.length) {
                            $existingRows.last().after(newRowHtml);
                        } else {
                            $headerRow.after(newRowHtml);
                        }

                        // Open module accordion if it was collapsed
                        const $rows = $(`[data-accordion-row="${moduleSlug}"]`);
                        const $icon = $(`[data-accordion-icon="${moduleSlug}"]`);
                        $rows.removeClass('hidden');
                        $icon.removeClass('-rotate-90').addClass('rotate-0');

                        // Update capabilities count
                        const totalModulePerms = $rows.length;
                        $headerRow.find('span.text-slate-500.font-normal').text(`(${totalModulePerms} capabilities)`);
                    } else {
                        // New module accordion
                        const newModuleHtml = `
                            <tr class="bg-slate-100/90 hover:bg-slate-200/80 transition duration-150 border-y border-slate-200 cursor-pointer select-none"
                                data-accordion-header="${moduleSlug}">
                                <td colspan="3" class="px-4 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="inline-flex items-center justify-center w-5 h-5 text-slate-500 transition-transform duration-200 transform rotate-0"
                                            data-accordion-icon="${moduleSlug}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </span>
                                        <span class="text-primary font-bold inline-flex items-center">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                                        </span>
                                        <span class="font-bold text-xs text-slate-900 uppercase tracking-wider">
                                            ${perm.module}
                                        </span>
                                        <span class="text-slate-500 font-normal text-xs">
                                            (1 capabilities)
                                        </span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button"
                                        class="text-xs font-semibold text-primary hover:text-primary-hover bg-transparent border-0 cursor-pointer p-0 select-none"
                                        data-toggle-module-perms="${moduleSlug}">
                                        Toggle All
                                    </button>
                                </td>
                            </tr>
                            ${newRowHtml}
                        `;
                        $('#permissions-matrix-form table tbody').append(newModuleHtml);
                    }
                }
            },
            error: function(xhr) {
                let errorMsg = 'Failed to create permission. Please check your inputs.';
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

