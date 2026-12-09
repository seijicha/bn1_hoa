<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Http\Requests\Api\OfficialReceipt\StoreOfficialReceiptRequest;
use App\Models\OfficialReceipt;
use Carbon\Carbon;
use Livewire\Form;

class OfficialReceiptForm extends Form
{
    /** @var array<string, mixed> */
    public array $fields = [
        'or_number' => '',
        'payor_name' => '',
        'user_id' => '',
        'house_no' => '',
        'street_name' => '',
        'category' => OfficialReceipt::CATEGORY_FACILITY_RENTAL,
        'facility_reservation_id' => '',
        'amount' => '',
        'payment_method' => OfficialReceipt::METHOD_CASH,
        'reference_number' => '',
        'check_bank_name' => '',
        'payment_date' => '',
        'notes' => '',
    ];

    public function initForm(string $nextOrNumber): void
    {
        $this->reset();
        $this->fields['or_number'] = $nextOrNumber;
        $this->fields['payment_date'] = Carbon::today()->toDateString();
        $this->fields['category'] = OfficialReceipt::CATEGORY_FACILITY_RENTAL;
        $this->fields['payment_method'] = OfficialReceipt::METHOD_CASH;
    }

    /**
     * @return array<string, mixed>
     */
    public function validatedFields(): array
    {
        $rules = [];
        $requestRules = (new StoreOfficialReceiptRequest)->rules();

        foreach ($requestRules as $field => $rule) {
            $rules['fields.'.$field] = $rule;
            if (($this->fields[$field] ?? null) === '' && in_array('nullable', $rule, true)) {
                $this->fields[$field] = null;
            }
        }

        $validated = $this->validate($rules)['fields'];

        // Normalize empty integer IDs
        if (empty($validated['user_id'])) {
            $validated['user_id'] = null;
        }
        if (empty($validated['facility_reservation_id'])) {
            $validated['facility_reservation_id'] = null;
        }

        return $validated;
    }
}
