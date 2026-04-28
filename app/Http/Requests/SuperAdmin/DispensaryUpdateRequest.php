<?php

namespace App\Http\Requests\SuperAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DoctorUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'email' => [
                'sometimes',
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('doctors')->ignore($this->route('doctor')),
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'specialization' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'qualifications' => 'nullable|string',
            'license_number' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('doctors')->ignore($this->route('doctor')),
            ],
            'bio' => 'nullable|string',
            'max_patients' => 'nullable|integer|min:1|max:500',
            'is_active' => 'boolean',
        ];
    }
}
