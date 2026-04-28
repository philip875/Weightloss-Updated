<?php

namespace App\Http\Requests\SuperAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StaffStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('super_admin')?->can('staff.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:super_admins,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
            'phone_number' => ['nullable', 'string', 'max:32'],
            'role' => ['required', 'string', Rule::exists('roles', 'name')
                ->where('guard_name', 'super_admin')],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
