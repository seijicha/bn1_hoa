<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\UserForm;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;

class UserDirectory extends AdministrationComponent
{
    protected const string PERMISSION = 'administration.users';

    protected const array FILTERS = ['search', 'role', 'status'];

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: 'all')]
    public string $role = 'all';

    #[Url(except: 'all')]
    public string $status = 'all';

    #[Locked]
    public ?int $selectedUserId = null;

    public UserForm $form;

    public function createUser(): void
    {
        $this->actor();
        $this->selectedUserId = null;
        $this->form->loadUser();
        $this->resetValidation();
        $this->dispatch('ui-modal-open', id: 'create-user-modal');
    }

    public function editUser(int $userId): void
    {
        $this->actor();
        $user = User::findOrFail($userId);
        $this->selectedUserId = $user->id;
        $this->form->loadUser($user);
        $this->resetValidation();
        $this->dispatch('ui-modal-open', id: 'edit-user-modal');
    }

    public function showUser(int $userId): void
    {
        $this->actor();
        $this->selectedUserId = User::findOrFail($userId)->id;
        $this->dispatch('ui-modal-open', id: 'view-user-modal');
    }

    public function confirmUserAction(int $userId, string $action): void
    {
        $this->actor();
        abort_unless(in_array($action, ['delete', 'status', 'password'], true), 404);
        $this->selectedUserId = User::findOrFail($userId)->id;
        $this->resetValidation();
        $this->dispatch('ui-modal-open', id: $action.'-user-modal');
    }

    public function saveUser(): void
    {
        $actor = $this->actor();
        $user = $this->selectedUserId ? User::findOrFail($this->selectedUserId) : null;
        $fields = $this->form->validatedFields($user);
        if ($user?->id === $actor->id && (! $fields['is_active'] || $fields['role'] !== $actor->role)) {
            throw ValidationException::withMessages(['form.fields.is_active' => 'Keep your own account active and retain your current role.']);
        }
        DB::transaction(fn () => $user
            ? app(UserService::class)->updateUser($user, $fields)
            : app(UserService::class)->createUser($fields));
        $this->notice = $user ? 'User account updated.' : 'User account created.';
        $this->form->reset();
        $this->dispatch('ui-modal-close', id: $user ? 'edit-user-modal' : 'create-user-modal');
        $this->resetPage();
    }

    public function deleteUser(): void
    {
        $actor = $this->actor();
        $user = User::findOrFail($this->selectedUserId);
        $result = DB::transaction(fn () => app(UserService::class)->deleteUser($user, $actor));
        if (! $result['success']) {
            throw ValidationException::withMessages(['userAction' => $result['message']]);
        }
        $this->selectedUserId = null;
        $this->notice = $result['message'];
        $this->dispatch('ui-modal-close', id: 'delete-user-modal');
        $this->resetPage();
    }

    public function toggleStatus(): void
    {
        $actor = $this->actor();
        $user = User::findOrFail($this->selectedUserId);
        $result = DB::transaction(fn () => app(UserService::class)->toggleUserStatus($user, $actor));
        if (! $result['success']) {
            throw ValidationException::withMessages(['userAction' => $result['message']]);
        }
        $this->notice = $result['message'];
        $this->dispatch('ui-modal-close', id: 'status-user-modal');
    }

    public function resetPassword(): void
    {
        $this->actor();
        $user = User::findOrFail($this->selectedUserId);
        $result = DB::transaction(fn () => app(UserService::class)->resetUserPassword($user));
        $this->dispatch('user-password-generated', password: $result['temporary_password']);
        $this->notice = 'Password reset. Copy the temporary password before closing the dialog.';
    }

    public function render(): View
    {
        $this->actor();
        $data = app(UserService::class)->getManagementData([
            'q' => mb_substr(trim($this->search), 0, 200), 'role' => $this->role,
            'status' => in_array($this->status, ['active', 'inactive'], true) ? $this->status : 'all',
            'per_page' => $this->perPage,
        ]);
        $data['selectedUser'] = $this->selectedUserId ? User::find($this->selectedUserId) : null;
        $data['users']->withPath(route('admin.users.index'))->appends([
            'q' => $this->search, 'role' => $this->role, 'status' => $this->status, 'per_page' => $this->perPage,
        ]);

        return view('livewire.admin.user-directory', $data);
    }
}
