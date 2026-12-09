<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Reservation\SetFacilityReservationStatusRequest;
use App\Http\Requests\Api\Reservation\StoreFacilityReservationRequest;
use App\Http\Requests\Api\Reservation\UpdateFacilityReservationRequest;
use App\Http\Resources\Api\Reservation\FacilityReservationResource;
use App\Models\FacilityReservation;
use App\Services\FacilityReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FacilityReservationController extends Controller
{
    public function __construct(
        protected FacilityReservationService $reservationService
    ) {}

    /**
     * Display the Reservation Calendar view or JSON API dataset.
     */
    public function index(Request $request): View|JsonResponse
    {
        $data = $this->reservationService->getManagementData($request->query());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'reservations' => FacilityReservationResource::collection($data['reservations'])->response()->getData(true),
                'metrics' => $data['metrics'],
                'calendar_days' => $data['calendarDays'],
                'current_month' => $data['currentMonthValue'],
            ]);
        }

        return view('features.reservations.index', $data);
    }

    /**
     * Store a newly created facility reservation.
     */
    public function store(StoreFacilityReservationRequest $request): JsonResponse
    {
        $reservation = DB::transaction(fn () => $this->reservationService->create($request->validated()));

        return (new FacilityReservationResource($reservation))
            ->additional([
                'success' => true,
                'message' => "Reservation '{$reservation->reference_code}' was successfully scheduled.",
            ])
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified facility reservation.
     */
    public function show(FacilityReservation $facilityReservation): JsonResponse
    {
        $facilityReservation->loadMissing(['facility', 'resident', 'reviewer']);

        return response()->json([
            'success' => true,
            'reservation' => new FacilityReservationResource($facilityReservation),
        ]);
    }

    /**
     * Update the specified facility reservation.
     */
    public function update(UpdateFacilityReservationRequest $request, FacilityReservation $facilityReservation): JsonResponse
    {
        $updated = DB::transaction(fn () => $this->reservationService->update($facilityReservation, $request->validated()));

        return (new FacilityReservationResource($updated))
            ->additional([
                'success' => true,
                'message' => "Reservation '{$updated->reference_code}' was successfully updated.",
            ])
            ->response();
    }

    /**
     * Transition the status of a facility reservation.
     */
    public function setStatus(SetFacilityReservationStatusRequest $request, FacilityReservation $facilityReservation): JsonResponse
    {
        $validated = $request->validated();
        $updated = DB::transaction(fn () => $this->reservationService->setStatus(
            $facilityReservation,
            (string) $validated['status'],
            $validated
        ));

        return (new FacilityReservationResource($updated))
            ->additional([
                'success' => true,
                'message' => "Reservation '{$updated->reference_code}' status updated to {$updated->status_label}.",
            ])
            ->response();
    }

    /**
     * Remove the specified facility reservation.
     */
    public function destroy(FacilityReservation $facilityReservation): JsonResponse
    {
        $code = $facilityReservation->reference_code;
        DB::transaction(fn () => $this->reservationService->delete($facilityReservation));

        return response()->json([
            'success' => true,
            'message' => "Reservation '{$code}' was permanently removed.",
        ]);
    }
}
