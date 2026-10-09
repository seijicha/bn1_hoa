<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    /**
     * Display a listing of system audit logs with filters and summary metrics.
     */
    public function index(Request $request): View|JsonResponse
    {
        $metrics = [
            'total' => AuditLog::count(),
            'admin_events' => AuditLog::where('module', 'Administration')->count(),
            'auth_events' => AuditLog::where('module', 'Authentication')->count(),
            'today' => AuditLog::whereDate('created_at', today())->count(),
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

        if ($request->filled('q')) {
            $query->search((string) $request->input('q'));
        }

        if ($request->filled('module') && $request->input('module') !== 'all') {
            $query->module((string) $request->input('module'));
        }

        if ($request->filled('action') && $request->input('action') !== 'all') {
            $query->action((string) $request->input('action'));
        }

        if ($request->filled('date_from') || $request->filled('date_to')) {
            $query->dateRange(
                $request->input('date_from'),
                $request->input('date_to')
            );
        }

        $perPage = in_array($request->integer('per_page'), [15, 25, 50, 100], true)
            ? $request->integer('per_page')
            : 15;

        $logs = $query->latest('id')->paginate($perPage)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'logs' => $logs,
                'metrics' => $metrics,
                'modules' => $modules,
                'actions' => $actions,
            ]);
        }

        return view('features.audit.index', compact('logs', 'metrics', 'modules', 'actions'));
    }

    /**
     * Display single audit log event details.
     */
    public function show(AuditLog $auditLog, Request $request): JsonResponse
    {
        $auditLog->load('user');

        return response()->json([
            'success' => true,
            'audit_log' => $auditLog,
        ]);
    }
}
