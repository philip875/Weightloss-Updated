<?php

namespace App\Http\Requests\SuperAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StaffUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('super_admin')?->can('staff.manage') ?? false;
    }

    public function rules(): array
    {
        $id = $this->route('staff'); // route param name

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255',
                Rule::unique('super_admins', 'email')->ignore($id)],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
            'phone_number' => ['nullable', 'string', 'max:32'],
            'role' => ['required', 'string', Rule::exists('roles', 'name')
                ->where('guard_name', 'super_admin')],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
