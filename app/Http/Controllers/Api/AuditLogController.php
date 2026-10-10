<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Audit\AuditLogResource;
use App\Services\AuditLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function __construct(
        protected AuditLogService $auditLogService
    ) {}

    /**
     * Display a listing of system audit logs with filters and summary metrics.
     */
    public function index(Request $request): View|JsonResponse
    {
        $data = $this->auditLogService->getManagementData($request->query());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'logs' => AuditLogResource::collection($data['logs'])->response()->getData(true),
                'metrics' => $data['metrics'],
                'modules' => $data['modules'],
                'actions' => $data['actions'],
            ]);
        }

        return view('features.audit.index', $data);
    }
}
