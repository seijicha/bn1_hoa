<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\BoardResolution\SetStatusBoardResolutionRequest;
use App\Http\Requests\Api\BoardResolution\StoreBoardResolutionRequest;
use App\Http\Requests\Api\BoardResolution\UpdateBoardResolutionRequest;
use App\Http\Resources\Api\BoardResolution\BoardResolutionResource;
use App\Models\BoardResolution;
use App\Services\BoardResolutionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class BoardResolutionController extends Controller
{
    public function __construct(
        protected BoardResolutionService $boardResolutionService
    ) {}

    /**
     * Display a listing of board resolutions with filters, pagination, and metrics.
     */
    public function index(Request $request): View|JsonResponse
    {
        $data = $this->boardResolutionService->getManagementData($request->query());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'resolutions' => BoardResolutionResource::collection($data['resolutions'])->response()->getData(true),
                'metrics' => $data['metrics'],
                'categories' => $data['categories'],
                'years' => $data['years'],
            ]);
        }

        return view('features.resolutions.index', $data);
    }

    /**
     * Store a newly created board resolution.
     */
    public function store(StoreBoardResolutionRequest $request): JsonResponse
    {
        $resolution = $this->boardResolutionService->create($request->validated());

        return (new BoardResolutionResource($resolution))
            ->additional([
                'success' => true,
                'message' => "Board Resolution '{$resolution->resolution_number}' was successfully recorded.",
            ])
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified board resolution.
     */
    public function show(BoardResolution $resolution): JsonResponse
    {
        $resolution->loadMissing('author');

        return response()->json([
            'success' => true,
            'resolution' => new BoardResolutionResource($resolution),
        ]);
    }

    /**
     * Update the specified board resolution.
     */
    public function update(UpdateBoardResolutionRequest $request, BoardResolution $resolution): JsonResponse
    {
        $updated = $this->boardResolutionService->update($resolution, $request->validated());

        return (new BoardResolutionResource($updated))
            ->additional([
                'success' => true,
                'message' => "Board Resolution '{$updated->resolution_number}' was successfully updated.",
            ])
            ->response();
    }

    /**
     * Remove the specified board resolution.
     */
    public function destroy(BoardResolution $resolution): JsonResponse
    {
        $this->boardResolutionService->delete($resolution);

        return response()->json([
            'success' => true,
            'message' => "Board Resolution '{$resolution->resolution_number}' was successfully removed.",
        ]);
    }

    /**
     * Transition the status of the specified board resolution.
     */
    public function setStatus(SetStatusBoardResolutionRequest $request, BoardResolution $resolution): JsonResponse
    {
        $updated = $this->boardResolutionService->setStatus($resolution, $request->validated('status'));

        return (new BoardResolutionResource($updated))
            ->additional([
                'success' => true,
                'message' => "Board Resolution '{$updated->resolution_number}' status was updated to '{$updated->status_label}'.",
            ])
            ->response();
    }
}
