<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Http\Requests\Api\Role\StoreRoleRequest;
use App\Http\Requests\Api\Role\UpdateRoleRequest;
use App\Models\Role;
use Livewire\Form;

class RoleForm extends Form
{
    public string $name = '';

    public string $display_name = '';

    public ?string $description = '';

    /** @var array<int, int|string> */
    public array $permissions = [];

    public function loadRole(?Role $role = null): void
    {
        $this->reset();
        if ($role) {
            $this->fill($role->only(['name', 'display_name', 'description']));
        }
    }

    /** @return array<string, mixed> */
    public function validatedFields(?Role $role = null): array
    {
        $request = $role ? new UpdateRoleRequest : new StoreRoleRequest;
        $rules = $role ? UpdateRoleRequest::rulesFor($role->id) : $request->rules();

        return $this->validate($rules, $request->messages());
    }
}
