@props(['roles', 'roleOptions', 'activeRole' => null, 'permissions', 'allPermissions', 'metrics' => [], 'selectedRole' => null])

@php
    $roleTabs = [];
    foreach ($roleOptions as $roleOption) {
        $roleTabs[] = [
            'label' => $roleOption->display_name,
            'count' => $roleOption->name === 'admin' ? $allPermissions->count() : $roleOption->permissions_count,
            'active' => $activeRole?->id === $roleOption->id,
            'attributes' => ['wire:click' => 'selectRole('.json_encode($roleOption->name).')'],
        ];
    }

    $isAdminRole = $activeRole?->name === 'admin';
    $activeAssignedIds = $activeRole ? $activeRole->permissions->modelKeys() : [];
    $totalPermissionsCount = $allPermissions->count();
    $activeTotalAssigned = $activeRole ? ($isAdminRole ? $totalPermissionsCount : count($activeAssignedIds)) : 0;

    $moduleIcons = [
        'Administration' => 'settings',
        'Authentication' => 'key-round',
        'Facilities' => 'building-2',
        'Finance' => 'wallet',
        'Governance' => 'megaphone',
        'Residents' => 'users',
    ];
@endphp

<div data-roles-module>
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="flex flex-col gap-1.5">
                <h1 class="m-0 font-display text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Roles Directory</h1>
                <p class="m-0 max-w-2xl text-sm leading-relaxed text-slate-600">Define roles, review account assignments and control access to each module.</p>
            </div>
            <x-ui.button icon="plus" wire:click="createRole" class="self-start">Add New Role</x-ui.button>
        </header>

        <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
            <x-commons.stat-card compact label="Roles" :value="number_format($metrics['total_roles'] ?? 0)" icon="shield" description="Available access profiles" />
            <x-commons.stat-card compact label="Permissions" :value="number_format($metrics['total_permissions'] ?? 0)" icon="key-round" iconVariant="blue" description="Defined system permissions" />
            <x-commons.stat-card compact label="Assigned Accounts" :value="number_format($metrics['assigned_users'] ?? 0)" icon="users" iconVariant="emerald" description="Accounts in the community" />
            <x-commons.stat-card compact label="Modules" :value="number_format($metrics['modules_count'] ?? 0)" icon="layers" iconVariant="amber" description="Permission groups" />
        </div>

        @if ($this->notice && !in_array($this->notice, ['Permissions saved.', 'Module permissions saved.'], true))
            <span class="sr-only" role="status">{{ $this->notice }}</span>
        @endif

        <x-commons.search-filter searchId="role-search" searchLabel="Search roles" placeholder="Search role name or description…" wire:model.live.debounce.350ms="search" wire:submit="resetPage" resetAction="clearFilters" />

        <x-ui.card bodyClass="p-0" overflow="hidden" wire:loading.class="opacity-60">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 bg-slate-50/50 px-4 py-2.5">
                <div class="flex items-center gap-2">
                    <x-ui.icon name="shield" :size="15" class="text-slate-500" />
                    <span class="text-xs font-semibold text-slate-700">Roles Directory</span>
                    <span class="rounded-full bg-slate-200/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700">{{ number_format($roles->total()) }}</span>
                </div>
                <p class="m-0 inline-flex items-center gap-1.5 text-xs font-medium text-primary" role="status" wire:loading.delay>
                    <span class="size-1.5 animate-pulse rounded-full bg-primary" aria-hidden="true"></span>
                    Updating roles and permissions…
                </p>
            </div>
            <x-features.roles.role-table :roles="$roles" :activeRoleId="$activeRole?->id" />
            {{ $roles->links('vendor.pagination.tailwind', ['reactive' => true]) }}
        </x-ui.card>

        <section id="permissions-matrix" aria-labelledby="permissions-heading" class="flex flex-col gap-4 pt-2">
            <header class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-col gap-1">
                    <h2 id="permissions-heading" class="m-0 font-display text-xl font-bold text-slate-950">Permissions Matrix</h2>
                    <p class="m-0 text-sm text-slate-600">Select a role to review its access. Changes save automatically.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <div role="status" aria-live="polite" aria-atomic="true" class="text-xs font-semibold text-primary">
                        <span wire:loading.delay wire:target="togglePermission,toggleModule" class="inline-flex items-center gap-1.5 rounded-full bg-primary-light px-3 py-1">
                            <x-ui.icon name="loader-circle" :size="13" class="animate-spin motion-reduce:animate-none" />
                            <span>Saving permissions…</span>
                        </span>
                        @if (in_array($this->notice, ['Permissions saved.', 'Module permissions saved.'], true))
                            <span wire:loading.remove wire:target="togglePermission,toggleModule" class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-emerald-800 border border-emerald-200/80">
                                <x-ui.icon name="check-circle" :size="13" class="text-emerald-600" />
                                <span>{{ $this->notice }}</span>
                            </span>
                        @endif
                    </div>
                    <x-ui.button variant="white" icon="plus" wire:click="createPermission">New permission</x-ui.button>
                </div>
            </header>

            <x-ui.tabs :items="$roleTabs" />

            @if ($activeRole)
                <x-ui.card bodyClass="p-4 sm:p-5 flex flex-col gap-5" overflow="hidden">
                    <x-slot:header>
                        <div class="flex w-full flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-start gap-3">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl {{ $isAdminRole ? 'bg-primary text-white' : 'bg-primary-light text-primary' }}">
                                    <x-ui.icon :name="$isAdminRole ? 'shield-check' : 'shield'" :size="20" />
                                </span>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="m-0 text-base font-bold text-slate-950">{{ $activeRole->display_name }}</h3>
                                        <code class="rounded border border-slate-200/80 bg-slate-100 px-1.5 py-0.5 font-mono text-xs text-slate-600">{{ $activeRole->name }}</code>
                                        <x-ui.badge size="sm" :variant="$activeRole->isSystem() ? 'brand' : 'neutral'">
                                            {{ $activeRole->isSystem() ? 'System role' : 'Custom role' }}
                                        </x-ui.badge>
                                    </div>
                                    <p class="m-0 mt-1 text-xs sm:text-sm text-slate-600">
                                        {{ $isAdminRole ? 'Administrators always retain every permission across all modules.' : ($activeRole->description ?: 'Enable only the module capabilities this role needs.') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center gap-2 self-start sm:self-center">
                                <span class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200/80 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 tabular-nums">
                                    <x-ui.icon name="key-round" :size="13" class="text-primary" />
                                    <span>{{ $activeTotalAssigned }} of {{ $totalPermissionsCount }} enabled</span>
                                </span>
                            </div>
                        </div>
                    </x-slot:header>

                    @forelse ($permissions as $module => $modulePermissions)
                        @php
                            $assignedCount = $isAdminRole ? $modulePermissions->count() : $modulePermissions->whereIn('id', $activeAssignedIds)->count();
                            $allEnabled = $assignedCount === $modulePermissions->count();
                            $moduleIcon = $moduleIcons[$module] ?? 'layers';
                        @endphp
                        <div class="overflow-hidden rounded-xl border border-slate-200/90 bg-white" wire:key="permissions-{{ $activeRole->id }}-{{ md5($module) }}">
                            <div class="flex flex-col gap-3 border-b border-slate-200/80 bg-slate-50/80 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-white text-primary shadow-2xs ring-1 ring-slate-200/80">
                                        <x-ui.icon :name="$moduleIcon" :size="16" />
                                    </span>
                                    <h4 class="m-0 text-sm font-bold text-slate-900">{{ $module }}</h4>
                                    <x-ui.badge size="sm" :variant="$allEnabled ? 'success' : ($assignedCount > 0 ? 'info' : 'neutral')">
                                        {{ $assignedCount }} of {{ $modulePermissions->count() }} enabled
                                    </x-ui.badge>
                                </div>

                                <div class="flex items-center">
                                    <x-ui.checkbox
                                        :id="'module-'.md5($module)"
                                        label="Enable all permissions in this module"
                                        :checked="$allEnabled"
                                        :disabled="$isAdminRole"
                                        :data-partial="$assignedCount > 0 && !$allEnabled ? 'true' : 'false'"
                                        x-data
                                        x-effect="$el.indeterminate = $el.dataset.partial === 'true'"
                                        :wire:change="'toggleModule('.json_encode($module).', $event.target.checked)'"
                                        wire:loading.attr="disabled"
                                        wire:target="toggleModule,togglePermission,selectRole"
                                    />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-3 p-4 lg:grid-cols-2">
                                @foreach ($modulePermissions as $permission)
                                    @php
                                        $isPermissionEnabled = $isAdminRole || in_array($permission->id, $activeAssignedIds, true);
                                    @endphp
                                    <div
                                        wire:key="permission-{{ $activeRole->id }}-{{ $permission->id }}"
                                        class="flex items-start justify-between gap-3 rounded-xl border p-3.5 transition-colors duration-150 {{ $isPermissionEnabled ? 'border-primary/25 bg-primary-light/25' : 'border-slate-200/80 bg-white hover:border-slate-300' }}"
                                    >
                                        <div class="min-w-0 flex-1 wrap-anywhere">
                                            <x-ui.checkbox
                                                :id="'permission-'.$permission->id"
                                                :label="$permission->display_name"
                                                :helper="$permission->description ?: $permission->name"
                                                :checked="$isPermissionEnabled"
                                                :disabled="$isAdminRole"
                                                wire:change="togglePermission({{ $permission->id }}, $event.target.checked)"
                                                wire:loading.attr="disabled"
                                                wire:target="toggleModule,togglePermission,selectRole"
                                            />
                                        </div>
                                        <code class="hidden shrink-0 rounded border border-slate-200/80 bg-slate-100/90 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 sm:inline-block">
                                            {{ $permission->name }}
                                        </code>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center">
                            <h3 class="m-0 text-base font-semibold text-slate-900">No permissions defined</h3>
                            <p class="m-0 mt-2 text-sm text-slate-600">Create a permission, then assign it to the appropriate roles.</p>
                        </div>
                    @endforelse
                </x-ui.card>
            @else
                <x-ui.alert type="info">Create a role to start assigning permissions.</x-ui.alert>
            @endif
        </section>
    </div>
    <x-features.roles.create-role-modal :permissions="$allPermissions" />
    <x-features.roles.edit-role-modal :role="$selectedRole" />
    <x-features.roles.delete-role-modal :role="$selectedRole" />
    <x-features.roles.create-permission-modal />
</div>
