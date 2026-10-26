<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;

class AuditLogService
{
    /**
     * Retrieve paginated audit logs, aggregate metrics, and distinct filter options.
     *
     * @param  array<string, mixed>  $filters
     * @return array{
     *     logs: LengthAwarePaginator<AuditLog>,
     *     metrics: array{total: int, admin_events: int, auth_events: int, today: int},
     *     modules: list<string>,
     *     actions: list<string>
     * }
     */
    public function getManagementData(array $filters = []): array
    {
        $todayStart = Carbon::now('Asia/Manila')->startOfDay()->setTimezone('UTC');
        $todayEnd = Carbon::now('Asia/Manila')->endOfDay()->setTimezone('UTC');

        $metrics = [
            'total' => AuditLog::count(),
            'admin_events' => AuditLog::where('module', 'Administration')->count(),
            'auth_events' => AuditLog::where('module', 'Authentication')->count(),
            'today' => AuditLog::whereBetween('created_at', [$todayStart, $todayEnd])->count(),
        ];

        $modules = AuditLog::query()
            ->select('module')
            ->distinct()
            ->orderBy('module')
            ->pluck('module')
            ->all();

        $actions = AuditLog::query()
            ->select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action')
            ->all();

        $query = AuditLog::query()->with('user');

        if (! empty($filters['q'])) {
            $query->search((string) $filters['q']);
        }

        if (! empty($filters['module']) && $filters['module'] !== 'all') {
            $query->module((string) $filters['module']);
        }

        if (! empty($filters['action']) && $filters['action'] !== 'all') {
            $query->action((string) $filters['action']);
        }

        $dateRules = ['date_from' => ['nullable', 'date_format:Y-m-d'], 'date_to' => ['nullable', 'date_format:Y-m-d']];
        if (! empty($filters['date_from']) && ! empty($filters['date_to'])) {
            $dateRules['date_to'][] = 'after_or_equal:date_from';
        }
        if ((! empty($filters['date_from']) || ! empty($filters['date_to'])) && Validator::make($filters, $dateRules)->passes()) {
            $query->dateRange(
                $filters['date_from'] ?? null,
                $filters['date_to'] ?? null
            );
        }

        $perPage = (isset($filters['per_page']) && in_array((int) $filters['per_page'], [10, 15, 25, 50, 100], true))
            ? (int) $filters['per_page']
            : 15;

        $logs = $query->orderByDesc('id')->paginate($perPage)->withQueryString();

        return [
            'logs' => $logs,
            'metrics' => $metrics,
            'modules' => $modules,
            'actions' => $actions,
        ];
    }
}
