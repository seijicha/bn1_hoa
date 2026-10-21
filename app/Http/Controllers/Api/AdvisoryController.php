<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Advisory\SetStatusAdvisoryRequest;
use App\Http\Requests\Api\Advisory\StoreAdvisoryRequest;
use App\Http\Requests\Api\Advisory\UpdateAdvisoryRequest;
use App\Http\Resources\Api\Advisory\AdvisoryResource;
use App\Models\Advisory;
use App\Services\AdvisoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class AdvisoryController extends Controller
{
    public function __construct(
        protected AdvisoryService $advisoryService
    ) {}

    /**
     * Display a listing of advisories with filters, pagination, and metrics.
     */
    public function index(Request $request): View|JsonResponse
    {
        $data = $this->advisoryService->getManagementData($request->query());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'advisories' => AdvisoryResource::collection($data['advisories'])->response()->getData(true),
                'metrics' => $data['metrics'],
                'categories' => $data['categories'],
            ]);
        }

        return view('features.advisories.index', $data);
    }

    /**
     * Store a newly created advisory.
     */
    public function store(StoreAdvisoryRequest $request): JsonResponse
    {
        $advisory = $this->advisoryService->create($request->validated());

        return (new AdvisoryResource($advisory))
            ->additional([
                'success' => true,
                'message' => "Advisory '{$advisory->title}' was successfully created.",
            ])
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified advisory notice.
     */
    public function show(Advisory $advisory): JsonResponse
    {
        $advisory->loadMissing('author');

        return response()->json([
            'success' => true,
            'advisory' => new AdvisoryResource($advisory),
        ]);
    }

    /**
     * Update the specified advisory notice.
     */
    public function update(UpdateAdvisoryRequest $request, Advisory $advisory): JsonResponse
    {
        $updated = $this->advisoryService->update($advisory, $request->validated());

        return (new AdvisoryResource($updated))
            ->additional([
                'success' => true,
                'message' => "Advisory '{$updated->title}' was successfully updated.",
            ])
            ->response();
    }

    /**
     * Remove the specified advisory notice.
     */
    public function destroy(Advisory $advisory): JsonResponse
    {
        $title = $advisory->title;
        $this->advisoryService->delete($advisory);

        return response()->json([
            'success' => true,
            'message' => "Advisory '{$title}' was successfully deleted.",
        ]);
    }

    /**
     * Toggle the pinned status of an advisory.
     */
    public function togglePin(Advisory $advisory): JsonResponse
    {
        $updated = $this->advisoryService->togglePin($advisory);
        $statusText = $updated->is_pinned ? 'pinned to top' : 'unpinned';

        return (new AdvisoryResource($updated))
            ->additional([
                'success' => true,
                'message' => "Advisory '{$updated->title}' is now {$statusText}.",
            ])
            ->response();
    }

    /**
     * Update the lifecycle publishing status of an advisory.
     */
    public function setStatus(SetStatusAdvisoryRequest $request, Advisory $advisory): JsonResponse
    {
        $status = (string) $request->validated('status');
        $updated = $this->advisoryService->setStatus($advisory, $status);

        return (new AdvisoryResource($updated))
            ->additional([
                'success' => true,
                'message' => "Advisory '{$updated->title}' status set to '{$status}'.",
            ])
            ->response();
    }
}
