<?php

namespace App\Http\Requests\SuperAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'title' => 'required|string|max:500',
            'short_desc' => 'nullable|string|max:600',
            'desc' => 'required|string',
            'price' => 'required|numeric|min:0',
            'cut_price' => 'nullable|numeric|min:0',
            'stock' => 'nullable|numeric|min:0',
            'low_limit' => 'nullable|numeric|min:0',
            'stock_status' => 'required|in:IN,OUT,PREORDER',
            'weight' => 'nullable|numeric|min:0',
            'product_type' => 'nullable|string|max:50',
            'tags' => 'nullable|string',
            'min_buy' => 'nullable|numeric|min:1',
            'max_buy' => 'nullable|numeric|min:1',
            'high_risk' => 'nullable|string|max:1',
            'leaflet_link' => 'nullable|url|max:255',
            'comb_variants' => 'nullable|string|max:255',
            'SKU' => 'nullable|string|max:50',
            'barcode' => 'nullable|string|max:50',
            'category_id' => 'required|exists:categories,id',
            'sub_category' => 'nullable|exists:categories,id',
            'child_category' => 'nullable|exists:categories,id',
            'product_template' => 'required|numeric',
            'question_risk' => 'nullable|string|max:20',
            'question_category' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'slug' => 'nullable|string',
            'ingredients' => 'nullable|string',
            'specifications.*.key' => 'nullable|string|max:100',
            'specifications.*.value' => 'nullable|string|max:255',
            'usage_instructions.*' => 'nullable|string',
            'status' => 'required|in:0,1',
            'is_featured' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_week_deal' => 'boolean',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif',

        ];

        // Slug validation - unique except current
        if ($this->isMethod('POST')) {
            $rules['slug'] = 'nullable|string|max:255|unique:products,slug';
        } else {
            $rules['slug'] = [
                'nullable',
                'string',
                'max:255',
                Rule::unique('products', 'slug')->ignore($this->product)
            ];
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'title.required' => 'The product title is required.',
            'desc.required' => 'The product description is required.',
            'price.required' => 'The product price is required.',
            'price.numeric' => 'The price must be a valid number.',
            'price.min' => 'The price cannot be negative.',
             // 'product_template.required' => 'Please select a product template.',
            'main_image.image' => 'The main image must be a valid image file.',
            'main_image.mimes' => 'The main image must be a jpeg, png, jpg or gif file.',
            'main_image.max' => 'The main image may not be greater than 2MB.',
            'gallery_images.*.image' => 'All gallery images must be valid image files.',
            'gallery_images.*.mimes' => 'Gallery images must be jpeg, png, jpg or gif files.',
            'gallery_images.*.max' => 'Gallery images may not be greater than 2MB.',
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        if ($this->filled('slug')) {
            $this->merge([
                'slug' => \Str::slug($this->slug),
            ]);
        }

        // Convert checkboxes to boolean
        $this->merge([
            'is_featured' => $this->has('is_featured'),
            'is_bestseller' => $this->has('is_bestseller'),
            'is_week_deal' => $this->has('is_week_deal'),


        ]);
    }
}