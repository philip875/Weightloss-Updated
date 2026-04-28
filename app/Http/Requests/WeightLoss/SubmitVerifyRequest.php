<?php

namespace App\Http\Requests\WeightLoss;

use Illuminate\Foundation\Http\FormRequest;

class SubmitVerifyRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'yoti_reference' => ['required', 'string', 'max:128'],
            'verified' => ['required', 'accepted'],
        ];
    }
}
