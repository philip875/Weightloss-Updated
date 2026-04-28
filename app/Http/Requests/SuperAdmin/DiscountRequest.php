<?php

namespace App\Http\Requests\SuperAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DiscountRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('discounts')->ignore($this->route('discount')),
            ],
            'type' => 'required|in:percentage,fixed_amount,product_specific,category_specific,first_order',
            'value' => 'required|numeric|min:0',
            'expires_at' => 'nullable|date|after_or_equal:today',
            'minimum_order_amount' => 'nullable|numeric|min:0',
            'quantity' => 'nullable|integer|min:0',
            'products' => 'nullable|array',
            'products.*' => 'exists:products,id',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'first_order_type' => 'nullable|in:percentage,fixed_amount',
        ];

        // Percentage discount validation
        if ($this->input('type') === 'percentage') {
            $rules['value'] = 'required|numeric|min:0|max:100';
        }

        // Product specific discount validation
        if ($this->input('type') === 'product_specific') {
            $rules['products'] = 'required|array|min:1';
        }

        // Category specific discount validation
        if ($this->input('type') === 'category_specific') {
            $rules['categories'] = 'required|array|min:1';
        }

        // First order discount validation
        if ($this->input('type') === 'first_order') {
            $rules['products'] = 'prohibited';
            $rules['categories'] = 'prohibited';
            $rules['first_order_type'] = 'required|in:percentage,fixed_amount';

            // Validate value based on first_order_type
            if ($this->input('first_order_type') === 'percentage') {
                $rules['value'] = 'required|numeric|min:0|max:100';
            } else {
                $rules['value'] = 'required|numeric|min:0';
            }
        }

        return $rules;
    }

    /**
     * Get custom error messages.
     */
    public function messages(): array
    {
        return [
            'products.required' => 'Please select at least one product for product-specific discount.',
            'categories.required' => 'Please select at least one category for category-specific discount.',
            'value.max' => 'Percentage discount cannot exceed 100%.',
            'first_order_type.required' => 'Please select the discount calculation type for first order discount.',
            'first_order_type.in' => 'First order discount type must be either percentage or fixed amount.',
            'products.prohibited' => 'Products cannot be selected for first order discount.',
            'categories.prohibited' => 'Categories cannot be selected for first order discount.',
        ];
    }

    /**
     * Get custom attribute names for validation errors.
     */
    public function attributes(): array
    {
        return [
            'code' => 'discount code',
            'type' => 'discount type',
            'first_order_type' => 'first order discount type',
            'value' => 'discount value',
            'expires_at' => 'expiry date',
            'minimum_order_amount' => 'minimum order amount',
            'quantity' => 'discount quantity',
            'products' => 'products',
            'categories' => 'categories',
        ];
    }
}
