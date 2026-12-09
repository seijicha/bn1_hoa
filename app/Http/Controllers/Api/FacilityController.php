<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Facility\StoreFacilityRequest;
use App\Http\Requests\Api\Facility\UpdateFacilityAvailabilityRequest;
use App\Http\Requests\Api\Facility\UpdateFacilityRequest;
use App\Http\Resources\Api\Facility\FacilityResource;
use App\Models\Facility;
use App\Services\FacilityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function __construct(
        protected FacilityService $facilityService
    ) {}

    /**
     * Display a listing of facilities with filters, pagination, and metrics.
     */
    public function index(Request $request): View|JsonResponse
    {
        $data = $this->facilityService->getManagementData($request->query());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'facilities' => FacilityResource::collection($data['facilities'])->response()->getData(true),
                'metrics' => $data['metrics'],
                'categories' => $data['categories'],
            ]);
        }

        return view('features.facilities.index', $data);
    }

    /**
     * Store a newly created community facility.
     */
    public function store(StoreFacilityRequest $request): JsonResponse
    {
        $facility = DB::transaction(fn () => $this->facilityService->create($request->validated()));

        return (new FacilityResource($facility))
            ->additional([
                'success' => true,
                'message' => "Facility '{$facility->name}' was successfully created.",
            ])
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified community facility.
     */
    public function show(Facility $facility): JsonResponse
    {
        $facility->loadMissing('creator');

        return response()->json([
            'success' => true,
            'facility' => new FacilityResource($facility),
        ]);
    }

    /**
     * Update the specified community facility.
     */
    public function update(UpdateFacilityRequest $request, Facility $facility): JsonResponse
    {
        $updated = DB::transaction(fn () => $this->facilityService->update($facility, $request->validated()));

        return (new FacilityResource($updated))
            ->additional([
                'success' => true,
                'message' => "Facility '{$updated->name}' was successfully updated.",
            ])
            ->response();
    }

    /**
     * Update the date and time reservation availability for a facility.
     */
    public function updateAvailability(UpdateFacilityAvailabilityRequest $request, Facility $facility): JsonResponse
    {
        $updated = DB::transaction(fn () => $this->facilityService->updateAvailability($facility, $request->validated()));

        return (new FacilityResource($updated))
            ->additional([
                'success' => true,
                'message' => "Reservation availability for '{$updated->name}' was successfully updated.",
            ])
            ->response();
    }

    /**
     * Toggle whether a facility is open for reservation.
     */
    public function toggleReservation(Facility $facility): JsonResponse
    {
        $updated = DB::transaction(fn () => $this->facilityService->toggleReservationOpen($facility));
        $stateText = $updated->is_open_for_reservation ? 'open for reservation' : 'closed for reservation';

        return (new FacilityResource($updated))
            ->additional([
                'success' => true,
                'message' => "Facility '{$updated->name}' is now {$stateText}.",
            ])
            ->response();
    }

    /**
     * Remove the specified community facility.
     */
    public function destroy(Facility $facility): JsonResponse
    {
        $name = $facility->name;
        DB::transaction(fn () => $this->facilityService->delete($facility));

        return response()->json([
            'success' => true,
            'message' => "Facility '{$name}' was successfully deleted.",
        ]);
    }
}
