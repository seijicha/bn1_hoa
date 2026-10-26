<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Services\AuditLogService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Url;

class AuditDirectory extends AdministrationComponent
{
    protected const string PERMISSION = 'administration.audit';

    protected const array FILTERS = ['search', 'module', 'action', 'dateFrom', 'dateTo'];

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: 'all')]
    public string $module = 'all';

    #[Url(except: 'all')]
    public string $action = 'all';

    #[Url(as: 'date_from', except: '')]
    public string $dateFrom = '';

    #[Url(as: 'date_to', except: '')]
    public string $dateTo = '';

    public function render(): View
    {
        $this->actor();
        $dates = ['dateFrom' => $this->dateFrom ?: null, 'dateTo' => $this->dateTo ?: null];
        $rules = ['dateFrom' => ['nullable', 'date_format:Y-m-d'], 'dateTo' => ['nullable', 'date_format:Y-m-d']];
        if ($this->dateFrom && $this->dateTo) {
            $rules['dateTo'][] = 'after_or_equal:dateFrom';
        }
        $validator = Validator::make($dates, $rules, [], ['dateFrom' => 'from date', 'dateTo' => 'to date']);
        $this->resetValidation(['dateFrom', 'dateTo']);
        foreach ($validator->errors()->messages() as $field => $messages) {
            $this->addError($field, $messages[0]);
        }
        $filters = [
            'q' => mb_substr(trim($this->search), 0, 200), 'module' => $this->module,
            'action' => $this->action, 'per_page' => $this->perPage,
        ];
        if (! $validator->fails()) {
            $filters += ['date_from' => $dates['dateFrom'], 'date_to' => $dates['dateTo']];
        }

        $data = app(AuditLogService::class)->getManagementData($filters);
        $data['logs']->withPath(route('admin.audit.index'))->appends($filters + ['date_from' => $this->dateFrom, 'date_to' => $this->dateTo]);

        return view('livewire.admin.audit-directory', $data);
    }
}
