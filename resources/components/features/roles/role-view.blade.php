@props([
    'roles',
    'activeRole',
    'permissions',
    'allPermissions',
    'metrics' => [],
])

@php
    $roleTabs = [];
    foreach ($roles as $r) {
        $roleTabs[] = [
            'label' => $r->display_name,
            'count' => $r->permissions_count ?? $r->permissions()->count(),
            'href' => route('admin.roles.index', ['active_role' => $r->name]) . '#permissions-matrix',
            'active' => $activeRole && $activeRole->id === $r->id,
            'attributes' => [
                'data-role-tab' => $r->name,
                'data-role-id' => $r->id,
                'data-role-display-name' => $r->display_name,
                'data-sync-url' => route('api.roles.permissions.sync', $r),
                'data-show-url' => route('api.roles.show', $r),
            ],
        ];
    }

    $moduleIcons = [
        'Finance' => 'banknote',
        'Residents' => 'users',
        'Facilities' => 'building-2',
        'Security' => 'shield',
        'Maintenance' => 'wrench',
        'Governance' => 'megaphone',
        'Administration' => 'settings',
    ];
@endphp

<div class="space-y-8" data-roles-module>
    <!-- ========================================================= -->
    <!-- SECTION 1: ROLES MANAGEMENT (TOP TABLE)                   -->
    <!-- ========================================================= -->
    <div class="space-y-4">
        <!-- Top Section Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-display m-0">Roles Directory</h1>
                <p class="text-sm text-slate-500 mt-1 mb-0">
                    Define operational roles, view user assignments, and manage system authorization levels.
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <x-ui.button type="button" variant="primary" size="md" icon="plus"
                    data-modal-target="#create-role-modal">
                    Add New Role
                </x-ui.button>
            </div>
        </div>

        <!-- Roles Table Card -->
        <x-ui.card class="p-0 shadow-xs">
            <x-ui.table :headers="[

        'Display Name',
        'Name',
        'Description',
        'Actions',
    ]" :hover="true"
                id="roles-directory-table">
                @forelse($roles as $role)
                    @php
                        $assignedUsers = $role->users_count ?? $role->users()->count();
                        $isSystemRole = $role->isSystem();
                        $canDelete = !$isSystemRole && $assignedUsers === 0;
                    @endphp
                    <tr class="transition duration-100 hover:bg-slate-50/70" data-role-row="{{ $role->id }}">
                        <!-- Display Name -->
                        <td class="px-4 py-3.5">
                            <span class="font-semibold text-slate-900 text-sm" data-role-row-display-name>
                                {{ $role->display_name }}
                            </span>
                        </td>

                        <!-- Name / Slug -->
                        <td class="px-3.5 py-3.5">
                            <code
                                class="text-xs font-mono bg-slate-100 text-slate-700 px-2 py-0.5 rounded border border-slate-200"
                                data-role-row-name>
                                    {{ $role->name }}
                                </code>
                        </td>

                        <!-- Description -->
                        <td class="px-3.5 py-3.5 text-xs text-slate-600">
                            <span data-role-row-description>{{ $role->description ?: 'No description provided.' }}</span>
                        </td>

                        <!-- Actions (3-Dots Menu) -->
                        <td class="px-4 py-3.5 text-right">
                            <div class="flex items-center justify-end">
                                <x-ui.dropdown align="right" width="w-48">
                                    <x-slot:trigger>
                                        <button
                                            type="button"
                                            class="p-1.5 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition duration-150 border-0 bg-transparent cursor-pointer inline-flex items-center justify-center"
                                            aria-label="Role actions"
                                        >
                                            <x-ui.icon name="more-horizontal" :size="16" />
                                        </button>
                                    </x-slot:trigger>

                                    <div class="p-1 space-y-0.5">
                                        <!-- Edit Role -->
                                        <button
                                            type="button"
                                            class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                            data-modal-target="#edit-role-modal"
                                            data-edit-role
                                            data-role-id="{{ $role->id }}"
                                            data-role-name="{{ $role->name }}"
                                            data-role-display-name="{{ $role->display_name }}"
                                            data-role-description="{{ $role->description }}"
                                            data-update-url="{{ route('api.roles.update', $role) }}"
                                        >
                                            <x-ui.icon name="edit-3" :size="14" class="text-slate-400" />
                                            <span>Edit Details</span>
                                        </button>

                                        <div class="my-1 border-t border-slate-100"></div>

                                        <!-- Delete Role -->
                                        <button
                                            type="button"
                                            class="w-full flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 rounded-md transition duration-150 border-0 bg-transparent text-left cursor-pointer"
                                            data-action="delete-role"
                                            data-delete-role
                                            data-role-id="{{ $role->id }}"
                                            data-role-name="{{ $role->display_name }}"
                                            data-assigned-users="{{ $assignedUsers }}"
                                            data-is-system="{{ $isSystemRole ? 'true' : 'false' }}"
                                            data-delete-url="{{ route('api.roles.destroy', $role) }}"
                                        >
                                            <x-ui.icon name="trash-2" :size="14" class="text-red-500" />
                                            <span>Delete Role</span>
                                        </button>
                                    </div>
                                </x-ui.dropdown>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-slate-500">
                            No roles defined in the system.
                        </td>
                    </tr>
                @endforelse
            </x-ui.table>
        </x-ui.card>
    </div>

    <!-- ========================================================= -->
    <!-- SECTION 2: ROLE PERMISSIONS MATRIX & TABS (BOTTOM TABLE)   -->
    <!-- ========================================================= -->
    <div class="space-y-4 pt-4 border-t border-slate-200" id="permissions-matrix">
        <!-- Bottom Section Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900 font-display m-0">
                    Permissions Matrix
                </h2>
                <p class="text-sm text-slate-500 mt-1 mb-0">
                    Grant or revoke granular administrative, operational, and portal capabilities for each role.
                </p>
            </div>
        </div>

        <!-- Role Tabs -->
        <x-ui.tabs :items="$roleTabs" />

        @if($activeRole)
            @php
                $isAdminRole = $activeRole->name === 'admin';
            @endphp


            <form action="{{ route('api.roles.permissions.sync', $activeRole) }}" method="POST"
                id="permissions-matrix-form">
                @csrf

                <!-- Permissions Matrix Accordion Table Card -->
                <x-ui.card class="overflow-hidden p-0 shadow-xs">
                    <x-ui.table :headers="[
                'Capability & Description',
                'Permission Key',
                'Category',
                'Access Status',
            ]"
                        :hover="false">
                        @foreach($permissions as $moduleName => $modulePermissions)
                            @php
                                $moduleSlug = Str::slug($moduleName);
                                $moduleIcon = $moduleIcons[$moduleName] ?? 'folder';
                            @endphp

                            <!-- Accordion Module Header Row -->
                            <tr class="bg-slate-100/90 hover:bg-slate-200/80 transition duration-150 border-y border-slate-200 cursor-pointer select-none"
                                data-accordion-header="{{ $moduleSlug }}">
                                <td colspan="3" class="px-4 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <span
                                            class="inline-flex items-center justify-center w-5 h-5 text-slate-500 transition-transform duration-200 transform -rotate-90"
                                            data-accordion-icon="{{ $moduleSlug }}">
                                            <x-ui.icon name="chevron-down" :size="15" />
                                        </span>
                                        <span class="text-primary font-bold inline-flex items-center">
                                            <x-ui.icon :name="$moduleIcon" :size="16" />
                                        </span>
                                        <span class="font-bold text-xs text-slate-900 uppercase tracking-wider">
                                            {{ $moduleName }}
                                        </span>
                                        <span class="text-slate-500 font-normal text-xs">
                                            ({{ $modulePermissions->count() }} capabilities)
                                        </span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button"
                                        class="text-xs font-semibold text-primary hover:text-primary-hover bg-transparent border-0 cursor-pointer p-0 select-none {{ $isAdminRole ? 'hidden' : '' }}"
                                        data-toggle-module-perms="{{ $moduleSlug }}">
                                        Toggle All
                                    </button>
                                </td>
                            </tr>

                            <!-- Accordion Module Permissions Rows (Initially Closed) -->
                            @foreach($modulePermissions as $perm)
                                @php
                                    $isGranted = $isAdminRole || $activeRole->hasPermission($perm->name);
                                @endphp
                                <tr class="hidden transition duration-100 hover:bg-slate-50/70 border-b border-slate-100"
                                    data-accordion-row="{{ $moduleSlug }}">
                                    <!-- Capability & Description -->
                                    <td class="px-4 py-3.5 pl-10">
                                        <div class="flex flex-col">
                                            <span class="font-semibold text-slate-900 text-sm">
                                                {{ $perm->display_name }}
                                            </span>
                                            <span class="text-xs text-slate-500 mt-0.5">
                                                {{ $perm->description ?: 'Enables access to ' . $perm->name }}
                                            </span>
                                        </div>
                                    </td>

                                    <!-- Permission Key -->
                                    <td class="px-3.5 py-3.5">
                                        <code
                                            class="text-xs font-mono bg-slate-100 text-slate-700 px-2 py-0.5 rounded border border-slate-200">
                                            {{ $perm->name }}
                                        </code>
                                    </td>

                                    <!-- Category -->
                                    <td class="px-3.5 py-3.5 text-xs text-slate-600 font-medium">
                                        {{ $perm->module }}
                                    </td>

                                    <!-- Access Status Toggle -->
                                    <td class="px-4 py-3.5 text-right">
                                        <div class="flex items-center justify-end">
                                            <x-ui.toggle name="permissions[]" :value="$perm->id" :checked="$isGranted" :disabled="$isAdminRole"
                                                data-perm-checkbox="{{ $moduleSlug }}" />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </x-ui.table>
                </x-ui.card>
            </form>
        @else
            <x-ui.card class="p-8 text-center text-slate-500">
                <p class="text-sm font-semibold text-slate-800 m-0">No Role Selected</p>
                <p class="text-xs text-slate-500 mt-1 mb-0">Please click on a role tab above to view and configure its
                    permissions.</p>
            </x-ui.card>
        @endif
    </div>
</div>

<!-- ========================================== -->
<!-- MODALS                                     -->
<!-- ========================================== -->
<x-features.roles.create-role-modal />
<x-features.roles.edit-role-modal />
<x-features.roles.delete-role-modal />