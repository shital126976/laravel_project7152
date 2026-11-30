<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InstructorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $instructorId = $this->route('instructor')?->id;

        return [
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['required', 'string', 'max:20', Rule::unique('instructors', 'phone')->ignore($instructorId)],
            'licence_no' => ['required', 'string', 'max:50', Rule::unique('instructors', 'licence_no')->ignore($instructorId)],
            'status' => ['required', Rule::in(['Active', 'On Leave'])],
        ];
    }
}
