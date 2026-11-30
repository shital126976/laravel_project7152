<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEnrollmentStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['Pending', 'In Training', 'Test Scheduled', 'Completed', 'Cancelled'])],
            'admin_remarks' => ['nullable', 'string', 'max:1000'],
            'test_date' => ['nullable', 'date'],
            'test_result' => ['nullable', Rule::in(['Pending', 'Pass', 'Fail'])],
            'test_remarks' => ['nullable', 'string', 'max:1000'],
            'licence_number' => ['nullable', 'string', 'max:50'],
            'licence_issue_date' => ['nullable', 'date'],
            'licence_status' => ['nullable', Rule::in(['Not Applied', 'Learner Issued', 'Test Passed', 'Permanent Issued'])],
        ];
    }
}
