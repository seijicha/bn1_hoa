<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Resident\StoreResidentRequest;
use App\Http\Requests\Api\Resident\UpdateResidentRequest;
use App\Http\Resources\Api\Resident\ResidentResource;
use App\Models\User;
use App\Services\ResidentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResidentController extends Controller
{
    public function __construct(
        protected ResidentService $residentService
    ) {}

    /**
     * Display a listing of residents with search, filters, and summary metrics.
     */
    public function index(Request $request): View|JsonResponse
    {
        $data = $this->residentService->getManagementData($request->query());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'residents' => ResidentResource::collection($data['residents'])->response()->getData(true),
                'metrics' => $data['metrics'],
                'streets' => $data['streets'],
            ]);
        }

        return view('features.residents.index', $data);
    }

    /**
     * Store a newly created resident in the directory.
     */
    public function store(StoreResidentRequest $request): RedirectResponse|JsonResponse
    {
        $resident = $this->residentService->createResident($request->validated());
        $message = "Resident '{$resident->name}' registered successfully.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'resident' => new ResidentResource($resident),
            ], 201);
        }

        return redirect()->route('admin.residents.index')->with('success', $message);
    }

    /**
     * Display the specified resident details.
     */
    public function show(Request $request, User $resident): JsonResponse|RedirectResponse
    {
        abort_unless($resident->isResident(), 404);
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'resident' => new ResidentResource($resident),
            ]);
        }

        return redirect()->route('admin.residents.index');
    }

    /**
     * Update the specified resident in storage.
     */
    public function update(UpdateResidentRequest $request, User $resident): RedirectResponse|JsonResponse
    {
        abort_unless($resident->isResident(), 404);
        $updatedResident = $this->residentService->updateResident($resident, $request->validated());
        $message = "Resident '{$updatedResident->name}' updated successfully.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'resident' => new ResidentResource($updatedResident),
            ], 200);
        }

        return redirect()->route('admin.residents.index')->with('success', $message);
    }

    /**
     * Remove the specified resident from storage.
     */
    public function destroy(Request $request, User $resident): RedirectResponse|JsonResponse
    {
        abort_unless($resident->isResident(), 404);
        $name = $resident->name;
        $this->residentService->deleteResident($resident);
        $message = "Resident '{$name}' deleted successfully.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return redirect()->route('admin.residents.index')->with('success', $message);
    }

    /**
     * Toggle the active status of the specified resident.
     */
    public function toggleStatus(Request $request, User $resident): RedirectResponse|JsonResponse
    {
        abort_unless($resident->isResident(), 404);
        $updatedResident = $this->residentService->toggleStatus($resident);
        $statusText = $updatedResident->is_active ? 'activated' : 'deactivated';
        $message = "Resident '{$updatedResident->name}' has been {$statusText}.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'resident' => new ResidentResource($updatedResident),
            ]);
        }

        return redirect()->route('admin.residents.index')->with('success', $message);
    }
}
