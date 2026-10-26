<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\AdvisoryForm;
use App\Models\Advisory;
use App\Services\AdvisoryService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;

class AdvisoryManager extends AdministrationComponent
{
    protected const string PERMISSION = 'governance.advisories';

    protected const array FILTERS = ['search', 'status', 'category', 'pinned'];

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: 'all')]
    public string $status = 'all';

    #[Url(except: 'all')]
    public string $category = 'all';

    #[Url(as: 'is_pinned', except: 'all')]
    public string $pinned = 'all';

    #[Locked]
    public ?int $selectedAdvisoryId = null;

    #[Locked]
    public string $pendingAction = '';

    public AdvisoryForm $form;

    public function createAdvisory(): void
    {
        $this->actor();
        $this->selectedAdvisoryId = null;
        $this->form->loadAdvisory();
        $this->resetValidation();
        $this->dispatch('ui-modal-open', id: 'create-advisory-modal');
    }

    public function editAdvisory(int $id): void
    {
        $this->actor();
        $advisory = Advisory::findOrFail($id);
        $this->selectedAdvisoryId = $advisory->id;
        $this->form->loadAdvisory($advisory);
        $this->resetValidation();
        $this->dispatch('ui-modal-open', id: 'edit-advisory-modal');
    }

    public function showAdvisory(int $id): void
    {
        $this->actor();
        $this->selectedAdvisoryId = Advisory::findOrFail($id)->id;
        $this->dispatch('ui-modal-open', id: 'view-advisory-modal');
    }

    public function saveAdvisory(): void
    {
        $actor = $this->actor();
        $advisory = $this->selectedAdvisoryId ? Advisory::findOrFail($this->selectedAdvisoryId) : null;
        $fields = $this->form->validatedFields();
        DB::transaction(fn () => $advisory
            ? app(AdvisoryService::class)->update($advisory, $fields)
            : app(AdvisoryService::class)->create($fields, $actor->id));
        $this->notice = $advisory ? 'Advisory updated.' : 'Advisory created.';
        $this->form->reset();
        $this->dispatch('ui-modal-close', id: $advisory ? 'edit-advisory-modal' : 'create-advisory-modal');
        $this->resetPage();
    }

    public function togglePin(int $id): void
    {
        $this->actor();
        $advisory = DB::transaction(fn () => app(AdvisoryService::class)->togglePin(Advisory::lockForUpdate()->findOrFail($id)));
        $this->notice = $advisory->is_pinned ? 'Advisory pinned.' : 'Advisory unpinned.';
    }

    public function confirmAdvisoryAction(int $id, string $action): void
    {
        $this->actor();
        abort_unless(in_array($action, ['published', 'draft', 'archived', 'delete'], true), 404);
        $this->selectedAdvisoryId = Advisory::findOrFail($id)->id;
        $this->pendingAction = $action;
        $this->dispatch('ui-modal-open', id: 'delete-advisory-modal');
    }

    public function applyAdvisoryAction(): void
    {
        $this->actor();
        abort_unless(in_array($this->pendingAction, ['published', 'draft', 'archived', 'delete'], true), 404);
        DB::transaction(function (): void {
            $advisory = Advisory::lockForUpdate()->findOrFail($this->selectedAdvisoryId);
            if ($this->pendingAction === 'delete') {
                app(AdvisoryService::class)->delete($advisory);
            } else {
                app(AdvisoryService::class)->setStatus($advisory, $this->pendingAction);
            }
        });
        $this->notice = $this->pendingAction === 'delete' ? 'Advisory deleted.' : 'Advisory status updated.';
        if ($this->pendingAction === 'delete') {
            $this->selectedAdvisoryId = null;
        }
        $this->pendingAction = '';
        $this->dispatch('ui-modal-close', id: 'delete-advisory-modal');
        $this->resetPage();
    }

    public function render(): View
    {
        $this->actor();
        $filters = [
            'q' => mb_substr(trim($this->search), 0, 200),
            'status' => in_array($this->status, ['published', 'draft', 'archived'], true) ? $this->status : 'all',
            'category' => in_array($this->category, ['general', 'emergency', 'security', 'maintenance', 'events'], true) ? $this->category : 'all',
            'is_pinned' => in_array($this->pinned, ['0', '1'], true) ? $this->pinned : 'all',
            'per_page' => $this->perPage,
        ];
        $data = app(AdvisoryService::class)->getManagementData($filters);
        $data['advisories']->withPath(route('admin.advisories.index'))->appends($filters);
        $data['selectedAdvisory'] = $this->selectedAdvisoryId ? Advisory::with('author')->find($this->selectedAdvisoryId) : null;

        return view('livewire.admin.advisory-manager', $data);
    }
}
