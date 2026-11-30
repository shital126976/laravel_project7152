<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $courseId = $this->route('course')?->id;

        return [
            'name' => ['required', 'string', 'max:120', Rule::unique('courses', 'name')->ignore($courseId)],
            'vehicle_type' => ['required', Rule::in(['Two-Wheeler', 'Four-Wheeler'])],
            'duration_days' => ['required', 'integer', 'min:1', 'max:365'],
            'fee' => ['required', 'numeric', 'min:100', 'max:999999.99'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
