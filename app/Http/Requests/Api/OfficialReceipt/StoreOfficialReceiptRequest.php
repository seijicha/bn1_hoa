<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\OfficialReceipt;

use App\Models\OfficialReceipt;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOfficialReceiptRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasPermissionTo('finance.receipts') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'or_number' => ['nullable', 'string', 'max:50', Rule::unique('official_receipts', 'or_number')],
            'payor_name' => ['required', 'string', 'max:255'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'house_no' => ['nullable', 'string', 'max:100'],
            'street_name' => ['nullable', 'string', 'max:150'],
            'category' => ['required', 'string', Rule::in(array_keys(OfficialReceipt::getCategoryLabels()))],
            'facility_reservation_id' => ['nullable', 'integer', 'exists:facility_reservations,id'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999.99'],
            'payment_method' => ['required', 'string', Rule::in(array_keys(OfficialReceipt::getPaymentMethodLabels()))],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'check_bank_name' => ['nullable', 'string', 'max:150'],
            'payment_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
