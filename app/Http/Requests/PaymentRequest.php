<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'enrollment_id' => ['required', 'exists:enrollments,id'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999.99'],
            'mode' => ['required', Rule::in(['Cash', 'UPI', 'Card', 'Bank Transfer'])],
            'paid_on' => ['required', 'date', 'before_or_equal:today'],
        ];
    }
}
