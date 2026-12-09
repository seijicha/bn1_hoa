<?php

declare(strict_types=1);

namespace App\Livewire\Portal;

use App\Services\ResidentPortalService;
use Illuminate\Contracts\View\View;

class ResidentDashboard extends PortalComponent
{
    public function render(ResidentPortalService $portalService): View
    {
        $resident = $this->resident();
        $data = $portalService->getDashboardData($resident);

        return view('livewire.portal.resident-dashboard', [
            'resident' => $resident,
            'metrics' => $data['metrics'],
            'upcomingReservations' => $data['upcomingReservations'],
            'recentReceipts' => $data['recentReceipts'],
            'repliedInquiries' => $data['repliedInquiries'],
            'latestAdvisories' => $data['latestAdvisories'],
            'latestVerification' => $data['latestVerification'],
        ]);
    }
}
