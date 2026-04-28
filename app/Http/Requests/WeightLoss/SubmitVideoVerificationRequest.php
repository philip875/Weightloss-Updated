<?php

namespace App\Http\Requests\WeightLoss;

use Illuminate\Foundation\Http\FormRequest;

class SubmitVideoVerificationRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'video_confirmed' => ['required', 'accepted'],
            'information_acknowledged' => ['required', 'accepted'],
        ];
    }
}
