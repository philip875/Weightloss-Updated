<?php

namespace App\Http\Requests\WeightLoss;

use Illuminate\Foundation\Http\FormRequest;

class SubmitUpsellRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'products' => ['nullable', 'array'],
            'products.*' => ['integer', 'min:1', 'max:99'],
        ];
    }
}
