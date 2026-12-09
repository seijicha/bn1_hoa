<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

abstract class AdministrationComponent extends Component
{
    use WithPagination;

    protected const string PERMISSION = '';

    protected const array FILTERS = [];

    #[Url(as: 'per_page', except: 15)]
    public int $perPage = 15;

    #[Locked]
    public string $notice = '';

    public function boot(): void
    {
        $this->actor();
    }

    public function mount(): void
    {
        $this->normalizePageSize();
    }

    public function dehydrate(): void
    {
        if ($this->notice !== '') {
            $this->dispatch('ui-notify', type: 'success', message: $this->notice);
            $this->notice = '';
        }
    }

    public function updated(string $property): void
    {
        if ($property === 'perPage' || in_array($property, static::FILTERS, true)) {
            $this->normalizePageSize();
            $this->resetPage();
        }
    }

    public function clearFilters(): void
    {
        $this->reset(static::FILTERS);
        $this->resetValidation();
        $this->resetPage();
    }

    protected function actor(): User
    {
        $actor = auth()->user()?->fresh(['roleModel.permissions']);
        abort_unless($actor && $actor->isAdmin() && $actor->is_active && $actor->hasPermissionTo(static::PERMISSION), 403);

        return $actor;
    }

    protected function normalizePageSize(): void
    {
        if (! in_array($this->perPage, [10, 15, 25, 50, 100], true)) {
            $this->perPage = 15;
        }
    }
}
