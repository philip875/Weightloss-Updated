<?php

namespace App\Http\Requests;

use App\Models\Dispensary;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DispensaryProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(Dispensary::class)->ignore($this->user('dispensary')->id)],
            'phone' => ['string', 'max:255'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'], // Max 2MB
        ];
    }
}