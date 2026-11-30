<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $studentId = $this->route('student')->id;

        return [
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'dob' => ['required', 'date', 'before_or_equal:' . now()->subYears(16)->toDateString()],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{10,15}$/'],
            'email' => ['required', 'email', 'max:150', Rule::unique('students', 'email')->ignore($studentId)],
            'address' => ['required', 'string', 'min:5', 'max:500'],
            'licence_type' => ['required', Rule::in(['New Learner', 'Existing Learner', 'Permanent'])],
        ];
    }
}
