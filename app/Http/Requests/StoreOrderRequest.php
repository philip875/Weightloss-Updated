<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Authorizing through middleware and policies
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'doctor_id' => 'required|exists:doctors,id',
            'dispensary_id' => 'required|exists:dispensaries,id',
            'subtotal' => 'nullable|numeric|min:0',
            'shipping' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'total' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.product_name' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0.01',
            'shipping_details' => 'required|array',
            'shipping_details.recipient_name' => 'required|string|max:255',
            'shipping_details.address_line1' => 'required|string|max:255',
            'shipping_details.address_line2' => 'nullable|string|max:255',
            'shipping_details.city' => 'required|string|max:255',
            'shipping_details.state' => 'required|string|max:255',
            'shipping_details.postal_code' => 'required|string|max:20',
            'shipping_details.country' => 'required|string|max:100',
            'shipping_details.phone_number' => 'required|string|max:20',
        ];
    }
}