<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\User;
use App\Services\DashboardService;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class DashboardOverview extends Component
{
    public function boot(): void
    {
        $this->actor();
    }

    protected function actor(): User
    {
        $actor = auth()->user()?->fresh(['roleModel.permissions']);
        abort_unless($actor && $actor->isAdmin() && $actor->is_active, 403);

        return $actor;
    }

    public function render(): View
    {
        return view('livewire.admin.dashboard-overview', app(DashboardService::class)->getOverview($this->actor()));
    }
}
