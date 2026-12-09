<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\OfficialReceipt;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OfficialReceipt>
 */
class OfficialReceiptFactory extends Factory
{
    protected $model = OfficialReceipt::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static $sequence = 1;
        $year = now()->format('Y');
        $orNumber = sprintf('OR-%s-%04d', $year, $sequence++);

        return [
            'or_number' => $orNumber,
            'payor_name' => fake()->name(),
            'user_id' => null,
            'house_no' => 'Blk '.fake()->numberBetween(1, 20).' Lot '.fake()->numberBetween(1, 30),
            'street_name' => fake()->randomElement(['Sampaguita St.', 'Maharlika Blvd', 'Rosal St.', 'Narra Ave', 'Ipil-Ipil St.']),
            'category' => fake()->randomElement([
                OfficialReceipt::CATEGORY_FACILITY_RENTAL,
                OfficialReceipt::CATEGORY_OTHER,
            ]),
            'facility_reservation_id' => null,
            'amount' => fake()->randomFloat(2, 500, 5000),
            'payment_method' => fake()->randomElement([
                OfficialReceipt::METHOD_CASH,
                OfficialReceipt::METHOD_GCASH,
                OfficialReceipt::METHOD_MAYA,
                OfficialReceipt::METHOD_BANK_TRANSFER,
            ]),
            'reference_number' => fake()->boolean(60) ? 'REF'.fake()->numerify('##########') : null,
            'check_bank_name' => null,
            'payment_date' => now()->toDateString(),
            'status' => OfficialReceipt::STATUS_ISSUED,
            'void_reason' => null,
            'voided_at' => null,
            'voided_by' => null,
            'issued_by' => User::factory(),
            'notes' => fake()->sentence(),
        ];
    }

    /**
     * Indicate that the receipt is voided.
     */
    public function voided(?string $reason = 'Encoded wrong amount.'): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OfficialReceipt::STATUS_VOIDED,
            'void_reason' => $reason,
            'voided_at' => now(),
            'voided_by' => $attributes['issued_by'] ?? User::factory(),
        ]);
    }
}
