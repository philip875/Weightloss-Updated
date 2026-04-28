<?php

namespace App\Http\Requests\WeightLoss;

use Illuminate\Foundation\Http\FormRequest;

class SubmitPaymentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'shipping_address.full_name' => ['required', 'string', 'max:255'],
            'shipping_address.line1' => ['required', 'string', 'max:255'],
            'shipping_address.line2' => ['nullable', 'string', 'max:255'],
            'shipping_address.city' => ['required', 'string', 'max:120'],
            'shipping_address.county' => ['nullable', 'string', 'max:120'],
            'shipping_address.postcode' => ['required', 'string', 'max:16'],
            'shipping_address.country' => ['required', 'string', 'max:64'],

            'consent' => ['required', 'accepted'],

            // Payment token from the processor (Stripe / SuperCheckout etc.).
            // Full card details must NEVER hit our backend — PCI scope.
            'payment_token' => ['required', 'string', 'max:256'],
            'payment_method' => ['required', 'in:card,apple_pay,google_pay'],
        ];
    }
}
