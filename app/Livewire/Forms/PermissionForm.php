<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Http\Requests\Api\Role\StorePermissionRequest;
use Livewire\Form;

class PermissionForm extends Form
{
    public string $name = '';

    public string $display_name = '';

    public string $module = '';

    public ?string $description = '';

    /** @return array<string, mixed> */
    public function validatedFields(): array
    {
        $request = new StorePermissionRequest;

        return $this->validate($request->rules(), $request->messages());
    }
}
