<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\OfficialReceipt\StoreOfficialReceiptRequest;
use App\Http\Requests\Api\OfficialReceipt\VoidOfficialReceiptRequest;
use App\Http\Resources\Api\OfficialReceipt\OfficialReceiptResource;
use App\Models\OfficialReceipt;
use App\Services\OfficialReceiptService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class OfficialReceiptController extends Controller
{
    public function __construct(
        protected OfficialReceiptService $receiptService
    ) {}

    /**
     * Display the Official Receipts management view or JSON dataset.
     */
    public function index(Request $request): View|JsonResponse
    {
        $data = $this->receiptService->getManagementData($request->query());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'receipts' => OfficialReceiptResource::collection($data['receipts'])->response()->getData(true),
                'metrics' => $data['metrics'],
                'categories' => $data['categories'],
                'payment_methods' => $data['paymentMethods'],
                'next_or_number' => $data['nextOrNumber'],
            ]);
        }

        return view('features.receipts.index', $data);
    }

    /**
     * Store and issue a newly created official receipt.
     */
    public function store(StoreOfficialReceiptRequest $request): JsonResponse
    {
        $receipt = $this->receiptService->create(
            $request->validated(),
            (int) $request->user()->id
        );

        return (new OfficialReceiptResource($receipt))
            ->additional([
                'success' => true,
                'message' => "Official Receipt '{$receipt->or_number}' for {$receipt->formatted_amount} was successfully issued.",
            ])
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified official receipt.
     */
    public function show(OfficialReceipt $officialReceipt): JsonResponse
    {
        $officialReceipt->loadMissing(['user', 'issuedBy', 'voidedBy', 'facilityReservation.facility']);

        return response()->json([
            'success' => true,
            'receipt' => new OfficialReceiptResource($officialReceipt),
        ]);
    }

    /**
     * Void the specified official receipt.
     */
    public function void(VoidOfficialReceiptRequest $request, OfficialReceipt $officialReceipt): JsonResponse
    {
        $receipt = $this->receiptService->void(
            $officialReceipt,
            $request->validated('reason'),
            (int) $request->user()->id
        );

        return (new OfficialReceiptResource($receipt))
            ->additional([
                'success' => true,
                'message' => "Official Receipt '{$receipt->or_number}' has been voided.",
            ])
            ->response();
    }
}
