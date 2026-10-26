<?php

declare(strict_types=1);

namespace App\Livewire\Portal;

use App\Services\AdvisoryService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;

class AdvisoryDirectory extends Component
{
    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: 'all')]
    public string $category = 'all';

    #[Locked]
    public ?int $selectedAdvisoryId = null;

    protected AdvisoryService $advisoryService;

    public function boot(AdvisoryService $advisoryService): void
    {
        $this->advisoryService = $advisoryService;
    }

    public function showAdvisory(int $advisoryId): void
    {
        $advisory = $this->advisoryService->getPublicAdvisory($advisoryId);
        $this->selectedAdvisoryId = $advisory->id;
        $this->dispatch('ui-modal-open', id: 'advisoryDetailsModal');
    }

    public function render(): View
    {
        $categories = [
            'all' => 'All', 'emergency' => 'Emergency', 'security' => 'Security',
            'maintenance' => 'Maintenance', 'events' => 'Community Event', 'general' => 'General Announcement',
        ];
        $category = array_key_exists($this->category, $categories) ? $this->category : 'all';
        $advisories = $this->advisoryService->getPublicAdvisories(['q' => mb_substr(trim($this->search), 0, 200), 'category' => $category]);
        $selectedAdvisory = $this->selectedAdvisoryId ? $this->advisoryService->getPublicAdvisory($this->selectedAdvisoryId) : null;
        $selectedContent = $selectedAdvisory?->plain_content ?? '';

        return view('livewire.portal.advisory-directory', compact('advisories', 'categories', 'category', 'selectedAdvisory', 'selectedContent'));
    }
}
