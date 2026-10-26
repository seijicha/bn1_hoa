@props(['roles', 'roleOptions', 'activeRole' => null, 'permissions', 'allPermissions', 'metrics' => [], 'selectedRole' => null])

@php
    $roleTabs = [];
    foreach ($roleOptions as $roleOption) {
        $roleTabs[] = ['label' => $roleOption->display_name, 'count' => $roleOption->name === 'admin' ? $allPermissions->count() : $roleOption->permissions_count, 'active' => $activeRole?->id === $roleOption->id, 'attributes' => ['wire:click' => 'selectRole('.json_encode($roleOption->name).')']];
    }
@endphp

<div data-roles-module>
    <div class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="space-y-2">
                <h1 class="m-0 font-display text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Roles Directory</h1>
                <p class="m-0 max-w-2xl text-sm leading-relaxed text-slate-600">Define roles, review account assignments and control access to each module.</p>
            </div>
            <x-ui.button icon="plus" wire:click="createRole">Add New Role</x-ui.button>
        </header>

        <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
            <x-commons.stat-card compact label="Roles" :value="$metrics['total_roles'] ?? 0" icon="shield" description="Available access profiles" />
            <x-commons.stat-card compact label="Permissions" :value="$metrics['total_permissions'] ?? 0" icon="key-round" iconVariant="blue" description="Defined system permissions" />
            <x-commons.stat-card compact label="Assigned Accounts" :value="$metrics['assigned_users'] ?? 0" icon="users" description="Accounts in the community" />
            <x-commons.stat-card compact label="Modules" :value="$metrics['modules_count'] ?? 0" icon="layers" iconVariant="amber" description="Permission groups" />
        </div>
        <div aria-live="polite" aria-atomic="true">
            @if ($this->notice && !in_array($this->notice, ['Permissions saved.', 'Module permissions saved.'], true))<x-ui.alert type="success">{{ $this->notice }}</x-ui.alert>@endif
        </div>
        <x-commons.search-filter searchId="role-search" searchLabel="Search roles" placeholder="Search role name or description…" wire:model.live.debounce.350ms="search" wire:submit="resetPage" resetAction="clearFilters" />
        <p class="m-0 text-sm text-slate-600" wire:loading.delay role="status">Updating roles and permissions…</p>
        <x-ui.card bodyClass="p-0">
            <x-features.roles.role-table :roles="$roles" />
            {{ $roles->links('vendor.pagination.tailwind', ['reactive' => true]) }}
        </x-ui.card>

        <section id="permissions-matrix" aria-labelledby="permissions-heading" class="space-y-4 pt-2">
            <header class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-1">
                    <h2 id="permissions-heading" class="m-0 font-display text-xl font-bold text-slate-950">Permissions matrix</h2>
                    <p class="m-0 text-sm text-slate-600">Select a role to review its access. Changes save automatically.</p>
                </div>
                <x-ui.button variant="white" icon="plus" wire:click="createPermission">New permission</x-ui.button>
            </header>
            <div role="status" aria-live="polite" aria-atomic="true" class="text-sm text-primary">
                <span wire:loading.delay wire:target="togglePermission,toggleModule">Saving permissions…</span>
                @if (in_array($this->notice, ['Permissions saved.', 'Module permissions saved.'], true))
                    <span wire:loading.remove wire:target="togglePermission,toggleModule">{{ $this->notice }}</span>
                @endif
            </div>
            <x-ui.tabs :items="$roleTabs" />
            @if ($activeRole)
                <x-ui.card bodyClass="px-4 sm:px-5 py-2">
                    <x-slot:header>
                        <div class="space-y-1">
                            <h3 class="m-0 text-base font-semibold text-slate-950">{{ $activeRole->display_name }}</h3>
                            <p class="m-0 text-sm text-slate-600">{{ $activeRole->name === 'admin' ? 'Administrators always retain every permission.' : 'Enable only the access this role needs.' }}</p>
                        </div>
                    </x-slot:header>
                    @forelse ($permissions as $module => $modulePermissions)
                        @php
                            $isAdmin = $activeRole->name === 'admin';
                            $assignedIds = $activeRole->permissions->modelKeys();
                            $assignedCount = $isAdmin ? $modulePermissions->count() : $modulePermissions->whereIn('id', $assignedIds)->count();
                            $allEnabled = $assignedCount === $modulePermissions->count();
                        @endphp
                        <x-commons.accordion-item :id="'permissions-'.md5($module)" :question="$module.' · '.$assignedCount.' of '.$modulePermissions->count().' enabled'" :open="true" :exclusive="false" group="permissions" wire:key="permissions-{{ $activeRole->id }}-{{ md5($module) }}">
                            <div class="space-y-4">
                                <x-ui.checkbox :id="'module-'.md5($module)" label="Enable all permissions in this module" :checked="$allEnabled" :disabled="$isAdmin" :data-partial="$assignedCount > 0 && !$allEnabled ? 'true' : 'false'" x-data x-effect="$el.indeterminate = $el.dataset.partial === 'true'" :wire:change="'toggleModule('.json_encode($module).', $event.target.checked)'" wire:loading.attr="disabled" wire:target="toggleModule,togglePermission,selectRole" />
                                <div class="grid grid-cols-1 gap-4 border-t border-slate-100 pt-4 lg:grid-cols-2">
                                    @foreach ($modulePermissions as $permission)
                                        <div wire:key="permission-{{ $activeRole->id }}-{{ $permission->id }}" class="min-w-0 wrap-anywhere">
                                            <x-ui.checkbox :id="'permission-'.$permission->id" :label="$permission->display_name" :helper="$permission->description ?: $permission->name" :checked="$isAdmin || in_array($permission->id, $assignedIds, true)" :disabled="$isAdmin" wire:change="togglePermission({{ $permission->id }}, $event.target.checked)" wire:loading.attr="disabled" wire:target="toggleModule,togglePermission,selectRole" />
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </x-commons.accordion-item>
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
