<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PublicEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'dob' => ['required', 'date', 'before_or_equal:' . now()->subYears(16)->toDateString()],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{10,15}$/'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'address' => ['required', 'string', 'min:8', 'max:500'],
            'course_id' => [
                'required',
                Rule::exists('courses', 'id')->where(fn ($q) => $q->where('is_active', true)),
            ],
            'licence_type' => ['required', Rule::in(['New Learner', 'Existing Learner', 'Permanent'])],
        ];
    }

    public function messages(): array
    {
        return [
            'dob.before_or_equal' => 'Applicant must be at least 16 years old to enroll.',
            'course_id.exists' => 'Please select a valid active driving course.',
        ];
    }
}
