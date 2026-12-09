<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\OfficialReceipt;
use App\Models\User;
use App\Services\OfficialReceiptService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

describe('OfficialReceiptService Unit Tests', function () {
    beforeEach(function () {
        $this->service = new OfficialReceiptService;
        $this->user = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);
    });

    it('generates sequential official receipt numbers', function () {
        $year = Carbon::now()->format('Y');

        OfficialReceipt::factory()->create([
            'or_number' => "OR-{$year}-1099",
            'issued_by' => $this->user->id,
        ]);

        $nextOr = $this->service->generateNextOrNumber();
        expect($nextOr)->toBe("OR-{$year}-1100");
    });

    it('translates numbers to Philippine Peso words accurately', function () {
        expect(OfficialReceiptService::amountInWords(1200.00))
            ->toBe('One Thousand Two Hundred Pesos Only');

        expect(OfficialReceiptService::amountInWords(550.25))
            ->toBe('Five Hundred Fifty Pesos and 25/100');

        expect(OfficialReceiptService::amountInWords(10000.00))
            ->toBe('Ten Thousand Pesos Only');
    });

    it('calculates accurate financial summary metrics', function () {
        $today = Carbon::today()->toDateString();
        $past = Carbon::today()->subDays(5)->toDateString();

        // 1. Issued today, monthly dues 1,200
        OfficialReceipt::factory()->create([
            'category' => OfficialReceipt::CATEGORY_MONTHLY_DUES,
            'amount' => 1200.00,
            'payment_date' => $today,
            'status' => OfficialReceipt::STATUS_ISSUED,
            'issued_by' => $this->user->id,
        ]);

        // 2. Issued today, facility rental 800
        OfficialReceipt::factory()->create([
            'category' => OfficialReceipt::CATEGORY_FACILITY_RENTAL,
            'amount' => 800.00,
            'payment_date' => $today,
            'status' => OfficialReceipt::STATUS_ISSUED,
            'issued_by' => $this->user->id,
        ]);

        // 3. Issued past date, monthly dues 600
        OfficialReceipt::factory()->create([
            'category' => OfficialReceipt::CATEGORY_MONTHLY_DUES,
            'amount' => 600.00,
            'payment_date' => $past,
            'status' => OfficialReceipt::STATUS_ISSUED,
            'issued_by' => $this->user->id,
        ]);

        // 4. Voided receipt 5,000 (should not count in total collections)
        OfficialReceipt::factory()->voided()->create([
            'amount' => 5000.00,
            'payment_date' => $today,
            'issued_by' => $this->user->id,
        ]);

        $metrics = $this->service->calculateMetrics();

        expect($metrics['total_collections'])->toBe(2600.00)
            ->and($metrics['today_collections'])->toBe(2000.00)
            ->and($metrics['dues_collections'])->toBe(1800.00)
            ->and($metrics['facility_collections'])->toBe(800.00)
            ->and($metrics['issued_count'])->toBe(3)
            ->and($metrics['voided_count'])->toBe(1);
    });

    it('throws an exception when attempting to void an already voided receipt', function () {
        $receipt = OfficialReceipt::factory()->voided()->create([
            'issued_by' => $this->user->id,
        ]);

        $this->service->void($receipt, 'Attempting second void', $this->user->id);
    })->throws(InvalidArgumentException::class);

    it('accepts URL query aliases in OfficialReceipt scopeFilter through getManagementData', function () {
        $today = Carbon::today()->toDateString();

        OfficialReceipt::factory()->create([
            'payor_name' => 'Alias Match Payor',
            'payment_method' => OfficialReceipt::METHOD_MAYA,
            'payment_date' => $today,
            'status' => OfficialReceipt::STATUS_ISSUED,
            'issued_by' => $this->user->id,
        ]);

        OfficialReceipt::factory()->create([
            'payor_name' => 'Alias Nonmatch Payor',
            'payment_method' => OfficialReceipt::METHOD_CASH,
            'payment_date' => Carbon::today()->subDays(10)->toDateString(),
            'status' => OfficialReceipt::STATUS_ISSUED,
            'issued_by' => $this->user->id,
        ]);

        $data = $this->service->getManagementData([
            'q' => 'Alias Match',
            'method' => OfficialReceipt::METHOD_MAYA,
            'from' => $today,
            'to' => $today,
        ]);

        expect($data['receipts']->total())->toBe(1)
            ->and($data['receipts']->items()[0]->payor_name)->toBe('Alias Match Payor');
    });
});
