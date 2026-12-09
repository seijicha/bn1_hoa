<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\PermissionForm;
use App\Livewire\Forms\RoleForm;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\RoleService;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;

class RoleDirectory extends AdministrationComponent
{
    protected const string PERMISSION = 'administration.roles';

    protected const array FILTERS = ['search'];

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'active_role', except: '')]
    public string $activeRoleSlug = '';

    #[Locked]
    public ?int $selectedRoleId = null;

    public RoleForm $form;

    public PermissionForm $permissionForm;

    public function selectRole(string $slug): void
    {
        $this->actor();
        $this->activeRoleSlug = Role::where('name', $slug)
            ->where('name', '!=', User::ROLE_RESIDENT)
            ->firstOrFail()
            ->name;
        $this->notice = '';
        $this->resetValidation();
    }

    public function createRole(): void
    {
        $this->actor();
        $this->selectedRoleId = null;
        $this->form->loadRole();
        $this->resetValidation();
        $this->dispatch('ui-modal-open', id: 'create-role-modal');
    }

    public function editRole(int $roleId): void
    {
        $this->actor();
        $role = Role::findOrFail($roleId);
        $this->selectedRoleId = $role->id;
        $this->form->loadRole($role);
        $this->resetValidation();
        $this->dispatch('ui-modal-open', id: 'edit-role-modal');
    }

    public function saveRole(): void
    {
        $this->actor();
        $role = $this->selectedRoleId ? Role::findOrFail($this->selectedRoleId) : null;
        $fields = $this->form->validatedFields($role);
        if ($role && $role->name !== $fields['name'] && ($role->isSystem() || $role->users()->exists())) {
            throw ValidationException::withMessages(['form.name' => 'Keep the identifier of a system role or a role assigned to users.']);
        }
        $saved = DB::transaction(fn () => $role
            ? app(RoleService::class)->updateRole($role, $fields)
            : app(RoleService::class)->createRole($fields, array_map('intval', $fields['permissions'] ?? [])));
        $this->activeRoleSlug = $saved->name;
        $this->notice = $role ? 'Role details updated.' : 'Role created. Review its permissions below.';
        $this->form->reset();
        $this->dispatch('ui-modal-close', id: $role ? 'edit-role-modal' : 'create-role-modal');
        $this->resetPage();
    }

    public function confirmDelete(int $roleId): void
    {
        $this->actor();
        $this->selectedRoleId = Role::findOrFail($roleId)->id;
        $this->resetValidation();
        $this->dispatch('ui-modal-open', id: 'delete-role-modal');
    }

    public function deleteRole(): void
    {
        $this->actor();
        $role = Role::findOrFail($this->selectedRoleId);
        $result = DB::transaction(fn () => app(RoleService::class)->deleteRole($role));
        if (! $result['success']) {
            throw ValidationException::withMessages(['roleAction' => $result['message']]);
        }
        if ($this->activeRoleSlug === $role->name) {
            $this->activeRoleSlug = '';
        }
        $this->selectedRoleId = null;
        $this->notice = $result['message'];
        $this->dispatch('ui-modal-close', id: 'delete-role-modal');
        $this->resetPage();
    }

    public function createPermission(): void
    {
        $this->actor();
        $this->permissionForm->reset();
        $this->resetValidation();
        $this->dispatch('ui-modal-open', id: 'create-permission-modal');
    }

    public function savePermission(): void
    {
        $this->actor();
        $fields = $this->permissionForm->validatedFields();
        DB::transaction(fn () => app(RoleService::class)->createPermission($fields));
        $this->permissionForm->reset();
        $this->notice = 'Permission created. Assign it to the appropriate roles below.';
        $this->dispatch('ui-modal-close', id: 'create-permission-modal');
    }

    public function togglePermission(int $permissionId, bool $enabled): void
    {
        $this->actor();
        Permission::findOrFail($permissionId);
        DB::transaction(function () use ($permissionId, $enabled): void {
            $role = $this->permissionRole();
            $ids = $role->permissions()->pluck('permissions.id')->all();
            $ids = array_values(array_diff($ids, [$permissionId]));
            if ($enabled) {
                $ids[] = $permissionId;
            }
            app(RoleService::class)->syncRolePermissions($role, $ids);
        });
        $this->notice = 'Permissions saved.';
    }

    public function toggleModule(string $module, bool $enabled): void
    {
        $this->actor();
        $moduleIds = Permission::where('module', $module)->pluck('id')->all();
        abort_if($moduleIds === [], 404);
        DB::transaction(function () use ($moduleIds, $enabled): void {
            $role = $this->permissionRole();
            $ids = $role->permissions()->pluck('permissions.id')->all();
            $ids = $enabled ? array_values(array_unique(array_merge($ids, $moduleIds))) : array_values(array_diff($ids, $moduleIds));
            app(RoleService::class)->syncRolePermissions($role, $ids);
        });
        $this->notice = 'Module permissions saved.';
    }

    protected function permissionRole(): Role
    {
        $query = Role::query()->where('name', '!=', User::ROLE_RESIDENT);

        if ($this->activeRoleSlug !== '') {
            $query->where('name', $this->activeRoleSlug);
        }

        return $query->lockForUpdate()->firstOrFail();
    }

    public function render(): View
    {
        $this->actor();
        $data = app(RoleService::class)->getRoleManagementData($this->activeRoleSlug);
        $data['roleOptions'] = $data['roles'];
        $filtered = $data['roles']->filter(fn (Role $role): bool => $this->search === '' || str_contains(mb_strtolower($role->display_name.' '.$role->name.' '.$role->description), mb_strtolower(trim($this->search))));
        $data['roles'] = new LengthAwarePaginator($filtered->forPage($this->getPage(), $this->perPage)->values(), $filtered->count(), $this->perPage, $this->getPage(), ['path' => route('admin.roles.index'), 'query' => ['q' => $this->search, 'active_role' => $this->activeRoleSlug, 'per_page' => $this->perPage]]);
        $data['selectedRole'] = $this->selectedRoleId ? Role::find($this->selectedRoleId) : null;

        return view('livewire.admin.role-directory', $data);
    }
}
