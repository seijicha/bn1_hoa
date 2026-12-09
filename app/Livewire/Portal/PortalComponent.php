<?php

declare(strict_types=1);

namespace App\Livewire\Portal;

use App\Models\User;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

abstract class PortalComponent extends Component
{
    use WithPagination;

    protected const array FILTERS = [];

    #[Url(as: 'per_page', except: 15)]
    public int $perPage = 15;

    #[Locked]
    public string $notice = '';

    public function boot(): void
    {
        $this->resident();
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

    protected function resident(): User
    {
        $resident = auth()->user()?->fresh();
        abort_unless($resident && $resident->isResident() && $resident->is_active, 403);

        return $resident;
    }

    protected function normalizePageSize(): void
    {
        if (! in_array($this->perPage, [10, 15, 25, 50, 100], true)) {
            $this->perPage = 15;
        }
    }
}
