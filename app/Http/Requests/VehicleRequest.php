<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $vehicleId = $this->route('vehicle')?->id;

        return [
            'reg_no' => ['required', 'string', 'max:30', Rule::unique('vehicles', 'reg_no')->ignore($vehicleId)],
            'type' => ['required', Rule::in(['Two-Wheeler', 'Four-Wheeler'])],
            'status' => ['required', Rule::in(['Available', 'Under Service'])],
        ];
    }
}
