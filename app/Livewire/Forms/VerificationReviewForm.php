<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Http\Requests\Api\Verification\ApproveVerificationRequest;
use App\Http\Requests\Api\Verification\RejectVerificationRequest;
use Livewire\Form;

class VerificationReviewForm extends Form
{
    public ?string $admin_notes = '';

    public string $rejection_reason = '';

    /** @return array<string, mixed> */
    public function validatedFields(bool $rejecting = false): array
    {
        $request = $rejecting ? new RejectVerificationRequest : new ApproveVerificationRequest;

        return $this->validate($request->rules(), $request->messages());
    }
}
